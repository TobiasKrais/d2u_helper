<?php

namespace TobiasKrais\D2UHelper;

use rex_addon;
use rex_addon_interface;
use rex_i18n;
use rex_request;
use rex_select;
use rex_sql;
use rex_url;
use rex_view;

/**
 * @api
 * Class managing modules published by www.design-to-use.de
 *
 * @author Tobias Krais
 */
class ModuleManager
{
    /**
     * Folder where modules can be found.
     */
    public const MODULE_FOLDER = 'modules/';

    /** @var array<Module> Array with D2U modules */
    public array $d2u_modules = [];

    /**
     * @var string Folder within addon, in which modules can be found. Trailing
     * slash must be included.
     */
    public string $module_folder = '';

    /** @var rex_addon_interface Redaxo Addon module belongs to */
    private rex_addon_interface $module_addon;

    /**
     * Constructor. Sets values. The path that is constructed is during addon
     * update the path of the new addon folder. Otherwise the normal addon path.
     * @param array<Module> $d2u_modules Array with D2U modules
     * @param string $module_folder Folder, in which modules can be found.
     * Trailing slash must be included. Default is ModuleManager::MODULE_FOLDER.
     * @param string $addon_key Redaxo Addon name module belongs to, default "d2u_helper"
     */
    public function __construct($d2u_modules, $module_folder = '', $addon_key = 'd2u_helper')
    {
        $module_folder = '' !== $module_folder ? $module_folder : self::MODULE_FOLDER;
        $this->module_addon = rex_addon::get($addon_key);
        $this->module_folder = $this->module_addon->getPath($module_folder);
        // Path during addon update
        $temp_update_folder = $this->module_addon->getPath('../.new.' . $addon_key . '/' . $module_folder);
        if (file_exists($temp_update_folder)) {
            $this->module_folder = $temp_update_folder;
        }

        for ($i = 0; $i < count($d2u_modules); ++$i) {
            $d2u_module = $d2u_modules[$i];
            $d2u_module->initRedaxoContext($this->module_addon, $this->module_folder);
            $this->d2u_modules[$i] = $d2u_module;
        }
    }

    /**
     * Update modules.
     */
    public function autoupdate(): void
    {
        foreach ($this->d2u_modules as $module) {
            // Only check autoupdate, not if needed. That would not work during addon update
            if ($module->isAutoupdateActivated() && $module->canBeInstalled()) {
                $module->install();
            }
        }
        rex_delete_cache();
    }

    /**
     * Performs actions offerd in manager list function.
     * @param string $d2u_module_id D2U Module ID
     * @param string $function Possible values: autoupdate, unlink
     * @param int $paired_module_id Redaxo module ID
     */
    public function doActions($d2u_module_id, $function, $paired_module_id): void
    {
        // Form actions
        for ($i = 0; $i < count($this->d2u_modules); ++$i) {
            $module = $this->d2u_modules[$i];
            if ($module->getD2UId() === $d2u_module_id) {
                if ('autoupdate' === $function) {
                    if ($module->isAutoupdateActivated()) {
                        $module->disableAutoupdate();
                        echo rex_view::success($module->getD2UId() .' '. $module->getName() .': '. rex_i18n::msg('d2u_helper_autoupdate_deactivated'));
                    } else {
                        if (!$module->canBeInstalled()) {
                            echo rex_view::warning($module->getD2UId() .' '. $module->getName() .': Sprog addon is required for installation.');
                            break;
                        }
                        $module->activateAutoupdate();
                        echo rex_view::success($module->getD2UId() .' '. $module->getName() .': '. rex_i18n::msg('d2u_helper_autoupdate_activated'));
                    }
                } elseif ('unlink' === $function) {
                    $module->unlink();
                    $this->d2u_modules[$i] = $module;
                    echo rex_view::success($module->getD2UId() .' '. $module->getName() .': '. rex_i18n::msg('d2u_helper_modules_pair_unlinked'));
                } else {
                    if (!$module->canBeInstalled()) {
                        echo rex_view::warning($module->getD2UId() .' '. $module->getName() .': Sprog addon is required for installation.');
                        break;
                    }
                    $success = $module->install($paired_module_id);
                    if ($success && array_key_exists($module->getRedaxoId(), self::getRexModules())) {
                        rex_delete_cache();
                        echo rex_view::success($module->getD2UId() .' '. $module->getName() .': '. rex_i18n::msg('d2u_helper_modules_installed'));
                    } else {
                        echo rex_view::error($module->getD2UId() .' '. $module->getName() .': '. rex_i18n::msg('d2u_helper_install_error'));
                    }
                }
                break;
            }
        }
    }

