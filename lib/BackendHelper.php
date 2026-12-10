<?php
namespace TobiasKrais\D2UHelper;

use rex_addon;
use rex_article;
use rex_clang;
use rex_config;
use rex_csrf_token;
use rex_i18n;
use rex_media_manager;
use rex_request;
use rex_sql;
use rex_version;
use rex_url;

/**
 * @api
 * Offers methods for Redaxo backend forms, used by addons published by
 * www.design-to-use.de.
 */
class BackendHelper
{
    /**
     * Create a HTML String with Redaxo Media Buttons for managing the element
     * postition.
     * @param int $field_id Name of die media field
     * @return string HTML String with buttons
     */
    private static function getLinkPositionButtons($field_id)
    {
        $js_onclick_top = "moveREXLinklist('" . $field_id . "', 'top');return false;";
        $fields = '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_top . '" title="' . rex_i18n::msg('var_linklist_move_top') . '"><i class="rex-icon rex-icon-top"></i></a>';
        $js_onclick_up = "moveREXLinklist('" . $field_id . "', 'up');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_up . '" title="' . rex_i18n::msg('var_linklist_move_up') . '"><i class="rex-icon rex-icon-up"></i></a>';
        $js_onclick_down = "moveREXLinklist('" . $field_id . "', 'down');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_down . '" title="' . rex_i18n::msg('var_linklist_move_down') . '"><i class="rex-icon rex-icon-down"></i></a>';
        $js_onclick_bottom = "moveREXLinklist('" . $field_id . "', 'bottom');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_bottom . '" title="' . rex_i18n::msg('var_linklist_move_bottom') . '"><i class="rex-icon rex-icon-bottom"></i></a>';
        return $fields;
    }

    /**
     * Create a HTML String with Redaxo Media Buttons for opening Mediapool,
     * add, delete and view medias.
     * @param string|int $field_id Name of die media field
     * @param bool $isList true if field is a medialist field
     * @param string $filetypes comma separated list of filetypes
     * @param int $category_id comma separated list of filetypes
     * @return string HTML String with buttons
     */
    private static function getMediaManagingButtons($field_id, $isList = false, $filetypes = '', $category_id = 0)
    {
        $type_html = 'Media';
        if ($isList) {
            $type_html = 'Medialist';
        }
        $args = '';
        if ('' !== $filetypes) {
            $args .= '&args[types]='. $filetypes;
        }
        if ($category_id > 0) {
            $args .= '&rex_file_category='. $category_id;
        }
        $js_onclick_open = 'openREX' . $type_html . "('" . $field_id . "', '".$args."');return false;";
        $fields = '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_open . '" title="' . rex_i18n::msg('var_media_open') . '"><i class="rex-icon rex-icon-open-mediapool"></i></a>';
        $js_onclick_add = 'addREX' . $type_html . "('" . $field_id . "','".$args."');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_add . '" title="' . rex_i18n::msg('var_media_new') . '"><i class="rex-icon rex-icon-add-media"></i></a>';
        $js_onclick_delete = 'deleteREX' . $type_html . "('" . $field_id . "');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_delete . '" title="' . rex_i18n::msg('var_media_remove') . '"><i class="rex-icon rex-icon-delete-media"></i></a>';
        $js_onclick_view = 'viewREX' . $type_html . "('" . $field_id . "','".$args."');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_view . '" title="' . rex_i18n::msg('var_media_view') . '"><i class="rex-icon rex-icon-view-media"></i></a>';
        return $fields;
    }

    /**
     * Create a HTML String with Redaxo Media Buttons for managing the element
     * postition.
     * @param int $field_id Name of die media field
     * @return string HTML String with buttons
     */
    public static function getMediaPositionButtons($field_id)
    {
        $js_onclick_top = "moveREXMedialist('" . $field_id . "', 'top');return false;";
        $fields = '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_top . '" title="' . rex_i18n::msg('var_medialist_move_top') . '"><i class="rex-icon rex-icon-top"></i></a>';
        $js_onclick_up = "moveREXMedialist('" . $field_id . "', 'up');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_up . '" title="' . rex_i18n::msg('var_medialist_move_up') . '"><i class="rex-icon rex-icon-up"></i></a>';
        $js_onclick_down = "moveREXMedialist('" . $field_id . "', 'down');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_down . '" title="' . rex_i18n::msg('var_medialist_move_down') . '"><i class="rex-icon rex-icon-down"></i></a>';
        $js_onclick_bottom = "moveREXMedialist('" . $field_id . "', 'bottom');return false;";
        $fields .= '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_bottom . '" title="' . rex_i18n::msg('var_medialist_move_bottom') . '"><i class="rex-icon rex-icon-bottom"></i></a>';
        return $fields;
    }

