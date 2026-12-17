<?php

use TobiasKrais\D2UMachinery\Category;
use TobiasKrais\D2UMachinery\IndustrySector;
use TobiasKrais\D2UMachinery\Machine;
use TobiasKrais\D2UMachinery\UsedMachine;

// SEO stuff
$current_domain = \rex::getServer();
if (rex_addon::get('yrewrite')->isAvailable()) {
    $yrewrite = new rex_yrewrite_seo();
    $current_domain = rex_yrewrite::getCurrentDomain()->getUrl();
}

$current_article = rex_article::getCurrent();

// Get d2u_helper stuff
$d2u_helper = rex_addon::get('d2u_helper');

// Get d2u_machinery stuff
$d2u_machinery = rex_addon::get('d2u_machinery');
$category = false;
$industry_sector = false;
$machine = false;
$used_machine = false;
$usedMachinesExtensionActive = \TobiasKrais\D2UHelper\FrontendHelper::isD2UMachineryExtensionActive('used_machines');

$url_namespace = TobiasKrais\D2UHelper\FrontendHelper::getUrlNamespace();
$url_id = TobiasKrais\D2UHelper\FrontendHelper::getUrlId();

if (rex_addon::get('d2u_machinery')->isAvailable()) {
    if (filter_input(INPUT_GET, 'machine_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'machine_id' === $url_namespace) {
        $machine_id = filter_input(INPUT_GET, 'machine_id', FILTER_VALIDATE_INT);
        if (rex_addon::get('url')->isAvailable() && $url_id > 0) {
            $machine_id = $url_id;
        }

        if ($machine_id > 0) {
            $machine = new Machine($machine_id, rex_clang::getCurrentId());
        }
        } elseif (filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'category_id' === $url_namespace
            || ($usedMachinesExtensionActive && (filter_input(INPUT_GET, 'used_rent_category_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'used_rent_category_id' === $url_namespace
            || filter_input(INPUT_GET, 'used_sale_category_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'used_sale_category_id' === $url_namespace))
        ) {

        // Category for normal machines
        $category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
        $offer_type = '';
        if ($usedMachinesExtensionActive && filter_input(INPUT_GET, 'used_rent_category_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0) {
            $category_id = filter_input(INPUT_GET, 'used_rent_category_id', FILTER_VALIDATE_INT);
            $offer_type = 'rent';
        } elseif ($usedMachinesExtensionActive && filter_input(INPUT_GET, 'used_sale_category_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0) {
            $category_id = filter_input(INPUT_GET, 'used_sale_category_id', FILTER_VALIDATE_INT);
            $offer_type = 'sale';
        }
        if (rex_addon::get('url')->isAvailable() && $url_id > 0) {
            $category_id = $url_id;
            if ('used_rent_category_id' === $url_namespace) {
                $offer_type = 'rent';
            } elseif ('used_sale_category_id' === $url_namespace) {
                $offer_type = 'sale';
            }
        }

        if ($category_id > 0) {
            $category = new Category($category_id, rex_clang::getCurrentId());
            $category->setOfferType($offer_type);
        }
    } elseif (\TobiasKrais\D2UHelper\FrontendHelper::isD2UMachineryExtensionActive('industry_sectors') && (filter_input(INPUT_GET, 'industry_sector_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'industry_sector_id' === $url_namespace)) {
        $industry_sector_id = filter_input(INPUT_GET, 'industry_sector_id', FILTER_VALIDATE_INT);
        if (rex_addon::get('url')->isAvailable() && $url_id > 0) {
            $industry_sector_id = $url_id;
        }

        if ($industry_sector_id > 0) {
            $industry_sector = new IndustrySector($industry_sector_id, rex_clang::getCurrentId());
        }
        } elseif ($usedMachinesExtensionActive && ((filter_input(INPUT_GET, 'used_rent_machine_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'used_rent_machine_id' === $url_namespace)
            || (filter_input(INPUT_GET, 'used_sale_machine_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 || 'used_sale_machine_id' === $url_namespace))) {
        $used_machine_id = filter_input(INPUT_GET, 'used_sale_machine_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]) > 0 ? filter_input(INPUT_GET, 'used_sale_machine_id', FILTER_VALIDATE_INT) : filter_input(INPUT_GET, 'used_rent_machine_id', FILTER_VALIDATE_INT);
        if (rex_addon::get('url')->isAvailable() && $url_id > 0) {
            $used_machine_id = $url_id;
        }

        if ($used_machine_id > 0) {
            $used_machine = new UsedMachine($used_machine_id, rex_clang::getCurrentId());
            $current_category = $used_machine->category;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= rex_clang::getCurrent()->getCode() ?>">
<head>
	<?php
		$fragment = new rex_fragment();
		// <head></head>
		echo $fragment->parse('d2u_template_head.php');

		echo '<link rel="stylesheet" type="text/css" href="'. TobiasKrais\D2UHelper\FrontendHelper::getTemplateAssetUrl('04-7', 'template.css') .'">';
		echo '<link rel="stylesheet" type="text/css" href="'. TobiasKrais\D2UHelper\FrontendHelper::getAddonAssetUrl('bootstrap5/css/bootstrap.min.css') .'" />';
	?>
	<?php $fragment = new rex_fragment(); $fragment->setVar('position', 'head'); echo $fragment->parse('d2u_template_darkmode.php'); ?>
</head>

<body>
	<a id="top"></a>
	<?php
		$menu_type = (string) rex_config::get('d2u_helper', 'include_menu', 'none');
		$menu_breakpoint = (string) rex_config::get('d2u_helper', 'include_menu_show', 'lg');

		$logo_html = '';
		$logo_dark_html = '';
		if ('' !== (string) $d2u_helper->getConfig('template_logo', '')) {
			$media_logo = rex_media::get((string) $d2u_helper->getConfig('template_logo'));
			if ($media_logo instanceof rex_media) {
				$logo_html = '<img src="'. TobiasKrais\D2UHelper\FrontendHelper::getMediaUrl((string) $d2u_helper->getConfig('template_logo')) .'" alt="'. $media_logo->getTitle() .'" id="logo">';
			}
		}
		if ('' !== (string) $d2u_helper->getConfig('template_logo_dark', '')) {
			$media_logo_dark = rex_media::get((string) $d2u_helper->getConfig('template_logo_dark'));
			if ($media_logo_dark instanceof rex_media) {
				$logo_dark_html = '<img src="'. TobiasKrais\D2UHelper\FrontendHelper::getMediaUrl((string) $d2u_helper->getConfig('template_logo_dark')) .'" alt="'. $media_logo_dark->getTitle() .'" id="logo-dark">';
			}
		}
	?>
	<nav class="d-print-none template-04-7-nav">
		<div class="container">
			<div class="navbar navbar-expand-<?= $menu_breakpoint ?>">
				<a class="navbar-brand" href="<?= rex_getUrl(rex_article::getSiteStartArticleId()) ?>">
					<?php if ('' !== $logo_dark_html) { ?>
					<span class="logo-light"><?= $logo_html ?></span>
					<span class="logo-dark"><?= $logo_dark_html ?></span>
					<?php } else { ?>
					<?= $logo_html ?>
					<?php } ?>
				</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar047" aria-controls="mainNavbar047" aria-expanded="false" aria-label="Navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="mainNavbar047">
					<ul class="navbar-nav navbar-nav-main mx-auto align-items-<?= $menu_breakpoint ?>-center">
						<?php
							if ('megamenu' === $menu_type) {
								\TobiasKrais\D2UHelper\FrontendNavigationMegaMenu::getMenuItemsBS5();
							} else {
								\TobiasKrais\D2UHelper\FrontendNavigationBS5::getMenuItems();
							}
						?>
					</ul>
					<ul class="navbar-nav navbar-nav-utils ms-<?= $menu_breakpoint ?>-auto align-items-<?= $menu_breakpoint ?>-center">
						<?php
							\TobiasKrais\D2UHelper\FrontendNavigationBS5::getLanguageSwitcher($menu_breakpoint);
							\TobiasKrais\D2UHelper\FrontendNavigationBS5::getDarkModeToggle($menu_breakpoint);
						?>
					</ul>
				</div>
			</div>
		</div>
	</nav>
	<?php \TobiasKrais\D2UHelper\FrontendNavigationBS5::getLanguageModal(); ?>
	<section id="breadcrumbs">
		<div class="container subhead">
			<div class="row">
				<?php
					if ((bool) $d2u_helper->getConfig('show_breadcrumbs', false)) {
						echo '<div class="col-12 d-print-none">';
						echo '<div id="breadcrumbs-inner"><small>';
						echo TobiasKrais\D2UHelper\FrontendHelper::getBreadcrumbs();
						echo '</small></div>';
						echo '</div>';
					}

					$has_subhead = false;
					if (false !== $machine || false !== $used_machine ||
						(false !== $category && (count($category->getMachines()) > 0 || count($category->getUsedMachines()) > 0)) ||
						($usedMachinesExtensionActive && $current_article instanceof rex_article && ($current_article->getId() === (int) $d2u_machinery->getConfig('used_machine_article_id_rent', 0) || $current_article->getId() === (int) $d2u_machinery->getConfig('used_machine_article_id_sale', 0))) ||
						($d2u_helper->hasConfig('subhead_include_articlename') && true === (bool) $d2u_helper->getConfig('subhead_include_articlename'))) {
						$has_subhead = true;
					}
					if ($has_subhead) {
						echo '<div class="col-12 subhead-nav">';
					}
					if (false !== $machine) {
						echo '<h1 class="subhead">'. ('' === $machine->lang_name ? $machine->name : $machine->lang_name) .'</h1>';
					} elseif (false !== $category && (count($category->getMachines()) > 0 || count($category->getUsedMachines()) > 0)) {
						echo '<h1 class="subhead">'. $category->name .'</h1>';
					} elseif (false !== $used_machine) {
						echo '<h1 class="subhead">'. $used_machine->manufacturer .' '. $used_machine->name .'</h1>';
					} elseif ($usedMachinesExtensionActive && $current_article instanceof rex_article && ($current_article->getId() === (int) $d2u_machinery->getConfig('used_machine_article_id_rent', 0) || $current_article->getId() === (int) $d2u_machinery->getConfig('used_machine_article_id_sale', 0))) {
						echo '<h1 class="subhead">'. $current_article->getName() .'</h1>';
					} elseif ($current_article instanceof rex_article && $d2u_helper->hasConfig('subhead_include_articlename') && true === (bool) $d2u_helper->getConfig('subhead_include_articlename')) {
						echo '<h1 class="subhead">'. $current_article->getName() .'</h1>';
					}
					if ($has_subhead) {
						echo '</div>';
					}
				?>
			</div>
		</div>
	</section>
	<article>
		<div class="container-wrapper">
			<div class="container-fluid">
				<div class="row">
					<?php
						// Content follows
						echo $this->getArticle(); /** @phpstan-ignore-line */
					?>
				</div>
			</div>
		</div>
	</article>
	<footer class="d-print-none">
		<div class="container footer">
			<a href="#top" id="jump-top" title="<?= \Sprog\Wildcard::get('d2u_helper_template_jump_top') ?>"></a>
			<?= $fragment->parse('d2u_template_bs5_footer.php') ?>
		</div>
	</footer>
	<?= $fragment->parse('d2u_template_cta_box.php') ?>
	<script>
		// Match height functionality (vanilla JS replacement for jQuery matchHeight)
		document.addEventListener('DOMContentLoaded', function() {
			document.querySelectorAll('[data-match-height]').forEach(function(container) {
				var items = container.querySelectorAll('[data-height-watch]');
				var maxH = 0;
				items.forEach(function(el) { if (el.offsetHeight > maxH) maxH = el.offsetHeight; });
				items.forEach(function(el) { el.style.minHeight = (maxH + 1) + 'px'; });
			});
			var sameHeightEls = document.querySelectorAll('.same-height');
			if (sameHeightEls.length > 0) {
				var maxH = 0;
				sameHeightEls.forEach(function(el) { if (el.offsetHeight > maxH) maxH = el.offsetHeight; });
				sameHeightEls.forEach(function(el) { el.style.minHeight = maxH + 'px'; });
			}
		});
	</script>
	<script src="<?= TobiasKrais\D2UHelper\FrontendHelper::getAddonAssetUrl('bootstrap5/js/bootstrap.bundle.min.js') ?>"></script>
	<?php $fragment = new rex_fragment(); $fragment->setVar('position', 'body'); echo $fragment->parse('d2u_template_darkmode.php'); ?>
</body>
</html>
