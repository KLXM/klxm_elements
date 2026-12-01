<?php

declare(strict_types=1);

namespace KLXM\Elements;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/** Programm/Ablauf: Einträge aus dem Repeater oder aus einer eingefügten Tabelle (z. B. aus Word). */
final class Program
{
    public const STYLES = ['program', 'program_line', 'program_cards', 'program_table'];

    /**
     * Einträge vereinheitlichen.
     *
     * @param array<mixed> $items Repeater der Timeline
     * @return list<array{kind: string, time: string, end: string, title: string, speaker: string, place: string, html: string, badge: string, highlight: bool}>
     */
    public static function items(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            if (!is_array($item) || '' === trim((string) ($item['title'] ?? '') . ($item['date'] ?? '') . strip_tags((string) ($item['content'] ?? ''), '<img>'))) {
                continue;
            }
            $text = trim((string) ($item['text'] ?? ''));
            $out[] = [
                'kind' => in_array($item['kind'] ?? '', ['break', 'group'], true) ? $item['kind'] : 'item',
                'time' => trim((string) ($item['date'] ?? '')),
                'end' => trim((string) ($item['end'] ?? '')),
                'title' => trim((string) ($item['title'] ?? '')),
                'speaker' => trim((string) ($item['speaker'] ?? '')),
                'place' => trim((string) ($item['place'] ?? '')),
                'html' => ('' !== $text ? '<p>' . nl2br(rex_escape($text)) . '</p>' : '') . trim((string) ($item['content'] ?? '')),
                'badge' => trim((string) ($item['badge'] ?? '')),
                'highlight' => !empty($item['highlight']),
            ];
        }

