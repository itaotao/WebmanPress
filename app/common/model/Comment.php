<?php

namespace app\common\model;

use support\Model;
use app\common\model\Option;

class Comment extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'comment_id';
    public $timestamps = false;
    protected $fillable = [
        'comment_id',
        'comment_post_id',
        'comment_author',
        'comment_author_email',
        'comment_author_url',
        'comment_author_ip',
        'comment_date',
        'comment_date_gmt',
        'comment_content',
        'comment_karma',
        'comment_approved',
        'comment_agent',
        'comment_type',
        'comment_parent',
        'user_id'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'comment_post_id', 'id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'comment_parent', 'comment_id');
    }

    public static function getList($params = [])
    {
        $status = $params['status'] ?? 'all';
        $page = max(1, intval($params['page'] ?? 1));
        $limit = $params['limit'] ?? 20;
        $search = $params['search'] ?? '';
        $sort = $params['sort'] ?? 'comment_date';
        $order = $params['order'] ?? 'desc';
        $offset = ($page - 1) * $limit;

        $query = self::with('post');

        if ($status === 'approved') {
            $query->where('comment_approved', '1');
        } elseif ($status === 'pending') {
            $query->where('comment_approved', '0');
        } elseif ($status === 'spam') {
            $query->where('comment_approved', 'spam');
        }

        if ($search) {
            $query->where('comment_author', 'like', "%{$search}%")
                  ->orWhere('comment_content', 'like', "%{$search}%");
        }

        $total = $query->count();
        $comments = $query->orderBy($sort, $order)
                          ->offset($offset)
                          ->limit($limit)
                          ->get()
                          ->toArray();

        // 转换数据格式
        $data = [];
        foreach ($comments as $comment) {
            $data[] = [
                'comment_ID' => $comment['comment_id'],
                'comment_author' => $comment['comment_author'],
                'post_title' => $comment['post']['post_title'] ?? '(无标题)',
                'comment_content' => mb_substr($comment['comment_content'], 0, 50) . '...',
                'comment_approved' => $comment['comment_approved'],
                'comment_date' => $comment['comment_date']
            ];
        }

        return [
            'success' => true,
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ];
    }

    public static function getApproved($postId)
    {
        return self::where('comment_post_id', $postId)
            ->where('comment_approved', '1')
            ->where('comment_parent', 0)
            ->orderBy('comment_date', 'DESC')
            ->get();
    }

    public static function countApproved($postId)
    {
        return self::where('comment_post_id', $postId)
            ->where('comment_approved', '1')
            ->count();
    }

    public static function updateStatus($commentId, $status)
    {
        return self::where('comment_id', $commentId)->update(['comment_approved' => $status]) > 0;
    }

    public static function spamComment($commentId)
    {
        return self::updateStatus($commentId, 'spam');
    }

    public static function unspamComment($commentId)
    {
        return self::updateStatus($commentId, '0');
    }

    public static function trashComment($commentId)
    {
        return self::updateStatus($commentId, 'trash');
    }

    /**
     * 添加新评论，应用讨论设置
     * @param array $data 评论数据
     * @return array 结果
     */
    public static function addComment($data)
    {
        try {
            // 获取讨论设置
            $requireNameEmail = (Option::get('require_name_email', '1') === '1');
            $commentModeration = (Option::get('comment_moderation', '0') === '1');
            $commentWhitelist = (Option::get('comment_whitelist', '1') === '1');
            $commentMaxLinks = (int)Option::get('comment_max_links', '2');
            
            // 验证必填字段
            if ($requireNameEmail) {
                if (empty($data['author']) || empty($data['email'])) {
                    return [
                        'success' => false,
                        'message' => '请填写姓名和邮箱'
                    ];
                }
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    return [
                        'success' => false,
                        'message' => '请填写有效的邮箱地址'
                    ];
                }
            }
            
            if (empty($data['content'])) {
                return [
                    'success' => false,
                    'message' => '请填写评论内容'
                ];
            }
            
            // 检查评论中的链接数量
            $linkCount = preg_match_all('/https?:\/\/[^\s]+/', $data['content']);
            if ($linkCount > $commentMaxLinks) {
                $needsModeration = true;
            } else {
                $needsModeration = $commentModeration;
            }
            
            // 检查白名单（之前是否有已批准的评论）
            if (!$needsModeration && $commentWhitelist && !empty($data['email'])) {
                $hasApproved = self::where('comment_author_email', $data['email'])
                    ->where('comment_approved', '1')
                    ->exists();
                $needsModeration = !$hasApproved;
            }
            
            // 准备评论数据
            $commentData = [
                'comment_post_id' => $data['post_id'],
                'comment_author' => $data['author'] ?? '匿名',
                'comment_author_email' => $data['email'] ?? '',
                'comment_author_url' => $data['url'] ?? '',
                'comment_content' => $data['content'],
                'comment_date' => date('Y-m-d H:i:s'),
                'comment_date_gmt' => gmdate('Y-m-d H:i:s'),
                'comment_approved' => $needsModeration ? '0' : '1',
                'comment_type' => '',
                'comment_parent' => $data['parent'] ?? 0,
                'user_id' => $data['user_id'] ?? 0
            ];
            
            // 添加客户端IP
            if (!empty($data['ip'])) {
                $commentData['comment_author_ip'] = $data['ip'];
            }
            
            // 添加评论
            $comment = self::create($commentData);
            
            if ($comment) {
                return [
                    'success' => true,
                    'comment_id' => $comment->comment_id,
                    'needs_moderation' => $needsModeration,
                    'message' => $needsModeration ? '评论已提交，等待审核' : '评论已提交'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => '评论提交失败'
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => '错误: ' . $e->getMessage()
            ];
        }
    }
}