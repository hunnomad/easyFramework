<?php
declare(strict_types=1);

namespace App\Utils;

final class Str
{
    public static function slug(string $s): string {
        $s = strtolower(trim($s));
        $s = preg_replace('/[^a-z0-9]+/i', '-', $s) ?? '';
        return trim($s, '-');
    }
}
