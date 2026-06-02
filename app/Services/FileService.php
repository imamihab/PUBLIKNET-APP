<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class FileService
{
    public static function upload(
        $file,
        $directory = 'temporary'
    ) {

        return $file->store(
            $directory,
            'public'
        );
    }

    public static function delete($path)
    {
        return Storage::disk('public')->delete($path);
    }

    public static function url($path)
    {
        return Storage::disk('public')->url($path);
    }
}