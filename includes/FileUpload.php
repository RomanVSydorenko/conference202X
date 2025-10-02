<?php
class FileUpload {
    
    private static $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private static $maxFileSize = 5 * 1024 * 1024; // 5MB
    private static $uploadBasePath = '/home/roman/projects/conference202X/public/uploads/';
    
    public static function uploadImage($file, $subfolder = '', $oldFileName = null) {
        // Validate file
        $validation = self::validateImage($file);
        if (!$validation['success']) {
            return $validation;
        }
        
        // Create upload directory if it doesn't exist
        $uploadDir = self::$uploadBasePath . $subfolder;
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                return ['success' => false, 'message' => 'Неможливо створити директорію для завантаження'];
            }
        }
        
        // Generate unique filename
        $fileExtension = self::getImageExtension($file['type']);
        $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $filePath = $uploadDir . $fileName;
        
        // Upload file
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            // Delete old file if exists
            if ($oldFileName && file_exists($uploadDir . $oldFileName)) {
                unlink($uploadDir . $oldFileName);
            }
            
            // Return relative path for database storage
            return [
                'success' => true,
                'filename' => $fileName,
                'path' => 'uploads/' . $subfolder . $fileName
            ];
        } else {
            return ['success' => false, 'message' => 'Помилка при завантаженні файлу'];
        }
    }
    
    public static function validateImage($file) {
        // Check if file was uploaded
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            switch ($file['error']) {
                case UPLOAD_ERR_NO_FILE:
                    return ['success' => false, 'message' => 'Файл не було вибрано'];
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    return ['success' => false, 'message' => 'Файл занадто великий'];
                default:
                    return ['success' => false, 'message' => 'Помилка завантаження файлу'];
            }
        }
        
        // Check file size
        if ($file['size'] > self::$maxFileSize) {
            return ['success' => false, 'message' => 'Розмір файлу не повинен перевищувати 5MB'];
        }
        
        // Check file type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        
        if (!in_array($mimeType, self::$allowedImageTypes)) {
            return ['success' => false, 'message' => 'Дозволені тільки файли зображень (JPG, PNG, GIF, WebP)'];
        }
        
        // Check image dimensions (optional)
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            return ['success' => false, 'message' => 'Файл не є дійсним зображенням'];
        }
        
        // Check maximum dimensions
        $maxWidth = 2000;
        $maxHeight = 2000;
        
        if ($imageInfo[0] > $maxWidth || $imageInfo[1] > $maxHeight) {
            return ['success' => false, 'message' => "Розміри зображення не повинні перевищувати {$maxWidth}x{$maxHeight} пікселів"];
        }
        
        return ['success' => true];
    }
    
    public static function deleteImage($filePath) {
        $fullPath = self::$uploadBasePath . ltrim($filePath, '/');
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return true; // File doesn't exist, consider it deleted
    }
    
    public static function resizeImage($sourcePath, $targetPath, $maxWidth = 300, $maxHeight = 300) {
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return false;
        }
        
        $sourceWidth = $imageInfo[0];
        $sourceHeight = $imageInfo[1];
        $mimeType = $imageInfo['mime'];
        
        // Calculate new dimensions
        $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
        $newWidth = (int)($sourceWidth * $ratio);
        $newHeight = (int)($sourceHeight * $ratio);
        
        // Create source image
        switch ($mimeType) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($sourcePath);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($sourcePath);
                break;
            case 'image/webp':
                $sourceImage = imagecreatefromwebp($sourcePath);
                break;
            default:
                return false;
        }
        
        // Create target image
        $targetImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagecolortransparent($targetImage, imagecolorallocate($targetImage, 0, 0, 0));
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
        }
        
        // Resize image
        imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);
        
        // Save image
        switch ($mimeType) {
            case 'image/jpeg':
                $result = imagejpeg($targetImage, $targetPath, 85);
                break;
            case 'image/png':
                $result = imagepng($targetImage, $targetPath, 8);
                break;
            case 'image/gif':
                $result = imagegif($targetImage, $targetPath);
                break;
            case 'image/webp':
                $result = imagewebp($targetImage, $targetPath, 85);
                break;
            default:
                $result = false;
        }
        
        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($targetImage);
        
        return $result;
    }
    
    private static function getImageExtension($mimeType) {
        switch ($mimeType) {
            case 'image/jpeg':
                return 'jpg';
            case 'image/png':
                return 'png';
            case 'image/gif':
                return 'gif';
            case 'image/webp':
                return 'webp';
            default:
                return 'jpg';
        }
    }
    
    public static function getImageUrl($filename, $subfolder = '') {
        if (empty($filename)) {
            return null;
        }
        return BASE_URL . 'uploads/' . $subfolder . $filename;
    }
}
?>