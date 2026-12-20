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

namespace theme_boost_union\util;

/**
 * Theme Boost Union - Block regions utility class
 *
 * This class holds the helper functions for the block regions.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class blockregions {
    /**
     * Returns an array of the defined additional block regions.
     *
     * @param array $pageregions List of page regions.
     * @return array $regions
     */
    public static function get_additional_regions($pageregions = []) {
        $regions = [
                'footerleft' => 'footer-left',
                'footerright' => 'footer-right',
                'footercenter' => 'footer-center',
                'offcanvasleft' => 'offcanvas-left',
                'offcanvasright' => 'offcanvas-right',
                'offcanvascenter' => 'offcanvas-center',
                'outsideleft' => 'outside-left',
                'outsideright' => 'outside-right',
                'outsidetop' => 'outside-top',
                'outsidebottom' => 'outside-bottom',
                'contentupper' => 'content-upper',
                'contentlower' => 'content-lower',
                'header' => 'header',
        ];

        return ($pageregions) ? array_intersect($regions, $pageregions) : $regions;
    }

    /**
     * Get the defined regions for the page layout.
     *
     * If called from the block edit form and the harden block regions feature is enabled,
     * this function filters regions to only return those the user has capability to edit.
     *
     * @param string $layout Pagelayout name.
     * @return array $regions
     */
    public static function get_block_regions($layout) {
        global $CFG;

        // During the initial installation, we can't access the config table yet, so we return the default regions only.
        if (during_initial_install()) {
            return ['side-pre'];
        }

        // Get the admin setting for the layout.
        $regionsettings = get_config('theme_boost_union', 'blockregionsfor' . $layout);

        // Explode the admin setting to get the block regions.
        $settings = !empty($regionsettings) ? explode(',', $regionsettings) : [];

        // Add the configured regions to the side-pre region (which is always provided by Boost core).
        $regions = array_merge(['side-pre'], $settings);

        // If the harden block regions feature is enabled, delegate hardening to the custom block manager implementation.
        // We intentionally use the literal 'yes' value here instead of the
        // THEME_BOOST_UNION_SETTING_SELECT_YES constant, as the theme's lib.php
        // is not loaded at this early stage of the bootstrap.
        $hardenblockregions = get_config('theme_boost_union', 'hardenblockregions');
        if (!empty($hardenblockregions) && $hardenblockregions == 'yes') {
            // Require the custom block manager implementation.
            require_once($CFG->dirroot . '/theme/boost_union/classes/boostunion_block_manager.php');

            // Harden the regions.
            $regions = \theme_boost_union\boostunion_block_manager::harden_block_regions($regions, $settings);
        }

        // Return regions.
        return $regions;
    }
}
