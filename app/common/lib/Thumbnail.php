<?php

namespace app\common\lib;

class Thumbnail
{
    /**
     * 生成缩略图
     * @param string $sourcePath 原图路径
     * @param string $thumbPath 缩略图保存路径
     * @param int $width 目标宽度
     * @param int $height 目标高度
     * @param bool $crop 是否裁剪，默认false（等比例缩放）
     * @return bool 成功返回true，失败返回false
     */
    public static function make($sourcePath, $thumbPath, $width, $height, $crop = false)
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if ($imageInfo === false) {
            return false;
        }

        list($originalWidth, $originalHeight, $imageType) = $imageInfo;
        $mimeType = $imageInfo['mime'];

        $newWidth = $width;
        $newHeight = $height;

        if (!$crop) {
            $ratioOriginal = $originalWidth / $originalHeight;
            $ratioTarget = $width / $height;

            if ($ratioOriginal > $ratioTarget) {
                $newHeight = $width / $ratioOriginal;
            } else {
                $newWidth = $height * $ratioOriginal;
            }
        }

        $sourceImage = self::createImageFromType($sourcePath, $imageType, $mimeType);
        if ($sourceImage === false) {
            return false;
        }

        $thumbImage = imagecreatetruecolor($newWidth, $newHeight);
        if ($thumbImage === false) {
            imagedestroy($sourceImage);
            return false;
        }

        if ($mimeType === 'image/png') {
            imagealphablending($thumbImage, false);
            imagesavealpha($thumbImage, true);
            $transparent = imagecolorallocatealpha($thumbImage, 255, 255, 255, 127);
            imagefilledrectangle($thumbImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        if ($crop) {
            $ratioOriginal = $originalWidth / $originalHeight;
            $ratioTarget = $width / $height;

            if ($ratioOriginal > $ratioTarget) {
                $srcWidth = $originalHeight * $ratioTarget;
                $srcHeight = $originalHeight;
                $srcX = ($originalWidth - $srcWidth) / 2;
                $srcY = 0;
            } else {
                $srcWidth = $originalWidth;
                $srcHeight = $originalWidth / $ratioTarget;
                $srcX = 0;
                $srcY = ($originalHeight - $srcHeight) / 2;
            }

            imagecopyresampled(
                $thumbImage,
                $sourceImage,
                0, 0,
                $srcX, $srcY,
                $newWidth, $newHeight,
                $srcWidth, $srcHeight
            );
        } else {
            imagecopyresampled(
                $thumbImage,
                $sourceImage,
                0, 0,
                0, 0,
                $newWidth, $newHeight,
                $originalWidth, $originalHeight
            );
        }

        $thumbDir = dirname($thumbPath);
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        $result = self::saveImage($thumbImage, $thumbPath, $imageType, $mimeType);

        imagedestroy($sourceImage);
        imagedestroy($thumbImage);

        return $result;
    }

    private static function createImageFromType($path, $imageType, $mimeType)
    {
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                return imagecreatefromjpeg($path);
            case IMAGETYPE_PNG:
                return imagecreatefrompng($path);
            case IMAGETYPE_GIF:
                return imagecreatefromgif($path);
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    return imagecreatefromwebp($path);
                }
                return false;
            default:
                return false;
        }
    }

    private static function saveImage($image, $path, $imageType, $mimeType, $quality = 85)
    {
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                return imagejpeg($image, $path, $quality);
            case IMAGETYPE_PNG:
                return imagepng($image, $path, round(9 * $quality / 100));
            case IMAGETYPE_GIF:
                return imagegif($image, $path);
            case IMAGETYPE_WEBP:
                if (function_exists('imagewebp')) {
                    return imagewebp($image, $path, $quality);
                }
                return false;
            default:
                return false;
        }
    }
}
