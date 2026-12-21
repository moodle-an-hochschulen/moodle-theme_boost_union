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
 * Theme Boost Union - Hook: Allows plugins to add any elements to the page <head> html tag.
 *
 * @package    theme_boost_union
 * @copyright  2024 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union\local\hook\output;

/**
 * Hook to allow plugins to add any elements to the page <head> html tag.
 *
 * @package    theme_boost_union
 * @copyright  2024 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class before_standard_head_html_generation {
    /**
     * Callback to add head elements.
     *
     * We use this callback
     * -> to add the CSS code for the tertiary navigation of the Boost Union settings pages to the page
     * -> to add the touch icons to the page
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook
     */
    public static function callback(\core\hook\output\before_standard_head_html_generation $hook): void {
        global $CFG;

        // Require library.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // Initialize HTML.
        $html = '';

        // Add some SCSS to the page to style the tertiary navigation.
        $html .= \theme_boost_union\admin_settingspage_tabs_with_tertiary::get_tertiary_navigation_css_for_head();

        // If a theme other than Boost Union or a child theme of it is active, return now.
        // This is necessary as the callback is called regardless of the active theme and we must not add the Boost Union
        // specific CSS then.
        if (theme_boost_union_is_active_theme() != true) {
            // Add the HTML code to the hook.
            $hook->add_html($html);
            return;
        }

        // Add the touch icons to the page.
        $html .= \theme_boost_union\util\icons::get_touchicons_html_for_page();

        // Add the HTML code to the hook.
        $hook->add_html($html);
    }
}