    /**
     * Returns HTML controls for moving priority up and down in backend lists.
     * @param int $entry_id Dataset id
     * @param int $priority Current priority
     * @param int $max_priority Highest visible priority in current list
     * @param array<string, int|string> $page_params Additional page params to preserve current backend page context
     * @return string HTML string with current priority and up/down controls
     */
    public static function getPriorityButtons(int $entry_id, int $priority, int $max_priority, array $page_params = []): string
    {
        $buttons = '<div class="d2u-helper-priority-container">';
        $buttons .= '<span class="d2u-helper-priority-value">'. $priority .'</span>';
        $buttons .= '<div class="d2u-helper-priority-controls">';

        if ($priority > 1) {
            $buttons .= '<a href="'. self::getCurrentBackendPage(array_merge($page_params, ['func' => 'priority_up', 'entry_id' => $entry_id]), ['func', 'entry_id', 'message', 'message_type'], true) .'" '
                .'class="d2u-helper-priority-btn d2u-helper-priority-up" title="'. rex_i18n::msg('d2u_helper_priority_up') .'">'
                .'<i class="rex-icon rex-icon-up"></i>'
                .'</a>';
        }

        if ($priority < $max_priority) {
            $buttons .= '<a href="'. self::getCurrentBackendPage(array_merge($page_params, ['func' => 'priority_down', 'entry_id' => $entry_id]), ['func', 'entry_id', 'message', 'message_type'], true) .'" '
                .'class="d2u-helper-priority-btn d2u-helper-priority-down" title="'. rex_i18n::msg('d2u_helper_priority_down') .'">'
                .'<i class="rex-icon rex-icon-down"></i>'
                .'</a>';
        }

        $buttons .= '</div>';
        $buttons .= '</div>';

        return $buttons;
    }

    /**
     * Returns a backend action link for opening a frontend URL in a new tab.
     * @param string $url Frontend URL
     * @return string HTML string with external link action or empty string if URL is missing
     */
    public static function getFrontendLinkButton(string $url): string
    {
        $url = trim($url);
        if ('' === $url) {
            return '';
        }

        return '<a href="'. htmlspecialchars($url, ENT_QUOTES) .'" class="rex-link-expanded" target="_blank" rel="noopener noreferrer" '
            .'title="'. rex_i18n::msg('d2u_helper_open_frontend') .'" aria-label="'. rex_i18n::msg('d2u_helper_open_frontend') .'">'
            .'<i class="rex-icon fa-external-link"></i>'
            .'</a>';
    }

    /**
     * Validates a hex color string.
     * Accepts #RGB, #RRGGBB and #RRGGBBAA. Returns the lowercased hex string when valid,
     * otherwise the supplied default value (defaults to empty string).
     * @api
     */
    public static function sanitizeHexColor(mixed $value, string $default = ''): string
    {
        if (!is_string($value)) {
            return $default;
        }
        $value = trim($value);
        if ('' === $value) {
            return $default;
        }
        if (1 !== preg_match('/^#(?:[a-fA-F0-9]{3}|[a-fA-F0-9]{6}|[a-fA-F0-9]{8})$/', $value)) {
            return $default;
        }
        return strtolower($value);
    }

    /**
     * Returns a stable CSRF token id for the current backend page.
     * @param string $suffix Optional suffix for token separation on one page
     * @return string CSRF token id
     */
    public static function getPageCsrfTokenId(string $suffix = ''): string
    {
        $page = rex_request('page', 'string');
        if ('' === $page) {
            $page = 'backend';
        }

        $tokenId = 'd2u_helper_'. str_replace(['/', '.'], '_', $page);
        if ('' !== $suffix) {
            $tokenId .= '_'. preg_replace('/[^a-z0-9_\-]/i', '_', $suffix);
        }

        return $tokenId;
    }

    /**
     * Returns the CSRF token object for the current backend page.
     * @param string $suffix Optional suffix for token separation on one page
     * @return rex_csrf_token CSRF token instance
     */
    public static function getPageCsrfToken(string $suffix = ''): rex_csrf_token
    {
        return rex_csrf_token::factory(self::getPageCsrfTokenId($suffix));
    }

    /**
     * Returns the hidden CSRF field for the current backend page.
     * @param string $suffix Optional suffix for token separation on one page
     * @return string Hidden input field markup
     */
    public static function getPageCsrfHiddenField(string $suffix = ''): string
    {
        return self::getPageCsrfToken($suffix)->getHiddenField();
    }

    /**
     * Returns the current backend page URL while preserving the current query parameters.
     * @param array<string, int|string> $params Params that should override current query values
     * @param string[] $removeParams Params that should always be removed from the current query first
     * @param bool|string $addCsrfToken false for none, true for current page token, string for custom token id
     * @return string Current backend page URL with preserved query parameters
     */
    public static function getCurrentBackendPage(array $params = [], array $removeParams = [], bool|string $addCsrfToken = false): string
    {
        $queryString = rex_request::server('QUERY_STRING', 'string');
        $currentParams = [];
        if ('' !== $queryString) {
            parse_str($queryString, $currentParams);
        }

        foreach ($removeParams as $removeParam) {
            unset($currentParams[$removeParam]);
        }

        if (false !== $addCsrfToken) {
            $tokenId = true === $addCsrfToken ? self::getPageCsrfTokenId() : $addCsrfToken;
            $currentParams = array_merge($currentParams, rex_csrf_token::factory($tokenId)->getUrlParams());
        }

        return rex_url::currentBackendPage(array_merge($currentParams, $params), false);
    }

