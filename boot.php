<?php

use TobiasKrais\D2UHelper\FrontendHelper;

if (\rex::isBackend() && is_object(\rex::getUser())) {
    // Correct name of rights
    rex_perm::register('d2u_helper[]', rex_i18n::msg('d2u_helper_rights_all'));
    rex_perm::register('d2u_helper[settings]', rex_i18n::msg('d2u_helper_rights_settings'), rex_perm::OPTIONS);
    rex_perm::register('d2u_helper[translation_helper]', rex_i18n::msg('d2u_helper_translations_rights'), rex_perm::OPTIONS);

    rex_view::addCssFile(rex_url::addonAssets('d2u_helper', 'd2u_helper_backend.css'));
    // Styling for the image list widget rendered by BackendHelper::form_imagelistfield().
    // Recent mform versions migrated their imglist widget to the new mform-list-widget
    // pattern, so their imglist.css no longer styles the legacy .rex-js-widget-imglist
    // markup that d2u_helper produces. Always load our own CSS so the field keeps showing
    // uniform thumbnails instead of an unstyled bullet list.
    rex_view::addCssFile(rex_url::addonAssets('d2u_helper', 'mform_imglist.css'));
    if(!rex_addon::get('mform')->isAvailable()) {
        // When mform is available its imglist.js still initializes legacy widgets;
        // only ship our own JS as a fallback to avoid double event binding.
        // load JS after mediapool JS to overwrite some of its functions
        rex_extension::register('PACKAGES_INCLUDED', static function () {
            rex_view::addJsFile(rex_url::addonAssets('d2u_helper', 'mform_imglist.js'));
        });
    }

    // translation helper
    if (1 === rex_clang::count()) {
        $page = $this->getProperty('page');
        unset($page['subpages']['translation_helper']);
        $this->setProperty('page', $page);
    }

    // Answer the AI translation endpoint for REDAXO article slices (the
    // "Redaxo Artikel" tab of the translation helper).
    rex_extension::register('D2U_HELPER_TRANSLATE_OBJECT', static function (rex_extension_point $ep) {
        $params = $ep->getParams();
        if ('d2u_helper' !== ($params['addon'] ?? '') || 'slice_article' !== ($params['type'] ?? '')) {
            return $ep->getSubject();
        }

        return \TobiasKrais\D2UHelper\SliceTranslator::translateArticle(
            (int) ($params['id'] ?? 0),
            (int) ($params['source_clang_id'] ?? 0),
            (int) ($params['target_clang_id'] ?? 0),
        );
    });

    // In-editor per-slice translation button (opt-in via the addon settings).
    if (rex_config::get('d2u_helper', 'slice_translate_button', false)) {
        rex_view::addJsFile(rex_url::addonAssets('d2u_helper', 'slice_translate.js'));
        rex_view::setJsProperty('d2u_helper_slice_translate', [
            'url' => rex_url::backendController(['rex-api-call' => 'd2u_helper_slice_translate']),
            'csrf' => rex_csrf_token::factory('d2u_helper_slice_translate')->getValue(),
            'label' => rex_i18n::msg('d2u_helper_slice_translate_button'),
            'translating' => rex_i18n::msg('d2u_helper_translations_ai_translating'),
            'running' => rex_i18n::msg('d2u_helper_slice_translate_running'),
        ]);
    }

    // change list of allowed mime types for mediapool
    rex_mediapool::setAllowedMimeTypes([
        ...rex_mediapool::getAllowedMimeTypes(),
        'css' => ['text/css'],
        'ico' => ['image/vnd.microsoft.icon'],
    ]);
}

