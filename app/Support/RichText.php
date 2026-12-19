<?php

namespace App\Support;

class RichText
{
    private const ALLOWED_TAGS = '<p><div><br><strong><b><em><i><u><s><strike><ul><ol><li><h2><h3><h4><blockquote><a><img><hr>';

    public static function sanitize(?string $html): string
    {
        $html = html_entity_decode((string) $html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1\s*>/is', '', $html) ?? $html;
        $clean = strip_tags($html, self::ALLOWED_TAGS);

        return preg_replace_callback(
            '/<(\/?)([a-z0-9]+)\b([^>]*)>/i',
            function (array $match): string {
                $closing = $match[1] === '/';
                $tag = strtolower($match[2]);

                if (! in_array($tag, ['p', 'div', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote', 'a', 'img', 'hr'], true)) {
                    return '';
                }

                if ($closing) {
                    if (in_array($tag, ['br', 'img', 'hr'], true)) {
                        return '<'.$tag.'>';
                    }
                    return '</'.$tag.'>';
                }

                $attributes = '';
                if (in_array($tag, ['p', 'div', 'li', 'h2', 'h3', 'h4', 'blockquote'], true)
                    && preg_match('/text-align\s*:\s*(left|right|center|justify)\s*(?:;|"|$)/i', $match[3], $alignment)) {
                    $attributes = ' style="text-align: '.strtolower($alignment[1]).';"';
                }

                if ($tag === 'a' && preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/i', $match[3], $href)
                    && preg_match('~^(https?://|mailto:|tel:|/|\#)~i', $href[2])) {
                    $attributes = ' href="'.htmlspecialchars($href[2], ENT_QUOTES, 'UTF-8').'"';
                }

                if ($tag === 'img' && preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $match[3], $src)
                    && preg_match('~^(https?://|/|data:image/(?:png|jpeg|gif|webp);base64,)~i', $src[2])) {
                    $alt = '';
                    if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/i', $match[3], $altMatch)) {
                        $alt = ' alt="'.htmlspecialchars($altMatch[2], ENT_QUOTES, 'UTF-8').'"';
                    }
                    $attributes = ' src="'.htmlspecialchars($src[2], ENT_QUOTES, 'UTF-8').'"'.$alt.' style="max-width:100%; height:auto;"';
                }

                return '<'.$tag.$attributes.'>';
            },
            $clean
        ) ?? '';
    }
}
