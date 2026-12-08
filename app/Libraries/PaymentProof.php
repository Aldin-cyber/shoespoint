<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class PaymentProof
{
    public const MAX_SIZE = 5 * 1024 * 1024;

    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/pdf' => 'pdf',
    ];

    public function validationError(?UploadedFile $file): ?string
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return 'Unggah bukti pembayaran terlebih dahulu.';
        }

        if (!$file->isValid()) {
            return 'Upload bukti pembayaran gagal. Silakan coba kembali.';
        }

        if ($file->getSize() > self::MAX_SIZE) {
            return 'Ukuran bukti pembayaran maksimal 5 MB.';
        }

        if (!array_key_exists($file->getMimeType(), self::MIME_EXTENSIONS)) {
            return 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.';
        }

        return null;
    }

    public function store(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType();
        if (!array_key_exists($mimeType, self::MIME_EXTENSIONS)) {
            throw new RuntimeException('Tipe file bukti pembayaran tidak didukung.');
        }

        $directory = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'payment_proofs';
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder bukti pembayaran tidak dapat dibuat.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::MIME_EXTENSIONS[$mimeType];
        $file->move($directory, $filename);

        return $filename;
    }

    public function resolve(string $filename): ?string
    {
        if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|pdf)\z/', $filename) !== 1) {
            return null;
        }

        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'payment_proofs' . DIRECTORY_SEPARATOR . $filename;

        return is_file($path) ? $path : null;
    }

    public function mimeType(string $filename): string
    {
        return match (pathinfo($filename, PATHINFO_EXTENSION)) {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'pdf' => 'application/pdf',
            default => throw new RuntimeException('Tipe file bukti pembayaran tidak didukung.'),
        };
    }

    public function delete(string $filename): void
    {
        $path = $this->resolve($filename);
        if ($path !== null && !unlink($path)) {
            throw new RuntimeException('File bukti pembayaran tidak dapat dihapus.');
        }
    }
}
