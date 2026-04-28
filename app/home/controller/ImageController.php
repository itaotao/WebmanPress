<?php

namespace app\home\controller;

use app\common\lib\Thumbnail;
use support\Request;
use support\Response;

class ImageController
{
    /**
     * 通用缩略图处理
     * URL格式: /uploads/2024/01/300x200/test.jpg 或 /uploads/2024/01/17/300x200/test.jpg
     */
    public function thumbUniversal(Request $request, $path)
    {
        // 分析路径，找出尺寸部分
        $parts = explode('/', $path);
        $size = null;
        $originalPathParts = [];
        
        // 从后往前找尺寸格式 (类似 300x200)
        for ($i = count($parts) - 1; $i >= 0; $i--) {
            if (preg_match('/^\d+x\d+$/', $parts[$i])) {
                $size = $parts[$i];
                // 原图路径 = 尺寸部分之前的 + 尺寸部分之后的
                $before = array_slice($parts, 0, $i);
                $after = array_slice($parts, $i + 1);
                $originalPathParts = array_merge($before, $after);
                break;
            }
        }
        
        // 如果没找到尺寸，可能是直接访问原图
        if (!$size) {
            $sourcePath = public_path() . '/uploads/' . $path;
            if (file_exists($sourcePath)) {
                $imageInfo = @getimagesize($sourcePath);
                if ($imageInfo !== false) {
                    $contentType = $imageInfo['mime'];
                    return (new Response())
                        ->withHeader('Content-Type', $contentType)
                        ->withFile($sourcePath);
                }
            }
            return new Response(404, [], 'Image not found');
        }
        
        // 构建原图路径
        $originalPath = implode('/', $originalPathParts);
        $sourcePath = public_path() . '/uploads/' . $originalPath;
        
        return $this->generateThumbnail($sourcePath, $size);
    }

    /**
     * 兼容旧格式
     * URL格式：/image/300x200/uploads/2024/01/test.jpg
     */
    public function thumbOld(Request $request, $size, $path)
    {
        $sourcePath = public_path() . "/{$path}";
        return $this->generateThumbnail($sourcePath, $size);
    }

    /**
     * 实际生成缩略图的逻辑
     */
    private function generateThumbnail($sourcePath, $size)
    {
        $parts = explode('x', $size, 2);
        if (count($parts) !== 2) {
            return new Response(400, [], 'Invalid size format');
        }
        
        list($width, $height) = $parts;
        $width = intval($width);
        $height = intval($height);

        if ($width <= 0 || $width > 4096 || $height <= 0 || $height > 4096) {
            return new Response(400, [], 'Invalid size');
        }

        if (!file_exists($sourcePath)) {
            return new Response(404, [], 'Image not found');
        }

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false || !in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP])) {
            return new Response(400, [], 'Invalid image format');
        }

        $thumbDir = public_path() . '/cache/thumbnails';
        $thumbFile = $thumbDir . '/' . md5($sourcePath . $width . 'x' . $height) . '.' . pathinfo($sourcePath, PATHINFO_EXTENSION);

        if (!file_exists($thumbFile) || filemtime($thumbFile) < filemtime($sourcePath)) {
            $result = Thumbnail::make($sourcePath, $thumbFile, $width, $height, false);
            if (!$result) {
                return new Response(500, [], 'Failed to generate thumbnail');
            }
        }

        $contentType = $imageInfo['mime'];
        $cacheTime = 31536000;

        return (new Response())
            ->withHeader('Content-Type', $contentType)
            ->withHeader('Cache-Control', 'public, max-age=' . $cacheTime)
            ->withHeader('Expires', gmdate('D, d M Y H:i:s', time() + $cacheTime) . ' GMT')
            ->withFile($thumbFile);
    }
}
