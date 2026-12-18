<?php
$heading = trim((string) 'REX_VALUE[1]');
$stored = trim((string) 'REX_VALUE[2]');

$items = [];
if ('' !== $stored) {
    $json = base64_decode($stored, true);
    if (false === $json) {
        $json = $stored;
    }
    $decoded = json_decode((string) $json, true);
    if (is_array($decoded)) {
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                continue;
            }
            $question = trim((string) ($item['q'] ?? ''));
            if ('' === $question) {
                continue;
            }
            $tags = [];
            foreach ((array) ($item['tags'] ?? []) as $tag) {
                $tag = trim((string) $tag);
                if ('' !== $tag && !in_array($tag, $tags, true)) {
                    $tags[] = $tag;
                }
            }
            $items[] = [
                'q' => $question,
                'a' => trim((string) ($item['a'] ?? '')),
                'tags' => $tags,
            ];
        }
    }
}

if ([] === $items) {
    if (rex::isBackend()) {
        echo rex_view::warning('Modul 18-2: Keine FAQ-Einträge konfiguriert.');
    }
    return;
}

$tags = [];
foreach ($items as $item) {
    foreach ($item['tags'] as $tag) {
        if (!in_array($tag, $tags, true)) {
            $tags[] = $tag;
        }
    }
}

echo '<div class="col-12 d2u_helper_module_18_2" data-faq>';
if ('' !== $heading) {
    echo '<h2 class="d2u_helper_module_18_2_heading">'. rex_escape($heading) .'</h2>';
}
if ([] !== $tags) {
    echo '<div class="d2u_helper_module_18_2_tags" data-faq-tags>';
    foreach ($tags as $tag) {
        echo '<button type="button" class="d2u_helper_module_18_2_tag" aria-pressed="false" data-faq-tag="'. rex_escape($tag, 'html_attr') .'">'. rex_escape($tag) .'</button>';
    }
    echo '</div>';
}
echo '<div class="d2u_helper_module_18_2_list" data-faq-list>';
foreach ($items as $index => $item) {
    $item_tags = (string) json_encode($item['tags'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    echo '<details class="d2u_helper_module_18_2_item" data-faq-item data-faq-item-tags="'. rex_escape($item_tags, 'html_attr') .'">';
    echo '<summary class="d2u_helper_module_18_2_question"><span class="d2u_helper_module_18_2_chevron" aria-hidden="true"></span><span>'. rex_escape($item['q']) .'</span></summary>';
    echo '<div class="d2u_helper_module_18_2_answer">'. nl2br(rex_escape($item['a'])) .'</div>';
    echo '</details>';
}
echo '</div>';
echo '</div>';

$faq_json_ld = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [],
];
foreach ($items as $item) {
    $faq_json_ld['mainEntity'][] = [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => strip_tags($item['a']),
        ],
    ];
}
echo '<script type="application/ld+json">'. json_encode($faq_json_ld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .'</script>';
