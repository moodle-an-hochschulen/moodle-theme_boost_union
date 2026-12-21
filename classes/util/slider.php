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
 * Theme Boost Union - Slider utility class
 *
 * This class holds the helper functions for the slider.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slider {
    /**
     * Get the slider's background image URL from the filearea 'slidebackgroundimage'.tileno.
     *
     * Note:
     * Calling this function for each slide separately is maybe not performant. Originally it was planed to put
     * all files in one filearea. However, at the time of development
     * https://github.com/moodle/moodle/blob/master/lib/outputlib.php#L2062
     * did not support itemids in setting-files of themes.
     *
     * @param int $slideno The slide number.
     * @return string|null
     */
    public static function get_urlofslidebackgroundimage($slideno) {
        // If the slide number is apparently not valid, return.
        // Note: We just check the slide's number, we do not check if the slide is enabled or not.
        if ($slideno < 0 || $slideno > THEME_BOOST_UNION_SETTING_SLIDES_COUNT) {
            return null;
        }

        // Get the background image config for this slide.
        $bgconfig = get_config('theme_boost_union', 'slide' . $slideno . 'backgroundimage');

        // If a background image is configured.
        if (!empty($bgconfig)) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            $files = $fs->get_area_files(
                $systemcontext->id,
                'theme_boost_union',
                'slide' . $slideno . 'backgroundimage',
                false,
                'itemid',
                false
            );

            // Just pick the first file - we are sure that there is just one file.
            $file = reset($files);

            // If a file was found.
            if ($file) {
                // Build and return the image URL.
                return pluginfile::get_revisioned_pluginfile_url($file);
            }
        }

        // As no image was found, return null.
        return null;
    }

    /**
     * Helper function to map Boost Union settings ('yes'/'no') to corresponding string values ('true'/'false')
     * This is needed for Bootstrap which expects string boolean values.
     *
     * @param string $var Either 'yes' or 'no'
     */
    public static function yesno_to_boolstring($var) {
        if ($var == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            return 'true';
        } else {
            return 'false';
        }
    }
}
