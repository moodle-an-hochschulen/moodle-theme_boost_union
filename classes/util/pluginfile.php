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
 * This class serves the files of Boost Union which are requested via pluginfile.php and holds the helper functions
 * for the URLs of these files.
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

    /**
     * Serves any files associated with the theme settings.
     *
     * @param \stdClass $course
     * @param \stdClass $cm
     * @param \context $context
     * @param string $filearea
     * @param array $args
     * @param bool $forcedownload
     * @param array $options
     * @return bool
     */
    public static function serve_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
        global $CFG;

        // Serve the (general) logo files or favicon file from the theme settings.
        // This code is copied and modified from core_admin_pluginfile() in admin/lib.php.
        if (in_array($filearea, ['logo', 'logodarkmode', 'logocompact', 'logocompactdarkmode', 'favicon'])) {
            $size = array_shift($args); // The path hides the size.
            $itemid = clean_param(array_shift($args), PARAM_INT);
            $filename = clean_param(array_shift($args), PARAM_FILE);
            $themerev = theme_get_revision();
            if ($themerev <= 0) {
                // Normalise to 0 as -1 doesn't place well with paths.
                $themerev = 0;
            }

            // Extract the requested width and height.
            $maxwidth = 0;
            $maxheight = 0;
            if (preg_match('/^\d+x\d+$/', $size)) {
                [$maxwidth, $maxheight] = explode('x', $size);
                $maxwidth = clean_param($maxwidth, PARAM_INT);
                $maxheight = clean_param($maxheight, PARAM_INT);
            }

            $lifetime = 0;
            if ($itemid > 0 && $themerev == $itemid) {
                // The itemid is $CFG->themerev, when 0 or less no caching. Also no caching when they don't match.
                $lifetime = DAYSECS * 60;
            }

            // Anyone, including guests and non-logged in users, can view the logos.
            $options = ['cacheability' => 'public'];

            // Check if we've got a cached file to return. When lifetime is 0 then we don't want to cached one.
            $candidate = $CFG->localcachedir . "/theme_boost_union/$themerev/$filearea/{$maxwidth}x{$maxheight}/$filename";
            if (file_exists($candidate) && $lifetime > 0) {
                send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $options);
            }

            // Unlock session during file serving (and before the image is possibly resized).
            \core\session\manager::write_close();

            // Find the original file.
            $fs = get_file_storage();
            $filepath = "/{$context->id}/theme_boost_union/{$filearea}/0/{$filename}";
            if (!$file = $fs->get_file_by_hash(sha1($filepath))) {
                send_file_not_found();
            }

            // Check whether width/height are specified, and we can resize the image (some types such as ICO cannot be resized).
            if (
                ($maxwidth === 0 && $maxheight === 0) ||
                    !$filedata = $file->resize_image($maxwidth, $maxheight)
            ) {
                if ($lifetime) {
                    file_safe_save_content($file->get_content(), $candidate);
                }
                send_stored_file($file, $lifetime, 0, false, $options);
            }

            // If we don't want to cached the file, serve now and quit.
            if (!$lifetime) {
                send_content_uncached($filedata, $filename);
            }

            // Save, serve and quit.
            file_safe_save_content($filedata, $candidate);
            send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $options);

            // Serve all other (general) image and resource files from the theme settings.
            // This code is copied and modified from theme_boost_pluginfile() in theme/boost/lib.php.
        } else if (
            $context->contextlevel == CONTEXT_SYSTEM && ($filearea === 'backgroundimage' ||
            $filearea === 'backgroundimagedarkmode' ||
            $filearea === 'loginbackgroundimage' || $filearea === 'additionalresources' ||
                    $filearea === 'customfonts' || $filearea === 'courseheaderimageglobal' ||
                    $filearea === 'courseoverviewimagefallback' ||
                    $filearea === 'touchiconsios' || $filearea === 'uploadedsnippets' ||
                    preg_match('/^tile\d+backgroundimage$/', $filearea) ||
                    preg_match('/^slide\d+backgroundimage$/', $filearea))
        ) {
            // Unlock session during file serving.
            \core\session\manager::write_close();

            $theme = \core\output\theme_config::load('boost_union');
            // By default, theme files must be cache-able by both browsers and proxies.
            if (!array_key_exists('cacheability', $options)) {
                $options['cacheability'] = 'public';
            }
            return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);

            // Serve course header image files from course context.
        } else if ($context->contextlevel == CONTEXT_COURSE && $filearea === 'courseheaderimage') {
            // Check if the user is allowed to access the course.
            // The course header is only shown on course pages which require access to the course anyway,
            // thus the course header image must not be served to anybody else (regardless of the forcelogin setting).
            // Do not set the wantsurl session variable for this file request.
            // Otherwise, if require_login() decided to redirect the user (to the login page, for example), the user would
            // be redirected to this image file afterwards instead of the page which he wanted to visit initially.
            require_login($course, setwantsurltome: false);

            // Unlock session during file serving.
            \core\session\manager::write_close();

            // Get file storage.
            $fs = get_file_storage();

            // Get the file from the filestorage.
            $filename = clean_param(array_pop($args), PARAM_FILE);
            $itemid = clean_param(array_pop($args), PARAM_INT);

            if (
                (!$file = $fs->get_file($context->id, 'theme_boost_union', $filearea, $itemid, '/', $filename)) ||
                    $file->is_directory()
            ) {
                send_file_not_found();
            }

            // Send the file.
            send_stored_file($file, null, 0, $forcedownload, $options);

            // Serve the background files from the theme flavours.
            // This code is copied and modified from the best practices in lib/filelib.php.
        } else if ($filearea === 'flavours_look_backgroundimage' || $filearea === 'flavours_look_backgroundimagedarkmode') {
            // Check if the user is allowed to request the file and get the file serving options.
            $serveoptions = self::flavours_require_login_for_file();

            // Get file storage.
            $fs = get_file_storage();

            // Get the file from the filestorage.
            $filename = clean_param(array_pop($args), PARAM_FILE);
            // This is the themerev number in the $args array which is used for browser caching, here we ignore it.
            array_pop($args);
            $itemid = clean_param(array_pop($args), PARAM_INT);
            if (
                (!$file = $fs->get_file($context->id, 'theme_boost_union', $filearea, $itemid, '/', $filename)) ||
                    $file->is_directory()
            ) {
                send_file_not_found();
            }

            // Unlock session during file serving.
            \core\session\manager::write_close();

            // Send stored file (and cache it for 90 days, similar to other static assets within Moodle).
            send_stored_file($file, DAYSECS * 90, 0, $forcedownload, $serveoptions);

            // Serve the favicon and logo files from the theme flavours.
            // This code is copied and modified from core_admin_pluginfile() in admin/lib.php.
        } else if (
            $filearea === 'flavours_look_favicon' ||
                $filearea === 'flavours_look_logocompact' || $filearea === 'flavours_look_logo' ||
                $filearea === 'flavours_look_logocompactdarkmode' || $filearea === 'flavours_look_logodarkmode'
        ) {
            // Check if the user is allowed to request the file and get the file serving options.
            $serveoptions = self::flavours_require_login_for_file();

            // Get the parameters from the request.
            $filename = clean_param(array_pop($args), PARAM_FILE);
            $themerev = array_pop($args);
            $size = array_pop($args);
            $itemid = clean_param(array_pop($args), PARAM_INT);

            // Get the current theme rev.
            $themerevnow = theme_get_revision();

            // If the theme designer mode is on (= current theme rev is -1).
            if ($themerevnow <= 0) {
                // Normalize it to 0 as -1 doesn't play well with paths.
                $themerevnow = 0;
            }

            // Extract the requested width and height.
            $maxwidth = 0;
            $maxheight = 0;
            if (preg_match('/^\d+x\d+$/', $size)) {
                [$maxwidth, $maxheight] = explode('x', $size);
                $maxwidth = clean_param($maxwidth, PARAM_INT);
                $maxheight = clean_param($maxheight, PARAM_INT);
            }

            // Initalize lifetime as 0 = not cached.
            $lifetime = 0;
            // If a cached file is requested and if the requested revision matches the current revision.
            if ($themerev > 0 && $themerevnow == $themerev) {
                // Set lifetime with 60 days.
                $lifetime = DAYSECS * 60;
            }

            // Check if we've got a cached file to return. When lifetime is 0 then we don't want the cached one.
            $candidate = $CFG->localcachedir . "/theme_boost_union/$themerev/$filearea/$itemid/{$maxwidth}x{$maxheight}/$filename";
            if (file_exists($candidate) && $lifetime > 0) {
                send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $serveoptions);
            }

            // Unlock session during file serving (and before the image is possibly resized).
            \core\session\manager::write_close();

            // Find the original file.
            $fs = get_file_storage();
            $filepath = "/{$context->id}/theme_boost_union/{$filearea}/{$itemid}/{$filename}";
            if (!$file = $fs->get_file_by_hash(sha1($filepath))) {
                send_file_not_found();
            }

            // Check whether width/height are specified, and we can resize the image (some types such as ICO cannot be resized).
            if (
                ($maxwidth === 0 && $maxheight === 0) ||
                    !$filedata = $file->resize_image($maxwidth, $maxheight)
            ) {
                if ($lifetime) {
                    file_safe_save_content($file->get_content(), $candidate);
                }
                send_stored_file($file, $lifetime, 0, false, $serveoptions);
            }

            // If we don't want to cache the file, serve now and quit.
            if (!$lifetime) {
                send_content_uncached($filedata, $filename);
            }

            // Save, serve and quit.
            file_safe_save_content($filedata, $candidate);
            send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $serveoptions);
        } else {
            send_file_not_found();
        }
    }

    /**
     * Helper function to check if the user is allowed to request a flavour file and to compose the file serving options.
     *
     * Please note: This function may redirect the user (and thus end the request) if he is not logged in yet.
     *
     * @return array The options which should be used to serve the flavour file.
     */
    public static function flavours_require_login_for_file(): array {
        global $CFG;

        // Flavour files should not be top secret.
        // Even if they apply to particular contexts or cohorts, we do not do any hard checks if a user should be
        // allowed to request a file.
        // We just make sure that the forcelogin setting is respected. This is ok as there isn't any possibility
        // to apply a flavour to the login page / for non-logged-in users at the moment.
        if ($CFG->forcelogin) {
            // Do not enforce the site policy for this file request.
            // Otherwise, a user who has not accepted the site policy yet would not be able to see the flavour images
            // on the site policy page itself.
            if (!defined('NO_SITEPOLICY_CHECK')) {
                define('NO_SITEPOLICY_CHECK', true);
            }

            // Do not set the wantsurl session variable for this file request.
            // Otherwise, if require_login() decided to redirect the user (to the login page, for example), the user would
            // be redirected to this image file afterwards instead of the page which he wanted to visit initially.
            require_login(setwantsurltome: false);

            return ['cacheability' => 'private'];
        }

        return ['cacheability' => 'public'];
    }
}
