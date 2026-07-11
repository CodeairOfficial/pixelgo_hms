<?php

namespace App\Helpers;

class MarkdownHelper
{
    /**
     * Parse raw Markdown text to clean HTML without external dependencies.
     */
    public static function parse(?string $markdown): string
    {
        if (empty($markdown)) {
            return '';
        }

        $text = $markdown;

        // 1. Extract and format fenced code blocks (` ```lang ... ``` `)
        $text = preg_replace_callback('/```([a-zA-Z0-9_-]*)\r?\n(.*?)\r?\n```/s', function ($matches) {
            $lang = !empty($matches[1]) ? ' class="language-' . htmlspecialchars(trim($matches[1])) . '"' : '';
            $code = htmlspecialchars($matches[2], ENT_NOQUOTES, 'UTF-8');
            return "\n\n<div class=\"blog-code-box\"><pre><code{$lang}>{$code}</code></pre></div>\n\n";
        }, $text);

        // 2. Headings (# H1, ## H2, ### H3, #### H4)
        $text = preg_replace('/^####\s+(.+)$/m', '<h4 class="blog-h4">$1</h4>', $text);
        $text = preg_replace('/^###\s+(.+)$/m', '<h3 class="blog-h3">$1</h3>', $text);
        $text = preg_replace('/^##\s+(.+)$/m', '<h2 class="blog-h2">$1</h2>', $text);
        $text = preg_replace('/^#\s+(.+)$/m', '<h1 class="blog-h1">$1</h1>', $text);

        // 3. Horizontal rules (--- or ***)
        $text = preg_replace('/^[-*_]{3,}\s*$/m', '<hr class="blog-divider">', $text);

        // 4. Blockquotes (> Quote text)
        $text = preg_replace_callback('/^(>|\&gt;)\s+(.+?)(?=\n\s*\n|\Z)/ms', function ($matches) {
            $lines = explode("\n", trim($matches[0]));
            $cleaned = [];
            foreach ($lines as $line) {
                $cleaned[] = preg_replace('/^(>|\&gt;)\s*/', '', trim($line));
            }
            $quoteContent = implode("<br>", $cleaned);
            return "<blockquote class=\"blog-quote\"><p>{$quoteContent}</p></blockquote>\n\n";
        }, $text);

        // 5. Images (![alt](url))
        $text = preg_replace('/!\[([^\]]*)\]\(([^)]+)\)/', '<figure class="blog-figure"><img src="$2" alt="$1" class="blog-img"><figcaption>$1</figcaption></figure>', $text);

        // 6. Links ([text](url))
        $text = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="noopener noreferrer" class="blog-link">$1</a>', $text);

        // 7. Bold & Italics
        $text = preg_replace('/(\*\*|__)(.*?)\1/', '<strong>$2</strong>', $text);
        $text = preg_replace('/(\*|_)(.*?)\1/', '<em>$2</em>', $text);
        $text = preg_replace('/~~(.*?)~~/', '<del>$1</del>', $text);

        // 8. Inline code (`code`)
        $text = preg_replace('/`([^`]+)`/', '<code class="blog-inline-code">$1</code>', $text);

        // 9. Unordered Lists (- item or * item)
        $text = preg_replace_callback('/((?:^[\s]*[-*+]\s+.+\r?\n?)+)/m', function ($matches) {
            $lines = explode("\n", trim($matches[1]));
            $listItems = '';
            foreach ($lines as $line) {
                $line = preg_replace('/^[\s]*[-*+]\s+/', '', trim($line));
                if (!empty($line)) {
                    $listItems .= "<li>{$line}</li>";
                }
            }
            return "<ul class=\"blog-ul\">{$listItems}</ul>\n\n";
        }, $text);

        // 10. Ordered Lists (1. item)
        $text = preg_replace_callback('/((?:^[\s]*\d+\.\s+.+\r?\n?)+)/m', function ($matches) {
            $lines = explode("\n", trim($matches[1]));
            $listItems = '';
            foreach ($lines as $line) {
                $line = preg_replace('/^[\s]*\d+\.\s+/', '', trim($line));
                if (!empty($line)) {
                    $listItems .= "<li>{$line}</li>";
                }
            }
            return "<ol class=\"blog-ol\">{$listItems}</ol>\n\n";
        }, $text);

        // 11. Wrap paragraphs
        $paragraphs = explode("\n\n", trim($text));
        $formatted = [];
        foreach ($paragraphs as $p) {
            $p = trim($p);
            if (empty($p)) continue;
            if (preg_match('/^<(h[1-6]|ul|ol|li|blockquote|div|pre|hr|figure)/i', $p)) {
                $formatted[] = $p;
            } else {
                $formatted[] = '<p class="blog-p">' . nl2br($p) . '</p>';
            }
        }

        return implode("\n\n", $formatted);
    }
}
