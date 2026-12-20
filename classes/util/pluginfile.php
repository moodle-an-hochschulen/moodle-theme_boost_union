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
 * Theme Boost Union - Pluginfile utility class
 *
 * This class holds the helper functions for the URLs of the files which are served by pluginfile.php.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pluginfile {
    /**
     * Helper function to build the pluginfile URL of a stored file, including a revision parameter for cache busting.
     *
     * The plain pluginfile URL of a stored file is composed of its context, component, filearea, item id, path and name only.
     * If a file is replaced by another file with the same name (which is what happens when an image is cropped with the
     * tool_imagepicker element or when a file with the same name is uploaded again), the URL does not change and the browser
     * keeps showing the cached old file until its cache lifetime has expired.
     * The revision parameter which is added by this function carries the time when the file was last modified. It changes the
     * URL whenever the file changes and makes the browser fetch the file again. It is ignored by pluginfile.php.
     *
     * @param \stored_file $file The stored file.
     * @return \core\url The URL to the file.
     */
    public static function get_revisioned_pluginfile_url(\stored_file $file) {
        // Build the plain pluginfile URL.
        $url = \core\url::make_pluginfile_url(
            $file->get_contextid(),
            $file->get_component(),
            $file->get_filearea(),
            $file->get_itemid(),
            $file->get_filepath(),
            $file->get_filename()
        );

        // Add the revision parameter.
        $url->param('rev', $file->get_timemodified());

        return $url;
    }
}
