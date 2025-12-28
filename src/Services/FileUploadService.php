<?php
declare(strict_types=1);

namespace App\Services;

final class FileUploadService
{
    /**
     * Pujar avatar de forma segura:
     * - valida errors upload
     * - limita mida
     * - valida MIME real amb finfo (no només extensió)
     * - genera nom únic
     */
    public static function uploadAvatar(array $file, string $targetDirAbs): string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('Fitxer invàlid.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Error pujant fitxer (codi ' . $file['error'] . ').');
        }

        // Lògica “complexa”: límit mida per seguretat
        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            throw new \RuntimeException('L’avatar no pot superar 2MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Format d’imatge no permès. Usa JPG/PNG/WEBP.');
        }

        if (!is_dir($targetDirAbs)) {
            mkdir($targetDirAbs, 0775, true);
        }

        $filename = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $dest = rtrim($targetDirAbs, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('No s’ha pogut guardar el fitxer.');
        }

        // Retornem només el nom (per construir ruta relativa després)
        return $filename;
    }
}
