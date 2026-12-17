<?php

namespace TobiasKrais\D2UHelper;

use rex_addon;
use rex_addon_interface;
use rex_config;
use rex_i18n;
use rex_request;
use rex_select;
use rex_sql;
use rex_url;
use rex_view;

/**
 * @api
 * Class managing templates published by www.design-to-use.de.
 *
 * @author Tobias Krais
 */
class TemplateManager
{
    /**
     * Folder where templates can be found.
     */
    public const TEMPLATE_FOLDER = 'templates/';

    /** @var array<\TobiasKrais\D2UHelper\Template> Array with D2U templates */
    public array $d2u_templates = [];

    /**
     * @var string Folder within addon, in which templates can be found. Trailing
     * slash must be included.
     */
    public string $template_folder = '';

    /** @var rex_addon_interface Redaxo Addon template belongs to */
    private rex_addon_interface $template_addon;

    /**
     * Constructor. Sets values. The path that is constructed is during addon
     * update the path of the new addon folder. Otherwise the normal addon path.
     * @param array<\TobiasKrais\D2UHelper\Template> $d2u_templates Array with D2U templates
     * @param string $template_folder Folder, in which templates can be found.
     * Trailing slash must be included. Default is \TobiasKrais\D2UHelper\TemplateManager::TEMPLATE_FOLDER.
     * @param string $addon_key Redaxo Addon name template belongs to, default "d2u_helper"
     */
    public function __construct($d2u_templates, $template_folder = '', $addon_key = 'd2u_helper')
    {
        $template_folder = '' !== $template_folder ? $template_folder : self::TEMPLATE_FOLDER;
        $this->template_addon = rex_addon::get($addon_key);
        $this->template_folder = $this->template_addon->getPath($template_folder);
        // Path during addon update
        $temp_update_folder = $this->template_addon->getPath('../.new.' . $addon_key . '/' . $template_folder);
        if (file_exists($temp_update_folder)) {
            $this->template_folder = $temp_update_folder;
        }

        for ($i = 0; $i < count($d2u_templates); ++$i) {
            $d2u_template = $d2u_templates[$i];
            $d2u_template->initRedaxoContext($this->template_addon, $this->template_folder);
            $this->d2u_templates[$i] = $d2u_template;
        }
    }

    /**
     * Perform pending template updates.
     */
    public function autoupdate(): void
    {
        foreach ($this->d2u_templates as $template) {
            // Only check autoupdate, not if update is needed. That would not work during addon update
            if ($template->isAutoupdateActivated() && $template->canBeInstalled()) {
                $template->install();
            }
        }
        rex_delete_cache();
    }

    /**
     * Performs actions offerd in manager list function.
     * @param string $d2u_template_id D2U Template ID
     * @param string $function Possible values: autoupdate
     * @param int $paired_template_id Redaxo template ID
     */
    public function doActions($d2u_template_id, $function, $paired_template_id): void
    {
        // Form actions
        for ($i = 0; $i < count($this->d2u_templates); ++$i) {
            $template = $this->d2u_templates[$i];
            if ($template->getD2UId() === $d2u_template_id) {
                if ('autoupdate' === $function) {
                    if ($template->isAutoupdateActivated()) {
                        $template->disableAutoupdate();
                        echo rex_view::success($template->getD2UId() .' '. $template->getName() .': '. rex_i18n::msg('d2u_helper_autoupdate_deactivated'));
                    } else {
                        if (!$template->canBeInstalled()) {
                            echo rex_view::warning($template->getD2UId() .' '. $template->getName() .': Sprog addon is required for installation.');
                            break;
                        }
                        $template->activateAutoupdate();
                        echo rex_view::success($template->getD2UId() .' '. $template->getName() .': '. rex_i18n::msg('d2u_helper_autoupdate_activated'));
                    }
                } elseif ('unlink' === $function) {
                    $template->unlink();
                    $this->d2u_templates[$i] = $template;
                    echo rex_view::success($template->getD2UId() .' '. $template->getName() .': '. rex_i18n::msg('d2u_helper_templates_pair_unlinked'));
                } else {
                    if (!$template->canBeInstalled()) {
                        echo rex_view::warning($template->getD2UId() .' '. $template->getName() .': Sprog addon is required for installation.');
                        break;
                    }
                    $success = $template->install($paired_template_id);
                    if ($success && array_key_exists($template->getRedaxoId(), self::getRexTemplates())) {
                        echo rex_view::success($template->getD2UId() .' '. $template->getName() .': '. rex_i18n::msg('d2u_helper_templates_installed'));
                    } else {
                        echo rex_view::error($template->getD2UId() .' '. $template->getName() .': '. rex_i18n::msg('d2u_helper_install_error'));
                    }
                }
                break;
            }
        }

        // Save before cache deletion
        rex_config::save();

        rex_delete_cache();
    }

