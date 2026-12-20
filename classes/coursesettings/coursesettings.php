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
 * Theme Boost Union - Course settings utility
 *
 * @package    theme_boost_union
 * @copyright  2025 Alexander Bias, ssystems GmbH <abias@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union\coursesettings;

/**
 * Utility class containing static functions for dealing with course-specific settings.
 *
 * @package    theme_boost_union
 * @copyright  2025 Alexander Bias, ssystems GmbH <abias@ssystems.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class coursesettings {
    /**
     * Get a particular theme setting (just as it's done with get_config()),
     * but check as well if the setting is overridden for the current course.
     *
     * @param string $name The name of the setting.
     * @return mixed The requested theme setting.
     */
    public static function get_config_with_course_override($name) {
        global $DB, $PAGE;

        // If we are not on a course page or if we are on the frontpage course.
        if ($PAGE->pagelayout != 'course' || $PAGE->course->id == SITEID) {
            // Return the theme setting as normal.
            return get_config('theme_boost_union', $name);
        }

        // If the given setting may not be overridden for courses at all (anymore).
        $settingoverride = get_config('theme_boost_union', $name . '_courseoverride');
        if ($settingoverride == false) {
            // Return the theme setting as normal.
            return get_config('theme_boost_union', $name);
        }

        // Get the course ID.
        $courseid = $PAGE->course->id;

        // Create cache key for this specific course and setting combination.
        $cachekey = $courseid . '_' . $name;

        // Try to get the result from cache first.
        $cache = \cache::make('theme_boost_union', 'courseoverrides');
        $cachedresult = $cache->get($cachekey);

        // If a result was found, return it.
        // But validate it first as some aspects have still to be considered everytime the result is returned from cache.
        if ($cachedresult !== false) {
            return self::validate_course_setting_value($name, $cachedresult);
        }

        // Cache miss - get the course-specific settings from database.
        $courseconfig = $DB->get_record(
            'theme_boost_union_course',
            ['courseid' => $courseid, 'name' => $name],
            'value',
            IGNORE_MISSING
        );

        // If the course-specific setting is explicitly set to "use global default".
        if (
            $courseconfig !== false && $courseconfig !== null &&
            $courseconfig->value == THEME_BOOST_UNION_SETTING_USEGLOBAL
        ) {
            // Get the global theme setting.
            $result = get_config('theme_boost_union', $name);

            // Otherwise, if the setting is not configured to use the global default, but there is also
            // no course-specific setting for this setting (which will happen if the course settings were not saved yet).
        } else if ($courseconfig === false || $courseconfig === null) {
            // Get the global theme setting.
            $result = get_config('theme_boost_union', $name);

            // Otherwise.
        } else {
            // Use the course-specific setting.
            $result = $courseconfig->value;
        }

        // Validate the result before caching and returning it.
        $result = self::validate_course_setting_value($name, $result);

        // Store the result in cache for future requests.
        $cache->set($cachekey, $result);

        // Return the result.
        return $result;
    }

    /**
     * Get all course-specific settings for a course.
     * This function does not use the MUC by purpose and should only be used on the course settings page.
     *
     * @param int $courseid The course ID.
     * @return array Array of setting name => value pairs.
     */
    public static function get_all_course_overrides($courseid) {
        global $DB;

        $records = $DB->get_records('theme_boost_union_course', ['courseid' => $courseid], '', 'name, value');
        $settings = [];

        foreach ($records as $record) {
            $settings[$record->name] = $record->value;
        }

        return $settings;
    }

    /**
     * Set a course-specific override for a Boost Union setting.
     *
     * @param int $courseid The course ID.
     * @param string $name The name of the setting.
     * @param mixed $value The value to set. If null or empty, the setting will be deleted.
     * @return bool True on success, false on failure.
     */
    public static function set_course_setting($courseid, $name, $value) {
        global $DB;

        // Check if a record already exists for this setting.
        $existingrecord = $DB->get_record('theme_boost_union_course', ['courseid' => $courseid, 'name' => $name]);

        // If we have a value to save.
        if ($value !== null && $value !== '') {
            // If there is an existing record.
            if ($existingrecord) {
                // Update existing record.
                $existingrecord->value = $value;
                $result = $DB->update_record('theme_boost_union_course', $existingrecord);

                // Otherwise.
            } else {
                // Insert new record.
                $newrecord = new \stdClass();
                $newrecord->courseid = $courseid;
                $newrecord->name = $name;
                $newrecord->value = $value;
                $result = $DB->insert_record('theme_boost_union_course', $newrecord);
            }

            // Otherwise, no value or empty value - delete existing record if it exists.
        } else {
            if ($existingrecord) {
                $result = $DB->delete_records(
                    'theme_boost_union_course',
                    ['courseid' => $courseid, 'name' => $name]
                );
            } else {
                $result = true; // Nothing to delete, consider it successful.
            }
        }

        // Invalidate the cache for this specific setting.
        $cache = \cache::make('theme_boost_union', 'courseoverrides');
        $cachekey = $courseid . '_' . $name;
        $cache->delete($cachekey);

        return $result;
    }

    /**
     * Get options array with global default as first option.
     *
     * @param string $setting The setting name.
     * @param array $options The regular options array.
     * @return array Options array with global default prepended.
     */
    private static function get_options_with_global_default($setting, $options) {
        // Get the current global value.
        $globalvalue = get_config('theme_boost_union', $setting);

        // Find the label for the global value.
        $globallabel = isset($options[$globalvalue]) ? $options[$globalvalue] : $globalvalue;

        // Build the "Use global" option label.
        $usegloballabel = get_string('useglobaldefault', 'theme_boost_union', $globallabel);

        // Prepend the global default option.
        return [THEME_BOOST_UNION_SETTING_USEGLOBAL => $usegloballabel] + $options;
    }

    /**
     * Compose and return hide_if configuration based on the given setting's global setting value.
     *
     * @param string $settingname The name of the setting (without 'theme_boost_union_' prefix).
     * @return array The hide_if configuration array.
     */
    public static function get_hide_if_with_global_default($settingname) {
        // Get the global setting value.
        $globalvalue = get_config('theme_boost_union', $settingname);

        // Determine hide_if configuration based on global value.
        if ($globalvalue == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // If global is 'yes': Hide dependent fields only when explicitly set to 'no'.
            return [
                'element' => 'theme_boost_union_' . $settingname,
                'condition' => 'eq',
                'value' => THEME_BOOST_UNION_SETTING_SELECT_NO,
            ];
        } else {
            // If global is 'no': Hide dependent fields when not explicitly set to 'yes' (includes 'no' and 'useglobal').
            return [
                'element' => 'theme_boost_union_' . $settingname,
                'condition' => 'neq',
                'value' => THEME_BOOST_UNION_SETTING_SELECT_YES,
            ];
        }
    }

    /**
     * Get the course settings configuration array for form handling.
     *
     * @return array The course settings configuration array.
     */
    public static function get_course_settings_config() {
        // Define the course override settings we handle with their configuration.
        // The options of each setting are fetched from get_course_setting_options() which is the single place where the
        // options of the course settings are mapped. They are fetched for course form usage, i.e. without excluded options.
        return [
            'courseheaderenabled' => [
                'options' => self::get_options_with_global_default(
                    'courseheaderenabled',
                    self::get_course_setting_options('courseheaderenabled', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheaderlayout' => [
                'options' => self::get_options_with_global_default(
                    'courseheaderlayout',
                    self::get_course_setting_options('courseheaderlayout', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheaderheight' => [
                'options' => self::get_options_with_global_default(
                    'courseheaderheight',
                    self::get_course_setting_options('courseheaderheight', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheadercanvasborder' => [
                'options' => self::get_options_with_global_default(
                    'courseheadercanvasborder',
                    self::get_course_setting_options('courseheadercanvasborder', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheadercanvasbackground' => [
                'options' => self::get_options_with_global_default(
                    'courseheadercanvasbackground',
                    self::get_course_setting_options('courseheadercanvasbackground', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheadertextonimagestyle' => [
                'options' => self::get_options_with_global_default(
                    'courseheadertextonimagestyle',
                    self::get_course_setting_options('courseheadertextonimagestyle', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'courseheaderimageposition' => [
                'options' => self::get_options_with_global_default(
                    'courseheaderimageposition',
                    self::get_course_setting_options('courseheaderimageposition', true)
                ),
                'helpbutton' => true,
                'formsection' => 'courseheader',
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'hide_if' => self::get_hide_if_with_global_default('courseheaderenabled'),
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
            ],
            'sectionzeroappearance' => [
                'options' => self::get_options_with_global_default(
                    'sectionzeroappearance',
                    self::get_course_setting_options('sectionzeroappearance', true)
                ),
                'helpbutton' => true,
                'formsection' => 'sections',
                'overridecapa' => 'theme/boost_union:overridesectionincourse',
            ],
            'sectiononeplusappearance' => [
                'options' => self::get_options_with_global_default(
                    'sectiononeplusappearance',
                    self::get_course_setting_options('sectiononeplusappearance', true)
                ),
                'helpbutton' => true,
                'formsection' => 'sections',
                'overridecapa' => 'theme/boost_union:overridesectionincourse',
            ],
        ];
    }

    /**
     * Get the options which exist for a course setting (without the "Use global default" option).
     *
     * @param string $name The name of the setting.
     * @param bool $forcourseform Whether to filter the options for course form usage and do not return excluded options.
     * @return array|null The options array (value => label), or null if the setting is not a known course setting.
     */
    public static function get_course_setting_options($name, $forcourseform = false) {
        global $CFG;

        // Require own libraries.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');
        require_once($CFG->dirroot . '/theme/boost_union/locallib.php');

        switch ($name) {
            case 'courseheaderenabled':
                return \theme_boost_union\util\settings::get_yesno_options();
            case 'courseheaderlayout':
                return self::get_courseheaderlayout_options($forcourseform);
            case 'courseheaderheight':
                return self::get_courseheaderheight_options();
            case 'courseheadercanvasborder':
                return self::get_courseheadercanvasborder_options();
            case 'courseheadercanvasbackground':
                return self::get_courseheadercanvasbackground_options();
            case 'courseheadertextonimagestyle':
                return self::get_courseheadertextonimagestyle_options();
            case 'courseheaderimageposition':
                return self::get_courseheaderimageposition_options();
            case 'sectionzeroappearance':
                return self::get_sectionzeroappearance_options($forcourseform);
            case 'sectiononeplusappearance':
                return self::get_sectiononeplusappearance_options();
            default:
                return null;
        }
    }

    /**
     * Check if a value is one of the options which exist for a course setting.
     *
     * @param string $name The name of the setting.
     * @param mixed $value The value to check.
     * @param bool $forcourseform Whether to check against the options for course form usage, i.e. without excluded options.
     * @return bool True if the value is a valid option of the setting, false otherwise.
     */
    public static function is_valid_course_setting_value($name, $value, $forcourseform = false) {
        // Get the options of the setting.
        $options = self::get_course_setting_options($name, $forcourseform);

        // If the setting is unknown, no value is valid.
        if ($options === null) {
            return false;
        }

        // Only strings and numbers can be options.
        if (!is_string($value) && !is_int($value)) {
            return false;
        }

        // Check if the value is one of the options.
        return array_key_exists($value, $options);
    }

    /**
     * Get the course override settings configuration which belongs to the given course settings form section.
     *
     * @param string $formsection The form section identifier ('courseheader' or 'sections').
     * @return array The course settings configuration array (name => config), filtered by the given form section.
     */
    public static function get_course_settings_config_by_formsection($formsection) {
        // Initialize the return array.
        $config = [];

        // Iterate over all course settings.
        foreach (self::get_course_settings_config() as $name => $settingconfig) {
            // Fallback: Settings without an explicit form section belong to the course header section.
            $settingformsection = $settingconfig['formsection'] ?? 'courseheader';

            // If the form section at hand matches the requested section, remember the setting.
            if ($settingformsection === $formsection) {
                $config[$name] = $settingconfig;
            }
        }

        // Return.
        return $config;
    }

    /**
     * Get the names of the course override settings which belong to the given course settings form section.
     *
     * @param string $formsection The form section identifier ('courseheader' or 'sections').
     * @return array Array of course setting names.
     */
    public static function get_course_setting_names_by_formsection($formsection) {
        return array_keys(self::get_course_settings_config_by_formsection($formsection));
    }

    /**
     * Get a simple array of course setting names for iteration.
     *
     * @return array Array of course setting names.
     */
    public static function get_course_setting_names() {
        return array_keys(self::get_course_settings_config());
    }

    /**
     * Get the course filearea configuration array.
     *
     * @return array The course filearea configuration array.
     */
    public static function get_course_filearea_config() {
        return [
            'courseheaderimage' => [
                'overridecapa' => 'theme/boost_union:overridecourseheaderincourse',
                'importtransfercontrolledby' => 'courseheaderimporttransfer',
                'importtransfercontrolcapa' => 'theme/boost_union:transfercourseheaderduringimport',
                'restorecontrolledby' => 'theme_boost_union_restore_course_header_settings',
                'clearbeforewrite' => true,
            ],
        ];
    }

    /**
     * Get the options array for course header image position setting.
     *
     * @return array The options array for course header image position.
     */
    public static function get_courseheaderimageposition_options() {
        return [
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER =>
                get_string('imageposition_center_center', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_TOP =>
                get_string('imageposition_center_top', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_BOTTOM =>
                get_string('imageposition_center_bottom', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP =>
                get_string('imageposition_left_top', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_CENTER =>
                get_string('imageposition_left_center', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_BOTTOM =>
                get_string('imageposition_left_bottom', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_TOP =>
                get_string('imageposition_right_top', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_CENTER =>
                get_string('imageposition_right_center', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_BOTTOM =>
                get_string('imageposition_right_bottom', 'theme_boost_union'),
        ];
    }

    /**
     * Get the options array for course header height setting.
     *
     * @return array The options array for course header height.
     */
    public static function get_courseheaderheight_options() {
        return [
            THEME_BOOST_UNION_SETTING_HEIGHT_100PX => THEME_BOOST_UNION_SETTING_HEIGHT_100PX,
            THEME_BOOST_UNION_SETTING_HEIGHT_150PX => THEME_BOOST_UNION_SETTING_HEIGHT_150PX,
            THEME_BOOST_UNION_SETTING_HEIGHT_200PX => THEME_BOOST_UNION_SETTING_HEIGHT_200PX,
            THEME_BOOST_UNION_SETTING_HEIGHT_250PX => THEME_BOOST_UNION_SETTING_HEIGHT_250PX,
        ];
    }

    /**
     * Get the options array for course header canvas border setting.
     *
     * @return array The options array for course header canvas border.
     */
    public static function get_courseheadercanvasborder_options() {
        return [
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_NONE =>
                    get_string('courseheadercanvasborder_none', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_GREY =>
                    get_string('courseheadercanvasborder_grey', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_BRANDCOLOR =>
                    get_string('courseheadercanvasborder_brandcolor', 'theme_boost_union'),
        ];
    }

    /**
     * Get the options array for course header canvas background setting.
     *
     * @return array The options array for course header canvas background.
     */
    public static function get_courseheadercanvasbackground_options() {
        return [
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_TRANSPARENT =>
                    get_string('courseheadercanvasbackground_transparent', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_WHITE =>
                    get_string('courseheadercanvasbackground_white', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_LIGHTGREY =>
                    get_string('courseheadercanvasbackground_lightgrey', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_LIGHTBRANDCOLOR =>
                    get_string('courseheadercanvasbackground_lightbrandcolor', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_BRANDCOLORGRADIENTLIGHT =>
                    get_string('courseheadercanvasbackground_brandcolorgradientlight', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_BRANDCOLORGRADIENTFULL =>
                    get_string('courseheadercanvasbackground_brandcolorgradientfull', 'theme_boost_union'),
        ];
    }

    /**
     * Get the options array for course header text on image color setting.
     *
     * @return array The options array for course header text on image color.
     */
    public static function get_courseheadertextonimagestyle_options() {
        return [
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHT =>
                    get_string('courseheadertextonimagestyle_light', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHTSHADOW =>
                    get_string('courseheadertextonimagestyle_lightshadow', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHTBG =>
                    get_string('courseheadertextonimagestyle_lightbg', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARK =>
                    get_string('courseheadertextonimagestyle_dark', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARKSHADOW =>
                    get_string('courseheadertextonimagestyle_darkshadow', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARKBG =>
                    get_string('courseheadertextonimagestyle_darkbg', 'theme_boost_union'),
        ];
    }

    /**
     * Get the options array for course header layout setting.
     *
     * @param bool $forcourseform Whether to filter options for course form usage and do not return excluded layouts.
     * @return array The options array for course header layout.
     */
    public static function get_courseheaderlayout_options($forcourseform = false) {
        $options = [
            THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_STACKED =>
                    get_string('courseheaderlayoutstacked', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_HEADINGABOVE =>
                    get_string('courseheaderlayoutheadingabove', 'theme_boost_union'),
        ];

        // If this is for a course form, filter out layouts that are excluded for course-level selection.
        if ($forcourseform) {
            $excludedlayouts = get_config('theme_boost_union', 'courseheaderlayoutexclusionlist');
            if (!empty($excludedlayouts)) {
                $excludedlayouts = explode(',', $excludedlayouts);

                // Get the currently configured global layout to ensure it's always available.
                $currentgloballayout = get_config('theme_boost_union', 'courseheaderlayout');

                // Iterate over the excluded layouts.
                foreach ($excludedlayouts as $excludedlayout) {
                    // Exclude the layout, but only if it's not the currently configured global layout.
                    if ($excludedlayout != $currentgloballayout) {
                        unset($options[$excludedlayout]);
                    }
                }
            }
        }

        return $options;
    }

    /**
     * Check if course header image upload is enabled based on the courseheaderimagesource setting.
     *
     * @return bool True if course header image upload is enabled, false otherwise.
     */
    public static function courseheaderimage_is_enabled() {
        $courseheaderimagesource = get_config('theme_boost_union', 'courseheaderimagesource');
        return ($courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDNOGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSEPLUSGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSENOGLOBAL);
    }

    /**
     * Check if course header image setting is configured to use the global image.
     *
     * @return bool True if course header image has a global fallback, false otherwise.
     */
    public static function courseheaderimage_uses_global_image() {
        $courseheaderimagesource = get_config('theme_boost_union', 'courseheaderimagesource');
        return ($courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSEPLUSGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSEPLUSGLOBAL ||
                $courseheaderimagesource == THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL);
    }

    /**
     * Get the file manager options for course header image uploads.
     *
     * @return array The file manager options array.
     */
    public static function get_courseheaderimage_options() {
        global $CFG;

        // Use the same file types as core course overview files.
        $acceptedtypes = (new \core_form\filetypes_util())->normalize_file_types($CFG->courseoverviewfilesext);
        if (in_array('*', $acceptedtypes) || empty($acceptedtypes)) {
            $acceptedtypes = '*';
        }

        // Compose options.
        $options = [
            // Just use one file.
            // This option is just relevant for the plain core file manager element.
            // If the tool_imagepicker element is used, then this option is enforced by it anyway.
            'maxfiles' => 1,
            // Do not use subdirectories.
            // This option is just relevant for the plain core file manager element.
            // If the tool_imagepicker element is used, then this option is enforced by it anyway.
            'subdirs' => 0,
            // Allow really big images if the user wants to.
            'maxbytes' => $CFG->maxbytes,
            // Use the determined accepted file types.
            // This option is just relevant as-is for the plain core file manager element.
            // If the tool_imagepicker element is used, then this option is postprocessed by it.
            'accepted_types' => $acceptedtypes,
            // Allow cropping.
            // This option is only understood by the tool_imagepicker element and is ignored by the plain core file manager element
            // which is used as a fallback (as well as by the file API functions which these options are handed to as well).
            'enablecrop' => true,
        ];

        return $options;
    }

    /**
     * Check if a course format is excluded from the course header feature.
     *
     * @param string $courseformat The course format.
     * @return bool True if the course should be excluded, false otherwise.
     */
    public static function is_courseformat_excluded_from_courseheaderfeature($courseformat) {
        // If no course format is given, we cannot determine if we have to exclude it.
        // So we don't exclude it, just to be sure.
        if (empty($courseformat)) {
            return false;
        }

        // Get the excluded course formats.
        $excludedformats = get_config('theme_boost_union', 'courseheaderformatexclusionlist');

        // If no exclusion list is configured, don't exclude any course.
        if (empty($excludedformats)) {
            return false;
        }

        // The setting is stored as a comma-separated list.
        $excludedformats = explode(',', $excludedformats);

        // Check if the course format is in the exclusion list.
        return in_array($courseformat, $excludedformats);
    }

    /**
     * Get the effective course format for exclusion checking.
     * This considers both submitted form data and current course format.
     *
     * @param object $course The course object.
     * @return string The effective course format to check.
     */
    public static function get_effective_course_format($course) {
        // If we have submitted form data (which happens if the teacher changes the course format on the course settings page),
        // and that data contains a format, use it.
        $submittedformat = optional_param('format', '', PARAM_ALPHANUMEXT);
        if (!empty($submittedformat)) {
            return $submittedformat;

            // Otherwise, if the submitted course has a format set, then use it.
        } else if (property_exists($course, 'format')) {
            return $course->format;

            // Othwerwise, if the submitted course does not haven ID (which happens when creating a new course),
            // use the default course format.
        } else if (!property_exists($course, 'id')) {
            return get_config('moodlecourse', 'format');
        }

        // As last resort, return an empty string. This should not happen.
        return '';
    }

    /**
     * Validate a course setting value and apply any necessary corrections.
     * This method handles special validation logic for specific settings.
     *
     * @param string $name The name of the setting.
     * @param mixed $value The value to validate.
     * @return mixed The validated (and potentially corrected) value.
     */
    private static function validate_course_setting_value($name, $value) {
        // If the value is not one of the options which are available for the setting in a course, fall back to the global setting.
        // This covers options which were excluded by the admin in the meantime (for the courseheaderlayout and
        // sectionzeroappearance settings) as well as values which are not a known option at all. The latter must never reach
        // the page output as they might have been written by a restore of a crafted backup file.
        if (!self::is_valid_course_setting_value($name, $value, true)) {
            return get_config('theme_boost_union', $name);
        }

        // If validation passes, return the original value.
        return $value;
    }

    /**
     * Get the options array for the section 0 appearance setting.
     *
     * @param bool $forcourseform Whether to filter options for course form usage and do not return excluded appearances.
     * @return array The options array for the section 0 appearance.
     */
    public static function get_sectionzeroappearance_options($forcourseform = false) {
        $subject = get_string('sectionzerosubject', 'theme_boost_union');
        $options = [
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLEEXPANDED =>
                    get_string('sectionappearancecollapsibleexpanded', 'theme_boost_union', $subject),
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLECOLLAPSED =>
                    get_string('sectionappearancecollapsiblecollapsed', 'theme_boost_union', $subject),
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_NOTCOLLAPSIBLE =>
                    get_string('sectionappearancenotcollapsible', 'theme_boost_union', $subject),
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_HIDDEN =>
                    get_string('sectionappearancehidden', 'theme_boost_union', $subject),
        ];

        // If this is for a course form, filter out appearances that are excluded for course-level selection.
        if ($forcourseform) {
            $excludedappearances = get_config('theme_boost_union', 'sectionzeroappearanceexclusionlist');
            if (!empty($excludedappearances)) {
                $excludedappearances = explode(',', $excludedappearances);

                // Get the currently configured global appearance to ensure it's always available.
                $currentglobalappearance = get_config('theme_boost_union', 'sectionzeroappearance');

                // Iterate over the excluded appearances.
                foreach ($excludedappearances as $excludedappearance) {
                    // Exclude the appearance, but only if it's not the currently configured global appearance.
                    if ($excludedappearance != $currentglobalappearance) {
                        unset($options[$excludedappearance]);
                    }
                }
            }
        }

        return $options;
    }

    /**
     * Get the options array for the sections ≥ 1 appearance setting.
     *
     * These are the same options as for the section 0 appearance setting, but without the
     * 'Hide section entirely' option (as hiding all sections ≥ 1 would not make sense).
     *
     * @return array The options array for the sections ≥ 1 appearance.
     */
    public static function get_sectiononeplusappearance_options() {
        $subject = get_string('sectiononeplussubject', 'theme_boost_union');
        return [
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLEEXPANDED =>
                    get_string('sectionappearancecollapsibleexpanded', 'theme_boost_union', $subject),
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLECOLLAPSED =>
                    get_string('sectionappearancecollapsiblecollapsed', 'theme_boost_union', $subject),
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_NOTCOLLAPSIBLE =>
                    get_string('sectionappearancenotcollapsible', 'theme_boost_union', $subject),
        ];
    }

    /**
     * Check if a course format is supported by the section appearance feature.
     *
     * The feature is realized with course format renderer overrides which exist for the
     * 'Custom sections' ("Topics") and 'Weekly sections' course formats only.
     *
     * @param string $courseformat The course format.
     * @return bool True if the course format is supported, false otherwise.
     */
    public static function is_courseformat_supported_by_sectionfeature($courseformat) {
        return in_array($courseformat, ['topics', 'weeks']);
    }
}
