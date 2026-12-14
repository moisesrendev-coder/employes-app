<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class CloudinaryStorageService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $url = config('services.cloudinary.url');

        if (empty($url)) {
            throw new RuntimeException('CLOUDINARY_URL no está configurada en el entorno.');
        }

        $this->cloudinary = new Cloudinary($url);
    }

    public function uploadImage(UploadedFile $file, string $folder = 'empleados'): string
    {
        $response = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
            'folder' => $folder,
            'resource_type' => 'image',
        ]);

        return $response['secure_url'];
    }

    public function deleteByUrl(string $secureUrl): void
    {
        if (preg_match('#/upload/(?:v\d+/)?(.+)\.[a-zA-Z0-9]+$#', $secureUrl, $matches)) {
            $this->cloudinary->uploadApi()->destroy($matches[1], [
                'resource_type' => 'image',
            ]);
        }
    }
}
