<?php

declare(strict_types=1);

namespace App\Core\Security;

class FileUploadSecurity
{
    /**
     * Map of allowed file extensions to their corresponding canonical MIME types.
     */
    public const ALLOWED_IMAGE_TYPES = [
        'jpg'  => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
        'gif'  => ['image/gif'],
    ];

    public const ALLOWED_DOCUMENT_TYPES = [
        'pdf' => ['application/pdf'],
    ];

    /**
     * Explicitly blocked executable or dangerous extensions.
     */
    private const FORBIDDEN_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
        'exe', 'sh', 'bash', 'bat', 'cmd', 'ps1', 'vbs',
        'cgi', 'pl', 'py', 'rb', 'jar',
        'asp', 'aspx', 'jsp', 'jspx', 'cfm',
        'html', 'htm', 'xhtml', 'shtml', 'svg', 'xml',
        'js', 'ts', 'css',
        'htaccess', 'htpasswd', 'ini', 'env', 'conf', 'config',
    ];

    /**
     * Securely validate and store an uploaded file.
     *
     * @param array $file Uploaded file array from $_FILES
     * @param string $destinationDirectory Destination directory on disk
     * @param string $urlPrefix URL prefix for public access (e.g. '/uploads/avatars')
     * @param array $allowedTypeMap Allowed extension-to-mimes map (defaults to ALLOWED_IMAGE_TYPES)
     * @param int $maxBytes Maximum file size in bytes (defaults to 10MB)
     * @param string $filePrefix Optional prefix for stored file (e.g. 'avatar', 'prod')
     * @return array ['filename' => string, 'filepath' => string, 'url' => string, 'size' => int, 'mime' => string]
     * @throws SecurityException
     */
    public static function processUpload(
        array $file,
        string $destinationDirectory,
        string $urlPrefix,
        array $allowedTypeMap = self::ALLOWED_IMAGE_TYPES,
        int $maxBytes = 10485760,
        string $filePrefix = 'file'
    ): array {
        // 1. Basic $_FILES structure validation
        if (!isset($file['tmp_name'], $file['name'], $file['size'], $file['error'])) {
            throw new SecurityException("Invalid file upload structure.", 400, 'file_upload');
        }

        // 2. Check upload error code
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errCode = (int) $file['error'];
            $msg = match ($errCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "File size exceeds server upload limit.",
                UPLOAD_ERR_PARTIAL => "File was only partially uploaded.",
                UPLOAD_ERR_NO_FILE => "No file was uploaded.",
                default => "File upload failed with error code [{$errCode}].",
            };
            throw new SecurityException($msg, 400, 'file_upload');
        }

        $tmpPath = (string) $file['tmp_name'];
        if (!is_uploaded_file($tmpPath) && !file_exists($tmpPath)) {
            throw new SecurityException("Uploaded temporary file not found.", 400, 'file_upload');
        }

        // 3. File size check
        $fileSize = (int) $file['size'];
        if ($fileSize <= 0 || $fileSize > $maxBytes) {
            $maxMb = round($maxBytes / 1048576, 1);
            throw new SecurityException("File size exceeds the permitted limit of {$maxMb}MB.", 422, 'file_upload');
        }

        // 4. File extension validation & normalization
        $origName = (string) $file['name'];
        $cleanName = PathTraversal::sanitizeFilename($origName);
        $ext = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));

        if ($ext === '' || in_array($ext, self::FORBIDDEN_EXTENSIONS, true)) {
            throw new SecurityException("File extension is prohibited for security reasons.", 403, 'file_upload');
        }

        if (!array_key_exists($ext, $allowedTypeMap)) {
            $allowedList = implode(', ', array_keys($allowedTypeMap));
            throw new SecurityException("File format not supported. Allowed formats: {$allowedList}.", 422, 'file_upload');
        }

        // 5. Real MIME type inspection via finfo (magic bytes)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo ? finfo_file($finfo, $tmpPath) : mime_content_type($tmpPath);
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$detectedMime) {
            throw new SecurityException("Could not detect MIME type for uploaded file.", 422, 'file_upload');
        }

        $validMimesForExt = $allowedTypeMap[$ext];
        if (!in_array($detectedMime, $validMimesForExt, true)) {
            throw new SecurityException("MIME type mismatch. Detected [{$detectedMime}] does not match extension [{$ext}].", 422, 'file_upload');
        }

        // 6. Deep image inspection for image uploads
        if (str_starts_with($detectedMime, 'image/')) {
            $imageInfo = @getimagesize($tmpPath);
            if ($imageInfo === false) {
                throw new SecurityException("Corrupted or invalid image file content.", 422, 'file_upload');
            }

            // Check dimensions to prevent decompression bombs (e.g. 10000x10000 pixel image)
            [$width, $height] = $imageInfo;
            if ($width > 10000 || $height > 10000) {
                throw new SecurityException("Image dimensions exceed the maximum allowed resolution (10000x10000).", 422, 'file_upload');
            }
        }

        // 7. Ensure upload directory exists and is path-traversal safe
        $baseUploadDir = ROOT_PATH . '/public/uploads';
        if (!is_dir($destinationDirectory)) {
            mkdir($destinationDirectory, 0755, true);
        }

        $safeDestDir = PathTraversal::assertWithin($destinationDirectory, $baseUploadDir);

        // 8. Generate cryptographically safe randomized filename
        $safePrefix = preg_replace('/[^a-z0-9_]/', '', strtolower($filePrefix));
        $randomHex = bin2hex(random_bytes(12));
        $finalFilename = sprintf('%s_%s_%d.%s', $safePrefix, $randomHex, time(), $ext);
        $finalPath = $safeDestDir . DIRECTORY_SEPARATOR . $finalFilename;

        // 9. Move uploaded file
        $moved = is_uploaded_file($tmpPath)
            ? @move_uploaded_file($tmpPath, $finalPath)
            : (@copy($tmpPath, $finalPath) || @rename($tmpPath, $finalPath));

        if (!$moved) {
            throw new SecurityException("Failed to persist uploaded file to storage.", 500, 'file_upload');
        }

        chmod($finalPath, 0644);

        $url = rtrim($urlPrefix, '/') . '/' . $finalFilename;

        return [
            'filename' => $finalFilename,
            'filepath' => $finalPath,
            'url' => $url,
            'size' => $fileSize,
            'mime' => $detectedMime,
        ];
    }
}
