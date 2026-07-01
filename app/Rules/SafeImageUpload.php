<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * SafeImageUpload
 *
 * Validasi 'image' bawaan Laravel hanya mengecek MIME type yang dilaporkan
 * oleh browser/client, yang bisa dipalsukan. Rule ini memverifikasi konten
 * file benar-benar berupa gambar valid menggunakan getimagesize(), yang
 * membaca header binary file secara langsung — jauh lebih sulit dipalsukan.
 *
 * Ini mencegah upload file berbahaya (mis. PHP shell) yang disamarkan
 * dengan ekstensi .jpg/.png.
 */
class SafeImageUpload implements ValidationRule
{
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!$value instanceof UploadedFile) {
            $fail('File tidak valid.');
            return;
        }

        if (!$value->isValid()) {
            $fail('Upload file gagal atau rusak.');
            return;
        }

        $realPath = $value->getRealPath();

        if ($realPath === false || !file_exists($realPath)) {
            $fail('File tidak ditemukan setelah diunggah.');
            return;
        }

        $imageInfo = @getimagesize($realPath);

        if ($imageInfo === false) {
            $fail('File yang diunggah bukan gambar yang valid.');
            return;
        }

        if (!in_array($imageInfo['mime'], self::ALLOWED_MIME_TYPES, true)) {
            $fail('Format gambar harus JPEG, PNG, atau WebP.');
            return;
        }

        // Batasi dimensi maksimal untuk mencegah file gambar raksasa
        // yang valid secara format tapi bisa menghabiskan memori server saat diproses.
        [$width, $height] = $imageInfo;
        if ($width > 6000 || $height > 6000) {
            $fail('Dimensi gambar terlalu besar (maksimal 6000x6000 piksel).');
        }
    }
}
