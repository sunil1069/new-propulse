<?php
namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Carbon\Carbon;

class ImageService
{
    protected $disk;

    public function __construct(string $disk = 'public') // 'public' or 's3'
    {
        $this->disk = $disk;
    }


    public function uploadImage(UploadedFile $file,$prefix)
    {
		$dateFolder = now()->format('m-Y');
        $folder = "$prefix/$dateFolder";
		$image = $file;
        $filename = time() . '_'.$image->getClientOriginalName();

        $path = $file->storeAs($folder, $filename, $this->disk);

        return $path; // e.g. customer/05-2025/abcxyz.png
    }

    public function deleteImage(string $path): bool
    {
        return Storage::disk($this->disk)->delete($path);
    }

    public function getImageUrl(string $path): string
    {
        return Storage::disk($this->disk)->url($path);
    }
}