    /**
     * Get templates offered by D2U Helper addon.
     * @return \TobiasKrais\D2UHelper\Template[] Templates offered by D2U Helper addon
     */
    public static function getD2UHelperTemplates()
    {
        $d2u_templates = [];
        // Bootstrap 4 templates
        $d2u_templates[] = new Template('00-1',
            'Big Header Template (BS4, deprecated)',
            28);
        $d2u_templates[] = new Template('01-1',
            'Side Picture Template (BS4, deprecated)',
            18);
        $d2u_templates[] = new Template('02-1',
            'Header Pic Template (BS4, deprecated)',
            20);
        $d2u_templates[] = new Template('03-1',
            'Immo Template - 2 Columns (BS4, deprecated)',
            19);
        $d2u_templates[] = new Template('03-2',
            'Immo Window Advertising Template (BS4, deprecated)',
            16);
        $d2u_templates[] = new Template('04-1',
            'Header Slider Template with Slogan (BS4, deprecated)',
            23);
        $d2u_templates[] = new Template('04-2',
            'Header Slider Template (BS4, deprecated)',
            28);
        $d2u_templates[] = new Template('04-3',
            'Header Slider Template with news column (BS4, deprecated)',
            24);
        $d2u_templates[] = new Template('05-1',
            'Double Logo Template (BS4, deprecated)',
            18);
        $d2u_templates[] = new Template('06-1',
            'Paper Sheet Template (BS4, deprecated)',
            10);
        // Bootstrap 5 templates
        $d2u_templates[] = new Template('00-2',
            'Big Header Template (BS5)',
            6);
        $d2u_templates[] = new Template('01-2',
            'Side Picture Template (BS5)',
            3);
        $d2u_templates[] = new Template('02-2',
            'Header Pic Template (BS5)',
            3);
        $d2u_templates[] = new Template('02-3',
            'Header Pic Template 2026 (BS5)',
            3);
        $d2u_templates[] = new Template('03-3',
            'Immo Template - 2 Columns (BS5)',
            3);
        $d2u_templates[] = new Template('03-4',
            'Immo Window Advertising Template (BS5)',
            2);
        $d2u_templates[] = new Template('04-4',
            'Header Slider Template (BS5)',
            7);
        $d2u_templates[] = new Template('04-7',
            'Top Navigation Template (BS5)',
            1);
        $d2u_templates[] = new Template('05-2',
            'Double Logo Template (BS5)',
            2);
        $d2u_templates[] = new Template('06-2',
            'Paper Sheet Template (BS5)',
            1);
        foreach ($d2u_templates as $d2u_template) {
            $d2u_template->requireSprog();
        }
        return $d2u_templates;
    }

    /**
     * Get initialized template by ID.
     * @param string $template_id D2U template ID
     * @return \TobiasKrais\D2UHelper\Template|bool Requested template object, in case template was not found: false
     */
    public function getTemplate($template_id)
    {
        foreach ($this->d2u_templates as $d2u_template) {
            if ($d2u_template->getD2UId() === $template_id) {
                return $d2u_template;
            }
        }
        return false;
    }

    /**
     * Get paired template ids.
     * @param string $addon_key Redaxo addon key for filtering pairs. If missing,
     * pairs of all D2U addons are searched.
     * @return array<int, array<string,string>> Paired template ids. Key is Redaxo template id, value is
     * an array width D2U template id (named "d2u_id") and addon key (named "addon_key").
     */
    private static function getTemplatePairs($addon_key = '')
    {
        $paired_templates = [];
        $query_paired = 'SELECT * FROM `'. \rex::getTablePrefix() .'config` WHERE `key` LIKE "template_%"'
            .('' === $addon_key ? '' : ' AND `namespace` = :namespace');
        $result_paired = rex_sql::factory();
        if ('' === $addon_key) {
            $result_paired->setQuery($query_paired);
        } else {
            $result_paired->setQuery($query_paired, ['namespace' => $addon_key]);
        }
        for ($i = 0; $i < $result_paired->getRows(); ++$i) {
            $template_info = json_decode((string) $result_paired->getValue('value'), true);
            if (is_array($template_info) && array_key_exists('rex_template_id', $template_info)) {
                $paired_templates[(int) $template_info['rex_template_id']] = [
                    'd2u_id' => str_replace('template_', '', (string) $result_paired->getValue('key')),
                    'addon_key' => (string) $result_paired->getValue('key'),
                ];
            }
            $result_paired->next();
        }
        return $paired_templates;
    }

