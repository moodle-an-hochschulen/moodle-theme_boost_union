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
 * Theme Boost Union - Login utility class
 *
 * This class holds the helper functions for the login page.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class login {
    /**
     * Get the random number for displaying the background image on the login page randomly.
     *
     * @return int|null
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_random_loginbackgroundimage_number() {
        // Static variable.
        static $number = null;

        if ($number == null) {
            // Get the count of loginbackgroundimage files.
            $filecount = self::get_loginbackgroundimage_filecount();

            // We only return a number if images are uploaded to the loginbackgroundimage file area.
            if ($filecount > 0) {
                // If Behat tests are running.
                if (defined('BEHAT_SITE_RUNNING')) {
                    // Select the last image (to make Behat tests work).
                    $number = $filecount;
                } else {
                    // Generate random number.
                    $number = rand(1, $filecount);
                }
            }
        }

        return $number;
    }

    /**
     * Get a random class for body tag for the background image of the login page.
     *
     * @return string
     */
    public static function get_random_loginbackgroundimage_class() {
        // Get the static random number.
        $number = self::get_random_loginbackgroundimage_number();

        // Only create the class name with the random number if there is a number (=files uploaded to the file area).
        if ($number != null) {
            return 'loginbackgroundimage' . $number;
        } else {
            return '';
        }
    }

    /**
     * Return the count of files in the loginbackgroundimage file area.
     *
     * This is a performant alternative to loading all file records when only the count is needed
     * (e.g., for random number generation at login time). It supports an unlimited number of images.
     *
     * @return int
     * @throws \dml_exception
     */
    public static function get_loginbackgroundimage_filecount() {
        global $DB;

        // Static variable to remember the count for subsequent calls of this function.
        static $count = null;

        if ($count === null) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Count only actual files (excluding directory entries) in the filearea.
            $count = $DB->count_records_select(
                'files',
                'contextid = :contextid AND component = :component AND filearea = :filearea AND filename != :dot',
                [
                    'contextid' => $systemcontext->id,
                    'component' => 'theme_boost_union',
                    'filearea' => 'loginbackgroundimage',
                    'dot' => '.',
                ]
            );
        }

        return $count;
    }

    /**
     * Return the files from the loginbackgroundimage file area.
     *
     * This function loads all files from the filearea and is intended for use during theme compilation
     * (SCSS generation), where all files are needed. For per-request use (e.g., random image selection),
     * prefer self::get_loginbackgroundimage_filecount() to avoid loading all file records.
     *
     * @return array|null
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_loginbackgroundimage_files() {
        // Static variable to remember the files for subsequent calls of this function.
        static $files = null;

        if ($files == null) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            // The files are sorted by itemid, filepath and filename. As all files in this filearea share the same itemid,
            // sorting by itemid alone would result in an undefined order which could differ between database queries
            // and which would break the mapping between the image classes, the image files and the image texts.
            $files = $fs->get_area_files(
                $systemcontext->id,
                'theme_boost_union',
                'loginbackgroundimage',
                false,
                'itemid, filepath, filename',
                false
            );
        }

        return $files;
    }

    /**
     * Get the text that should be displayed for the randomly displayed background image on the login page.
     *
     * This function fetches only the single selected file record from the database instead of all files,
     * which keeps it efficient even with a large number of uploaded login background images.
     *
     * @return array (of two strings, holding the text and the text color)
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_loginbackgroundimage_text() {
        global $DB;

        // Get the random number.
        $number = self::get_random_loginbackgroundimage_number();

        // Only search for the text if there's a background image.
        if ($number != null) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Fetch only the single file record at position $number using the same ordering as
            // self::get_loginbackgroundimage_files() (i.e., sorted by itemid, filepath and filename).
            $sql = "SELECT f.filename
                      FROM {files} f
                     WHERE f.contextid = :contextid
                           AND f.component = :component
                           AND f.filearea = :filearea
                           AND f.filename != :dot
                     ORDER BY f.itemid, f.filepath, f.filename";
            $params = [
                'contextid' => $systemcontext->id,
                'component' => 'theme_boost_union',
                'filearea' => 'loginbackgroundimage',
                'dot' => '.',
            ];
            $filerecords = $DB->get_records_sql($sql, $params, $number - 1, 1);
            $filerecord = reset($filerecords);

            // Only proceed if we got a file record.
            if ($filerecord) {
                $filename = $filerecord->filename;

                // Get the config for loginbackgroundimagetext and make an array out of the lines.
                $lines = explode("\n", get_config('theme_boost_union', 'loginbackgroundimagetext'));

                // Process the lines.
                foreach ($lines as $line) {
                    $settings = explode("|", $line);
                    // If the line does not have three items, skip it.
                    if (count($settings) != 3) {
                        continue;
                    }
                    // Compare the filenames for a match.
                    if (strcmp($filename, trim($settings[0])) == 0) {
                        // Trim the second parameter as we need it more than once.
                        $settings[2] = trim($settings[2]);

                        // If the color value is not acceptable, replace it with dark.
                        if ($settings[2] != 'dark' && $settings[2] != 'light') {
                            $settings[2] = 'dark';
                        }

                        // Return the text + text color that belongs to the randomly selected image.
                        return [format_string(trim($settings[1])), $settings[2]];
                    }
                }
            }
        }

        return ['', ''];
    }

    /**
     * Helper function which returns an array of login methods on the login page.
     *
     * @return array
     */
    public static function get_loginpage_methods() {
        return [1 => 'local',
                2 => 'idp',
                3 => 'firsttimesignup',
                4 => 'guest',
        ];
    }
}