    /**
     * Get combined CSS styles for installed modules.
     * @return string Combined CSS
     */
    public function getAutoCSS()
    {
        $css = '';
        foreach ($this->d2u_modules as $module) {
            if ($module->isInstalled() && '' !== $module->getCSS()) {
                $css .= $module->getCSS() . PHP_EOL;
            }
        }
        return $css;
    }

    /**
     * Get combined JavaScript for installed modules.
     * @return string Combined JavaScript
     */
    public function getAutoJS()
    {
        $js = '';
        foreach ($this->d2u_modules as $module) {
            if ($module->isInstalled() && '' !== $module->getJS()) {
                $js .= $module->getJS() . PHP_EOL;
            }
        }
        return $js;
    }

    /**
     * Get modules offered by D2U Helper addon.
     * @return Module[] Modules offered by D2U Helper addon
     */
    public static function getModules()
    {
        $modules = [];
        $modules[] = new Module('00-1',
            'Umbruch ganze Breite',
            11);
        $modules[] = new Module('01-1',
            'Texteditor (BS4, deprecated)',
            16);
        $modules[] = new Module('01-2',
            'Texteditor mit Bild und Überschrift (BS4, deprecated)',
            21);
        $modules[] = new Module('01-3',
            'Texteditor in Alertbox (BS4, deprecated)',
            4);
        $modules[] = new Module('01-4',
            'Texteditor (BS5)',
            3);
        $modules[] = new Module('01-5',
            'Texteditor mit Bild und Überschrift (BS5)',
            3);
        $modules[] = new Module('01-6',
            'Texteditor in Alertbox (BS5)',
            3);
        $modules[] = new Module('02-1',
            'Überschrift (BS4, deprecated)',
            14);
        $modules[] = new Module('02-2',
            'Überschrift mit Klapptext (BS4, deprecated)',
            10);
        $modules[] = new Module('02-3',
            'Überschrift mit Untertitel und Textfeld (BS4, deprecated)',
            12);
        $modules[] = new Module('02-4',
            'Überschrift mit Hintergrundbild und 2 Buttons (BS4, deprecated)',
            3);
        $modules[] = new Module('02-5',
            'Inhaltsverzeichnis der Überschriften (BS4, deprecated)',
            1);
        $modules[] = new Module('02-6',
            'Überschrift (BS5)',
            3);
        $modules[] = new Module('02-7',
            'Überschrift mit Klapptext (BS5)',
            4);
        $modules[] = new Module('02-8',
            'Überschrift mit Untertitel und Textfeld (BS5)',
            4);
        $modules[] = new Module('02-9',
            'Überschrift mit Hintergrundbild und 2 Buttons (BS5)',
            3);
        $modules[] = new Module('02-10',
            'Inhaltsverzeichnis der Überschriften (BS5)',
            2);
        $modules[] = new Module('03-1',
            'Bild (BS4, deprecated)',
            13);
        $modules[] = new Module('03-2',
            'Bildergalerie Ekko Lightbox (BS4, deprecated)',
            16);
        $modules[] = new Module('03-3',
            '360° Bild (BS4, deprecated)',
            3);
        $modules[] = new Module('03-4',
            'Bild (BS5)',
            2);
        $modules[] = new Module('03-5',
            'Bildergalerie Lightbox (BS5)',
            2);
        $modules[] = new Module('03-6',
            '360° Bild (BS5)',
            3);
        $modules[] = new Module('03-7',
            'Hero Picture mit Content-Block (BS5)',
            1);
        $modules[] = new Module('04-1',
            'Google Maps Karte (BS4, deprecated)',
            16);
        $modules[] = new Module('04-2',
            'OpenStreetMap Karte (BS4, deprecated)',
            9);
        $modules[] = new Module('04-3',
            'Google Maps Karte (BS5)',
            4);
        $modules[] = new Module('04-4',
            'OpenStreetMap Karte (BS5)',
            4);
        $modules[] = new Module('05-1',
            'Artikelweiterleitung',
            16);
        $modules[] = new Module('05-2',
            'Artikel aus anderer Sprache übernehmen',
            5);
        $modules[] = new Module('06-1',
            'YouTube Video einbinden (BS4, deprecated)',
            19);
        $modules[] = new Module('06-2',
            'IFrame einbinden (BS4, deprecated)',
            6);
        $modules[] = new Module('06-3',
            'Video mit Plyr oder Vidstack einbinden (BS4, deprecated)',
            5);
        $modules[] = new Module('06-4',
            'Videoliste mit Plyr oder Vidstack einbinden (BS4, deprecated)',
            2);
        $modules[] = new Module('06-5',
            'YouTube Video einbinden (BS5)',
            2);
        $modules[] = new Module('06-6',
            'IFrame einbinden (BS5)',
            2);
        $modules[] = new Module('06-7',
            'Video mit Vidstack einbinden (BS5)',
            2);
        $modules[] = new Module('06-8',
            'Videoliste mit Vidstack einbinden (BS5)',
            1);
        $modules[] = new Module('07-1',
            'JavaScript einbinden',
            3);
        $modules[] = new Module('10-1',
            'Box mit Bild und Ueberschrift',
            6);
        $modules[] = new Module('10-2',
            'Box mit Bild und Text',
            8);
        $modules[] = new Module('10-3',
            'Box mit Downloads (BS4, deprecated)',
            12);
        $modules[] = new Module('10-4',
            'Box mit Downloads (BS5)',
            3);
        $modules[] = new Module('10-5',
            'Boxen mit Bild, Text und Button (BS5)',
            1);
        $modules[] = new Module('11-1',
            'YForm Kontaktformular (DSGVO kompatibel) (BS4, deprecated)',
            14);
        $modules[] = new Module('11-2',
            'Box mit Kontaktinformationen (BS4, deprecated)',
            2);
        $modules[] = new Module('11-3',
            'Kontakt-Sektion mit farbigem Hintergrund (BS5)',
            2);
        $modules[] = new Module('11-4',
            'YForm Kontaktformular (DSGVO kompatibel) (BS5)',
            1);
        $modules[] = new Module('11-5',
            'Box mit Kontaktinformationen (BS5)',
            1);
        $modules[] = new Module('12-1',
            'Feeds Stream Galerie (BS4, deprecated)',
            6);
        $modules[] = new Module('12-2',
            'Feeds Stream Galerie (BS5)',
            2);
        $modules[] = new Module('13-1',
            'Lauftext',
            7);
        $modules[] = new Module('14-1',
            'Search It Suchmodul',
            9);
        $modules[] = new Module('15-1',
            'Kategorie mit Liste der Unterkategorien (BS4, deprecated)',
            4);
        $modules[] = new Module('15-2',
            'Kategorie mit Liste der Unterkategorien (BS5)',
            2);
        $modules[] = new Module('16-1',
            'Link als Button (BS4, deprecated)',
            2);
        $modules[] = new Module('16-2',
            'Link als Button (BS5)',
            2);
        $modules[] = new Module('17-1',
            'Google Places Bewertungen (BS5)',
            3);
        $modules[] = new Module('18-1',
            'Strukturierte Daten (schema.org JSON-LD)',
            1);
        $modules[] = new Module('18-2',
            'FAQ Accordion mit Tag-Filter (BS5)',
            1);
        // 20-x reserved for D2U Addresss
        // 21-x reserved for D2U History
        // 22-x reserved for D2U Staff
        // 23-x reserved for Jobs
        // 24-x reserved for D2U Linkbox
        // 25-x reserved for D2U Partner
        // 26-x reserved for D2U Courses
        // 27-x reserved for D2U Heinzmann
        // 28-x reserved for Inotec City
        // 30-x reserved for D2U Videos
        // 40-x reserved for D2U News
        // 50-x reserved for D2U References
        // 60-x reserved for D2U Guestbook
        // 70-x reserved for D2U Immo Addon
        // 80-x reserved for MultiNewsletter Addon
        // 90-x reserved for D2U Machinery Addon
        return $modules;
    }