if (rex::isBackend()) {
    rex_extension::register('ART_PRE_DELETED', rex_d2u_helper_article_is_in_use(...));
    rex_extension::register('CLANG_DELETED', rex_d2u_helper_clang_deleted(...));
    rex_extension::register('MEDIA_IS_IN_USE', rex_d2u_helper_media_is_in_use(...));
    rex_extension::register('MEDIA_UPDATED', rex_d2u_helper_media_updated(...));
    rex_extension::register('MEDIA_DELETED', rex_d2u_helper_media_updated(...));
} else {
    rex_extension::register('PACKAGES_INCLUDED', static function ($params) {
        // If CSS or JS is requested
        if ('helper.css' === rex_request('d2u_helper', 'string')) {
            sendD2UHelperCSS();
        } elseif ('helper.js' === rex_request('d2u_helper', 'string')) {
            if ('head' === rex_request('position', 'string')) {
                sendD2UHelperJS('head');
            } else {
                sendD2UHelperJS('body');
            }
        } elseif ('template.css' === rex_request('d2u_helper', 'string')) {
            sendD2UHelperTemplateCSS(rex_request('template_id', 'string', ''));
        } elseif ('custom.css' === rex_request('d2u_helper', 'string')) {
            sendD2UHelperCustomCSS();
        }
    });

    // Only frontend call
    rex_extension::register('OUTPUT_FILTER', appendToPageD2UHelperFiles(...));

    // Replace privacy policy and impress links, esp. after sprog calls OUTPUT_FILTER
    if (rex_config::get('d2u_helper', 'article_id_privacy_policy', 0) > 0 || rex_config::get('d2u_helper', 'article_id_impress', 0) > 0) {
        rex_extension::register('PACKAGES_INCLUDED', static function () {
            rex_extension::register('OUTPUT_FILTER', replace_privacy_policy_links(...));
        }, rex_extension::LATE);
    }

    // show table of contents
    if (rex_addon::get('sprog')->isAvailable()) {
        rex_extension::register('PACKAGES_INCLUDED', static function () {
            rex_extension::register('OUTPUT_FILTER', addD2UHelperTOC(...));
        });
    }
}

/**
 * Adds table of contents on pages.
 * @param rex_extension_point<string> $ep Redaxo extension point
 */
function addD2UHelperTOC(rex_extension_point $ep): void
{
    $content = $ep->getSubject();

    // is string not empty an can it be HTML
    if(false !== strpos($content, '<')) {
        // load code in a DOM document
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        @$dom->loadHTML($content);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        $toc_element = $xpath->query('//div[@id="d2u_helper_toc"]');

        // is module
        if ($toc_element instanceof DOMNodeList && $toc_element->length > 0) {
            // find all headings in article
            $headings = $xpath->query('//article//h2 | //article//h3 | //article//h4 | //article//h5 | //article//h6');

            // Build TOC structure via DOM API to safely handle special characters in heading text.
            $toc_root = $dom->createElement('ol');
            $toc_root->setAttribute('id', 'toc_list');

            // Stack of <ol> elements per nesting level (index = depth, 0 = root)
            $ol_stack = [$toc_root];
            // Stack of currently open <li> elements (one per <ol>)
            $li_stack = [null];

            $last_level = 0;
            $highest_level = 2;

            if ($headings instanceof DOMNodeList && $headings->length > 0) {
                foreach ($headings as $heading) {
                    if (!$heading instanceof DOMElement) {
                        continue;
                    }
                    $level = (int) $heading->nodeName[1] < $highest_level ? $highest_level : (int) $heading->nodeName[1];

                    if (0 === $last_level) {
                        $highest_level = $level;
                        $last_level = $level;
                    } elseif ($last_level < $level) {
                        // nest: append a new <ol> inside the last <li>, then add <li>
                        $parent_li = end($li_stack);
                        if (!$parent_li instanceof DOMElement) {
                            $parent_li = $ol_stack[count($ol_stack) - 1];
                        }
                        $new_ol = $dom->createElement('ol');
                        $parent_li->appendChild($new_ol);
                        $ol_stack[] = $new_ol;
                        $li_stack[] = null;
                        $last_level = $level;
                    } elseif ($last_level > $level) {
                        // pop levels
                        while ($last_level > $level && count($ol_stack) > 1) {
                            array_pop($ol_stack);
                            array_pop($li_stack);
                            --$last_level;
                        }
                    }

                    // Add anchor to heading
                    $id = 'heading-' . uniqid();
                    $anchor_node = $dom->createElement('a');
                    $anchor_node->setAttribute('name', $id);
                    $anchor_node->setAttribute('class', 'd2u_helper_toc_anchor');
                    $heading->insertBefore($anchor_node, $heading->firstChild);

                    // Build <li><a href="#id">heading text</a></li>
                    $li = $dom->createElement('li');
                    $a = $dom->createElement('a');
                    $a->setAttribute('href', '#' . $id);
                    $a->appendChild($dom->createTextNode((string) $heading->nodeValue));
                    $li->appendChild($a);

                    $current_ol = $ol_stack[count($ol_stack) - 1];
                    $current_ol->appendChild($li);
                    $li_stack[count($li_stack) - 1] = $li;
                }
            }

            // Build header paragraph with toggle
            $intro = $dom->createElement('p');
            $intro->setAttribute('onClick', 'toggle_toc()');
            $icon_left = $dom->createElement('span');
            $icon_left->setAttribute('class', 'fa-icon icon_toc');
            $intro->appendChild($icon_left);
            $intro->appendChild($dom->createTextNode((string) \Sprog\Wildcard::get('d2u_helper_toc')));
            $icon_right = $dom->createElement('span');
            $icon_right->setAttribute('class', 'fa-icon h_toggle icon_right');
            $icon_right->setAttribute('id', 'toc_arrow');
            $intro->appendChild($icon_right);

            $toc_target = $toc_element->item(0);
            if ($toc_target instanceof DOMNode) {
                $toc_target->appendChild($intro);
                $toc_target->appendChild($toc_root);
            }

            // update content
            $content = $dom->saveHTML();
        }

        if (false !== $content) {
            $ep->setSubject($content);
        }
    }
}

