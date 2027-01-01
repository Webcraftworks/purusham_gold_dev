<?php

namespace App\Support;

/**
 * Turns the plain text typed in the admin description box into blocks that are
 * easy to read: paragraphs, headings, bullets and "Title: detail" points.
 */
class ProductDescription
{
    /** @return array<int, array{type: string, text?: string, items?: array}> */
    public static function blocks(?string $text): array
    {
        $blocks = [];
        $pendingTitle = null;

        foreach (self::lines($text) as $line) {
            $line = Translate::text($line);

            // Divider lines
            if (! preg_match('/[\p{L}\p{N}]/u', $line)) {
                continue;
            }

            if ($pendingTitle !== null) {
                self::addItem($blocks, 'points', ['title' => $pendingTitle, 'text' => $line]);
                $pendingTitle = null;
                continue;
            }

            if (preg_match('/^[*•●✓✔\-–]\s*(.+)$/u', $line, $match)) {
                self::addItem($blocks, 'bullets', $match[1]);
                continue;
            }

            if (preg_match('/^([^:.]{3,60}):\s+(.{12,})$/u', $line, $match)) {
                self::addItem($blocks, 'points', ['title' => $match[1], 'text' => $match[2]]);
                continue;
            }

            $isShort = mb_strlen($line) <= 60 && ! preg_match('/[.!,;।]$/u', $line);

            // An emoji title such as "⚡ Energy Support", explained on the next line
            if ($isShort && preg_match('/^[^\p{L}\p{N}"\'(]+(.+)$/u', $line, $match)) {
                $pendingTitle = trim($match[1]);
                continue;
            }

            if ($isShort) {
                // The page already shows the product name as its title
                if ($blocks !== [] || ! preg_match('/\p{Lu}/u', $line) || mb_strtoupper($line) !== $line) {
                    $blocks[] = ['type' => 'heading', 'text' => rtrim($line, ': ')];
                }
                continue;
            }

            $blocks[] = ['type' => 'paragraph', 'text' => $line];
        }

        if ($pendingTitle !== null) {
            self::addItem($blocks, 'bullets', $pendingTitle);
        }

        return $blocks;
    }

    /** @return array<int, string> Steps without their own numbering */
    public static function steps(?string $text): array
    {
        $steps = array_map(
            fn ($line) => trim(preg_replace('/^(step\s*\d+\s*[:.)\-]?|\d+[.)]|[*•\-])\s*/iu', '', $line)),
            self::lines($text)
        );

        return array_map(Translate::text(...), array_values(array_filter($steps)));
    }

    /** Plain, non-empty lines. The admin text may be plain or contain HTML. */
    private static function lines(?string $text): array
    {
        $text = preg_replace('/<br\s*\/?>|<\/(li|p|div|h[1-6])>/i', "\n", (string) $text);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $text))));
    }

    private static function addItem(array &$blocks, string $type, array|string $item): void
    {
        $last = array_key_last($blocks);

        if ($last !== null && $blocks[$last]['type'] === $type) {
            $blocks[$last]['items'][] = $item;
            return;
        }

        $blocks[] = ['type' => $type, 'items' => [$item]];
    }
}