    /**
     * Get paired module ids.
     * @return array<int, array<string,string>> Paired module ids. Key is Redaxo module id, value is
     * D2U module id.
     */
    public static function getModulePairs()
    {
        $paired_modules = [];
        $query_paired = 'SELECT id, attributes, `key` FROM `'. \rex::getTablePrefix() .'module` WHERE `key` LIKE "d2u_%"';
        $result_paired = rex_sql::factory();
        $result_paired->setQuery($query_paired);
        for ($i = 0; $i < $result_paired->getRows(); ++$i) {
            $attributes = json_decode((string) $result_paired->getValue('attributes'), true);
            if (is_array($attributes)) {
                $paired_modules[(int) $result_paired->getValue('id')] = [
                    'd2u_id' => str_replace('d2u_', '', (string) $result_paired->getValue('key')),
                    'addon_key' => (string) $attributes['addon_key'],
                ];
            }
            $result_paired->next();
        }

        return $paired_modules;
    }

    /**
     * Gets Redaxo Modules.
     * @param bool $unpaired_only if true, only unpaired modules are returned
     * @return array<int, string> Redaxo modules. Key ist the module ID, value ist the module name
     */
    public static function getRexModules($unpaired_only = false)
    {
        $rex_modules = [];
        // Get Redaxo modules (must be after form actions, in case new module was installed)
        $query = 'SELECT id, name FROM ' . \rex::getTablePrefix() . 'module '
            .($unpaired_only ? "WHERE `key` NOT LIKE 'd2u_%' OR `key` IS NULL " : '')
            . 'ORDER BY name';
        $result = rex_sql::factory();
        $result->setQuery($query);
        for ($i = 0; $i < $result->getRows(); ++$i) {
            $rex_modules[(int) $result->getValue('id')] = (string) $result->getValue('name');
            $result->next();
        }

        return $rex_modules;
    }