    /**
     * @api
     * Builds a single translation helper list item (`<li>`) for the translation
     * helper page. It contains the edit link and, when AI translation is
     * available, an inline trigger that translates this object via ai_platform.
     *
     * The addon stays responsible for WHICH objects are listed and for the edit
     * URL; the data attributes let the central translation helper JS call the
     * D2U_HELPER_TRANSLATE_OBJECT extension point for exactly this object.
     * @param string $addon Addon key that owns the object (e.g. 'd2u_news')
     * @param string $type Model identifier inside the addon (e.g. 'news')
     * @param int $id Object id
     * @param string $name Human readable object name (shown as link text)
     * @param string $editUrl Backend edit URL for the object
     * @return string HTML `<li>` element
     */
    public static function getTranslationItem(string $addon, string $type, int $id, string $name, string $editUrl): string
    {
        $li = '<li class="d2u-translation-item" data-addon="'. rex_escape($addon) .'" data-type="'. rex_escape($type) .'" data-id="'. $id .'">';
        $li .= '<a href="'. $editUrl .'">'. rex_escape($name) .'</a>';
        if (AiTranslationHelper::isAvailable()) {
            $label = rex_i18n::msg('d2u_helper_translations_ai_translate');
            $li .= ' <a href="#" class="d2u-translate-trigger" title="'. rex_escape($label) .'" aria-label="'. rex_escape($label) .'"><i class="rex-icon fa-language"></i></a>';
            $li .= ' <span class="d2u-translate-status" aria-live="polite"></span>';
        }
        $li .= '</li>';
        return $li;
    }

    /**
     * Get available WYSIWYG Editor.
     * @return string[] WYSIWYG editor classes
     */
    public static function getWYSIWYGEditors()
    {
        $options_editor = [];
        if (rex_addon::get('cke5')->isAvailable()) {
            $cke5_profiles = \Cke5\Creator\Cke5ProfilesApi::getAllProfiles();  /** @phpstan-ignore-line */
            if (is_array($cke5_profiles)) {
                foreach ($cke5_profiles as $cke5_profile) {
                    if (is_array($cke5_profile) && array_key_exists('name', $cke5_profile)) {
                        $options_editor['cke5-editor_'. $cke5_profile['name']] = rex_i18n::msg('cke5_title') .' - '. $cke5_profile['name'];
                    }
                }
            }
        }
        if (rex_addon::get('redactor')->isAvailable()) {
            $result = rex_sql::factory();
            $result->setQuery('SELECT `id`, `name` FROM `'. \rex::getTable('redactor_profile') .'` ORDER BY `name` ASC');
            foreach ($result as $profile) {
                $options_editor['redactor-editor--'. $profile->getValue('name')] = rex_i18n::msg('redactor_title') .' - '. $profile->getValue('name');
            }
        }
        if (rex_addon::get('tinymce')->isAvailable()) {
            $tinymce_profiles = \FriendsOfRedaxo\TinyMCE\Handler\Database::getAllProfiles();
            if (is_array($tinymce_profiles)) {
                foreach ($tinymce_profiles as $profile_infos) {
                    $options_editor['tinymce_'. $profile_infos['name']] = rex_i18n::msg('tinymce_title') .' - '. $profile_infos['name'];
                }
            }
        }
        return $options_editor;
    }

    /**
     * Get users choice WYSIWYG Editor class.
     * @param string|null $tinyProfile Optional TinyMCE profile name. If set and TinyMCE is the
     * active editor, this profile overrides the configured default profile.
     * @return string WYSIWYG editor classes
     */
    public static function getWYSIWYGEditorClass(?string $tinyProfile = null)
    {
        $wysiwyg_class = '';
        if (str_contains((string) rex_config::get('d2u_helper', 'editor'), 'tinymce') && rex_addon::get('tinymce') instanceof rex_addon && rex_addon::get('tinymce')->isAvailable()) {
            $tinymce_profiles = \FriendsOfRedaxo\TinyMCE\Handler\Database::getAllProfiles();
            // Requested profile is only honored if it actually exists, otherwise fall back to default
            $requestedExists = false;
            if (null !== $tinyProfile && '' !== $tinyProfile && is_array($tinymce_profiles)) {
                foreach ($tinymce_profiles as $profile_infos) {
                    if (($profile_infos['name'] ?? null) === $tinyProfile) {
                        $requestedExists = true;
                        break;
                    }
                }
            }
            if ($requestedExists) {
                $wysiwyg_class = ' tiny-editor" data-profile="'. $tinyProfile;
            } else {
                $wysiwyg_class = ' tiny-editor" data-profile="default';
                if (is_array($tinymce_profiles)) {
                    foreach ($tinymce_profiles as $profile_infos) {
                        if (rex_config::get('d2u_helper', 'editor') === 'tinymce_'. $profile_infos['name']) {
                            $wysiwyg_class = ' tiny-editor" data-profile="'. $profile_infos['name'];
                            break;
                        }
                    }
                }
            }
        } elseif (str_contains((string) rex_config::get('d2u_helper', 'editor'), 'redactor-editor--') && rex_addon::get('redactor')->isAvailable()) {
            $wysiwyg_class = ' '. rex_config::get('d2u_helper', 'editor');
        } elseif (str_contains((string) rex_config::get('d2u_helper', 'editor'), 'cke5-editor') && rex_addon::get('cke5')->isAvailable()) {
            $wysiwyg_class = ' cke5-editor" data-lang="'. \Cke5\Utils\Cke5Lang::getUserLang(); /** @phpstan-ignore-line */
            $cke5_profiles = \Cke5\Creator\Cke5ProfilesApi::getAllProfiles();  /** @phpstan-ignore-line */
            if (is_array($cke5_profiles)) {
                foreach ($cke5_profiles as $cke5_profile) {
                    if (is_array($cke5_profile) && array_key_exists('name', $cke5_profile) && rex_config::get('d2u_helper', 'editor') === 'cke5-editor_'. $cke5_profile['name']) {
                        $wysiwyg_class = ' cke5-editor" data-profile="'. $cke5_profile['name'] .'" data-lang="'. \Cke5\Utils\Cke5Lang::getUserLang() .'" data-content-lang="'. \Cke5\Utils\Cke5Lang::getUserLang(); /** @phpstan-ignore-line */
                        break;
                    }
                }
            }
        }

        return $wysiwyg_class;
    }

