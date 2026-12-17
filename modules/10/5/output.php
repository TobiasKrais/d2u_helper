<?php
$boxes_raw = trim((string) 'REX_VALUE[1]');
$box_class = trim((string) 'REX_VALUE[2]');
$heading_position = 'below' === (string) 'REX_VALUE[3]' ? 'below' : 'above';
$boxes_per_row = in_array((int) 'REX_VALUE[4]', [2, 3, 4], true) ? (int) 'REX_VALUE[4]' : 3;
$box_column_class = 2 === $boxes_per_row ? 'col-lg-6' : (4 === $boxes_per_row ? 'col-lg-3' : 'col-lg-4');
$box_class = preg_replace('/[^a-zA-Z0-9\-_ ]/', '', $box_class);
$box_class_attr = '' !== $box_class ? ' '. $box_class : '';

$decoded_boxes_raw = html_entity_decode($boxes_raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$boxes = json_decode($decoded_boxes_raw, true);
if (!is_array($boxes)) {
    $boxes = [];
}

$has_output = false;
$items_html = '';
foreach ($boxes as $box) {
    if (!is_array($box)) {
        continue;
    }

    $heading = trim((string) ($box['heading'] ?? ''));
    $image = trim((string) ($box['image'] ?? ''));
    $text = trim((string) ($box['text'] ?? ''));
    $button_text = trim((string) ($box['button_text'] ?? ''));
    $button_article_id = (int) ($box['button_article_id'] ?? 0);

    $button_link = '';
    if ($button_article_id > 0) {
        $button_article = rex_article::get($button_article_id);
        if ($button_article instanceof rex_article) {
            $button_link = rex_getUrl($button_article_id);
        }
    }

    $has_image = false;
    $image_url = '';
    $image_alt = '';
    if ('' !== $image) {
        $media = rex_media::get($image);
        if ($media instanceof rex_media) {
            $has_image = true;
            $image_url = rex_url::media($image);
            $image_alt = (string) $media->getValue('title');
        }
    }

    if (!$has_image && '' === $heading && '' === $text && ('' === $button_text || '' === $button_link)) {
        continue;
    }

    $has_output = true;
    ob_start();
    ?>
	<div class="col-12 col-md-6 <?= $box_column_class ?> d2u_helper_module_10_5_item">
		<div class="module-box d2u_helper_module_10_5_box<?= rex_escape($box_class_attr, 'html_attr') ?>">
			<?php if ('above' === $heading_position && '' !== $heading) { ?>
			<h3 class="d2u_helper_module_10_5_heading"><?= rex_escape($heading) ?></h3>
			<?php } ?>
			<?php if ($has_image) { ?>
			<img src="<?= rex_escape($image_url, 'html_attr') ?>" alt="<?= rex_escape($image_alt, 'html_attr') ?>" class="d2u_helper_module_10_5_image">
			<?php } ?>
			<?php if ('below' === $heading_position && '' !== $heading) { ?>
			<h3 class="d2u_helper_module_10_5_heading"><?= rex_escape($heading) ?></h3>
			<?php } ?>
			<?php if ('' !== $text) { ?>
			<div class="d2u_helper_module_10_5_text"><?= nl2br(rex_escape($text)) ?></div>
			<?php } ?>
			<?php if ('' !== $button_text && '' !== $button_link) { ?>
			<a href="<?= rex_escape($button_link, 'html_attr') ?>" class="btn btn-primary d2u_helper_module_10_5_button"><?= rex_escape($button_text) ?></a>
			<?php } ?>
		</div>
	</div>
	<?php
    $items_html .= (string) ob_get_clean();
}

if (!$has_output && rex::isBackend()) {
    echo rex_view::warning('Modul 10-5: Keine Boxen konfiguriert.');
} elseif ($has_output) {
    echo '<div class="row d2u_helper_module_10_5">'. $items_html .'</div>';
}
?>
