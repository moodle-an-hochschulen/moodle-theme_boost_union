<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme Boost Union - Theme config
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Let codechecker ignore this file. We prefer being able to diff this file easily than to make codechecker happy.
// phpcs:disable NormalizedArrays.Arrays.CommaAfterLast.MissingMultiLine

// Actively require the block regions class file.
// We use require_once() to load the class actively, bypassing Moodle's autoloader and its class cache.
// As this file is processed on every page, this avoids a fatal error on every page if the plugin files were updated
// from a release without this class to a release with this class, but the Moodle upgrade has not been run yet.
require_once($CFG->dirroot . '/theme/boost_union/classes/util/blockregions.php');

$THEME->name = 'boost_union';
$THEME->sheets = [];
$THEME->editor_sheets = [];
// Note: $THEME->editor_scss is not needed. See #242 for the explanation.

// If the referring page is an admin page or the snippets overview page, then we don't want to use the fallback CSS
// as this would result in outdated CSS being delivered on the next page load after saving a setting
// which would impede working with snippets and style settings.
$pagewithoutthemefallback = false;
$referrerurl = get_local_referer(false);
if (!empty($referrerurl)) {
    $referrerurl = new \core\url($referrerurl);
    $settingsurl = new \core\url('/admin/settings.php');
    $snippetsurl = new \core\url('/theme/boost_union/snippets/overview.php');
    $pagewithoutthemefallback1 = $referrerurl->compare($settingsurl, URL_MATCH_BASE);
    $pagewithoutthemefallback2 = $referrerurl->compare($snippetsurl, URL_MATCH_BASE);
    $pagewithoutthemefallback = $pagewithoutthemefallback1 || $pagewithoutthemefallback2;
}
$THEME->usefallback = !$pagewithoutthemefallback;

$THEME->scss = function ($theme) {
    return theme_boost_union_get_main_scss_content($theme);
};

$THEME->layouts = [
    // Most backwards compatible layout without the blocks.
    'base' => [
        'file' => 'drawers.php',
        'regions' => [],
    ],
    // Standard layout with blocks.
    'standard' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('standard'),
        'defaultregion' => 'side-pre',
    ],
    // Main course page.
    'course' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('course'),
        'defaultregion' => 'side-pre',
        'options' => ['langmenu' => true],
    ],
    'coursecategory' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('coursecategory'),
        'defaultregion' => 'side-pre',
    ],
    // Part of course, typical for modules - default page layout if $cm specified in require_login().
    'incourse' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('incourse'),
        'defaultregion' => 'side-pre',
    ],
    // The site home page.
    'frontpage' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('frontpage'),
        'defaultregion' => 'side-pre',
        'options' => ['nonavbar' => true],
    ],
    // Server administration scripts.
    'admin' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('admin'),
        'defaultregion' => 'side-pre',
    ],
    // My courses page.
    'mycourses' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('mycourses'),
        'defaultregion' => 'side-pre',
        'options' => ['nonavbar' => true],
    ],
    // My dashboard page.
    'mydashboard' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('mydashboard'),
        'defaultregion' => 'side-pre',
        'options' => ['nonavbar' => true, 'langmenu' => true],
    ],
    // My public page.
    'mypublic' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('mypublic'),
        'defaultregion' => 'side-pre',
    ],
    'login' => [
        'file' => 'login.php',
        'regions' => [],
        'options' => ['langmenu' => true],
    ],

    // Pages that appear in pop-up windows - no navigation, no blocks, no header and bare activity header.
    'popup' => [
        'file' => 'columns1.php',
        'regions' => [],
        'options' => [
            'nofooter' => true,
            'nonavbar' => true,
            'activityheader' => [
                'notitle' => true,
                'nocompletion' => true,
                'nodescription' => true
            ]
        ]
    ],
    // No blocks and minimal footer - used for legacy frame layouts only!
    'frametop' => [
        'file' => 'columns1.php',
        'regions' => [],
        'options' => [
            'nofooter' => true,
            'nocoursefooter' => true,
            'activityheader' => [
                'nocompletion' => true
            ]
        ],
    ],
    // Embeded pages, like iframe/object embeded in moodleform - it needs as much space as possible.
    'embedded' => [
        'file' => 'embedded.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ],
    // Used during upgrade and install, and for the 'This site is undergoing maintenance' message.
    // This must not have any blocks, links, or API calls that would lead to database or cache interaction.
    // Please be extremely careful if you are modifying this layout.
    'maintenance' => [
        'file' => 'maintenance.php',
        'regions' => [],
    ],
    // Should display the content and basic headers only.
    'print' => [
        'file' => 'columns1.php',
        'regions' => [],
        'options' => ['nofooter' => true, 'nonavbar' => false, 'noactivityheader' => true],
    ],
    // The pagelayout used when a redirection is occuring.
    'redirect' => [
        'file' => 'embedded.php',
        'regions' => [],
    ],
    // The pagelayout used for reports.
    'report' => [
        'file' => 'drawers.php',
        'regions' => \theme_boost_union\util\blockregions::get_block_regions('report'),
        'defaultregion' => 'side-pre',
    ],
    // The pagelayout used for safebrowser and securewindow.
    'secure' => [
        'file' => 'secure.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
        'options' => [
            'activityheader' => [
                'notitle' => false,
            ],
        ],
    ]
];

// Actively require the mwp class file.
// We use require_once() to load the class actively, bypassing Moodle's autoloader and MUC class cache.
// This avoids a fatal error if the plugin files were updated from a release without MWP support to a release with MWP support,
// but without purging caches.
$mwpclassfile = $CFG->dirroot . '/theme/boost_union/classes/local/mwp.php';
if (file_exists($mwpclassfile)) {
    require_once($mwpclassfile);
}

// If we are on MWP and the Workplace theme is present.
if (
    class_exists('\theme_boost_union\local\mwp') &&
        \theme_boost_union\local\mwp::extension_present() == true &&
        \theme_boost_union\local\mwp::themeworkplace_present() == true
) {
    // Set the parent themes to workplace and boost afterwards.
    $THEME->parents = ['workplace', 'boost'];

    // Otherwise.
} else {
    // Set the parent theme to boost only.
    $THEME->parents = ['boost'];
}

$THEME->enable_dock = false;
$THEME->extrascsscallback = 'theme_boost_union_get_extra_scss';
$THEME->prescsscallback = 'theme_boost_union_get_pre_scss';
$THEME->yuicssmodules = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;

// During the initial installation, we can't access the config table yet, so we set an empty array.
// Otherwise, we get the hidden primary navigation items from the config.
$THEME->removedprimarynavitems = during_initial_install() ?
        [] : explode(',', get_config('theme_boost_union', 'hidenodesprimarynavigation'));
// If we are on MWP.
if (
    class_exists('\theme_boost_union\local\mwp') &&
        \theme_boost_union\local\mwp::extension_present() == true
) {
    // Call the BU MWP class method only if the class and method exist.
    if (
        class_exists('\\local_boost_union_mwp\\local\\mwp') &&
            method_exists('\\local_boost_union_mwp\\local\\mwp', 'config_postprocess_removedprimarynavitems')
    ) {
        // Post-process the setting.
        $THEME->removedprimarynavitems =
                \local_boost_union_mwp\local\mwp::config_postprocess_removedprimarynavitems($THEME->removedprimarynavitems);
    }
}

// By default, all boost theme do not need their titles displayed.
$THEME->activityheaderconfig = [
    'notitle' => true
];
