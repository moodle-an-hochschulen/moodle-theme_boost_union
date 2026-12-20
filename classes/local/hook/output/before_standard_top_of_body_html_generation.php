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
 * Theme Boost Union - Hook: Allows plugins to add any elements at the top of the page <body> html tag.
 *
 * @package    theme_boost_union
 * @copyright  2024 Simon Schoenenberger <scgo@zhaw.ch>
 * @copyright  on behalf of Zurich University of Applied Sciences (ZHAW)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union\local\hook\output;

/**
 * Hook to allow plugins to add any elements at the top of the page <body> html tag.
 *
 * @package    theme_boost_union
 * @copyright  2024 Simon Schoenenberger <scgo@zhaw.ch>
 * @copyright  on behalf of Zurich University of Applied Sciences (ZHAW)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class before_standard_top_of_body_html_generation {
    /**
     * Callback to add body elements on top.
     *
     * We use this callback
     * -> to add the accessibility form link
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook
     */
    public static function callback(\core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        global $CFG;

        // Require library.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // Initialize HTML.
        $html = '';

        // If a theme other than Boost Union or a child theme of it is active, return directly.
        // This is necessary as the callback is called regardless of the active theme.
        if (theme_boost_union_is_active_theme() != true) {
            return;
        }

        // Add the accessibility support skip link to the page.
        $html .= \theme_boost_union\util\accessibility::get_accessibility_support_skip_link();

        // Add the HTML code to the hook.
        $hook->add_html($html);
    }
}
