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
 * Theme Boost Union - Course utility class
 *
 * @package    theme_boost_union
 * @copyright  2024 Daniel Neis Araujo {@link https://www.adapta.online}
 *             based on code 2022 Willian Mano {@link https://conecti.me}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course {
    /**
     * @var \stdClass $course The course object.
     */
    protected $course;

    /**
     * Class constructor.
     *
     * @param \core_course_list_element $course The course as core_course_list_element.
     */
    public function __construct($course) {
        // Remember the course.
        $this->course = $course;
    }

    /**
     * Returns the (first) course image URL, falling back to a generated image if the course does not have a course image.
     *
     * @return string The course image URL.
     */
    public function get_courseimage() {
        global $CFG, $OUTPUT;

        // Iterate over all course image files.
        foreach ($this->course->get_course_overviewfiles() as $file) {
            // If this is a valid image.
            if ($file->is_valid_image()) {
                // Compose the URL.
                $url = \core\url::make_file_url(
                    '/pluginfile.php',
                    '/' . $file->get_contextid() . '/' . $file->get_component() . '/' .
                    $file->get_filearea() . $file->get_filepath() . $file->get_filename(),
                    !$file->is_valid_image()
                );

                // And return it.
                return $url->out();
            }
        }

        // Return a generated image URL as fallback.
        return $OUTPUT->get_generated_image_for_id($this->course->id);
    }

    /**
     * Escapes a piece of HTML so that it can be stored in a data attribute of the course details popup button.
     *
     * The course details popup reads these attributes and adds their values to the page as HTML.
     * This helper has to be used instead of the escaping of Mustache, as s() does not escape numeric entities.
     * An entity like &#34; or &#60; would be decoded when the attribute is read and would become markup in the popup.
     * The result has to be printed with triple mustaches.
     *
     * @param string $html The HTML which should be shown in the popup.
     * @return string The escaped HTML.
     */
    public static function escape_for_popup_attribute(string $html): string {
        return htmlspecialchars($html, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Returns HTML to display course contacts.
     *
     * @return array The array of course contacts.
     */
    public function get_course_contacts() {

        // Initialize course contacts array.
        $contacts = [];

        // If there are course contacts.
        if ($this->course->has_course_contacts()) {
            // Get the course contacts.
            $instructors = $this->course->get_course_contacts();

            // Iterate over all course contacts.
            foreach ($instructors as $instructor) {
                // Get the user util for this user.
                $user = $instructor['user'];
                $userutil = new user($user->id);
                $contactname = fullname($user);

                // Compose the contact and add it to the array.
                $contacts[] = [
                    'id' => $user->id,
                    'contactname' => $contactname,
                    'popupcontactname' => self::escape_for_popup_attribute(s($contactname)),
                    'userpicture' => $userutil->get_user_picture(100),
                    'role' => $instructor['role']->displayname,
                    'popuprole' => self::escape_for_popup_attribute($instructor['role']->displayname),
                ];
            }
        }

        // Return the course contacts.
        return $contacts;
    }

    /**
     * Returns the (formatted) course category name.
     *
     * @return string The course category name.
     * @throws \moodle_exception
     */
    public function get_category(): string {
        // Get the course category.
        $cat = \core_course_category::get($this->course->category, IGNORE_MISSING);

        // If the category was not found for an unknown reason.
        if (!$cat) {
            // Return an empty string and avoid failing.
            return '';
        }

        // Return the formatted name.
        return $cat->get_formatted_name();
    }

    /**
     * Returns the course summary.
     *
     * @param \coursecat_helper $chelper The coursecat_helper helper object.
     * @return string|bool The course summary or false if there is no summary.
     */
    public function get_summary(\coursecat_helper $chelper): string {

        // If there is a summary.
        if ($this->course->has_summary()) {
            // Get and return the summary.
            return $chelper->get_course_formatted_summary(
                $this->course,
                ['overflowdiv' => true, 'noclean' => true, 'para' => false]
            );
        }

        // Fallback.
        return false;
    }

    /**
     * Returns course custom fields.
     *
     * @param string $datasource The data source to get the custom fields from. Either 'header' or 'listing', defaults to 'listing'.
     * @return string The string of custom fields.
     */
    public function get_custom_fields($datasource = 'listing'): string {

        // If the caller wanted to get either header or listing and if there are custom fields.
        if (($datasource == 'header' || $datasource == 'listing') && $this->course->has_custom_fields()) {
            // Get the course handler.
            $handler = \core_course\customfield\course_handler::create();

            // Get the selected fields from the settings.
            $selectedfields = get_config('theme_boost_union', 'course' . $datasource . 'selectfields');

            // If specific fields are selected, filter the fields.
            if (!empty($selectedfields)) {
                $selectedfields = explode(',', $selectedfields);
                $allfields = $this->course->get_custom_fields();
                $filteredfields = [];

                // Only keep selected fields.
                foreach ($allfields as $key => $field) {
                    if (in_array($field->get_field()->get('id'), $selectedfields)) {
                        $filteredfields[$key] = $field;
                    }
                }

                // Get and return the filtered custom fields.
                if (!empty($filteredfields)) {
                    // Get the field styling from the settings.
                    $stylefields = get_config('theme_boost_union', 'course' . $datasource . 'stylefields');

                    // If the style is set to badge, render the fields as Bootstrap badges.
                    // We avoid the effort to create a custom renderer for this small change.
                    if ($stylefields === THEME_BOOST_UNION_SETTING_SHOWAS_BADGE) {
                        $badges = '';
                        foreach ($filteredfields as $field) {
                            // Get field names and value.
                            $fieldname = $field->get_field()->get('name');
                            $fieldshortname = $field->get_field()->get('shortname');
                            $fieldtype = $field->get_field()->get('type');
                            $fieldvalue = $field->export_value();

                            // Only render if there's a value.
                            if (!empty($fieldvalue)) {
                                $badges .= \html_writer::start_span('customfieldbadge customfield_' . $fieldtype . ' me-2');
                                $badges .= \html_writer::span($fieldname . ': ', 'customfieldname visually-hidden');
                                $badges .= \html_writer::span($fieldvalue, 'customfieldvalue badge bg-info');
                                $badges .= \html_writer::end_span();
                            }
                        }
                        return $badges;

                        // Otherwise, if we should output plain text.
                    } else {
                        // Use the standard renderer for custom fields.
                        return $handler->display_custom_fields_data($filteredfields);
                    }
                }
            }

            // If no fields are selected or the filtered fields are empty, return nothing.
            return '';
        }

        // Fallback.
        return '';
    }

    /**
     * Returns the course enrolment icons.
     *
     * @return array Array of enrolment icons
     */
    public function get_enrolment_icons(): array {
        // If there are enrolment icons.
        if ($icons = enrol_get_course_info_icons($this->course)) {
            // Return them.
            return $icons;
        }

        // Fallback.
        return [];
    }

    /**
     * Return the course progress for the given user.
     *
     * @param int $userid The user ID or 0 for the current user.
     * @return int|null The user progress as percentage or null if there is no progress information.
     */
    public function get_progress($userid = 0) {
        // Get and return the user progress.
        return \core_completion\progress::get_course_progress_percentage(get_course($this->course->id), $userid);
    }
}
