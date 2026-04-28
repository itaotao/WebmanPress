<?php

namespace app\common\model;

use support\Model;

class MediaFile extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'filename',
        'original_name',
        'file_path',
        'file_url',
        'file_size',
        'mime_type',
        'file_type',
        'file_ext',
        'upload_date',
        'uploaded_by',
        'alt_text',
        'description'
    ];

    public static function getList($params = [])
    {
        $page = intval($params['page'] ?? 1);
        $pageSize = intval($params['page_size'] ?? 20);
        $type = $params['type'] ?? 'all';
        $keyword = trim($params['keyword'] ?? '');
        $dateFilter = $params['date_filter'] ?? 'all';

        $offset = ($page - 1) * $pageSize;
        $query = self::query();

        if ($type !== 'all') {
            $query->where('file_type', $type);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('filename', 'LIKE', "%{$keyword}%")
                  ->orWhere('original_name', 'LIKE', "%{$keyword}%");
            });
        }

        if ($dateFilter === 'today') {
            $query->whereDate('upload_date', date('Y-m-d'));
        } elseif ($dateFilter === 'week') {
            $startOfWeek = date('Y-m-d', strtotime('monday this week'));
            $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
            $query->whereBetween('upload_date', [$startOfWeek, $endOfWeek]);
        } elseif ($dateFilter === 'month') {
            $query->whereMonth('upload_date', date('m'))
                  ->whereYear('upload_date', date('Y'));
        }

        $total = $query->count();
        $items = $query->orderBy('upload_date', 'DESC')
                       ->offset($offset)
                       ->limit($pageSize)
                       ->get();

        foreach ($items as &$item) {
            $size = intval($item->file_size);
            if ($size > 1024 * 1024) {
                $item->formatted_size = round($size / (1024 * 1024), 2) . ' MB';
            } elseif ($size > 1024) {
                $item->formatted_size = round($size / 1024, 2) . ' KB';
            } else {
                $item->formatted_size = $size . ' B';
            }
            $item->upload_date_formatted = date('Y-m-d H:i:s', strtotime($item->upload_date));
        }

        return [
            'success' => true,
            'data' => $items,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
            'total_pages' => ceil($total / $pageSize)
        ];
    }

    public static function addRecord($data)
    {
        $filename = $data['filename'] ?? '';
        $originalName = $data['original_name'] ?? '';
        $filePath = $data['file_path'] ?? '';
        $fileUrl = $data['file_url'] ?? '';
        $fileSize = intval($data['file_size'] ?? 0);
        $mimeType = $data['mime_type'] ?? '';
        $fileExt = $data['file_ext'] ?? '';
        $uploadedBy = intval($data['uploaded_by'] ?? 0);

        $fileType = self::determineFileType($fileExt);

        $id = self::insertGetId([
            'filename' => $filename,
            'original_name' => $originalName,
            'file_path' => $filePath,
            'file_url' => $fileUrl,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'file_type' => $fileType,
            'file_ext' => $fileExt,
            'uploaded_by' => $uploadedBy,
            'upload_date' => date('Y-m-d H:i:s')
        ]);

        return ['success' => true, 'message' => '媒体记录添加成功', 'id' => $id];
    }

    public static function remove($id)
    {
        if ($id <= 0) {
            return ['success' => false, 'message' => '参数错误'];
        }

        $media = self::find($id);
        if (!$media) {
            return ['success' => false, 'message' => '媒体文件不存在'];
        }

        $filePath = public_path() . '/' . ltrim($media->file_path, '/');
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        self::where('id', $id)->delete();

        return ['success' => true, 'message' => '删除成功'];
    }

    public static function initTable()
    {
        $tableExists = \support\Db::select("SHOW TABLES LIKE 'wp_media'");
        if (empty($tableExists)) {
            \support\Db::statement("
                CREATE TABLE IF NOT EXISTS wp_media (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    filename VARCHAR(255) NOT NULL COMMENT '文件名',
                    original_name VARCHAR(255) NOT NULL COMMENT '原始文件名',
                    file_path VARCHAR(500) NOT NULL COMMENT '文件路径',
                    file_url VARCHAR(500) NOT NULL COMMENT '文件URL',
                    file_size INT DEFAULT 0 COMMENT '文件大小(字节)',
                    mime_type VARCHAR(100) DEFAULT '' COMMENT 'MIME类型',
                    file_type VARCHAR(50) DEFAULT '' COMMENT '文件类型(image/document/video/audio/other)',
                    file_ext VARCHAR(20) DEFAULT '' COMMENT '文件扩展名',
                    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '上传日期',
                    uploaded_by INT DEFAULT 0 COMMENT '上传者ID',
                    alt_text VARCHAR(255) DEFAULT '' COMMENT '替代文本',
                    description TEXT COMMENT '描述',
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_file_type (file_type),
                    INDEX idx_upload_date (upload_date),
                    INDEX idx_filename (filename)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='媒体文件表'
            ");
        }
    }

    private static function determineFileType($ext)
    {
        $ext = strtolower($ext);
        $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
        $docExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'rtf'];
        $videoExts = ['mp4', 'avi', 'mov', 'wmv', 'flv'];
        $audioExts = ['mp3', 'wav', 'ogg', 'flac'];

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
}