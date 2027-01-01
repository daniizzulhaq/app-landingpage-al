<?php

namespace App\Support;

final class UploadLimits
{
    public static function current(): array
    {
        return [
            'postBytes' => max(0, ini_parse_quantity((string) ini_get('post_max_size'))),
            'fileBytes' => max(0, ini_parse_quantity((string) ini_get('upload_max_filesize'))),
            'maxFiles' => max(0, (int) ini_get('max_file_uploads')),
        ];
    }
}
