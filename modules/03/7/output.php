<?php
/* d2u_translate: 1:text, 3:html, 6:text */

$picture = 'REX_MEDIA[1]';
$rex_picture = rex_media::get($picture);

$heading = html_entity_decode((string) 'REX_VALUE[1]', ENT_QUOTES | ENT_HTML5, 'UTF-8'); /** @phpstan-ignore-line */
$allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
$heading_type = in_array((string) 'REX_VALUE[2]', $allowed_tags, true) ? (string) 'REX_VALUE[2]' : 'h2'; /** @phpstan-ignore-line */
$text = 'REX_VALUE[id=3 output="html"]';

$position = 'right' === 'REX_VALUE[4]' ? 'right' : 'left'; /** @phpstan-ignore-line */
$block_cols = in_array((int) 'REX_VALUE[5]', [4, 5, 6, 7, 8], true) ? (int) 'REX_VALUE[5]' : 5; /** @phpstan-ignore-line */

$button_text = trim((string) 'REX_VALUE[6]');
$link_type = (string) 'REX_VALUE[7]';
$link_url = '';
if ('link' === $link_type) { /** @phpstan-ignore-line */
    $link_url = trim((string) 'REX_VALUE[8]');
} elseif ('media' === $link_type) { /** @phpstan-ignore-line */
    if ('REX_MEDIA[2]' !== '') { /** @phpstan-ignore-line */
        $link_url = rex_url::media('REX_MEDIA[2]');
    }
} elseif ('article' === $link_type) { /** @phpstan-ignore-line */
    $article_id = (int) 'REX_LINK[1]';
    if ($article_id > 0) {
        $rex_article = rex_article::get($article_id);
        if ($rex_article instanceof rex_article) {
            $link_url = rex_getUrl($article_id);
        }
    }
}

if (!$rex_picture instanceof rex_media) {
    if (rex::isBackend()) {
        echo rex_view::warning('Hero Picture Block: Bitte Hintergrundbild auswählen.');
    }
    return;
}

$justify_class = 'left' === $position ? 'justify-content-start' : 'justify-content-end';
?>
<div class="col-12 px-0">
	<section class="d2u_helper_mod_03_7_wrapper" style="background-image: url('<?= rex_escape(rex_url::media($picture), 'html_attr') ?>');">
		<div class="container">
			<div class="row <?= $justify_class ?>">
				<div class="col-12 col-md-8 col-lg-<?= $block_cols ?>">
					<div class="d2u_helper_mod_03_7_content">
						<?php if ('' !== trim($heading)) { ?>
						<<?= $heading_type ?> class="d2u_helper_mod_03_7_heading"><?= rex_escape($heading) ?></<?= $heading_type ?>>
						<?php } ?>
						<?php if ('' !== strip_tags($text)) { ?>
						<div class="d2u_helper_mod_03_7_text">
							<?= TobiasKrais\D2UHelper\FrontendHelper::prepareEditorField($text) ?>
						</div>
						<?php } ?>
						<?php if ('' !== $button_text && '' !== $link_url) { ?>
						<a class="btn btn-primary d2u_helper_mod_03_7_button" href="<?= rex_escape($link_url, 'html_attr') ?>"><?= rex_escape($button_text) ?></a>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
