<?php

namespace Tests\Feature\Services;

use App\Services\HtmlSanitizationService;

test('sanitizes dangerous script tags and event attributes while preserving safe html', function () {
    $service = new HtmlSanitizationService;

    $dirty = '<p>Hello <script>alert("XSS")</script><img src="x" onerror="alert(1)"></p>';
    $clean = $service->sanitize($dirty);

    expect($clean)->not->toContain('<script>')
        ->not->toContain('onerror')
        ->not->toContain('alert(')
        ->toContain('<p>Hello <img src="x" alt="x"></p>');
});

test('preserves study note specific html elements like headings tables code blocks and formatting', function () {
    $service = new HtmlSanitizationService;

    $html = '<h3>Topic Heading</h3><p style="color: red;">Some text <strong>bold</strong> and <em>em</em></p><pre><code>echo "hello";</code></pre><table><thead><tr><th>Header</th></tr></thead><tbody><tr><td>Cell</td></tr></tbody></table>';
    $clean = $service->sanitize($html);

    expect($clean)->toContain('<h3>Topic Heading</h3>')
        ->toContain('<strong>bold</strong>')
        ->toContain('<em>em</em>')
        ->toContain('<pre><code>echo "hello";</code></pre>')
        ->toContain('<table>')
        ->toContain('<th>Header</th>')
        ->toContain('<td>Cell</td>');
});

test('recursively sanitizes block content array fields', function () {
    $service = new HtmlSanitizationService;

    $content = [
        'html' => '<div onclick="stealCookies()">Content <script>bad()</script></div>',
        'text' => 'Plain text with <iframe src="evil.com"></iframe> inside',
        'questions' => [
            [
                'explanation' => '<p>Explanation <script>xss()</script></p>',
                'text' => 'Question text',
            ],
        ],
        'settings' => [
            'theme' => 'dark',
        ],
    ];

    $sanitized = $service->sanitizeBlockContent($content);

    expect($sanitized['html'])->not->toContain('onclick')
        ->not->toContain('<script>')
        ->toContain('<div>Content </div>');
    expect($sanitized['text'])->not->toContain('<iframe')
        ->toContain('Plain text with ');
    expect($sanitized['questions'][0]['explanation'])->not->toContain('<script>')
        ->toContain('<p>Explanation </p>');
    expect($sanitized['settings']['theme'])->toBe('dark');
});
