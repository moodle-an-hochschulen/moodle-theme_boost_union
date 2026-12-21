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
 * Theme Boost Union - Image picker utility class
 *
 * This class holds the helper functions for the companion plugin tool_imagepicker.
 *
 * @package    theme_boost_union
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class imagepicker {
    /**
     * Helper function to check if the companion plugin tool_imagepicker is available on this site.
     *
     * Boost Union uses the enhanced image picker form element provided by tool_imagepicker for its end user facing image upload
     * fields (for now: the course header image in the course settings) if that plugin is installed. If it is not installed,
     * Boost Union falls back to the plain core file manager element. This is therefore only a soft dependency.
     *
     * The plugin has to be properly installed (and not just be present on disk) as the image picker element relies on the web
     * services and the file serving of tool_imagepicker which are only registered during the installation of the plugin.
     * At the same time, the plugin code has to be present on disk (and the plugin not just be installed in the database) as
     * the image picker element class would not exist otherwise.
     *
     * When automated tests are running, the result of this function can be overridden with the
     * $CFG->theme_boost_union_toolimagepickernotinstalled switch. This allows the tests to cover the behaviour of Boost Union
     * without tool_imagepicker regardless of the fact if tool_imagepicker is really installed in the test installation or not.
     * Please note that this switch only controls what this function reports, it does not remove the companion plugin.
     * There is deliberately no switch for the opposite case as the image picker element cannot be faked without the plugin.
     *
     * @return bool True if tool_imagepicker is available, false otherwise.
     */
    public static function is_available(): bool {
        global $CFG;

        // If automated tests are running and the plugin is simulated to be not installed, report that.
        // This switch is evaluated on every call (and not remembered) as a test run may set it at any time.
        if ((defined('PHPUNIT_TEST') && PHPUNIT_TEST) || (defined('BEHAT_SITE_RUNNING') && BEHAT_SITE_RUNNING)) {
            if (!empty($CFG->theme_boost_union_toolimagepickernotinstalled)) {
                return false;
            }
        }

        // Use a static variable to remember the result as this function may be called multiple times during a request.
        static $available = null;

        // If the check has not been done yet.
        if ($available === null) {
            // Check if the plugin code is present on disk.
            // This has to be checked explicitly as the plugin manager also reports plugins which are still installed in the
            // database but whose code has been removed from disk without uninstalling them.
            // The plugin directory is resolved by core as the admin directory might have been renamed.
            $dir = \core_component::get_component_directory('tool_imagepicker');
            if ($dir !== null && file_exists($dir . '/version.php')) {
                // Ask the plugin manager about the plugin.
                // The versiondb property remains empty if the plugin is present on disk but has not been installed (yet).
                $plugininfo = \core_plugin_manager::instance()->get_plugin_info('tool_imagepicker');
                $available = ($plugininfo !== null && !empty($plugininfo->versiondb));

                // Otherwise.
            } else {
                // The plugin is not available.
                $available = false;
            }
        }

        return $available;
    }

    /**
     * Helper function to get the form element type to use for image picker fields and to register the element if needed.
     *
     * If the tool_imagepicker plugin is available, its enhanced image picker element is registered with QuickForm and its
     * element type is returned. Otherwise, the plain core file manager element type is returned as a fallback. This lets
     * consuming code simply do
     *     $mform->createElement(\theme_boost_union\util\imagepicker::get_element_type(), ...);
     * at multiple places without repeating the availability check and the registration.
     *
     * @return string The QuickForm element type to use ('toolimagepicker' or 'filemanager').
     */
    public static function get_element_type(): string {
        // If the tool_imagepicker plugin is available, register its element and use it.
        if (self::is_available()) {
            \tool_imagepicker\element::register();
            return \tool_imagepicker\element::TYPE;
        }

        // Otherwise, fall back to the plain core file manager element.
        return 'filemanager';
    }
}