    /**
     * Gets Redaxo Templates.
     * @param bool $unpaired_only if true, reload of templates is performed
     * @return array<int, string> Redaxo templates. Key ist the template ID, value ist the template name
     */
    public static function getRexTemplates($unpaired_only = false)
    {
        $rex_templates = [];
        // Get Redaxo modules (must be after form actions, in case new module was installed)
        $query = 'SELECT id, name FROM ' . \rex::getTablePrefix() . 'template ORDER BY name';
        $result = rex_sql::factory();
        $result->setQuery($query);
        for ($i = 0; $i < $result->getRows(); ++$i) {
            $rex_templates[(int) $result->getValue('id')] = (string) $result->getValue('name');
            $result->next();
        }

        if ($unpaired_only) {
            // Remove paired modules
            foreach (array_keys(self::getTemplatePairs()) as $rex_id) {
                if (array_key_exists($rex_id, $rex_templates)) {
                    unset($rex_templates[$rex_id]);
                }
            }
        }

        return $rex_templates;
    }

    /**
     * Prints list that offers template managing options.
     */
    public function showManagerList(): void
    {
        // Persist filter selection in session (shared between modules and templates)
        $filter_from_request = rex_request('d2u_filter', 'string', '');
        if ('' !== $filter_from_request && in_array($filter_from_request, ['all', 'bs4', 'bs5'], true)) {
            rex_request::setSession('d2u_manager_filter', $filter_from_request);
        }
        $active_filter = is_string(rex_session('d2u_manager_filter')) ? (string) rex_session('d2u_manager_filter') : 'all';
        if (!in_array($active_filter, ['all', 'bs4', 'bs5'], true)) {
            $active_filter = 'all';
        }

        echo '<form action="'. rex_url::currentBackendPage() .'" method="post">';
        echo BackendHelper::getPageCsrfHiddenField();
        echo '<input type="hidden" name="d2u_filter" id="d2u-template-filter" value="'. rex_escape($active_filter) .'">';
        echo '<section class="rex-page-section">';
        echo '<div class="panel panel-default">';
        echo '<header class="panel-heading"><div class="panel-title">'. rex_i18n::msg('d2u_helper_meta_templates') .'</div></header>';

        echo '<div class="panel-body" style="padding: 10px 15px;">';
        echo '<div class="btn-group" role="group">';
        echo '<button type="button" class="btn btn-default'. ('all' === $active_filter ? ' active' : '') .'" data-filter="all">'. rex_i18n::msg('d2u_helper_modules_filter_all') .'</button>';
        echo '<button type="button" class="btn btn-default'. ('bs4' === $active_filter ? ' active' : '') .'" data-filter="bs4">'. rex_i18n::msg('d2u_helper_modules_filter_bs4') .'</button>';
        echo '<button type="button" class="btn btn-default'. ('bs5' === $active_filter ? ' active' : '') .'" data-filter="bs5">'. rex_i18n::msg('d2u_helper_modules_filter_bs5') .'</button>';
        echo '</div>';
        echo '</div>';

        echo '<table class="table table-striped table-hover" id="d2u-template-table">';

        echo '<thead>';
        echo '<tr>';
        echo '<th class="rex-table-id">'. rex_i18n::msg('d2u_helper_d2u_id') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_templates_d2u_template_name') .'</th>';
        echo '<th>'. rex_i18n::msg('version') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_templates_paired_rex_template') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_autoupdate') .'</th>';
        echo '<th>'. rex_i18n::msg('module_functions') .'</th>';
        echo '</tr>';
        echo '</thead>';

        echo '<tbody>';

        // Redaxo templates
        $rex_templates = self::getRexTemplates();
        $unpaired_rex_templates = self::getRexTemplates(true);
        // Fix: directly after template installation, newly paired template is not detected as paired
        $installed_d2u_template_id = rex_request('d2u_template_id', 'string');
        $current_function = rex_request('function', 'string');
        if ('' !== $installed_d2u_template_id && 'unlink' !== $current_function) {
            foreach ($unpaired_rex_templates as $rex_id => $name) {
                if (str_contains($name, $installed_d2u_template_id)) {
                    unset($unpaired_rex_templates[$rex_id]);
                }
            }
        }

        // Sort templates by D2U ID
        usort($this->d2u_templates, static function (Template $a, Template $b): int {
            return strnatcmp($a->getD2UId(), $b->getD2UId());
        });

