<?php

namespace App\Support;

class RichText
{
    private const ALLOWED_TAGS = '<p><div><br><strong><b><em><i><u><s><strike><ul><ol><li><h2><h3><h4><blockquote><a><img><hr>';

    public static function sanitize(?string $html): string
    {
        $html = (string) $html;
        for ($i = 0; $i < 2; $i++) {
            $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $html) {
                break;
            }
            $html = $decoded;
        }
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

    public static function plainText(?string $html): string
    {
        return trim(html_entity_decode(strip_tags(self::sanitize($html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public static function listItems(?string $html): array
    {
        $html = self::sanitize($html);
        if (preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $html, $matches)) {
            return array_values(array_filter(array_map(
                fn ($item) => self::plainText($item),
                $matches[1]
            ), fn ($item) => $item !== ''));
        }

        if (! preg_match('/<(?:p|div|br|ul|ol)\b/i', $html) && preg_match('/\R/u', $html)) {
            return array_values(array_filter(array_map(
                fn ($item) => self::plainText($item),
                preg_split('/\R/u', $html) ?: []
            ), fn ($item) => $item !== '' && preg_match('/[\p{L}\p{N}]/u', $item) === 1));
        }

        $paragraphs = preg_split('/<\s*\/\s*(?:p|div|br)\s*>|<\s*br\s*\/?\s*>/i', $html);
        $items = [];
        foreach ($paragraphs ?: [$html] as $item) {
            $text = self::plainText($item);
            if ($text !== '') {
                $items[] = $text;
            }
        }

        return $items;
    }

    public static function formattedListItems(?string $html): array
    {
        $html = self::sanitize($html);
        if (preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $html, $matches)) {
            return array_values(array_filter(array_map(
                fn ($item) => self::sanitize($item),
                $matches[1]
            ), fn ($item) => self::plainText($item) !== ''));
        }

        if (! preg_match('/<(?:p|div|br|ul|ol)\b/i', $html) && preg_match('/\R/u', $html)) {
            return array_values(array_filter(array_map(
                fn ($item) => self::sanitize($item),
                preg_split('/\R/u', $html) ?: []
            ), fn ($item) => self::plainText($item) !== '' && preg_match('/[\p{L}\p{N}]/u', self::plainText($item)) === 1));
        }

        $paragraphs = preg_split('/<\s*\/\s*(?:p|div)\s*>|<\s*br\s*\/?\s*>/i', $html);
        $items = [];
        foreach ($paragraphs ?: [$html] as $item) {
            $item = self::sanitize($item);
            if (self::plainText($item) !== '') {
                $items[] = $item;
            }
        }

        return $items;
    }
}
