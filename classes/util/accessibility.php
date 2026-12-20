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
 * Theme Boost Union - Accessibility utility class
 *
 * This class holds the helper functions for the accessibility pages and the accessibility support.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class accessibility {
    /**
     * Build the link to a accessibility page.
     *
     * @param string $page The accessibility page's identifier.
     * @return string.
     */
    public static function get_accessibility_link($page) {
        // Compose the URL object.
        $url = new \core\url('/theme/boost_union/accessibility/' . $page . '.php');

        // Return the string representation of the URL.
        return $url->out();
    }

    /**
     * Build the page title of a accessibility page.
     *
     * @param string $page The accessibility page's identifier.
     * @return string.
     */
    public static function get_accessibility_pagetitle($page) {
        // Re-use the staticpages::get_staticpage_pagetitle() as we are basically doing the same thing here.
        return staticpages::get_staticpage_pagetitle('accessibility' . $page);
    }

    /**
     * Build the screenreader link title to the accessibility support page.
     *
     * @return string.
     */
    public static function get_accessibility_srlinktitle() {
        $supporttitle = get_config('theme_boost_union', 'accessibilitysupportpagesrlinktitle');
        if (empty($supporttitle)) {
            $supporttitle = get_string('accessibilitysupportpagesrlinktitledefault', 'theme_boost_union');
        }

        return $supporttitle;
    }

    /**
     * Build the link to the accessibility support page visible for screen readers.
     *
     * @return string
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_accessibility_support_skip_link() {
        $output = '';

        // If the accessibility support is enabled.
        $enableaccessibilitysupportsetting = get_config('theme_boost_union', 'enableaccessibilitysupport');
        if (
            isset($enableaccessibilitysupportsetting) &&
                $enableaccessibilitysupportsetting == THEME_BOOST_UNION_SETTING_SELECT_YES
        ) {
            // If user login is either not required or if the user is logged in.
            $allowaccessibilitysupportwithoutloginsetting =
                    get_config('theme_boost_union', 'allowaccessibilitysupportwithoutlogin');
            if (
                !(isset($allowaccessibilitysupportwithoutloginsetting) &&
                    $allowaccessibilitysupportwithoutloginsetting != THEME_BOOST_UNION_SETTING_SELECT_YES) ||
                    (isloggedin() && !isguestuser())
            ) {
                // Add link for screen readers to accessibility support page.
                $supporturl = new \core\url('/theme/boost_union/accessibility/support.php');
                $supporttitle = self::get_accessibility_srlinktitle();
                $output .= \core\output\html_writer::link($supporturl, $supporttitle, [
                    'id' => 'access-support-form-sr-link',
                    'class' => 'visually-hidden visually-hidden-focusable',
                ]);
            }
        }

        return $output;
    }
}
