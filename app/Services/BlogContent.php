<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class BlogContent
{
    private const TAGS = ['p', 'br', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'blockquote', 'pre', 'code', 'a', 'img', 'figure', 'figcaption', 'hr', 'iframe'];

    public function safeUrl(?string $url): bool
    {
        return is_string($url) && ! preg_match('/[\x00-\x20\\\\]/', $url)
            && (preg_match('~^https?://~i', $url) || preg_match('~^/(?!/)~', $url) || preg_match('/^#[a-zA-Z0-9_-]+$/', $url));
    }

    public function prepare(string $html): array
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $output = new DOMDocument('1.0', 'UTF-8');
        $root = $output->appendChild($output->createElement('div'));
        $toc = [];
        $ids = [];
        foreach ($doc->getElementsByTagName('body')->item(0)->childNodes as $child) {
            $this->copy($child, $root, $output, $toc, $ids);
        }
        $clean = '';
        foreach ($root->childNodes as $child) {
            $clean .= $output->saveHTML($child);
        }

        return ['html' => $clean, 'toc' => $toc];
    }

    private function copy(DOMNode $node, DOMNode $parent, DOMDocument $doc, array &$toc, array &$ids): void
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            $parent->appendChild($doc->createTextNode($node->textContent));

            return;
        }
        if (! $node instanceof DOMElement) {
            return;
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script', 'style', 'svg', 'math', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'template'], true)) {
            return;
        }
        if (! in_array($tag, self::TAGS, true)) {
            foreach ($node->childNodes as $child) {
                $this->copy($child, $parent, $doc, $toc, $ids);
            }

            return;
        }
        if ($tag === 'iframe' && ! preg_match('~^https://www\.youtube-nocookie\.com/embed/[a-zA-Z0-9_-]{11}$~D', $node->getAttribute('src'))) {
            return;
        }
        if ($tag === 'img' && ! $this->safeUrl($node->getAttribute('src'))) {
            return;
        }
        $el = $doc->createElement($tag);
        $parent->appendChild($el);
        if ($tag === 'a' && $this->safeUrl($node->getAttribute('href'))) {
            $el->setAttribute('href', $node->getAttribute('href'));
            $el->setAttribute('rel', 'noopener noreferrer');
        }
        if ($tag === 'img') {
            $el->setAttribute('src', $node->getAttribute('src'));
            $el->setAttribute('alt', $node->getAttribute('alt'));
            $el->setAttribute('loading', 'lazy');
            $el->setAttribute('decoding', 'async');
            foreach (['width', 'height'] as $attr) {
                if (ctype_digit($node->getAttribute($attr))) {
                    $el->setAttribute($attr, $node->getAttribute($attr));
                }
            }
        }
        if ($tag === 'iframe') {
            $el->setAttribute('src', $node->getAttribute('src'));
            $el->setAttribute('title', 'YouTube video');
            $el->setAttribute('loading', 'lazy');
            $el->setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation');
            $el->setAttribute('allowfullscreen', '');
            $el->setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        }
        if (in_array($tag, ['h2', 'h3'], true)) {
            $base = Str::slug($node->textContent) ?: 'section';
            $id = $base;
            $n = 2;
            while (isset($ids[$id])) {
                $id = $base.'-'.$n++;
            }
            $ids[$id] = true;
            $el->setAttribute('id', $id);
            $toc[] = ['id' => $id, 'title' => $node->textContent, 'level' => $tag];
        }
        foreach ($node->childNodes as $child) {
            $this->copy($child, $el, $doc, $toc, $ids);
        }
    }
}
