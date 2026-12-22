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

use theme_boost_union\smartmenu\smartmenu;
use theme_boost_union\smartmenu\smartmenu_item;

/**
 * Theme Boost Union - Behat generator.
 *
 * @package    theme_boost_union
 * @copyright  2024 onwards Catalyst IT EU {@link https://catalyst-eu.net}
 * @author     Mark Johnson <mark.johnson@catalyst-eu.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_theme_boost_union_generator extends behat_generator_base {
    /**
     * Define entities that can be generated with the 'the following "x" exist(s):' steps.
     *
     * Currently supported entities:
     * - "smart menus" - Requires a location, supports all options.
     *   - Most properties can be specified as they appear on the editing form.
     *   - "presentation" is the name of the presentation type as it appears on the editing form.
     *   - "locationdata" holds the settings of the location providers as JSON string, keyed by the keys of the
     *     location providers (for example, {"testlocation": {"label": "My label"}}).
     *   - "presentationdata" holds the settings of the presentation providers as JSON string, keyed by the keys of
     *     the presentation providers (for example, {"card": {"cardsize": 2}}).
     *   - "location", "roles", "cohorts" and "languages" support multiple values as a comma-separated list.
     *   - "roles" are specified by shortname, "cohorts" are specified by idnumber and "languages" are specified by
     *     short code (for example, en, de).
     * - "smart menu items" - Requires a menu title, supports all options except file uploads.
     *   - Most properties can be specified as they appear on the editing form.
     *   - "menu" is the title of the Smart menu this item belongs to.
     *   - "categories", "completionstatus", "daterange", "customfields", "roles", "cohorts" and "languages"
     *     support multiple values as a comma-separated list.
     *   - "roles" are specified by shortname, "cohorts" are specified by idnumber and "languages" are specified by
     *     short code (for example, en, de).
     *   - "customfields" are specified in `name: value` format, where name is the name or shortname of the custom field.
     * - "setting files" - Requires a filearea and filepath.
     *   - "filearea" is the name of the filearea (e.g., 'logo', 'slide1backgroundimage', 'tile1backgroundimage').
     *   - "filepath" is the path to the file relative to dirroot (e.g., 'theme/boost_union/tests/fixtures/moodlelogo.png').
     *   - Automatically sets the corresponding config value.
     * - "flavour files" - Requires a flavour title, filearea and filepath.
     *   - "flavour" is the title of an existing flavour.
     *   - "filearea" is the flavour filearea name (e.g., 'flavours_look_logocompact', 'flavours_look_favicon').
     *   - "filepath" is the path to the file relative to dirroot (e.g., 'theme/boost_union/tests/fixtures/flavourlogo.png').
     *   - Automatically sets the corresponding flavour config value.
     * - "course overview files" - Requires a course shortname and filepath.
     *   - "course" is the course shortname (e.g., 'C1').
     *   - "filepath" is the path to the file relative to dirroot (e.g., 'theme/boost_union/tests/fixtures/login_bg1.png').
     *   - Uploads the file as a course overview file (course image).
     *   - Automatically purges the course_image cache for the course.
     * - "course header images" - Requires a course shortname and filepath.
     *   - "course" is the course shortname (e.g., 'C1').
     *   - "filepath" is the path to the file relative to dirroot (e.g., 'theme/boost_union/tests/fixtures/login_bg3.png').
     *   - Uploads the file as a dedicated course header image.
     * - "core files" - Requires a filearea and filepath.
     *   - "filearea" is the name of the Moodle core filearea (e.g., 'logo', 'logocompact', 'favicon').
     *   - "filepath" is the path to the file relative to dirroot (e.g., 'theme/boost_union/tests/fixtures/moodlelogo.png').
     *   - Uploads the file to Moodle core admin filecares and sets the corresponding config value.
     * - "flavours" - Requires a title.
     *   - "title" is the flavour title.
     *   - All other flavour settings can be specified as they appear on the flavour editing form.
     *
     * @return array[]
     */
    protected function get_creatable_entities(): array {
        return [
            'flavours' => [
                'singular' => 'flavour',
                'datagenerator' => 'flavour',
                'required' => ['title'],
            ],

            'smart menus' => [
                'singular' => 'smart menu',
                'datagenerator' => 'smartmenu',
                'required' => ['location'],
                'switchids' => [
                    'location' => 'location',
                    'showdescription' => 'showdescription',
                    'presentation' => 'presentation',
                    'mode' => 'mode',
                    'moremenubehavior' => 'moremenubehavior',
                    'roles' => 'roles',
                    'rolecontext' => 'rolecontext',
                    'cohorts' => 'cohorts',
                    'operator' => 'operator',
                    'languages' => 'languages',
                    'byadmin' => 'byadmin',
                ],
            ],

            'smart menu items' => [
                'singular' => 'smart menu item',
                'datagenerator' => 'smartmenu_item',
                'required' => ['menu'],
                'switchids' => [
                    'menu' => 'menu',
                    'itemtype' => 'type',
                    'categories' => 'category',
                    'enrolmentrole' => 'enrolmentrole',
                    'completionstatus' => 'completionstatus',
                    'daterange' => 'daterange',
                    'starredcourses' => 'starredcourses',
                    'customfields' => 'customfields',
                    'listsort' => 'listsort',
                    'displayfield' => 'displayfield',
                    'displayfieldsecond' => 'displayfieldsecond',
                    'itemmode' => 'mode',
                    'display' => 'display',
                    'target' => 'target',
                    'roles' => 'roles',
                    'rolecontext' => 'rolecontext',
                    'cohorts' => 'cohorts',
                    'operator' => 'operator',
                    'languages' => 'languages',
                    'byadmin' => 'byadmin',
                ],
            ],

            'setting files' => [
                'singular' => 'setting file',
                'datagenerator' => 'setting_file',
                'required' => ['filearea', 'filepath'],
            ],

            'flavour files' => [
                'singular' => 'flavour file',
                'datagenerator' => 'flavour_file',
                'required' => ['flavour', 'filearea', 'filepath'],
            ],

            'course overview files' => [
                'singular' => 'course overview file',
                'datagenerator' => 'course_overview_file',
                'required' => ['course', 'filepath'],
            ],

            'course header images' => [
                'singular' => 'course header image',
                'datagenerator' => 'course_header_image',
                'required' => ['course', 'filepath'],
            ],

            'core files' => [
                'singular' => 'core file',
                'datagenerator' => 'core_file',
                'required' => ['filearea', 'filepath'],
            ],
        ];
    }

    /**
     * Return the ID of an identifier from an array of ids => identifiers.
     *
     * If the identifier does not appear in the array, throw an exception with a list of allowed values.
     *
     * @param string $name
     * @param string $identifier
     * @param array $options A list of allowed options, keyed by ID.
     * @return int
     */
    protected function option_id(string $name, string $identifier, array $options): int {
        $id = array_search(trim($identifier), $options);
        if ($id === false) {
            throw new Exception("Invalid {$name}: '{$identifier}'. Allowed values are '" .
                implode("', '", $options) . "'");
        }
        return $id;
    }

    /**
     * Given a comma-separated list of location strings, return an array of location keys.
     *
     * @param string $locations A comma-separated list of locations, must be strings from the
     *                          provider_registry::get_location_options() array.
     * @return array
     */
    protected function get_location_id(string $locations): array {
        // Reset the provider registry before the providers are looked up.
        // The registry caches the providers in static properties, i.e. for the lifetime of the PHP process. The Behat
        // generators run in the Behat CLI process which lives for all scenarios of a Behat run. Without this reset,
        // the generator would get the providers which have been cached in an earlier scenario. In particular, the test
        // providers would be missing if the registry has been filled while the test providers were not enabled yet.
        \theme_boost_union\smartmenu\provider_registry::reset();

        $locationoptions = \theme_boost_union\smartmenu\provider_registry::get_location_options();
        $locationids = [];
        foreach (explode(',', $locations) as $location) {
            $location = trim($location);
            if (empty($location)) {
                continue;
            }
            $locationid = array_search($location, $locationoptions);
            if ($locationid === false) {
                throw new Exception("Invalid location '{$location}'. Allowed locations are: " . implode(',', $locationoptions));
            }
            $locationids[] = $locationid;
        }
        return $locationids;
    }

    /**
     * Return the ID for the given showdescription setting.
     *
     * @param string $showdescription
     * @return int
     * @throws Exception
     */
    protected function get_showdescription_id(string $showdescription): int {
        return $this->option_id('showdescription', $showdescription, smartmenu::get_showdescription_options());
    }

    /**
     * Return the key for the given menu presentation.
     *
     * @param string $presentation
     * @return string
     * @throws Exception
     */
    protected function get_presentation_id(string $presentation): string {
        // Reset the provider registry before the providers are looked up.
        // See get_location_id() for the reason.
        \theme_boost_union\smartmenu\provider_registry::reset();

        $options = \theme_boost_union\smartmenu\provider_registry::get_presentation_options();
        $key = array_search(trim($presentation), $options);
        if ($key === false) {
            throw new Exception("Invalid presentation: '{$presentation}'. Allowed values are '" .
                implode("', '", $options) . "'");
        }
        return (string) $key;
    }

    /**
     * Return the ID for the given menu mode.
     *
     * @param string $mode
     * @return int
     * @throws Exception
     */
    protected function get_mode_id(string $mode): int {
        return $this->option_id('mode', $mode, smartmenu::get_mode_options());
    }

    /**
     * Return the ID for the given moremenubehavriour setting.
     *
     * @param string $moremenu
     * @return int
     * @throws Exception
     */
    protected function get_moremenubehavior_id(string $moremenu): int {
        return $this->option_id('moremenu', $moremenu, smartmenu::get_moremenu_options());
    }

    /**
     * Given a comma-separated list of role shortnames, return an array of role IDs.
     *
     * @param string $roles
     * @return array
     * @throws Exception
     */
    protected function get_roles_id(string $roles): array {
        $roleids = [];
        foreach (explode(',', $roles) as $shortname) {
            $shortname = trim($shortname);
            if (empty($shortname)) {
                continue;
            }
            $roleids[] = $this->get_role_id(strtolower($shortname));
        }
        return $roleids;
    }

    /**
     * Return the ID for the given rolecontext setting.
     *
     * @param string $rolecontext
     * @return int
     * @throws Exception
     */
    protected function get_rolecontext_id(string $rolecontext): int {
        return $this->option_id('rolecontext', $rolecontext, smartmenu::get_rolecontext_options());
    }

    /**
     * Given a comma-separated list of cohort idnumbers, return an array of the cohort IDs.
     *
     * @param string $cohorts
     * @return array
     * @throws dml_exception
     */
    protected function get_cohorts_id(string $cohorts): array {
        global $DB;
        $cohortids = [];
        foreach (explode(',', $cohorts) as $idnumber) {
            $idnumber = trim($idnumber);
            if (empty($idnumber)) {
                continue;
            }
            $cohortids[] = $DB->get_field('cohort', 'id', ['idnumber' => $idnumber]);
        }
        return $cohortids;
    }

    /**
     * Return the ID for the given operator setting.
     *
     * @param string $operator
     * @return int
     * @throws Exception
     */
    protected function get_operator_id(string $operator): int {
        return $this->option_id('operator', $operator, smartmenu::get_operator_options());
    }

    /**
     * Return the ID for the given byadmin setting.
     *
     * @param string $byadmin
     * @return int
     * @throws Exception
     */
    protected function get_byadmin_id(string $byadmin): int {
        return $this->option_id('byadmin', $byadmin, smartmenu::get_byadmin_options());
    }

    /**
     * Given a comma-separated list of language short codes, return an array of each trimmed value.
     *
     * @param string $languages
     * @return array
     */
    protected function get_languages_id(string $languages): array {
        return array_map('trim', explode(',', $languages));
    }

    /**
     * Given the title of an existing Smart menu, return the menu ID.
     *
     * @param string $title
     * @return int
     * @throws dml_exception
     */
    protected function get_menu_id(string $title): int {
        global $DB;
        $id = $DB->get_field('theme_boost_union_menus', 'id', ['title' => $title]);
        if (!$id) {
            throw new Exception('Menu not found with title ' . $title);
        }
        return $id;
    }

    /**
     * Return the ID for a given smart menu item type.
     *
     * @param string $type
     * @return int
     * @throws Exception
     */
    protected function get_itemtype_id(string $type): int {
        return $this->option_id('itemtype', $type, smartmenu_item::get_types());
    }

    /**
     * Given a comma-separated list of course category ID numbers, return an array of the category IDs.
     *
     * @param string $categories
     * @return array
     * @throws dml_exception
     */
    protected function get_categories_id(string $categories): array {
        global $DB;
        $categories = explode(',', $categories);
        $categoryids = [];
        foreach ($categories as $idnumber) {
            $idnumber = trim($idnumber);
            if (empty($idnumber)) {
                continue;
            }
            $categoryids[] = $DB->get_field('course_categories', 'id', ['idnumber' => $idnumber]);
        }
        return $categoryids;
    }

    /**
     * Return role IDs for the enrolmentrole setting. {@see get_roles_id}
     *
     * @param string $roles
     * @return array
     * @throws Exception
     */
    protected function get_enrolmentrole_id(string $roles): array {
        return $this->get_roles_id($roles);
    }

    /**
     * Given a comma-separated list of completion status settings, return an array of completion status IDs.
     *
     * @param string $completionstatuses
     * @return array
     * @throws Exception
     */
    protected function get_completionstatus_id(string $completionstatuses): array {
        $completionstatusids = [];
        $statuses = smartmenu_item::get_completionstatus_options();
        foreach (explode(',', $completionstatuses) as $completionstatus) {
            $completionstatusids[] = $this->option_id('completionstatus', $completionstatus, $statuses);
        }
        return $completionstatusids;
    }

    /**
     * Given a comma-separated list of date range settings, return an array of date range IDs.
     *
     * @param string $dateranges
     * @return array
     * @throws Exception
     */
    protected function get_daterange_id(string $dateranges): array {
        $daterangeids = [];
        $ranges = smartmenu_item::get_daterange_options();
        foreach (explode(',', $dateranges) as $daterange) {
            $daterangeids[] = $this->option_id('daterange', $daterange, $ranges);
        }
        return $daterangeids;
    }

    /**
     * Return the ID of the given starredcourses option.
     *
     * @param string $starredcourses
     * @return int
     * @throws Exception
     */
    protected function get_starredcourses_id(string $starredcourses): int {
        return $this->option_id('starredcourses', $starredcourses, smartmenu_item::get_starredcourses_options());
    }

    /**
     * Return an array of custom field settings.
     *
     * Given a comma-separated list of `name: value` pairs for custom fields, return an array of [name => value].
     *
     * @param string $customfields
     * @return array
     * @throws dml_exception
     */
    protected function get_customfields_id(string $customfields): array {
        global $DB;
        $customfields = explode(',', $customfields);
        $customfieldids = [];
        foreach ($customfields as $customfield) {
            if (empty(trim($customfield))) {
                continue;
            }
            [$identifier, $value] = explode(':', $customfield);
            $identifier = trim($identifier);
            $shortname = $DB->get_field_select(
                'customfield_field',
                'shortname',
                'name = ? OR shortname = ?',
                [$identifier, $identifier]
            );
            if (!$shortname) {
                throw new Exception('No custom field found with name or shortname ' . $identifier);
            }
            $customfieldids[$shortname] = trim($value);
        }
        return $customfieldids;
    }

    /**
     * Return the ID of the given listsort option.
     *
     * @param string $listsort
     * @return int
     * @throws Exception
     */
    protected function get_listsort_id(string $listsort): int {
        return $this->option_id('listsort', $listsort, smartmenu_item::get_listsort_options());
    }

    /**
     * Return the ID of the given displayfield option.
     *
     * @param string $displayfield
     * @return int
     * @throws Exception
     */
    protected function get_displayfield_id(string $displayfield): int {
        return $this->option_id('displayfield', $displayfield, smartmenu_item::get_displayfield_options());
    }

    /**
     * Return the ID of the given displayfieldsecond option.
     *
     * @param string $displayfieldsecond
     * @return int
     * @throws Exception
     */
    protected function get_displayfieldsecond_id(string $displayfieldsecond): int {
        return $this->option_id('displayfieldsecond', $displayfieldsecond, smartmenu_item::get_displayfieldsecond_options());
    }

    /**
     * Return the ID of the given Smart menu item mode setting.
     *
     * @param string $mode
     * @return int
     * @throws Exception
     */
    protected function get_itemmode_id(string $mode): int {
        return $this->option_id('itemmode', $mode, smartmenu_item::get_mode_options());
    }

    /**
     * Return the ID of the given display setting.
     *
     * @param string $display
     * @return int
     * @throws Exception
     */
    protected function get_display_id(string $display): int {
        return $this->option_id('display', $display, smartmenu_item::get_display_options());
    }

    /**
     * Return the ID of the given target setting.
     *
     * @param string $target
     * @return int
     * @throws Exception
     */
    protected function get_target_id(string $target): int {
        return $this->option_id('target', $target, smartmenu_item::get_target_options());
    }

    /**
     * Helper function to create a file in the theme_boost_union component.
     *
     * @param string $filearea The filearea for the file.
     * @param string $filepath The path to the source file (relative to dirroot).
     * @param int $itemid The itemid for the file (default 0).
     * @return stored_file The created file.
     * @throws Exception
     */
    protected function create_theme_file(string $filearea, string $filepath, int $itemid = 0): \stored_file {
        global $CFG;

        // Require filelib.
        require_once($CFG->libdir . '/filelib.php');

        // Compose the full path to the source file.
        $fullpath = $CFG->dirroot . '/' . $filepath;

        // Check that the file exists.
        if (!file_exists($fullpath)) {
            throw new Exception('File not found: ' . $fullpath);
        }

        // Get the system context.
        $systemcontext = context_system::instance();

        // Prepare file record.
        $filerecord = [
            'contextid' => $systemcontext->id,
            'component' => 'theme_boost_union',
            'filearea'  => $filearea,
            'itemid'    => $itemid,
            'filepath'  => '/',
            'filename'  => basename($fullpath),
        ];

        // Get file storage.
        $fs = get_file_storage();

        // Delete existing file if any.
        $existingfile = $fs->get_file(
            $filerecord['contextid'],
            $filerecord['component'],
            $filerecord['filearea'],
            $filerecord['itemid'],
            $filerecord['filepath'],
            $filerecord['filename']
        );
        if ($existingfile) {
            $existingfile->delete();
        }

        // Create and return file from path.
        return $fs->create_file_from_pathname($filerecord, $fullpath);
    }

    /**
     * Create a theme setting file.
     *
     * @param array $data Must contain 'filearea' and 'filepath'.
     * @return void
     * @throws Exception
     */
    protected function process_setting_file(array $data): void {
        // Extract data.
        $filearea = $data['filearea'];
        $filepath = $data['filepath'];

        // Create the file using the helper function.
        $file = $this->create_theme_file($filearea, $filepath, 0);

        // Set the config value to the filepath (as required by admin_setting_configstoredfile).
        // The config name matches the filearea name (e.g., 'slide1backgroundimage').
        set_config($filearea, $file->get_filepath() . $file->get_filename(), 'theme_boost_union');
    }

    /**
     * Create a flavour file.
     *
     * @param array $data Must contain 'flavour', 'filearea' and 'filepath'.
     * @return void
     * @throws Exception
     */
    protected function process_flavour_file(array $data): void {
        global $DB;

        // Extract data.
        $flavourtitle = $data['flavour'];
        $filearea = $data['filearea'];
        $filepath = $data['filepath'];

        // Get the flavour ID by title.
        $flavourid = $DB->get_field('theme_boost_union_flavours', 'id', ['title' => $flavourtitle]);
        if (!$flavourid) {
            throw new Exception('Flavour not found with title: ' . $flavourtitle);
        }

        // Create the file using the helper function with the flavour ID as itemid.
        $file = $this->create_theme_file($filearea, $filepath, $flavourid);

        // Set the flavour database field to the filepath (similar to set_config for global settings).
        // Map the filearea to the corresponding database field name by removing the 'flavours_' prefix.
        $fieldname = str_replace('flavours_', '', $filearea);
        $DB->set_field(
            'theme_boost_union_flavours',
            $fieldname,
            $file->get_filepath() . $file->get_filename(),
            ['id' => $flavourid]
        );
    }

    /**
     * Create a course overview file (course image).
     *
     * @param array $data Must contain 'course' and 'filepath'.
     * @return void
     * @throws Exception
     */
    protected function process_course_overview_file(array $data): void {
        global $CFG, $DB;

        // Extract data.
        $courseshortname = $data['course'];
        $filepath = $data['filepath'];

        // Get the course ID by shortname.
        $courseid = $DB->get_field('course', 'id', ['shortname' => $courseshortname]);
        if (!$courseid) {
            throw new Exception('Course not found with shortname: ' . $courseshortname);
        }

        // Get the course context.
        $coursecontext = context_course::instance($courseid);

        // Get the file storage.
        $fs = get_file_storage();

        // Get the source file path.
        $sourcepath = $CFG->dirroot . '/' . $filepath;
        if (!file_exists($sourcepath)) {
            throw new Exception('Source file not found: ' . $sourcepath);
        }

        // Get the filename from the path.
        $filename = basename($sourcepath);

        // Prepare file record for course overview files.
        $filerecord = [
            'contextid' => $coursecontext->id,
            'component' => 'course',
            'filearea'  => 'overviewfiles',
            'itemid'    => 0,
            'filepath'  => '/',
            'filename'  => $filename,
        ];

        // Create the file from the source.
        $fs->create_file_from_pathname($filerecord, $sourcepath);

        // Purge the course_image cache for this specific course.
        // This is necessary because the course image is cached in core/course_image.
        \cache::make('core', 'course_image')->delete($courseid);
    }

    /**
     * Create a course header image.
     *
     * @param array $data Must contain 'course' and 'filepath'.
     * @return void
     * @throws Exception
     */
    protected function process_course_header_image(array $data): void {
        global $CFG, $DB;

        // Extract data.
        $courseshortname = $data['course'];
        $filepath = $data['filepath'];

        // Get the course ID by shortname.
        $courseid = $DB->get_field('course', 'id', ['shortname' => $courseshortname]);
        if (!$courseid) {
            throw new Exception('Course not found with shortname: ' . $courseshortname);
        }

        // Get the course context.
        $coursecontext = context_course::instance($courseid);

        // Get the file storage.
        $fs = get_file_storage();

        // Get the source file path.
        $sourcepath = $CFG->dirroot . '/' . $filepath;
        if (!file_exists($sourcepath)) {
            throw new Exception('Source file not found: ' . $sourcepath);
        }

        // Get the filename from the path.
        $filename = basename($sourcepath);

        // Prepare file record for course header image.
        $filerecord = [
            'contextid' => $coursecontext->id,
            'component' => 'theme_boost_union',
            'filearea'  => 'courseheaderimage',
            'itemid'    => 0,
            'filepath'  => '/',
            'filename'  => $filename,
        ];

        // Create the file from the source.
        $fs->create_file_from_pathname($filerecord, $sourcepath);
    }

    /**
     * Process a core file upload.
     *
     * @param array $data Must contain 'filearea' and 'filepath'.
     * @return void
     * @throws Exception
     */
    protected function process_core_file(array $data): void {
        global $CFG;

        // Require filelib.
        require_once($CFG->libdir . '/filelib.php');

        // Compose the full path to the source file.
        $fullpath = $CFG->dirroot . '/' . ltrim($data['filepath'], '/');

        // Check that the file exists.
        if (!file_exists($fullpath)) {
            throw new Exception('File not found: ' . $fullpath);
        }

        // Get the system context.
        $systemcontext = context_system::instance();

        // Prepare file record for core admin files.
        $filerecord = [
            'contextid' => $systemcontext->id,
            'component' => 'core_admin',
            'filearea'  => $data['filearea'],
            'itemid'    => 0,
            'filepath'  => '/',
            'filename'  => basename($fullpath),
        ];

        // Get file storage.
        $fs = get_file_storage();

        // Delete existing file if any.
        $existingfile = $fs->get_file(
            $filerecord['contextid'],
            $filerecord['component'],
            $filerecord['filearea'],
            $filerecord['itemid'],
            $filerecord['filepath'],
            $filerecord['filename']
        );
        if ($existingfile) {
            $existingfile->delete();
        }

        // Create file from path.
        $fs->create_file_from_pathname($filerecord, $fullpath);

        // Set the corresponding config value to activate the file.
        set_config($data['filearea'], basename($fullpath));
    }
}