/**
 * Adds some style and script stuff to the header.
 * @param rex_extension_point<string> $ep Redaxo extension point
 */
function appendToPageD2UHelperFiles(rex_extension_point $ep): void
{
    $addon = rex_addon::get('d2u_helper');
    $current_template_is_bs5 = rex_d2u_helper_is_current_bs5_template();
    $configured_menu = (string) $addon->getConfig('include_menu');
    $menu_assets_allowed = 'none' !== $configured_menu && !($current_template_is_bs5 && 'bs5' !== $configured_menu);

    // If insertion should be prevented, detect class "prevent_d2u_helper_styles"
    if (str_contains($ep->getSubject(), 'prevent_d2u_helper_styles')) {
        return;
    }

    $insert_head = '';
    $insert_body = '';
    // Vor dem </head> einfügen
    // Consider module css or menu css
    if (((bool) $addon->getConfig('include_module', false) && '' !== FrontendHelper::getModulesCSS()) || $menu_assets_allowed) {
        $insert_head .= '<link rel="stylesheet" type="text/css" href="'. FrontendHelper::getHelperCSSUrl() .'" />' . PHP_EOL;
    }

    // Menu stuff in header
    if ($menu_assets_allowed) {
        $insert_head .= '<script src="'. FrontendHelper::getHelperJSUrl('head') .'"></script>' . PHP_EOL;
    }

    $ep->setSubject(str_replace('</head>', $insert_head .'</head>', $ep->getSubject()));

    // Vor dem </body> einfügen
    // Module stuff in body
    if ((bool) $addon->getConfig('include_module', false) && '' !== FrontendHelper::getModulesJS()) {
        $insert_body .= '<script src="'. FrontendHelper::getHelperJSUrl('body') .'"></script>' . PHP_EOL;
    }
    $ep->setSubject(str_replace('</body>', $insert_body .'</body>', $ep->getSubject()));
}

/**
 * Detects whether the current frontend template is one of the BS5 D2U templates.
 */
function rex_d2u_helper_is_current_bs5_template(): bool
{
    $current_article = rex_article::getCurrent();
    if (!$current_article instanceof rex_article) {
        return false;
    }

    $template = new rex_template($current_article->getTemplateId());
    $template_key = str_replace('d2u_', '', (string) $template->getKey());

    return in_array($template_key, ['00-2', '01-2', '02-2', '02-3', '03-3', '03-4', '04-4', '04-7', '05-2', '06-2'], true);
}

/**
 * Replaces +++LINK_PRIVACY_POLICY+++ and +++LINK_IMPRESS+++ with URLs
 * for privacy policy an impress. The article ids are set in D2U Helper settings.
 * @param rex_extension_point<string> $ep Redaxo extension point
 */
