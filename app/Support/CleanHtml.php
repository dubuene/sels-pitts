<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Reduces editor HTML to a small allow-list so article bodies are safe to print unescaped.
 */
class CleanHtml
{
    private const ALLOWED = '<p><h2><h3><ul><ol><li><strong><b><em><i><a><blockquote><br>';

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        $html = preg_replace('#<(script|style)\b.*?</\1>#is', '', $html) ?? '';
        $html = strip_tags($html, self::ALLOWED);

        if (trim(strip_tags($html)) === '') {
            return '';
        }

        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $dom->getElementById('root');
        if (! $root) {
            return '';
        }

        self::scrub($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function scrub(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $href = $child->tagName === 'a' ? trim($child->getAttribute('href')) : null;

            foreach (iterator_to_array($child->attributes) as $attr) {
                $child->removeAttribute($attr->name);
            }

            if ($child->tagName === 'a') {
                if ($href !== null && preg_match('#^(https?://|mailto:)#i', $href)) {
                    $child->setAttribute('href', $href);
                    $child->setAttribute('target', '_blank');
                    $child->setAttribute('rel', 'noopener noreferrer');
                } else {
                    // Unsafe or missing link: keep the text, drop the anchor.
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);

                    continue;
                }
            }

            self::scrub($child);
        }
    }
}
