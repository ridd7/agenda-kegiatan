<?php
namespace app\components;

use Yii;
use yii\base\Component;
use yii\helpers\FileHelper;
use yii\helpers\Url;

class LocalStorage extends Component
{
    public $basePath;  // ex: '@app/web/uploads/agenda'  (boleh berakhiran / atau tidak)
    public $baseUrl;   // ex: '/uploads/agenda' (untuk getPresignedUrl)

    public function init()
    {
        parent::init();
        // normalisasi alias dan hilangkan trailing slash (konsisten)
        $this->basePath = rtrim(Yii::getAlias($this->basePath), "/\\");
        $this->baseUrl  = rtrim($this->baseUrl, "/");

        if (!is_dir($this->basePath)) {
            FileHelper::createDirectory($this->basePath, 0775, true);
        }
    }

    /**
     * Write stream to file (compatible dengan MinIO writeStream)
     * $path => relatif terhadap basePath, contoh: "Badan Perencanaan/.../dokumentasi/absensi/file.pdf"
     */
    public function writeStream($path, $stream, $options = [])
    {
        $clean = ltrim($path, '/\\');
        $fullPath = $this->basePath . DIRECTORY_SEPARATOR . $clean;

        // Create directory if not exists
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            FileHelper::createDirectory($dir, 0775, true);
        }

        // Write stream to file
        $output = @fopen($fullPath, 'w');
        if (!$output) {
            return false;
        }

        stream_copy_to_stream($stream, $output);
        fclose($output);

        return true;
    }

    /**
     * Convenience: save file from temp path (used oleh controllers)
     * $tempPath = UploadedFile->tempName
     * $path = relative path seperti "Badan Perencanaan/.../dokumentasi/absensi/file.pdf"
     */
    public function save($path, $tempPath)
    {
        $stream = @fopen($tempPath, 'r');
        if (!$stream) return false;
        $ok = $this->writeStream($path, $stream);
        fclose($stream);
        return $ok;
    }

    /**
     * Check if file exists
     */
    public function has($path)
    {
        $fullPath = $this->basePath . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
        return file_exists($fullPath);
    }

    /**
     * Get presigned URL (untuk local, return URL langsung)
     * Return absolute URL
     */
    public function getPresignedUrl($path, $duration = 0)
    {
        $cleanPath = ltrim($path, '/\\');
        // gunakan baseUrl dan pastikan ada slash di antara baseUrl dan path
        return Url::to($this->baseUrl . '/' . str_replace('\\', '/', $cleanPath), true);
    }

    /**
     * Backwards-compatible alias yang beberapa kode panggil
     */
    public function getFileUrl($path, $duration = 0)
    {
        return $this->getPresignedUrl($path, $duration);
    }

    /**
     * Delete file
     */
    public function delete($path)
    {
        $fullPath = $this->basePath . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
        if (file_exists($fullPath)) {
            return @unlink($fullPath);
        }
        return true;
    }

    /**
     * Read file content (optional)
     */
    public function read($path)
    {
        $fullPath = $this->basePath . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
        if (!file_exists($fullPath)) {
            return false;
        }
        return file_get_contents($fullPath);
    }

    /**
     * Fix saveFileLocal: gunakan DIRECTORY_SEPARATOR dan ltrim
     * $destinationPath harus RELATIVE, mis: "/Badan .../dokumentasi/absensi/file.pdf" atau "Badan .../..."
     */
    public function saveFileLocal($fileTempPath, $destinationPath)
    {
        $clean = ltrim($destinationPath, '/\\');
        $full = $this->basePath . DIRECTORY_SEPARATOR . $clean;

        $dir = dirname($full);
        if (!is_dir($dir)) {
            FileHelper::createDirectory($dir, 0775, true);
        }

        return copy($fileTempPath, $full);
    }
}
