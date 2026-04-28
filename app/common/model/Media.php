<?php

namespace app\common\model;

use support\Model;
use app\common\model\PostMeta;

class Media extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'ID';

    protected $fillable = [
        'ID',
        'post_author',
        'post_date',
        'post_date_gmt',
        'post_content',
        'post_title',
        'post_excerpt',
        'post_status',
        'comment_status',
        'ping_status',
        'post_password',
        'post_name',
        'to_ping',
        'pinged',
        'post_modified',
        'post_modified_gmt',
        'post_content_filtered',
        'post_parent',
        'guid',
        'menu_order',
        'post_type',
        'post_mime_type',
        'comment_count'
    ];

    public static function getMedia($where = [], $page = 1, $perPage = 20, $keyword = '', $dateFilter = 'all')
    {
        $query = self::where('post_type', 'attachment');

        foreach ($where as $key => $value) {
            if (is_array($value) && $value[0] === 'LIKE') {
                $query->where($key, 'LIKE', $value[1]);
            } else {
                $query->where($key, $value);
            }
        }

        // 关键词搜索
        if ($keyword) {
            $query->where('post_title', 'LIKE', "%{$keyword}%");
        }

        // 日期筛选
        if ($dateFilter !== 'all') {
            switch ($dateFilter) {
                case 'today':
                    $start = date('Y-m-d 00:00:00');
                    $end = date('Y-m-d 23:59:59');
                    break;
                case 'week':
                    $start = date('Y-m-d 00:00:00', strtotime('-7 days'));
                    $end = date('Y-m-d 23:59:59');
                    break;
                case 'month':
                    $start = date('Y-m-01 00:00:00');
                    $end = date('Y-m-t 23:59:59');
                    break;
            }
            if (isset($start) && isset($end)) {
                $query->whereBetween('post_date', [$start, $end]);
            }
        }

        $offset = ($page - 1) * $perPage;
        $results = $query->orderBy('post_date', 'DESC')
                         ->offset($offset)
                         ->limit($perPage)
                         ->get();

        // 处理文件大小和日期格式
        $data = [];
        foreach ($results as $item) {
            $itemArray = $item->toArray();
            $itemArray['file_size'] = self::formatFileSize(self::getFileSize($item->guid));
            $itemArray['post_date'] = date('Y-m-d H:i', strtotime($item->post_date));
            $data[] = $itemArray;
        }

        return $data;
    }

    private static function getFileSize($guid)
    {
        $filePath = public_path() . '/' . ltrim($guid, '/');
        if (file_exists($filePath)) {
            return filesize($filePath);
        }
        return 0;
    }

    private static function formatFileSize($bytes)
    {
        if ($bytes === 0) return '--';
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    public static function getMediaCount($where = [], $keyword = '', $dateFilter = 'all')
    {
        $query = self::where('post_type', 'attachment');

        foreach ($where as $key => $value) {
            if (is_array($value) && $value[0] === 'LIKE') {
                $query->where($key, 'LIKE', $value[1]);
            } else {
                $query->where($key, $value);
            }
        }

        // 关键词搜索
        if ($keyword) {
            $query->where('post_title', 'LIKE', "%{$keyword}%");
        }

        // 日期筛选
        if ($dateFilter !== 'all') {
            switch ($dateFilter) {
                case 'today':
                    $start = date('Y-m-d 00:00:00');
                    $end = date('Y-m-d 23:59:59');
                    break;
                case 'week':
                    $start = date('Y-m-d 00:00:00', strtotime('-7 days'));
                    $end = date('Y-m-d 23:59:59');
                    break;
                case 'month':
                    $start = date('Y-m-01 00:00:00');
                    $end = date('Y-m-t 23:59:59');
                    break;
            }
            if (isset($start) && isset($end)) {
                $query->whereBetween('post_date', [$start, $end]);
            }
        }

        return $query->count();
    }

    public static function getMediaItem($mediaId)
    {
        return self::find($mediaId);
    }

    public static function updateMedia($mediaId, $data)
    {
        $updateData = [];
        if (isset($data['post_title'])) {
            $updateData['post_title'] = $data['post_title'];
        }
        if (isset($data['post_excerpt'])) {
            $updateData['post_excerpt'] = $data['post_excerpt'];
        }
        if (isset($data['post_content'])) {
            $updateData['post_content'] = $data['post_content'];
        }
        $updateData['post_modified'] = date('Y-m-d H:i:s');
        $updateData['post_modified_gmt'] = gmdate('Y-m-d H:i:s');

        return self::where('ID', $mediaId)->update($updateData) > 0;
    }

    public static function deleteMedia($mediaId)
    {
        $media = self::find($mediaId);
        if (!$media) {
            return ['success' => false, 'message' => '媒体文件不存在'];
        }

        $filePath = public_path() . '/' . ltrim($media->guid, '/');
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        PostMeta::where('post_id', $mediaId)->delete();
        self::where('ID', $mediaId)->delete();

        return ['success' => true, 'message' => '删除成功'];
    }

    public static function uploadFile($file)
    {
        if (!$file || !$file->isValid()) {
            return ['success' => false, 'message' => '文件无效'];
        }

        $originalName = $file->getUploadName();
        $extension = $file->getUploadExtension();
        $mimeType = $file->getUploadMimeType();
        $size = $file->getSize();

        $filename = time() . '_' . uniqid() . '.' . $extension;
        $uploadPath = 'uploads/' . date('Y') . '/' . date('m');
        $fullPath = public_path() . '/' . $uploadPath;

        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0755, true);
        }

        $fullFilePath = $fullPath . '/' . $filename;
        $file->move($fullFilePath);
        $fileUrl = '/' . $uploadPath . '/' . $filename;

        $fileType = self::determineFileType($extension);

        $mediaId = self::insertGetId([
            'post_author' => 1,
            'post_date' => date('Y-m-d H:i:s'),
            'post_date_gmt' => gmdate('Y-m-d H:i:s'),
            'post_content' => '',
            'post_title' => pathinfo($originalName, PATHINFO_FILENAME),
            'post_excerpt' => '',
            'post_status' => 'inherit',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
            'post_password' => '',
            'post_name' => sanitize_title(pathinfo($originalName, PATHINFO_FILENAME)),
            'to_ping' => '',
            'pinged' => '',
            'post_modified' => date('Y-m-d H:i:s'),
            'post_modified_gmt' => gmdate('Y-m-d H:i:s'),
            'post_content_filtered' => '',
            'post_parent' => 0,
            'guid' => $fileUrl,
            'menu_order' => 0,
            'post_type' => 'attachment',
            'post_mime_type' => $mimeType,
            'comment_count' => 0
        ]);

        return [
            'success' => true,
            'data' => [
                'id' => $mediaId,
                'url' => $fileUrl,
                'filename' => $filename,
                'original_name' => $originalName,
                'type' => $fileType,
                'size' => $size
            ]
        ];
    }

    private static function determineFileType($ext)
    {
        $ext = strtolower($ext);
        $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'ico'];
        $docExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'rtf', 'csv'];
        $videoExts = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        $audioExts = ['mp3', 'wav', 'ogg', 'flac', 'm4a'];

        if (in_array($ext, $imageExts)) {
            return 'image';
        } elseif (in_array($ext, $docExts)) {
            return 'document';
        } elseif (in_array($ext, $videoExts)) {
            return 'video';
        } elseif (in_array($ext, $audioExts)) {
            return 'audio';
        }
        return 'other';
    }

    private static function sanitize_title($title)
    {
        return strtolower(preg_replace('/[^a-z0-9-]/', '', str_replace(' ', '-', $title)));
    }
}
