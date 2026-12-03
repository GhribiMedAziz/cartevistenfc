<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageUploadService
{
    /**
     * Valide, redimensionne (via GD) et stocke une image de manière sécurisée avec un nom aléatoire.
     */
    public function upload(UploadedFile $file, string $directory, int $maxDimension = 600, ?string $oldPath = null): string
    {
        $mime = $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new RuntimeException('Format d\'image non supporté (JPEG, PNG ou WebP uniquement).');
        }

        $raw = file_get_contents($file->getRealPath());
        if ($raw === false) {
            throw new RuntimeException('Impossible de lire le fichier image.');
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            throw new RuntimeException('Fichier image invalide ou corrompu.');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        $scale = min(1.0, $maxDimension / max($origW, $origH, 1));
        $newW = max(1, (int) round($origW * $scale));
        $newH = max(1, (int) round($origH * $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        $isPng = $mime === 'image/png';

        if ($isPng) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefill($dst, 0, 0, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        ob_start();
        if ($isPng) {
            imagepng($dst, null, 8);
            $ext = 'png';
        } else {
            imagejpeg($dst, null, 88);
            $ext = 'jpg';
        }
        $encoded = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        if ($encoded === false) {
            throw new RuntimeException('Erreur lors du traitement de l\'image.');
        }

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.'.$ext;
        Storage::disk('public')->put($path, $encoded);

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }
}