    /**
     * Prints list that offers module managing options.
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

        $url_params = [];
        // Compatibility for MultiNewsletter installation site
        if ('' !== filter_input(INPUT_GET, 'chapter')) {
            $url_params['chapter'] = (string) filter_input(INPUT_GET, 'chapter');
        }
        echo '<form action="'. rex_url::currentBackendPage($url_params) .'" method="post">';
        echo BackendHelper::getPageCsrfHiddenField();
        echo '<input type="hidden" name="d2u_filter" id="d2u-module-filter" value="'. rex_escape($active_filter) .'">';
        echo '<section class="rex-page-section">';
        echo '<div class="panel panel-default">';
        echo '<header class="panel-heading"><div class="panel-title">'. rex_i18n::msg('d2u_helper_meta_modules') .'</div></header>';

        echo '<div class="panel-body" style="padding: 10px 15px;">';
        echo '<div class="btn-group" role="group">';
        echo '<button type="button" class="btn btn-default'. ('all' === $active_filter ? ' active' : '') .'" data-filter="all">'. rex_i18n::msg('d2u_helper_modules_filter_all') .'</button>';
        echo '<button type="button" class="btn btn-default'. ('bs4' === $active_filter ? ' active' : '') .'" data-filter="bs4">'. rex_i18n::msg('d2u_helper_modules_filter_bs4') .'</button>';
        echo '<button type="button" class="btn btn-default'. ('bs5' === $active_filter ? ' active' : '') .'" data-filter="bs5">'. rex_i18n::msg('d2u_helper_modules_filter_bs5') .'</button>';
        echo '</div>';
        echo '</div>';

        echo '<table class="table table-striped table-hover" id="d2u-module-table">';

        echo '<thead>';
        echo '<tr>';
        echo '<th class="rex-table-id">'. rex_i18n::msg('d2u_helper_d2u_id') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_modules_d2u_module_name') .'</th>';
        echo '<th>'. rex_i18n::msg('version') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_modules_paired_rex_module') .'</th>';
        echo '<th>'. rex_i18n::msg('d2u_helper_autoupdate') .'</th>';
        echo '<th>'. rex_i18n::msg('module_functions') .'</th>';
        echo '</tr>';
        echo '</thead>';

        echo '<tbody>';

        // Redaxo modules
        $rex_modules = self::getRexModules();
        $unpaired_rex_modules = self::getRexModules(true);
        // Fix follows: directly after module installation, newly paired module is not detected as paired
        $installed_d2u_module_id = rex_request('d2u_module_id', 'string');
        $current_function = rex_request('function', 'string');
        if ('' !== $installed_d2u_module_id && 'unlink' !== $current_function) {
            foreach ($unpaired_rex_modules as $rex_id => $name) {
                if (str_contains($name, $installed_d2u_module_id)) {
                    unset($unpaired_rex_modules[$rex_id]);
                }
            }
        }

        foreach ($this->d2u_modules as $module) {
            $compat = 'both';
            if (str_contains($module->getName(), 'BS4')) {
                $compat = 'bs4';
            } elseif (str_contains($module->getName(), 'BS5')) {
                $compat = 'bs5';
            }
            echo '<tr data-compat="'. $compat .'">';
            echo '<td>'. $module->getD2UId() .'</td>';
            echo '<td>'. $module->getName() .'</td>';
            echo '<td>'. $module->getRevision() .'</td>';
            // Redaxo modules
            echo '<td>';
            if (0 === $module->getRedaxoId()) {
                $modules_select = new rex_select();
                $modules_select->addOption(rex_i18n::msg('d2u_helper_modules_pair_new'), 0);
                $modules_select->addArrayOptions($unpaired_rex_modules);
                $modules_select->setName('pair_'. $module->getD2UId());
                $modules_select->setAttribute('class', 'form-control');
                $modules_select->setSelected(0);
                echo $modules_select->get();
            } else {
                echo '<a href="'. rex_url::currentBackendPage(array_merge(['function' => 'unlink', 'd2u_module_id' => $module->getD2UId(), 'd2u_filter' => $active_filter], BackendHelper::getPageCsrfToken()->getUrlParams())) .'" title="'. rex_i18n::msg('d2u_helper_modules_pair_unlink') .'"><i class="rex-icon fa-chain-broken"></i> ';
                echo rex_escape($rex_modules[$module->getRedaxoId()]);
                echo '</a>';
            }
            echo '</td>';
            // Autoupdate
            echo '<td>';
            if ($module->isInstalled()) {
                echo '<a href="'. rex_url::currentBackendPage(array_merge(['function' => 'autoupdate', 'd2u_module_id' => $module->getD2UId(), 'd2u_filter' => $active_filter], BackendHelper::getPageCsrfToken()->getUrlParams())) .'">'
                    . '<i class="rex-icon '. ($module->isAutoupdateActivated() ? 'rex-icon-package-is-activated' : 'rex-icon-package-not-activated') .'"></i> '
                    . ($module->isAutoupdateActivated() ? rex_i18n::msg('package_deactivate') : rex_i18n::msg('package_activate')) .' </a>';
            }
            echo '</td>';
            // Action
            echo '<td class="rex-table-action"><button type="submit" name="d2u_module_id" class="btn btn-save" value="'. $module->getD2UId() .'">';
            if (!$module->isInstalled()) {
                echo '<i class="rex-icon rex-icon-package-not-installed"></i> '. rex_i18n::msg('package_install');
            } elseif ($module->isUpdateNeeded()) {
                echo '<i class="rex-icon rex-icon-package-is-installed"></i> '. rex_i18n::msg('update');
            } else {
                echo '<i class="rex-icon rex-icon-package-is-activated"></i> '. rex_i18n::msg('package_reinstall');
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
    var activeFilter = $("#d2u-module-filter").val();
    if (activeFilter && activeFilter !== "all") {
        $("#d2u-module-table tbody tr").each(function() {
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
        $("#d2u-module-filter").val(filter);

        // Update GET links to include filter
        $("#d2u-module-table a[href]").each(function() {
            var href = $(this).attr("href").replace(/[&?]d2u_filter=[^&]*/g, "");
            $(this).attr("href", href + "&d2u_filter=" + filter);
        });

        $("#d2u-module-table tbody tr").each(function() {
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
