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
 * Theme Boost Union - Static pages utility class
 *
 * This class holds the helper functions for the static pages.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class staticpages {
    /**
     * Build the link to a static page.
     *
     * @param string $page The static page's identifier.
     * @return string.
     */
    public static function get_staticpage_link($page) {
        // Compose the URL object.
        $url = new \core\url('/theme/boost_union/pages/' . $page . '.php');

        // Return the string representation of the URL.
        return $url->out();
    }

    /**
     * Build the page title of a static page.
     *
     * @param string $page The static page's identifier.
     * @return string.
     */
    public static function get_staticpage_pagetitle($page) {
        // Get the configured page title.
        $pagetitleconfig = clean_string(
            format_string(
                get_config('theme_boost_union', $page . 'pagetitle'),
                true,
                ['context' => \context_system::instance()]
            )
        );

        // If there is a string configured.
        if ($pagetitleconfig) {
            // Return this setting.
            return $pagetitleconfig;

            // Otherwise.
        } else {
            // Return the default string.
            return get_string($page . 'pagetitledefault', 'theme_boost_union');
        }
    }
}