function replace_privacy_policy_links(rex_extension_point $ep): void
{
    $content = $ep->getSubject();

    if (rex_config::get('d2u_helper', 'article_id_privacy_policy', 0) > 0) {
        $content = str_replace('+++LINK_PRIVACY_POLICY+++', rex_getUrl((string) rex_config::get('d2u_helper', 'article_id_privacy_policy')), $content);
    }
    if (rex_config::get('d2u_helper', 'article_id_impress', 0) > 0) {
        $content = str_replace('+++LINK_IMPRESS+++', rex_getUrl((string) rex_config::get('d2u_helper', 'article_id_impress')), $content);
    }

    $ep->setSubject($content);
}

/**
 * Checks if article is used by this addon.
 * @param rex_extension_point<string> $ep Redaxo extension point
 * @throws rex_api_exception If article is used
 * @return string Warning message as array
 */
function rex_d2u_helper_article_is_in_use(rex_extension_point $ep)
{
    $warning = [];
    $params = $ep->getParams();
    $article_id = (int) $params['id'];

    // Settings
    $addon = rex_addon::get('d2u_helper');
    if (($addon->hasConfig('article_id_privacy_policy') && (int) $addon->getConfig('article_id_privacy_policy') === $article_id) ||
        ($addon->hasConfig('article_id_impress') && (int) $addon->getConfig('article_id_impress') === $article_id) ||
        in_array($article_id, array_map('intval', explode(',', (string) $addon->getConfig('cta_box_article_ids'))), true)) {
        $warning[] = '<a href="index.php?page=d2u_helper/settings">'.
             rex_i18n::msg('d2u_helper_rights_all') .' - '. rex_i18n::msg('d2u_helper_settings') . '</a><br>';
    }

    if (count($warning) > 0) {
        throw new rex_api_exception(rex_i18n::msg('d2u_helper_rex_article_cannot_delete').'<ul><li>'. implode('</li><li>', $warning) .'</li></ul>');
    }

    return '';

}

/**
 * Deletes language specific configurations and objects.
 * @param rex_extension_point<array<string>> $ep Redaxo extension point
 * @return array<string> Warning message as array
 */
function rex_d2u_helper_clang_deleted(rex_extension_point $ep)
{
    $warning = $ep->getSubject();
    $params = $ep->getParams();
    $clang_id = (int) $params['id'];

    // Correct settings
    if ((int) rex_config::get('d2u_helper', 'default_lang', 0) === $clang_id) {
        rex_config::set('d2u_helper', 'default_lang', rex_clang::getStartId());
    }

    return $warning;
}

/**
 * Checks whether a mediapool file is referenced by d2u_helper settings.
 */
function rex_d2u_helper_media_is_used_in_settings(rex_addon $addon, string $filename): bool
{
    $media_settings = [
        'custom_css',
        'template_header_pic',
        'template_logo',
        'template_logo_dark',
        'template_logo_2',
        'template_print_header_pic',
        'template_print_footer_pic',
        'footer_logo',
        'header_lang_icon',
        'template_03_2_header_pic',
        'template_03_2_footer_pic',
        'footer_facebook_icon',
    ];

    foreach ($media_settings as $config_key) {
        if ($addon->hasConfig($config_key) && (string) $addon->getConfig($config_key) === $filename) {
            return true;
        }
    }

    foreach (rex_clang::getAllIds() as $clang_id) {
        $config_key = 'template_04_header_slider_pics_clang_'. $clang_id;
        if (!$addon->hasConfig($config_key)) {
            continue;
        }

        $media_filenames = array_filter(array_map('trim', explode(',', (string) $addon->getConfig($config_key))));
        if (in_array($filename, $media_filenames, true)) {
            return true;
        }
    }

    return false;
}

/**
 * Checks if media is used by this addon.
 * @param rex_extension_point<array<string>> $ep Redaxo extension point
 * @return array<string> Warning message as array
 */
