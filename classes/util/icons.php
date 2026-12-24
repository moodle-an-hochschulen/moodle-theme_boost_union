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
 * Theme Boost Union - Icons utility class
 *
 * This class holds the helper functions for the custom activity icons, the touch icons and the FontAwesome icon map.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class icons {
    /**
     * Callback function which is called from settings.php if the enable custom activity icons setting has changed.
     *
     * It checks if the setting has just been disabled. If yes, it removes all custom icons from the
     * the pix_plugins/mod folder in the Moodledata directory as they are not needed anymore.
     */
    public static function check_mod_icons_cleanup() {
        global $CFG;

        // Get the modiconsenable setting.
        $modiconsenable = get_config('theme_boost_union', 'modiconsenable');

        // If modiconsenable was just enabled, return directly as everything is fine.
        if ($modiconsenable != THEME_BOOST_UNION_SETTING_SELECT_NO) {
            return;
        }

        // Purge the content of the pix_plugins/mod folder in Moodledata.
        $pixpluginpath = $CFG->dataroot . DIRECTORY_SEPARATOR . 'pix_plugins' . DIRECTORY_SEPARATOR . 'mod';
        if (is_dir($pixpluginpath)) {
            remove_dir($pixpluginpath, false);
        }

        // Purge the theme cache to show the old icons in the GUI.
        theme_reset_all_caches();
    }

    /**
     * Callback function which is called from settings.php if the custom activity icons files setting has changed.
     *
     * First, it deletes all files that are placed within the pix_plugins/mod folder in the Moodledata directory
     * (see https://github.com/moodle/moodle/blob/15d4ea81e003439c528004a8d555a07cad0f02d3/lib/outputlib.php#L2151-L2169,
     * this location is used as third fallback for activity icons after looking for an icon in the theme and the parent theme).
     *
     * Then, it gets all icons from the files setting, picks all the valid icons which are in a folder of a valid activity
     * and stores them into the pix_plugins/mod folder in the Moodledata directory again.
     *
     * @throws \coding_exception
     * @throws \dml_exception
     * @throws \moodle_exception
     */
    public static function place_mod_icons() {
        global $CFG, $DB;

        // Get the modiconsenable setting.
        $modiconsenable = get_config('theme_boost_union', 'modiconsenable');

        // If modiconsenable is not enabled, return directly as we do not want to modify the placed icons.
        if ($modiconsenable != THEME_BOOST_UNION_SETTING_SELECT_YES) {
            return;
        }

        // Purge the content of the pix_plugins/mod folder in Moodledata.
        $pixpluginpath = $CFG->dataroot . DIRECTORY_SEPARATOR . 'pix_plugins' . DIRECTORY_SEPARATOR . 'mod';
        if (is_dir($pixpluginpath)) {
            remove_dir($pixpluginpath, true);
        }

        // Get the system context.
        $systemcontext = \context_system::instance();

        // Get filearea.
        $fs = get_file_storage();

        // Get all files from filearea.
        $files = $fs->get_area_files($systemcontext->id, 'theme_boost_union', 'modicons', false, 'itemid', true);

        // Get installed activity plugins.
        $modules = $DB->get_records('modules', [], '', 'name');

        // Iterate over the files.
        foreach ($files as $file) {
            // Pick the filename and extension.
            $trimmedfilename = pathinfo($file->get_filename(), PATHINFO_FILENAME);
            $trimmedextension = pathinfo($file->get_filename(), PATHINFO_EXTENSION);

            // If the extension is _not_ svg or png.
            if (!($trimmedextension === 'png' || $trimmedextension === 'svg')) {
                // Skip the file.
                continue;
            }

            // If the filename is _not_ icon or monologo.
            if (!($trimmedfilename === 'icon' || $trimmedfilename === 'monologo')) {
                // Skip the file.
                continue;
            }

            // Get the number of the path size.
            // We expect the use files within one folder. Such paths have a path size of three.
            // (One before the leading slash, one for the folder, one for the file).
            $pathsize = count(explode(DIRECTORY_SEPARATOR, $file->get_filepath()));

            // If the file is not placed within a single folder.
            if (empty($file->get_filepath()) || $pathsize != 3) {
                // Skip the file.
                continue;
            }

            // Pick the folder name.
            $trimmedfolder = trim($file->get_filepath(), DIRECTORY_SEPARATOR);

            // If the folder does not have a valid activity name.
            if (!array_key_exists($trimmedfolder, $modules)) {
                // Skip the file.
                continue;
            }

            // Compose the path for the icon's folder in Moodledata.
            $path = $pixpluginpath . DIRECTORY_SEPARATOR . $trimmedfolder;

            // Create the folder.
            check_dir_exists($path, true, true);

            // Write the file to Moodledata.
            if (!empty($file)) {
                $file->copy_content_to($path . DIRECTORY_SEPARATOR . $file->get_filename());
            }
        }

        // Purge the theme cache to show the new icons in the GUI.
        theme_reset_all_caches();
    }

    /**
     * Return the custom icons from the modiconsfiles file area as templatecontext structure.
     * It was designed to compose the files for the settings-modicon-filelist.mustache template.
     * This function always loads the files from the filearea which is not really performant.
     * Thus, you have to take care where and how often you use it (or add some caching).
     *
     * @return array
     * @throws \coding_exception
     * @throws \dml_exception
     */
    public static function get_modicon_templatecontext() {
        global $DB;

        // Get the system context.
        $systemcontext = \context_system::instance();

        // Get filearea.
        $fs = get_file_storage();

        // Get all files from filearea.
        $files = $fs->get_area_files($systemcontext->id, 'theme_boost_union', 'modicons', false, 'filepath,filename', true);

        // Get installed activity plugins.
        $modules = $DB->get_records('modules', [], '', 'name');

        // Initialize template data.
        $templatedata = [];

        // Iterate over the files.
        foreach ($files as $file) {
            // Initialize template object.
            $templateobject = new \stdClass();

            // Pick the filename and extension.
            $trimmedfilename = pathinfo($file->get_filename(), PATHINFO_FILENAME);
            $trimmedextension = pathinfo($file->get_filename(), PATHINFO_EXTENSION);

            // Check if we have a Moodle 4 icon, a Moodle 4 legacy icon or none of both.
            if (
                !($trimmedfilename === 'icon' || $trimmedfilename === 'monologo') ||
                    !($trimmedextension === 'svg' || $trimmedextension === 'png')
            ) {
                $templateobject->invalidname = true;
            } else if ($trimmedfilename === 'monologo') {
                $templateobject->moodle4 = true;
            } else if ($trimmedfilename === 'icon') {
                $templateobject->moodle3 = true;
            }

            // Get the number of the path size.
            // We expect the use files within one folder. Such paths have a path size of three.
            // (One before the leading slash, one for the folder, one for the file).
            $pathsize = count(explode(DIRECTORY_SEPARATOR, $file->get_filepath()));

            // Skip the root directory and all folder dot files.
            if ($pathsize < 2 || $file->get_filename() == '.') {
                continue;
            }

            // Compose and add the path to the template object.
            $templateobject->path = $file->get_filepath() . $file->get_filename();

            // If we have a file within one single folder.
            if (!empty($file->get_filepath()) && $pathsize == 3) {
                // If the folder has a valid activity name.
                $foldername = trim($file->get_filepath(), DIRECTORY_SEPARATOR);
                if (array_key_exists($foldername, $modules)) {
                    // Add the activity name to the template object.
                    $templateobject->mod = get_string('modulename', $foldername);
                }
            }

            // Add the template object to the template data stack.
            array_push($templatedata, $templateobject);
        }

        return $templatedata;
    }

    /**
     * Helper function which returns the list of possible touch icons for iOS.
     *
     * @return array A multidimensional array
     */
    public static function get_touchicons_for_ios() {
        $filenameprefix = 'apple-icon-';
        $filenamesuffixes = ['jpg', 'png'];

        $recommendedsizes = ['120x120', '152x152', '167x167', '180x180'];
        $optionalsizes = ['57x57', '60x60', '72x72', '76x76', '114x114', '144x144'];

        return [
            'filenameprefix' => $filenameprefix,
            'filenamesuffixes' => $filenamesuffixes,
            'sizes' => [
                'recommended' => $recommendedsizes,
                'optional' => $optionalsizes,
            ],
            'filenames' => [
                'recommended' => preg_filter('/^/', $filenameprefix, $recommendedsizes),
                'optional' => preg_filter('/^/', $filenameprefix, $optionalsizes),
            ],
        ];
    }

    /**
     * Callback function which is called from settings.php if the touch icon files for iOS setting has changed.
     *
     * It gets all files from the files setting, picks all the expected files (and ignores all others)
     * and stores them into an application cache for quicker access.
     *
     * @return void
     */
    public static function touchicons_for_ios_checkin() {

        // Do not run this function during the initial installation.
        // This would lead to errors as the file API is not available yet then.
        if (during_initial_install()) {
            return;
        }

        // Create cache for touch icon files.
        $cache = \cache::make('theme_boost_union', 'touchiconsios');

        // Note:
        // We deliberately do not purge the cache here before refilling it.
        // This function always rewrites the complete set of cache values ('filelist' and 'checkedin') with $cache->set()
        // further down, and these are the only keys which this cache ever holds. A purge is therefore redundant.
        // What's more, purging here is actively harmful when the cache is backed by a file store with asynchronous
        // deletion enabled: purge() would only queue a deletion task for cron which, when it eventually runs, wipes the
        // whole store - including the values which were set() right after the purge. This leaves the cache empty again,
        // triggers the on-the-fly refill on the next page load and thus creates an endless purge / refill loop.

        // Get list of possible touch icons for iOS.
        $touchiconsios = self::get_touchicons_for_ios();

        // Initialize the file list with all possible files.
        $filelist = [];
        foreach ($touchiconsios['filenames']['recommended'] as $ti) {
            $candidatefile = new \stdClass();
            $candidatefile->exists = false;
            $candidatefile->recommended = true;
            $candidatefile->filename = $ti;
            $candidatefile->size = str_replace($touchiconsios['filenameprefix'], '', $ti);
            $filelist[$ti] = $candidatefile;
        }
        foreach ($touchiconsios['filenames']['optional'] as $ti) {
            $candidatefile = new \stdClass();
            $candidatefile->exists = false;
            $candidatefile->recommended = false;
            $candidatefile->filename = $ti;
            $candidatefile->size = str_replace($touchiconsios['filenameprefix'], '', $ti);
            $filelist[$ti] = $candidatefile;
        }

        // Get the system context.
        $systemcontext = \context_system::instance();

        // Get filearea.
        $fs = get_file_storage();

        // Get touch icon files.
        $files = $fs->get_area_files($systemcontext->id, 'theme_boost_union', 'touchiconsios', false, 'itemid', false);

        // Iterate over the uploaded files and fill the file list.
        foreach ($files as $file) {
            // Get the filename including extension.
            $filename = $file->get_filename();

            // Get the filename without extension.
            $filenamewithoutext = pathinfo($filename, PATHINFO_FILENAME);

            // If the filename is a recommended filename or if it is an optional filename.
            if (
                in_array($filenamewithoutext, $touchiconsios['filenames']['recommended']) ||
                in_array($filenamewithoutext, $touchiconsios['filenames']['optional'])
            ) {
                // Get the file extension.
                $filenameextension = pathinfo($filename, PATHINFO_EXTENSION);

                // If the file extension is a valid extension.
                if (in_array($filenameextension, $touchiconsios['filenamesuffixes'])) {
                    // Set the exists flag in the return array.
                    $filelist[$filenamewithoutext]->exists = true;

                    // And set the full filename including suffix.
                    $filelist[$filenamewithoutext]->filename = $filename;
                }
            }
        }

        // Add the file list to the cache.
        $cache->set('filelist', $filelist);

        // Add a marker value to the cache which indicates that the files have been checked into the cache completely.
        // This will help to decide later if the cache is really empty (and should be refilled) or if there aren't just any
        // files uploaded.
        $cache->set('checkedin', true);
    }

    /**
     * Helper function which returns the templatecontext with the file list for the uploaded touch icons for iOS.
     *
     * @return array The array of files.
     */
    public static function get_touchicons_for_ios_templatecontext() {
        // Create cache for touch icon files.
        $cache = \cache::make('theme_boost_union', 'touchiconsios');

        // If the cache is completely empty, check the files in on-the-fly.
        if ($cache->get('checkedin') != true) {
            self::touchicons_for_ios_checkin();
        }

        // Get the cached file list.
        $filelist = $cache->get('filelist');

        // The filelist in the cache is already structured in a way that it can be directly used as templatecontext :).
        // Thus, return the templatecontext (and remove the array indices for proper rendering in Mustache).
        return array_values($filelist);
    }

    /**
     * Returns the HTML code to add the touch icons to the page.
     *
     * @return string
     */
    public static function get_touchicons_html_for_page() {
        // Create cache for touch icon files for iOS.
        $cache = \cache::make('theme_boost_union', 'touchiconsios');

        // If the cache is completely empty, check the files in on-the-fly.
        if ($cache->get('checkedin') != true) {
            self::touchicons_for_ios_checkin();
        }

        // Get the cached file list.
        $filelist = $cache->get('filelist');

        // Initialize string.
        $touchiconstring = '';

        // If there are files uploaded.
        if (is_array($filelist) && count($filelist) > 0) {
            // Iterate over the files and fill the string with the file list.
            foreach ($filelist as $file) {
                // If the file exists (i.e. it has been uploaded).
                if ($file->exists == true) {
                    // Build the file URL.
                    $systemcontext = \context_system::instance();
                    $fileurl = new \core\url('/pluginfile.php/' . $systemcontext->id . '/theme_boost_union/touchiconsios/' .
                        theme_get_revision() . '/' . $file->filename);

                    // Compose and append the HTML tag.
                    $touchiconstring .= '<link rel="apple-touch-icon" sizes="';
                    $touchiconstring .= $file->size;
                    $touchiconstring .= '" href="' . $fileurl->out() . '">';
                }
            }
        }

        // Return the string.
        return $touchiconstring;
    }

    /**
     * Helper function to build the map of FA icons to be used in the smart menu item icon autocomplete setting.
     * It returns both the Moodle core icon mappings and all other available FontAwesome icons.
     *
     * @return array An array which holds the full icon map.
     */
    public static function build_fa_icon_map() {
        global $CFG;

        // Check if we have the icon map in the cache.
        $cache = \cache::make('theme_boost_union', 'fontawesomeicons');
        $iconmap = $cache->get('iconmap');

        // If the icon map is already in the cache, return it.
        if ($iconmap !== false) {
            return $iconmap;
        }

        // Initialize icon map if not in cache.
        $iconmap = [];

        // Step 1: Get all Moodle core icon mappings.

        // Load the theme config.
        $theme = \core\output\theme_config::load('boost_union');

        // Get the FA system.
        $faiconsystem = \core\output\icon_system_fontawesome::instance($theme->get_icon_system());

        // Get the raw icon map.
        $iconmapraw = $faiconsystem->get_core_icon_map();

        // Iterate over the raw icon map.
        foreach ($iconmapraw as $iconname => $faname) {
            // Fill the icon into the icon list.
            $iconmap[$iconname] = [
                'class' => $faname,
                'source' => 'core',
            ];
        }

        // Define the FontAwesome variables file path first.
        // Since Moodle 5.3 (MDL-88766), FontAwesome is shipped as a bundle in the lib directory outside of the public
        // directory, which is why the file is looked up relative to $CFG->root and not relative to $CFG->dirroot.
        $variablesfile = $CFG->root . '/lib/bundles/fontawesome/scss/_variables.scss';

        // If the variables file exists.
        if (file_exists($variablesfile)) {
            // Read the variables file content.
            $content = file_get_contents($variablesfile);

            // Step 2: Add all available FontAwesome solid icons from $fa-icons array.

            // Extract the $fa-icons section using a quite simple approach.
            // Find the beginning of $fa-icons array.
            $faiconsstart = strpos($content, '$fa-icons:');
            if ($faiconsstart !== false) {
                // Find the end of $fa-icons array (right before $fa-brand-icons starts).
                $fabrandstart = strpos($content, '$fa-brand-icons:', $faiconsstart);
                if ($fabrandstart !== false) {
                    // Extract just the $fa-icons section.
                    $faiconsection = substr($content, $faiconsstart, $fabrandstart - $faiconsstart);

                    // Extract all icon names from the $fa-icons array with a simple pattern.
                    preg_match_all('/"([a-z0-9\-]+)"/', $faiconsection, $solidmatches);

                    // If we found any icon names.
                    if (!empty($solidmatches[1])) {
                        // Process the icons.
                        foreach ($solidmatches[1] as $iconname) {
                            $fasolidclass = 'fa-' . $iconname;

                            // Add icon to the icon map, ignoring the fact by purpose that the icon could already be there from
                            // core.
                            $iconmap['theme_boost_union:fa-' . $iconname] = [
                                'class' => $fasolidclass,
                                'source' => 'fasolid',
                            ];
                        }
                    }
                }
            }

            // Step 3: Add all available FontAwesome brand icons from $fa-brand-icons array.

            // Find the beginning of $fa-brand-icons array.
            $fabrandstart = strpos($content, '$fa-brand-icons:');
            if ($fabrandstart !== false) {
                // Extract the $fa-brand-icons section.
                $fabrandsection = substr($content, $fabrandstart);

                // Extract all brand icon names from the $fa-brand-icons array with a simple pattern.
                preg_match_all('/"([a-z0-9\-]+)"/', $fabrandsection, $brandmatches);

                // If we found any brand icon names.
                if (!empty($brandmatches[1])) {
                    // Process the brand icons.
                    foreach ($brandmatches[1] as $brandname) {
                        $fabrandclass = 'fa-' . $brandname;

                        // Add brand icon to the icon map.
                        $iconmap['theme_boost_union:fa-' . $brandname] = [
                            'class' => $fabrandclass,
                            'source' => 'fabrand',
                        ];
                    }
                }
            }
        }

        // Sort the icons array by key.
        asort($iconmap);

        // Step 4: Add the blank FontAwesome icon to the very beginning of the icon map.
        // This icon is not contained in the FontAwesome variables file, but should be usable as smart menu item.
        $blankicon = [
            'class' => 'fa-fw',
            'source' => 'fablank',
        ];
        $iconmap = ['theme_boost_union:fa-fw' => $blankicon] + $iconmap;

        // Store the icon map in cache for future requests.
        $cache->set('iconmap', $iconmap);

        // Return icon map.
        return $iconmap;
    }

    /**
     * Map icons for font-awesome themes.
     * This function is only processed when the Moodle cache is cleared and not on every page load.
     * That's why we created the self::reset_fontawesome_icon_map() method and call it everytime a smart menu item
     * is saved with an icon.
     */
    public static function get_fontawesome_icon_map() {
        // Init icon mapping with icons which are included in any case.
        $iconmapping = [
            'theme_boost_union:info' => 'fa-info-circle',
            'theme_boost_union:viewall' => 'fa-list-check',
            'theme_boost_union:autofix' => 'fa-wand-magic-sparkles',
            'theme_boost_union:muted' => 'fa-bell-slash',
            'theme_boost_union:unmuted' => 'fa-bell',
            'theme_boost_union:flavours' => 'fa-pepper-hot',
            'theme_boost_union:tenants' => 'fa-shapes',
            'theme_boost_union:darkmodeset' => 'fa-square-check',
            'theme_boost_union:darkmodeinvalid' => 'fa-square-xmark',
            'theme_boost_union:darkmode' => 'fa-moon',
            // DEVELOPER NOTE:
            // If you add any new icons to this mapping,
            // do not forget to add a SVG fallback as well to avoid that the
            // test_get_fontawesome_icon_map unit test in Moodle core breaks.
        ];

        // Get the FontAwesome icons which are used by smart menus currently.
        $faicons = \theme_boost_union\smartmenu\smartmenu_item::get_all_fa_icons();

        // Get the list of all Font Awesome icons.
        $allicons = self::build_fa_icon_map();

        // Process the icons one by one.
        foreach ($faicons as $i) {
            // Determine the fa class.
            $faclass = str_replace('theme_boost_union:', '', $i);

            // Append known icon source.
            if ($allicons[$i]['source'] == 'fasolid') {
                $faclass .= ' fas';
            } else if ($allicons[$i]['source'] == 'fabrand') {
                $faclass .= ' fab';
            }

            // Add the icon to the mapping.
            $iconmapping[$i] = $faclass;
        }

        // Return.
        return $iconmapping;
    }

    /**
     * Helper function to reset the icon system used as callback function when saving a smart menu item with an icon.
     */
    public static function reset_fontawesome_icon_map() {
        // Reset the icon system cache.
        // There is the function \core\output\icon_system::reset_caches() which does seem to be only usable in unit tests.
        // Thus, we clear the icon system cache brutally.
        $instance = \core\output\icon_system::instance(\core\output\icon_system::FONTAWESOME);
        $cache = \cache::make('core', 'fontawesomeiconmapping');
        $mapkey = 'mapping_' . preg_replace('/[^a-zA-Z0-9_]/', '_', get_class($instance));
        $cache->delete($mapkey);
        // And rebuild it brutally.
        $instance->get_icon_name_map();
    }
}
