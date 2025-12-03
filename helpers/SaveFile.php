<?php

namespace app\helpers;

use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Throwable;

class SaveFile
{
    /**
     * Save single file - return TRUE/FALSE (untuk file lampiran lama)
     * ORIGINAL VERSION - tetap dijaga untuk backward compatibility
     */
    public function saveFiles($file_temp, array $file_mime_type, array $file_extension, array $field, $keterangan, $model, $storage, $path = NULL)
    {
        if ($this->getMimeType($file_temp->tempName, $file_mime_type) && $this->getExtension($file_temp->tempName, $file_temp->name, $file_extension)) {
            $nama_file = hash('sha256', bin2hex(random_bytes(max(8, strlen(preg_replace('/[^A-Za-z0-9.-]/', '_',$file_temp->baseName))))));
            $file = $nama_file . $this->getExtension($file_temp->tempName, $file_temp->name, $file_extension);

            $model = "\\app\\models\\{$model}";
            $modelFile = new $model;
            $modelFile->nama_file_asli = $file_temp->baseName . '.' . $file_temp->extension;
            $modelFile->mime_type = FileHelper::getMimeType($file_temp->tempName, null, true);
            $modelFile->nama_file = $file;

            foreach ($field as $key => $field) {
                $modelFile->$key = $field;
            }

            if ($modelFile->save()) {
                try {
                    $stream = fopen($file_temp->tempName, 'r+');
                    Yii::$app->$storage->writeStream($path . $file, $stream, ['ContentType' => $modelFile->mime_type]);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }

                    if (Yii::$app->$storage->has($path . $file)) {
                        return true;
                    }

                    // Rollback if file not in storage
                    $modelFile->delete();
                    return false;
                    
                } catch (Throwable $e) {
                    Yii::error("SaveFiles upload error: " . $e->getMessage(), __METHOD__);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                    $modelFile->delete();
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    /**
     * Save single file - return MODEL OBJECT (untuk bahan & dokumentasi baru)
     * NEW VERSION - return model instance untuk akses keterangan
     */
    public function saveFile($file_temp, array $file_mime_type, array $file_extension, array $field, $keterangan, $model, $storage, $path = NULL)
    {
        try {
            if (!($file_temp instanceof UploadedFile)) {
                return false;
            }

            if (!$this->getMimeType($file_temp->tempName, $file_mime_type) || !$this->getExtension($file_temp->tempName, $file_temp->name, $file_extension)) {
                return false;
            }

            // Generate filename
            $nama_file = hash('sha256', bin2hex(random_bytes(max(8, strlen(preg_replace('/[^A-Za-z0-9.-]/', '_', $file_temp->baseName))))));
            $file = $nama_file . $this->getExtension($file_temp->tempName, $file_temp->name, $file_extension);

            $modelClass = "\\app\\models\\{$model}";
            if (!class_exists($modelClass)) {
                return false;
            }

            $modelFile = new $modelClass;
            $modelFile->nama_file_asli = $file_temp->baseName . '.' . $file_temp->extension;
            $modelFile->mime_type = FileHelper::getMimeType($file_temp->tempName, null, true);
            $modelFile->keterangan = is_string($keterangan) ? $keterangan : null;
            $modelFile->nama_file = $file;

            // Set fields
            foreach ($field as $key => $value) {
                $modelFile->$key = $value;
            }

            // Set timestamps
            if ($modelFile->hasProperty('created_by')) {
                $modelFile->created_by = Yii::$app->user->id ?? null;
            }
            $now = time();
            if ($modelFile->hasProperty('created_at') && empty($modelFile->created_at)) {
                $modelFile->created_at = $now;
            }
            if ($modelFile->hasProperty('updated_at')) {
                $modelFile->updated_at = $now;
            }

            if (!$modelFile->save(false)) {
                Yii::error(['SaveFile: model save failed', 'errors' => $modelFile->errors], __METHOD__);
                return false;
            }

            // Upload to storage using writeStream
            try {
                $stream = fopen($file_temp->tempName, 'r+');
                if (!$stream) {
                    $modelFile->delete();
                    return false;
                }

                Yii::$app->$storage->writeStream($path . $file, $stream, ['ContentType' => $modelFile->mime_type]);
                
                if (is_resource($stream)) {
                    fclose($stream);
                }

                if (Yii::$app->$storage->has($path . $file)) {
                    return $modelFile; // Return model instance
                } else {
                    $modelFile->delete();
                    return false;
                }
                
            } catch (Throwable $e) {
                Yii::error("SaveFile upload error: " . $e->getMessage(), __METHOD__);
                if (isset($stream) && is_resource($stream)) {
                    fclose($stream);
                }
                $modelFile->delete();
                return false;
            }
            
        } catch (Throwable $e) {
            Yii::error("SaveFile::saveFile exception: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

    public function getMimeType($file, array $file_mime_type)
    {
        $mimeType = FileHelper::getMimeType($file, null, true);
        return in_array($mimeType, $file_mime_type);
    }

    public function getExtension($file, $nama_file, array $file_extension)
    {
        $mimeType = FileHelper::getMimeType($file, null, true);
        $extensions = FileHelper::getExtensionsByMimeType($mimeType);
        $extension_ = strrchr($nama_file, ".");
        
        // Handle if extensions is array or string
        if (is_array($extensions)) {
            foreach ($extensions as $ext) {
                $ext = '.' . ltrim($ext, '.');
                if (in_array($ext, $file_extension)) {
                    return $ext;
                }
            }
        } else {
            $ext = '.' . ltrim($extensions, '.');
            if (in_array($ext, $file_extension)) {
                return $ext;
            }
        }

        if (in_array($extension_, $file_extension)) {
            return $extension_;
        }
        
        return false;
    }

    public function getExtensionByName($file, $nama_file, array $file_extension)
    {
        $extension_ = strrchr($nama_file, ".");

        if (in_array($extension_, $file_extension)) {
            return $extension_;
        }
        
        return false;
    }
}