    /**
     * Returns CSS for D2U specific forms.
     * @return string HTML String with css tag
     */
    public static function getCSS()
    {
        $css =
'<style>
	input[type="radio"], input[type="checkbox"] {
		width: auto;
	}
	/* Slide fieldsets*/
	div.panel-body legend {
		background: transparent url("' . rex_addon::get('d2u_helper')->getAssetsUrl('arrows.png') . '") no-repeat 0px 7px;
		padding-left: 19px;
	}
	div.panel-body legend.open {
		background-position: 0px -36px;
	}
	.panel-body-wrapper.slide {
		display: none;
	}
	input:invalid, select:invalid, textarea:invalid {
		background-color: pink;
	}
</style>';
        return $css;
    }

    /**
     * Returns JS for D2U specific forms.
     * @return string HTML String with js tag
     */
    public static function getJS()
    {
        $js =
"<script>
	// Hide or show detail fields of languages
	function toggleClangDetailsView(clang_id) {
		if ($(\"select[name='form[lang][\" + clang_id + \"][translation_needs_update]']\").val() === 'delete') {
			$('#details_clang_' + clang_id).slideUp();
		}
		else {
			$('#details_clang_' + clang_id).slideDown();
		};
	}

	// slide fieldsets
	jQuery(document).ready(function($) {
		$('legend').click(function(e) {
			$(this).toggleClass('open');
			$(this).next('.panel-body-wrapper.slide').slideToggle();
		});
	});
	// Open all fieldsets when save was clicked for being able to focus required fields
	$('button[type=submit]').click(function() {
		$('legend').each(function() {
			if(!$(this).hasClass('open')) {
				$(this).addClass('open');
				$(this).next('.panel-body-wrapper.slide').slideToggle();
			}
		});
		return true;
	});
</script>";
        return $js;
    }

    /**
     * Opens all D2U specific fieldsets.
     * @return string HTML String with js tag
     */
    public static function getJSOpenAll()
    {
        $js =
"<script>
	$('legend').each(function() {
		$(this).addClass('open');
		$(this).next('.panel-body-wrapper.slide').slideToggle();
	});
</script>";
        return $js;
    }

    /**
     * Prints a checkbox field.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname input field name
     * @param string $value field value
     * @param bool $checked true if checked
     * @param bool $readonly true if field should have readonly attribute
     */
    public static function form_checkbox($message_id, $fieldname, $value, $checked = false, $readonly = false): void
    {
        echo '<dl class="rex-form-group form-group" id="'. $fieldname .'">';
        echo '<dt><input class="form-control d2u_helper_toggle" type="checkbox" name="' . $fieldname . '" value="' . $value . '"'
            .($checked ? ' checked="checked"' : '') . ($readonly ? ' disabled' : '') .' />';
        if ($readonly && $checked) {
            echo '<input type="hidden" name="'. $fieldname .'" value="' . $value . '">';
        }
        echo '</dt>';
        echo '<dd><label>' . rex_i18n::msg($message_id) . '</label></dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an infotext.
     * @param string $message_id rex_i18n message id for the info text
     * @param string $fieldname input field name
     */
    public static function form_infotext($message_id, $fieldname): void
    {
        echo '<dl class="rex-form-group form-group" id="'. $fieldname .'">';
        echo '<dt><label></label></dt>';
        echo '<dd>' . htmlspecialchars_decode(rex_i18n::msg($message_id)) . '</dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an input field.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname input field name
     * @param string|int $value field value
     * @param bool $required true if field should have required attribute
     * @param bool $readonly true if field should have readonly attribute
     * @param string $type HTML5 input type, e.g. text, number or email
     */
    public static function form_input($message_id, $fieldname, $value, $required = false, $readonly = false, $type = 'text'): void
    {
        $field_id = str_replace('[', '-', str_replace(']', '', $fieldname));
        echo '<dl class="rex-form-group form-group" id="'. $fieldname .'">';
        $label = '<label>' . rex_i18n::msg($message_id) . '</label>';
        $input = '';
        if ('color' === $type) {
            $input .= '<input class="form-control d2u_helper_color_text" type="text" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" '
                . 'value="' . rex_escape((string) $value, 'html_attr') . '" id="text-' . $field_id . '" onChange="document.getElementById(\'color-' . $field_id . '\').value = this.value">';
        }
        $input .= '<input class="form-control'. ('color' === $type ? ' d2u_helper_color' : '') .'" type="' . $type . '" name="' . $fieldname . '" id="color-' . $field_id . '" value="' . rex_escape((string) $value, 'html_attr') . '"';
        if ($required && true !== $readonly) {
            $input .= ' required';
        }
        if ($readonly) {
            $input .= ' readonly';
        }
        if ('color' === $type || 'number' === $type) {
            $input .= ' style="max-width: 150px;"';
        }
        if ('color' === $type) {
            // Only color fields have a mirrored text-<field_id> input to sync to.
            // number fields do not, so adding this onChange there referenced a
            // non-existent element and threw a TypeError on every change.
            $input .= ' onChange="document.getElementById(\'text-' . $field_id . '\').value = this.value"';
        }
        if ('date' === $type) {
            $input .= ' placeholder="Format: JJJJ-MM-TT"';
        }
        $input .= '/>';
        echo '<dt>'. ('color' === $type ? $input : $label) .'</dt>';
        echo '<dd'. ('color' === $type ? ' class="d2u_helper_color_desc"' : '') .'>'. ('color' === $type ? $label : $input) .'</dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with two color input fields side by side (light and dark mode).
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname_light input field name for the light mode color
     * @param string $value_light current value of the light mode color
     * @param string $fieldname_dark input field name for the dark mode color
     * @param string $value_dark current value of the dark mode color
     * @param bool $allow_empty true if empty values should be preserved instead of forcing a color picker default
     */
    public static function form_input_color_pair($message_id, $fieldname_light, $value_light, $fieldname_dark, $value_dark, bool $allow_empty = false): void
    {
        $field_id_light = str_replace('[', '-', str_replace(']', '', $fieldname_light));
        $field_id_dark = str_replace('[', '-', str_replace(']', '', $fieldname_dark));
        $picker_value_light = '' !== (string) $value_light ? (string) $value_light : '#ffffff';
        $picker_value_dark = '' !== (string) $value_dark ? (string) $value_dark : '#000000';
        $fieldname_light_picker = $allow_empty ? '' : $fieldname_light;
        $fieldname_dark_picker = $allow_empty ? '' : $fieldname_dark;

        echo '<dl class="rex-form-group form-group" id="'. $fieldname_light .'">';
        echo '<dt>';
        echo '<table class="d2u_helper_color_pair_table">';

        // Light mode row
        echo '<tr>';
        echo '<td class="d2u_helper_color_pair_icon_cell"><i class="fa fa-sun-o"></i></td>';
        echo '<td><input class="form-control d2u_helper_color_text" type="text"'. ($allow_empty ? ' name="'. $fieldname_light . '"' : '') .' pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" '
            . 'value="' . rex_escape((string) $picker_value_light, 'html_attr') . '" id="text-' . $field_id_light . '" onChange="document.getElementById(\'color-' . $field_id_light . '\').value = this.value"></td>';
        echo '<td><input class="form-control d2u_helper_color" type="color"'. ('' !== $fieldname_light_picker ? ' name="' . $fieldname_light_picker . '"' : '') .' id="color-' . $field_id_light . '" value="' . rex_escape((string) $picker_value_light, 'html_attr') . '"'
            . ' onChange="document.getElementById(\'text-' . $field_id_light . '\').value = this.value" /></td>';
        echo '</tr>';

        // Dark mode row
        echo '<tr>';
        echo '<td class="d2u_helper_color_pair_icon_cell"><i class="fa fa-moon-o"></i></td>';
        echo '<td><input class="form-control d2u_helper_color_text" type="text"'. ($allow_empty ? ' name="'. $fieldname_dark . '"' : '') .' pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" '
            . 'value="' . rex_escape((string) $picker_value_dark, 'html_attr') . '" id="text-' . $field_id_dark . '" onChange="document.getElementById(\'color-' . $field_id_dark . '\').value = this.value"></td>';
        echo '<td><input class="form-control d2u_helper_color" type="color"'. ('' !== $fieldname_dark_picker ? ' name="' . $fieldname_dark_picker . '"' : '') .' id="color-' . $field_id_dark . '" value="' . rex_escape((string) $picker_value_dark, 'html_attr') . '"'
            . ' onChange="document.getElementById(\'text-' . $field_id_dark . '\').value = this.value" /></td>';
        echo '</tr>';

        echo '</table>';
        echo '</dt>';
        echo '<dd class="d2u_helper_color_desc"><label>' . rex_i18n::msg($message_id) . '</label><br><small>' . rex_i18n::msg('d2u_helper_settings_color_darkmode_info') . '</small></dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an link map field.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname input field name (without REX_LINK_NAME part)
     * @param int $article_id ID of the selected article
     * @param int $clang_id ID of the selected language
     * @param bool $readonly true if field should have readonly attribute
     */
    public static function form_linkfield($message_id, $fieldname, $article_id, $clang_id, $readonly = false): void
    {
        if (!in_array($clang_id, rex_clang::getAllIds(), true)) {
            $clang_id = rex_clang::getStartId();
        }
        echo '<dl class="rex-form-group form-group" id="LINK_'. $fieldname .'">';
        echo '<dt><label>' . rex_i18n::msg($message_id) . '</label></dt>';
        echo '<dd><div class="input-group">';
        $article = rex_article::get($article_id, $clang_id);
        $article_name = $article instanceof rex_article ? $article->getValue('name') .'['. $article_id .']' : '';
        echo '<input class="form-control" type="text" name="REX_LINK_NAME[' . $fieldname . ']" value="' . rex_escape($article_name, 'html_attr') .'" id="REX_LINK_' . $fieldname . '_NAME" readonly="readonly">';
        echo '<input type="hidden" name="REX_INPUT_LINK[' . $fieldname . ']" id="REX_LINK_' . $fieldname . '" value="' . $article_id . '">';
        echo '<span class="input-group-btn">';
        if (!$readonly) {
            $js_onclick_open = "openLinkMap('REX_LINK_" . $fieldname . "', '&category_id=" . $article_id . '&clang=' . $clang_id . "');return false;";
            echo '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_open . '" title="' . rex_i18n::msg('var_link_open') . '"><i class="rex-icon rex-icon-open-linkmap"></i></a>';
            $js_onclick_delete = "deleteREXLink('" . $fieldname . "');return false;";
            echo '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_delete . '" title="' . rex_i18n::msg('var_link_delete') . '"><i class="rex-icon rex-icon-delete-link"></i></a>';
        }
        echo '</span>';
        echo '</div><div class="rex-js-media-preview"></div></dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an link map list field.
     * @param string $message_id rex_i18n message id for the label text
     * @param int $fieldnumber input field name (without REX_MEDIALIST_SELECT part)
     * @param int[] $article_ids ID of the selected articles
     * @param int $clang_id ID of the selected language
     * @param bool $readonly true if field should have readonly attribute
     */
    public static function form_linklistfield($message_id, $fieldnumber, $article_ids, $clang_id, $readonly = false): void
    {
        echo '<dl class="rex-form-group form-group" id="LINKLIST_'. $fieldnumber .'">';
        echo '<dt><label>' . rex_i18n::msg($message_id) . '</label></dt>';
        echo '<dd><div class="input-group">';
        echo '<select class="form-control" name="REX_LINKLIST_SELECT[' . $fieldnumber . ']" id="REX_LINKLIST_SELECT_' . $fieldnumber . '" size="10" style="margin: 0">';
        foreach ($article_ids as $article_id) {
            $article = rex_article::get($article_id, $clang_id);
            if ($article instanceof rex_article) {
                echo '<option value="'. $article_id .'">'. rex_escape((string) $article->getValue('name')) .' ['. $article_id .']</option>';
            }
        }
        echo '</select>';
        echo '<input type="hidden" name="REX_INPUT_LINKLIST[' . $fieldnumber . ']" id="REX_LINKLIST_' . $fieldnumber . '" value="' . implode(',', $article_ids) . '">';
        echo '<span class="input-group-addon"><div class="btn-group-vertical">';
        if (!$readonly) {
            echo self::getLinkPositionButtons($fieldnumber);
            echo '</div>';
            echo '<div class="btn-group-vertical">';
            $js_onclick_open = 'openREXLinklist(' . $fieldnumber . ", '&clang=" . $clang_id . "');return false;";
            echo '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_open . '" title="' . rex_i18n::msg('var_link_open') . '"><i class="rex-icon rex-icon-open-linkmap"></i></a>';
            $js_onclick_delete = 'deleteREXLinklist(' . $fieldnumber . ');return false;';
            echo '<a href="#" class="btn btn-popup" onclick="' . $js_onclick_delete . '" title="' . rex_i18n::msg('var_link_delete') . '"><i class="rex-icon rex-icon-delete-link"></i></a>';
        }
        echo '</div></span>';
        echo '</div><div class="rex-js-media-preview"></div></dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an media input field.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname input field name (without REX_INPUT_MEDIA part)
     * @param string $value field value
     * @param bool $readonly true if field should have readonly attribute
     * @param string $filetypes for allowed filetypes
     * @param int $category_id for default media-category
     * @param string $icon_html optional HTML icon prefix for the label (e.g. '<i class="fa fa-sun-o"></i>')
     */
    public static function form_mediafield($message_id, $fieldname, $value, $readonly = false, $filetypes = '', $category_id = 0, $icon_html = ''): void
    {
        $filetypes = strtolower(str_replace(' ', '', $filetypes));
        $label_prefix = '' !== $icon_html ? $icon_html . ' ' : '';
        echo '<dl class="rex-form-group form-group" id="MEDIA_'. $fieldname .'">';
        echo '<dt><label>' . $label_prefix . rex_i18n::msg($message_id) . '</label></dt>';
        echo '<dd><div class="input-group">';
        echo '<input class="form-control" type="text" name="REX_INPUT_MEDIA[' . $fieldname . ']" value="' . rex_escape($value, 'html_attr') . '" id="REX_MEDIA_' . $fieldname . '" readonly="readonly">';
        echo '<span class="input-group-btn">';
        if (!$readonly) {
            echo self::getMediaManagingButtons($fieldname, false, $filetypes, $category_id);
        }
        echo '</span>';
        echo '</div><div class="rex-js-media-preview"></div></dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an medialist input field.
     * @param string $message_id rex_i18n message id for the label text
     * @param int $fieldnumber input field name (without REX_MEDIALIST_SELECT part)
     * @param string[] $values field values
     * @param bool $readonly true if field should have readonly attribute
     */
    public static function form_imagelistfield($message_id, $fieldnumber, $values, $readonly = false): void
    {
        echo '<dl class="rex-form-group form-group" id="MEDIALIST_'. $fieldnumber .'">';
        echo '<dt><label>' . rex_i18n::msg($message_id) . '</label></dt>';
        echo '<dd>';
        echo '<div class="rex-js-widget custom-imglist rex-js-widget-imglist" data-params="&args[types]=gif,jpg,jpeg,png,svg,tif,tiff,webp" data-widget-id="'. $fieldnumber .'">';
        echo '<div class="input-group">';
        echo '<ul class="form-control thumbnail-list ui-sortable" id="REX_IMGLIST_'. $fieldnumber .'">';
        for($i = 0; $i < count($values); $i++) {
            $value_attr = rex_escape($values[$i], 'html_attr');
            // SVG cannot be rasterized by the media manager preview effect (GD/Imagick),
            // which yields a broken image after save. Serve the original file for SVG; it
            // scales natively to the thumbnail size via CSS.
            $thumb_src = 'svg' === strtolower((string) pathinfo($values[$i], PATHINFO_EXTENSION))
                ? rex_url::media($values[$i])
                : rex_media_manager::getUrl('rex_medialistbutton_preview', $values[$i]);
            echo '<li data-key="'. $i .'" value="'. $value_attr .'" data-value="'. $value_attr .'">';
            echo '<img class="thumbnail" src="'. rex_escape($thumb_src, 'html_attr').'" title="'. $value_attr .'"></img>';
            echo '</li>';
        }
        echo '</ul>';
        echo '<select class="form-control" id="REX_MEDIALIST_SELECT_'. $fieldnumber .'" name="REX_MEDIALIST_SELECT['. $fieldnumber .']" size="10">';
        for($i = 0; $i < count($values); $i++) {
            echo '<option data-key="'. $i .'" value="'. rex_escape($values[$i], 'html_attr') .'" >'. rex_escape($values[$i]) .'</option>';
        }
        echo '</select>';
        echo '<input id="REX_MEDIALIST_'. $fieldnumber .'" name="REX_INPUT_MEDIALIST['. $fieldnumber .']" type="hidden" value="'. implode(',', $values).'"></input>';
        if (!$readonly) {
            echo '<span class="input-group-addon">';
            echo '<div class="btn-group-vertical">';
            echo '<a class="btn btn-popup open" href="#" title="'. rex_i18n::msg('var_media_open') .'"><i class="rex-icon rex-icon-open-mediapool"></i></a>';
            echo '<a class="btn btn-popup add" href="#" title="' . rex_i18n::msg('var_media_new') . '"><i class="rex-icon rex-icon-add-media"></i></a>';
            echo '<a class="btn btn-popup delete" href="#" title="' . rex_i18n::msg('var_media_remove') . '"><i class="rex-icon rex-icon-delete-media"></i></a>';
            echo '<a class="btn btn-popup view" href="#" title="' . rex_i18n::msg('var_media_view') . '"><i class="rex-icon rex-icon-view-media"></i></a>';
            echo '</div>';
            echo '</span>';
        }
        echo '</div>';
        echo '</dd>';
        echo '</dl>';
    }

    /**
     * Prints a row with an medialist input field.
     * @param string $message_id rex_i18n message id for the label text
     * @param int $fieldnumber input field name (without REX_MEDIALIST_SELECT part)
     * @param string[] $values field values
     * @param bool $readonly true if field should have readonly attribute
     */
    public static function form_medialistfield($message_id, $fieldnumber, $values, $readonly = false): void
    {
        echo '<dl class="rex-form-group form-group" id="MEDIALIST_'. $fieldnumber .'">';
        echo '<dt><label>' . rex_i18n::msg($message_id) . '</label></dt>';
        echo '<dd><div class="input-group">';
        echo '<select class="form-control" name="REX_MEDIALIST_SELECT[' . $fieldnumber . ']" id="REX_MEDIALIST_SELECT_' . $fieldnumber . '" size="7" style="margin: 0">';
        foreach ($values as $value) {
            echo '<option value="' . rex_escape($value, 'html_attr') . '">' . rex_escape($value) . '</option>';
        }
        echo '</select>';
        echo '<input type="hidden" name="REX_INPUT_MEDIALIST[' . $fieldnumber . ']" id="REX_MEDIALIST_' . $fieldnumber . '" value="' . implode(',', $values) . '">';
        echo '<span class="input-group-addon">';
        if (!$readonly) {
            echo '<div class="btn-group-vertical">' . self::getMediaPositionButtons($fieldnumber) . '</div>';
            echo '<div class="btn-group-vertical">' . self::getMediaManagingButtons($fieldnumber, true) . '</div>';
        }
        echo '</span>';
        echo '</div><div class="rex-js-media-preview"></div></dd>';
        echo '</dl>';
    }

    /**
     * Prints a select field.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname Select field name
     * @param array<string|int, string|int>|array<string|int, string|int> $values field values
     * @param array<string|int, string|int>|array<string|int, string|int> $selected_values Preselected value
     * @param int $size Size of the select field (parameter is no more used)
     * @param bool $multiple true if multiple selections are allowed
     * @param bool $readonly true if field should have readonly attribute
     * @param string $icon_html optional HTML icon prefix for the label
     * @param string $description_text optional description rendered below the label
     */
    public static function form_select($message_id, $fieldname, $values, $selected_values = [], $size = 1, $multiple = false, $readonly = false, $icon_html = '', $description_text = ''): void
    {
        $label_prefix = '' !== $icon_html ? $icon_html . ' ' : '';
        $description = '' !== $description_text ? '<br><small>' . rex_escape($description_text) . '</small>' : '';
        echo '<dl class="rex-form-group form-group" id="'. $fieldname .'">';
        echo '<dt><label>' . $label_prefix . rex_i18n::msg($message_id) . $description . '</label></dt>';
        echo '<dd>';
        $multiple_attr = $multiple ? ' multiple="multiple"' : '';
        if ($readonly) {
            // Submit array
            foreach ($selected_values as $selected_value) {
                echo '<input type="hidden" name="'. rex_escape($fieldname, 'html_attr') .'" value="'. rex_escape((string) $selected_value, 'html_attr') .'">';
            }
            echo '<select class="form-control selectpicker" name="disabled" disabled '. $multiple_attr .'>';
        } else {
            echo '<select class="form-control selectpicker" name="'. rex_escape($fieldname, 'html_attr') . '" '. $multiple_attr .'>';
        }
        foreach ($values as $key => $value) {
            $selected = '';
            if (in_array($key, $selected_values, true)) {
                $selected = ' selected="selected"';
            }
            echo '<option value="' . rex_escape((string) $key, 'html_attr') . '"' . $selected . '>' . rex_escape((string) $value) . '</option>';
        }
        echo '</select>';
        echo '</dl>';
    }

    /**
     * Prints a row with an textare.
     * @param string $message_id rex_i18n message id for the label text
     * @param string $fieldname textarea field name
     * @param string $value textarea value
     * @param int $rows Number rows
     * @param bool $required true if field should have required attribute. If
     * $use_wysiwyg is true, $required is automatically false
     * @param bool $readonly true if field should have readonly attribute
     * @param bool $use_wysiwyg Use WYSIWYG Editor
     * @param string|null $tinyProfile Optional TinyMCE profile name (overrides default when TinyMCE is active)
     * @param string|null $notice Optional notice shown directly below the label (useful when a WYSIWYG editor pushes a following note far down)
     */
    public static function form_textarea($message_id, $fieldname, $value, $rows = 5, $required = false, $readonly = false, $use_wysiwyg = true, ?string $tinyProfile = null, ?string $notice = null): void
    {
        echo '<dl class="rex-form-group form-group" id="'. $fieldname .'">';
        echo '<dt><label>' . rex_i18n::msg($message_id) . '</label>';
        if (null !== $notice && '' !== $notice) {
            echo '<p class="rex-note" style="font-weight: normal;">'. $notice .'</p>';
        }
        echo '</dt>';
        $wysiwyg_class = ' ';
        if ($use_wysiwyg) {
            $wysiwyg_class .= self::getWYSIWYGEditorClass($tinyProfile);
        }
        if ($readonly) {
            echo '<dd><div class="form-control" style="height: 100px;overflow-y: scroll">'. $value .'</div>'
                . '<input type="hidden" name="' . $fieldname . '" value="'. rex_escape((string) $value, 'html_attr') .'"></dd>';
        } else {
            echo '<dd><textarea cols="1" rows="' . $rows . '" class="form-control' . $wysiwyg_class . '" name="' . $fieldname . '" data-lang="de"';
            // Required can only be activated if WYSIWYG Editor is not activated
            if ($required && !$use_wysiwyg) {
                echo ' required';
            }
            echo '>' . $value . '</textarea></dd>';
        }
        echo '</dl>';
    }

    /**
     * Regenerates cache of URL addon.
     * @param string $namespace Profile namespace, if URLs for only one profile
     * should be generated. This works only for url Addon Version >=2. If
     * namespace does not exist, nothing happens.
     */
    public static function generateUrlCache($namespace = ''): void
    {
        if (\rex_addon::get('url')->isAvailable() && \rex_version::compare(\rex_addon::get('url')->getVersion(), '2.0', '>=')) {
            // Delete url addon cache file
            \Url\Cache::deleteProfiles();
            // Read profile
            $profiles = '' !== $namespace ? \Url\Profile::getByNamespace($namespace) : \Url\Profile::getAll();
            foreach ($profiles as $profile) {
                // generate URLs
                $profile->deleteUrls();
                $profile->buildUrls();
            }
        }
    }

    /**
     * Get mediapool new filename by old filename.
     * @param string $old_filename Old media filename before import into mediapool
     * @return string filename used in mediapool, if not found, empty string is returned
     */
    public static function getMediapoolFilename($old_filename)
    {
        $query = 'SELECT filename FROM `'. \rex::getTablePrefix() .'media` '
            . 'WHERE originalname = :name';
        $result = \rex_sql::factory();
        $result->setQuery($query, ['name' => $old_filename]);

        if ($result->getRows() > 0) {
            return (string) $result->getValue('filename');
        }

        return '';
    }

    /**
     * Updates url addon scheme article id.
     * @param string $table_name Table/view name (version 1.x) or namespace (version 2.x) used for url scheme. Parameter is used as identifier.
     * @param int $article_id Redaxo article id
     */
    public static function update_url_scheme($table_name, $article_id): void
    {
        if (rex_addon::get('url')->isAvailable() && rex_version::compare(\rex_addon::get('url')->getVersion(), '2.0', '>=')) {
            $sql = rex_sql::factory();
            $likePattern = '%'. addcslashes($table_name, '\\%_');
            // url version 2.x
            $query = 'UPDATE `'. \rex::getTablePrefix() .'url_generator_profile` SET `article_id` = :article_id '
                .'WHERE `table_name` LIKE :pattern';
            $sql->setQuery($query, ['article_id' => (int) $article_id, 'pattern' => $likePattern]);
            $query = 'SELECT namespace FROM  `'. \rex::getTablePrefix() .'url_generator_profile` '
                .'WHERE `table_name` LIKE :pattern';
            $sql->setQuery($query, ['pattern' => $likePattern]);
            if ($sql->getRows() > 0) {
                self::generateUrlCache((string) $sql->getValue('namespace'));
            }
        }
    }
}