        return $out;
    }

    /**
     * Tabelle lesen: erste Spalte Zeit, zweite Inhalt (erste Zeile = Titel), weitere Spalten werden angehängt.
     * Zeilen ohne Zeit gehören zum Eintrag davor, Zeilen über die ganze Breite sind Zwischenüberschriften.
     * Der Text bleibt vollständig erhalten.
     *
     * @return list<array{kind: string, time: string, end: string, title: string, speaker: string, place: string, html: string, badge: string, highlight: bool}>
     */
    public static function fromTable(string $html): array
    {
        if (!str_contains($html, '<tr')) {
            return [];
        }
        $dom = new DOMDocument();
        $state = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>', LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($state);
        $out = [];
        $rows = (new DOMXPath($dom))->query('//tr[not(ancestor::td)]');
        $first = true;
        foreach ($rows ?: [] as $row) {
            $cells = [];
            foreach ($row->childNodes as $cell) {
                if ($cell instanceof DOMElement && in_array($cell->tagName, ['td', 'th'], true)) {
                    $cells[] = $cell;
                }
            }
            $texts = array_map(static fn (DOMElement $c): string => self::text($c), $cells);
            if ('' === implode('', $texts) && !str_contains(implode('', array_map(static fn (DOMElement $c): string => self::inner($c), $cells)), '<img')) {
                continue;
            }
            $isHead = $first && preg_match('/^(uhr)?zeit\b|^start$|^beginn$/iu', $texts[0] ?? '');
            $first = false;
            if ($isHead && !preg_match('/\d/', $texts[0])) {
                continue;
            }
            if (1 === count($cells)) {
                $out[] = self::entry('group', '', $texts[0], '');
                continue;
            }
            $time = $texts[0];
            $content = self::clean(self::inner($cells[1]));
            foreach (array_slice($cells, 2) as $n => $more) {
                if ('' !== $texts[$n + 2]) {
                    $content .= '<p>' . self::clean(self::inner($more)) . '</p>';
                }
            }
            if ('' === $time && $out && 'group' !== $out[array_key_last($out)]['kind']) {
                $last = array_key_last($out);
                $out[$last]['html'] .= self::block($content);
                continue;
            }
            [$title, $rest] = self::split($content);
            $end = '';
            $plainTime = (string) preg_replace('/\s*uhr\b\.?/iu', '', $time);
            if (preg_match('/^(\d{1,2}[:.]\d{2})\s*(?:-|–|—|bis)\s*(\d{1,2}[:.]\d{2})$/u', trim($plainTime), $m)) {
                [$time, $end] = [$m[1], $m[2]];
            }
            // Text mit Formatierung oder Links im Titel bleibt als Inhalt erhalten
            $kind = preg_match('/^(kaffee|mittags?|vormittags|nachmittags|bewegungs|bewegte|kurze)?[\s-]*(pause|imbiss|mittagessen|mittag)\b/iu', $title) ? 'break' : 'item';
            $out[] = self::entry($kind, $time, $title, $rest, $end);
        }

        return $out;
    }

    /** Zeit lesbar: „09.15Uhr“ → „09:15 Uhr“, ohne Uhrzeit unverändert */
    public static function time(string $time, string $end = ''): string
    {
        $norm = static fn (string $t): string => (string) preg_replace('/(\d{1,2})[.:](\d{2})/', '$1:$2', trim((string) preg_replace('/\s*uhr\b\.?/iu', '', $t)));
        $hasClock = (bool) preg_match('/\d{1,2}[.:]\d{2}|\d\s*uhr/iu', $time);
        $out = $hasClock ? $norm($time) : $time;
        if ('' !== $end) {
            $out .= '–' . $norm($end);
        }

        return $hasClock && preg_match('/^(ab\s+|ca\.?\s+|gegen\s+)?[\d:.\s–-]+$/u', $out) ? $out . ' Uhr' : $out;
    }

    /** Wert für <time datetime>, '' wenn keine Uhrzeit */
    public static function datetime(string $time): string
    {
        return preg_match('/(\d{1,2})[.:](\d{2})/', $time, $m) && (int) $m[1] < 25 && (int) $m[2] < 60 ? sprintf('%02d:%02d', $m[1], $m[2]) : '';
    }

    /** @return array{kind: string, time: string, end: string, title: string, speaker: string, place: string, html: string, badge: string, highlight: bool} */
    private static function entry(string $kind, string $time, string $title, string $html, string $end = ''): array
    {
        return ['kind' => $kind, 'time' => $time, 'end' => $end, 'title' => $title, 'speaker' => '', 'place' => '', 'html' => $html, 'badge' => '', 'highlight' => false];
    }

    /**
     * Erste Zeile als Titel, Rest als Inhalt. Steckt in der ersten Zeile mehr als einfache Formatierung (Link, Liste, Bild), gibt es keinen Titel.
     *
     * @return array{string, string}
     */
    private static function split(string $html): array
    {
        $html = trim($html);
        $head = $html;
        $rest = '';
        if (preg_match('#^((?:<(?:p|div|strong|b|em|i|u|span)\b[^>]*>\s*)*)(.*?)(<br\s*/?>|</p>|</div>|<(?:p|ul|ol|div|figure|table|h[1-6])\b)(.*)$#is', $html, $m)) {
            $head = $m[2];
            $isOpen = 0 === stripos($m[3], '<') && !preg_match('#^(<br|</)#i', $m[3]);
            $rest = ($isOpen ? $m[3] : '') . $m[4];
            // offene Absätze/Auszeichnungen der ersten Zeile für den Rest wiederherstellen
            if (preg_match('#^<br#i', $m[3])) {
                $open = [];
                preg_match_all('#<(/?)(p|div|strong|b|em|i|u|span)\b[^>]*>#i', $m[1] . $m[2], $tags, PREG_SET_ORDER);
                foreach ($tags as $t) {
                    if ('' === $t[1]) {
                        $open[] = $t[0];
                    } else {
                        array_pop($open);
                    }
                }
                $rest = implode('', $open) . $rest;
            } else {
                $rest = preg_replace('#^\s*(</(?:strong|b|em|i|u|span|div|p)>\s*)+#i', '', $rest);
            }
        }
        $title = trim(html_entity_decode(strip_tags($head), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\u{00A0}");
        if ('' === $title || preg_match('#<(a|img|ul|ol|iframe|oembed|table)\b#i', $head) || mb_strlen($title) > 220) {
            return ['', self::block($html)];
        }

        return [self::text1($title), self::block((string) $rest)];
    }

    /** HTML vervollständigen, leere Absätze weg, lose Zeilen in einen Absatz */
    private static function block(string $html): string
    {
        if ('' === trim(html_entity_decode(strip_tags($html, '<img><iframe><oembed>'), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\u{00A0}")) {
            return '';
        }
        $dom = new DOMDocument();
        $state = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>', LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($state);
        $body = $dom->getElementsByTagName('body')->item(0);
        if (!$body) {
            return $html;
        }
        foreach (iterator_to_array((new DOMXPath($dom))->query('//p[not(.//img) and not(.//iframe) and not(.//oembed)]') ?: []) as $p) {
            if ('' === self::text($p)) {
                $p->parentNode?->removeChild($p);
            }
        }
        $out = trim(self::inner($body));

        return preg_match('#^<(p|ul|ol|div|figure|h[1-6]|table)\b#i', $out) ? $out : '<p>' . $out . '</p>';
    }

    /** Ausrichtung, Einzüge und leere Auszeichnungen aus Word-Tabellen entfernen */
    private static function clean(string $html): string
    {
        $html = (string) preg_replace('#\s(style|align|valign|width|height)="[^"]*"#i', '', $html);

        return (string) preg_replace('#<(strong|b|em|i|u|span)>(\s|&nbsp;|\x{00A0})*</\1>#iu', '$2', $html);
    }

    private static function inner(DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $child) {
            $out .= $node->ownerDocument?->saveHTML($child) ?? '';
        }

        return $out;
    }

    private static function text(DOMNode $node): string
    {
        return self::text1($node->textContent);
    }

    private static function text1(string $text): string
    {
        return trim((string) preg_replace('/[\s\x{00A0}\x{200B}]+/u', ' ', $text));
    }
}
