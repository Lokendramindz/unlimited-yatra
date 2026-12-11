<?php

namespace App\Support;

class RichText
{
    private const ALLOWED_TAGS = '<p><div><br><strong><b><em><i><ul><ol><li>';

    public static function sanitize(?string $html): string
    {
        $html = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1\s*>/is', '', (string) $html) ?? (string) $html;
        $clean = strip_tags($html, self::ALLOWED_TAGS);
        $clean = preg_replace_callback(
            '/<(\/?)(p|div|br|strong|b|em|i|ul|ol|li)\b[^>]*>/i',
            fn ($match) => '<'.$match[1].strtolower($match[2]).'>',
            $clean
        );

        return $clean ?? '';
    }
}