        foreach ($this->d2u_templates as $template) {
            $compat = 'both';
            if (str_contains($template->getName(), 'BS4')) {
                $compat = 'bs4';
            } elseif (str_contains($template->getName(), 'BS5') || str_starts_with($template->getName(), 'Bootstrap 5')) {
                $compat = 'bs5';
            }
            echo '<tr data-compat="'. $compat .'">';
            echo '<td>'. $template->getD2UId() .'</td>';
            echo '<td>'. $template->getName() .'</td>';
            echo '<td>'. $template->getRevision() .'</td>';
            // Redaxo templates
            echo '<td>';
            if (0 === $template->getRedaxoId()) {
                $templates_select = new rex_select();
                $templates_select->addOption(rex_i18n::msg('d2u_helper_templates_pair_new'), 0);
                $templates_select->addArrayOptions($unpaired_rex_templates);
                $templates_select->setName('pair_'. $template->getD2UId());
                $templates_select->setAttribute('class', 'form-control');
                $templates_select->setSelected(0);
                echo $templates_select->get();
            } else {
                echo '<a href="'. rex_url::currentBackendPage(array_merge(['function' => 'unlink', 'd2u_template_id' => $template->getD2UId(), 'd2u_filter' => $active_filter], BackendHelper::getPageCsrfToken()->getUrlParams())) .'" title="'. rex_i18n::msg('d2u_helper_modules_pair_unlink') .'"><i class="rex-icon fa-chain-broken"></i> ';
                echo rex_escape($rex_templates[$template->getRedaxoId()]);
                echo '</a>';
            }
            echo '</td>';
            // Autoupdate
            echo '<td>';
            if ($template->isInstalled()) {
                $message = $template->isAutoupdateActivated() ? rex_i18n::msg('package_deactivate') : rex_i18n::msg('package_activate');
                $icon = $template->isAutoupdateActivated() ? 'rex-icon-package-is-activated' : 'rex-icon-package-not-activated';
                echo '<a href="'. rex_url::currentBackendPage(array_merge(['function' => 'autoupdate', 'd2u_template_id' => $template->getD2UId(), 'd2u_filter' => $active_filter], BackendHelper::getPageCsrfToken()->getUrlParams())) .'"><i class="rex-icon '. $icon .'"></i> '. $message .' </a>';
            }
            echo '</td>';
            // Action
            echo '<td class="rex-table-action"><button type="submit" name="d2u_template_id" class="btn btn-save" value="'. $template->getD2UId() .'">';
            if (!$template->isInstalled()) {
                echo '<i class="rex-icon rex-icon-package-not-installed"></i> '.rex_i18n::msg('package_install');
            } elseif ($template->isUpdateNeeded()) {
                echo '<i class="rex-icon rex-icon-package-is-installed"></i> '.rex_i18n::msg('update');
            } else {
                echo '<i class="rex-icon rex-icon-package-is-activated"></i> '.rex_i18n::msg('package_reinstall');
            }
            echo '</button></td>';
            echo '</tr>';
        }
        echo '</tbody>';

        echo '</table>';

        echo '</div>';
        echo '</section>';
        echo '</form>';

        echo '<script>
jQuery(function($) {
    // Apply saved filter on page load
    var activeFilter = $("#d2u-template-filter").val();
    if (activeFilter && activeFilter !== "all") {
        $("#d2u-template-table tbody tr").each(function() {
            var compat = $(this).data("compat");
            if (activeFilter === "bs4") {
                $(this).toggle(compat === "bs4" || compat === "both");
            } else if (activeFilter === "bs5") {
                $(this).toggle(compat === "bs5" || compat === "both");
            }
        });
    }

    $(".btn-group [data-filter]").on("click", function() {
        $(this).siblings().removeClass("active");
        $(this).addClass("active");
        var filter = $(this).data("filter");

        // Update hidden input for form submissions
        $("#d2u-template-filter").val(filter);

        // Update GET links to include filter
        $("#d2u-template-table a[href]").each(function() {
            var href = $(this).attr("href").replace(/[&?]d2u_filter=[^&]*/g, "");
            $(this).attr("href", href + "&d2u_filter=" + filter);
        });

        $("#d2u-template-table tbody tr").each(function() {
            var compat = $(this).data("compat");
            if (filter === "all") {
                $(this).show();
            } else if (filter === "bs4") {
                $(this).toggle(compat === "bs4" || compat === "both");
            } else if (filter === "bs5") {
                $(this).toggle(compat === "bs5" || compat === "both");
            }
        });
    });
});
</script>';
    }
}
