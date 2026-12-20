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

use theme_boost_union\coursesettings\coursesettings;

/**
 * Theme Boost Union - Course header utility class
 *
 * This class holds the helper functions which build the URLs of the course header images and of the course overview
 * fallback image.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courseheader {
    /**
     * Helper function which returns the course header image url, picking the current course from the course settings
     * or the global image from the theme.
     * If no course header image can should be shown for the current course, the function returns null.
     *
     * @return null | string
     */
    public static function get_course_header_image_url() {
        global $PAGE;

        // If the current course is the frontpage course (which means that we are not within any real course),
        // directly return null.
        if (isset($PAGE->course->id) && $PAGE->course->id == SITEID) {
            return null;
        }

        // Check if this course format is excluded from the course header feature.
        if (
            isset($PAGE->course->format) &&
                coursesettings::is_courseformat_excluded_from_courseheaderfeature($PAGE->course->format)
        ) {
            return null;
        }

        // Get the configured course header image source.
        $courseheaderimagesource = get_config('theme_boost_union', 'courseheaderimagesource');

        // Handle the different image source options.
        switch ($courseheaderimagesource) {
            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSEPLUSGLOBAL:
                // Try course overview files first, then global fallback.
                $courseimage = self::get_revisioned_course_image_url($PAGE->course);
                if ($courseimage) {
                    return $courseimage;
                }
                // Fall through to global image.
                return self::get_revisioned_global_course_header_image_url();

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSENOGLOBAL:
                // Only course image, no fallback.
                return self::get_revisioned_course_image_url($PAGE->course);

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSGLOBAL:
                // Try dedicated course images first, then global fallback.
                $dedicatedimage = self::get_revisioned_dedicated_course_header_image_url($PAGE->course->id);
                if ($dedicatedimage) {
                    return $dedicatedimage;
                }
                // Fall through to global image.
                return self::get_revisioned_global_course_header_image_url();

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDNOGLOBAL:
                // Only dedicated course images, no fallback.
                return self::get_revisioned_dedicated_course_header_image_url($PAGE->course->id);

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSEPLUSGLOBAL:
                // Try dedicated course images first.
                $dedicatedimage = self::get_revisioned_dedicated_course_header_image_url($PAGE->course->id);
                if ($dedicatedimage) {
                    return $dedicatedimage;
                }
                // Then try course overview files.
                $courseimage = self::get_revisioned_course_image_url($PAGE->course);
                if ($courseimage) {
                    return $courseimage;
                }
                // Fall through to global image.
                return self::get_revisioned_global_course_header_image_url();

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSENOGLOBAL:
                // Try dedicated course images first.
                $dedicatedimage = self::get_revisioned_dedicated_course_header_image_url($PAGE->course->id);
                if ($dedicatedimage) {
                    return $dedicatedimage;
                }
                // Then try course overview files, no fallback.
                return self::get_revisioned_course_image_url($PAGE->course);

            case THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL:
            default:
                // Only global image.
                return self::get_revisioned_global_course_header_image_url();
        }
    }

    /**
     * Helper function to get the global course header image URL.
     *
     * @return \core\url|null The URL to the global course header image or null if none is configured.
     */
    public static function get_revisioned_global_course_header_image_url() {
        // If a global image is configured.
        if (get_config('theme_boost_union', 'courseheaderimageglobal')) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            $files = $fs->get_area_files(
                $systemcontext->id,
                'theme_boost_union',
                'courseheaderimageglobal',
                false,
                'itemid',
                false
            );

            // Just pick the first file - we are sure that there is just one file.
            $file = reset($files);

            // If we have a file, build and return the image URL.
            if ($file) {
                return pluginfile::get_revisioned_pluginfile_url($file);
            }
        }

        // As no picture was found, return null.
        return null;
    }

    /**
     * Helper function to get the dedicated course header image URL for a specific course.
     *
     * @param int $courseid The course ID.
     * @return \core\url|null The URL to the dedicated course header image or null if none is configured.
     */
    public static function get_revisioned_dedicated_course_header_image_url($courseid) {
        // Get the course context.
        $coursecontext = \context_course::instance($courseid);

        // Get filearea.
        $fs = get_file_storage();

        // Get all files from the dedicated course header image filearea.
        $files = $fs->get_area_files($coursecontext->id, 'theme_boost_union', 'courseheaderimage', 0, 'itemid', false);

        // Just pick the first file - we are sure that there is just one file per course.
        $file = reset($files);

        // If we have a file, build and return the image URL.
        if ($file) {
            return pluginfile::get_revisioned_pluginfile_url($file);
        }

        // As no picture was found, return null.
        return null;
    }

    /**
     * Helper function to get the course image URL (from the course overview files) for a specific course, including a
     * revision parameter for cache busting.
     *
     * The URL is taken from \core_course\external\course_summary_exporter::get_course_image() which serves it from the
     * course image cache. As the file itself is not fetched here (to avoid an additional database query), the revision
     * parameter carries the time when the course was last modified instead of the time when the file was last modified.
     * The course is modified whenever its settings are saved, which is also when the course image is replaced, so the URL
     * changes whenever the course image changes (see pluginfile::get_revisioned_pluginfile_url() for the background).
     *
     * @param \stdClass $course The course object.
     * @return \core\url|null The URL to the course image or null if none is configured.
     */
    public static function get_revisioned_course_image_url($course) {
        // Get the course image URL from core.
        $courseimage = \core_course\external\course_summary_exporter::get_course_image($course);

        // If there is no course image, return null.
        if (!$courseimage) {
            return null;
        }

        // Build the URL and add the revision parameter.
        $url = new \core\url($courseimage);
        $url->param('rev', $course->timemodified);

        return $url;
    }

    /**
     * Helper function to get the course overview fallback image URL.
     *
     * @return \core\url|null The URL to the course overview fallback image or null if none is configured.
     */
    public static function get_course_overview_fallback_image_url() {
        // If a fallback image is configured.
        if (get_config('theme_boost_union', 'courseoverviewimagefallback')) {
            // Get the system context.
            $systemcontext = \context_system::instance();

            // Get filearea.
            $fs = get_file_storage();

            // Get all files from filearea.
            $files = $fs->get_area_files(
                $systemcontext->id,
                'theme_boost_union',
                'courseoverviewimagefallback',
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

        // As no picture was found, return null.
        return null;
    }
}