function rex_d2u_helper_media_is_in_use(rex_extension_point $ep)
{
    $warning = $ep->getSubject();
    $params = $ep->getParams();
    $filename = (string) ($params['filename'] ?? '');

    if ('' !== $filename) {
        // Settings
        $addon = rex_addon::get('d2u_helper');
        if (rex_d2u_helper_media_is_used_in_settings($addon, $filename)) {
            $message = '<a href="javascript:openPage(\'index.php?page=d2u_helper/settings\')">'.
                 rex_i18n::msg('d2u_helper_meta_title') .' '. rex_i18n::msg('d2u_helper_settings') . '</a>';
            if (!in_array($message, $warning, true)) {
                $warning[] = $message.'<br>';
            }
        }

        // Templates
        if ('false' !== (string) rex_config::get('d2u_helper', 'check_media_template', 'false')) {
            $sql_template = \rex_sql::factory();
            $query = 'SELECT DISTINCT id, name FROM ' . rex::getTablePrefix() . 'template WHERE content REGEXP ' . $sql_template->escape('(^|[^[:alnum:]+_-])'. $filename);
            $sql_template->setQuery($query);

            // Prepare warnings for templates
            for ($i = 0; $i < $sql_template->getRows(); ++$i) {
                $message = '<a href="javascript:openPage(\''. rex_url::backendPage('templates', ['template_id' => $sql_template->getValue('id'), 'function' => 'edit']) .'\')">'. rex_i18n::msg('header_template') .': '. rex_escape((string) $sql_template->getValue('name')) .'</a>';
                if (!in_array($message, $warning, true)) {
                    $warning[] = $message.'<br>';
                }
                $sql_template->next();
            }
        }
    }

    return $warning;
}

/**
 * Regenerates the custom CSS cache when the configured mediapool CSS changes.
 * @param rex_extension_point<string> $ep Redaxo extension point
 */
function rex_d2u_helper_media_updated(rex_extension_point $ep): void
{
    $filename = (string) ($ep->getParams()['filename'] ?? '');
    if ('' === $filename) {
        return;
    }

    $addon = rex_addon::get('d2u_helper');
    if ((string) $addon->getConfig('custom_css', '') !== $filename) {
        return;
    }

    FrontendHelper::deleteCustomCSSCache();
    FrontendHelper::regenerateCustomCSSCache();
}

/**
 * Sends CSS file and exits PHP Script. The CSS file consists of module and menu
 * css.
 */
function sendD2UHelperCSS(): void
{
    header('Content-Type: text/css; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600, must-revalidate');
    echo FrontendHelper::getHelperCSSContent();
    exit;
}

/**
 * Sends JS file and exits PHP Script. The JS file consists of module js.
 * @param string $position JS position ("head" oder "body")
 */
function sendD2UHelperJS($position = 'head'): void
{
    header('Content-Type: application/javascript; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600, must-revalidate');
    echo FrontendHelper::getHelperJSContent((string) $position);
    exit;
}

/**
 * Reads the configured custom CSS file from the mediapool after validating
 * the filename to prevent path traversal / local file inclusion.
 * Only files that exist as proper mediapool entries with a .css extension are loaded.
 */
function getD2UHelperCustomCSSContent(): string
{
    return FrontendHelper::getCustomCSSContent();
}

/**
 * Sends CustomCSS file and exits PHP Script.
 */
function sendD2UHelperCustomCSS(): void
{
    header('Content-Type: text/css; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600, must-revalidate');

    // Custom CSS (validated mediapool file)
    $css = getD2UHelperCustomCSSContent();

    echo $css;

    exit;
}

/**
 * Sends CSS file and exits PHP Script. The CSS file consists of template and
 * - if in settings checked - also module css.
 * @param string $d2u_template_id
 */
function sendD2UHelperTemplateCSS($d2u_template_id = ''): void
{
    header('Content-Type: text/css; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600, must-revalidate');
    $css = '';

    // Prepend CSS custom properties (:root block)
    $css .= FrontendHelper::generateCSSVariables();

    // Template CSS
    if ('' !== $d2u_template_id) {
        $template_manager = new \TobiasKrais\D2UHelper\TemplateManager(\TobiasKrais\D2UHelper\TemplateManager::getD2UHelperTemplates());
        $current_template = $template_manager->getTemplate($d2u_template_id);
        if ($current_template instanceof \TobiasKrais\D2UHelper\Template) {
            $css .= $current_template->getCSS();
        }
    }

    // Custom CSS (validated mediapool file)
    $css .= getD2UHelperCustomCSSContent();

    // Apply template settings and compress
    echo \TobiasKrais\D2UHelper\FrontendHelper::prepareCSS($css);

    exit;
}
