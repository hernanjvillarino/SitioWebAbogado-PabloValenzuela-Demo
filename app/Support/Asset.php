<?php

namespace App\Support;

class Asset
{
    /**
     * URL de un archivo de public/ con versión según la fecha de modificación,
     * para que el navegador descargue la versión nueva cuando se actualiza.
     */
    public static function url(string $path): string
    {
        $file = public_path($path);
        $version = is_file($file) ? filemtime($file) : null;

        return asset($path).($version ? '?v='.$version : '');
    }
}
