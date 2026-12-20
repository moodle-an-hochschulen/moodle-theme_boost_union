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
 * Theme Boost Union - Navbar utility class
 *
 * This class holds the helper functions for the navbar.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class navbar {
    /**
     * Returns the HTML code for the starred courses popover.
     * It fetches all favorite courses and renders them as a popover menu.
     *
     * This function is copied and modified from block_starredcourses_external::get_starred_courses()
     *
     * @return string HTML to display in the navbar.
     */
    public static function get_navbar_starredcoursespopover() {
        global $CFG, $USER, $OUTPUT;

        // Require library.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // If a theme other than Boost Union or a child theme of it is active, return directly.
        // This is necessary as the callback is called regardless of the active theme.
        if (theme_boost_union_is_active_theme() != true) {
            return '';
        }

        // The popover is relevant only for logged-in users. If the user is not logged in, return directly.
        if (!isloggedin()) {
            return '';
        }

        // If the popover is disabled, return directly.
        $setting = get_config('theme_boost_union', 'shownavbarstarredcourses');
        if (!isset($setting) || $setting != THEME_BOOST_UNION_SETTING_SELECT_YES) {
            return '';
        }

        // Get the user context.
        $usercontext = \context_user::instance($USER->id);

        // Get the user favourites service, scoped to a single user (their favourites only).
        $userservice = \core_favourites\service_factory::get_service_for_user_context($usercontext);

        // Get the favourites, by type, for the user.
        $favourites = $userservice->find_favourites_by_type('core_course', 'courses');

        // If there aren't any favourite courses, return directly.
        if (!$favourites) {
            return '';
        }

        // Pick the course IDs from the course objects.
        $favouritecourseids = array_map(
            function ($favourite) {
                return $favourite->itemid;
            },
            $favourites
        );

        // Get all courses that the current user is enrolled in, restricted down to favourites.
        $filteredcourses = [];
        if ($favouritecourseids) {
            $courses = course_get_enrolled_courses_for_logged_in_user(
                0,
                0,
                null,
                null,
                COURSE_DB_QUERY_LIMIT,
                $favouritecourseids
            );
            [$filteredcourses, $processedcount] = course_filter_courses_by_favourites(
                $courses,
                $favouritecourseids,
                0
            );
        }
        // Grab the course ids.
        $filteredcourseids = array_column($filteredcourses, 'id');

        // Filter out any favourites that are not in the list of enroled courses.
        $filteredfavourites = array_filter($favourites, function ($favourite) use ($filteredcourseids) {
            return in_array($favourite->itemid, $filteredcourseids);
        });

        // Compose the template context.
        $coursesfortemplate = [];
        foreach ($filteredfavourites as $favourite) {
            $course = get_course($favourite->itemid);
            $context = \context_course::instance($favourite->itemid);
            $canviewhiddencourses = has_capability('moodle/course:viewhiddencourses', $context);

            if ($course->visible || $canviewhiddencourses) {
                $coursesfortemplate[] = [
                    'url' => new \core\url('/course/view.php', ['id' => $course->id]),
                    'fullname' => clean_string(format_string($course->fullname, true, ['context' => $context])),
                    'visible' => $course->visible == 1,
                ];
            }
        }

        // Sort the favourites by name (if there is anything to be sorted).
        if (count($coursesfortemplate) > 1) {
            usort($coursesfortemplate, function ($a, $b) {
                if ($a['fullname'] == $b['fullname']) {
                    return 0;
                }

                return strcasecmp(trim($a['fullname']), trim($b['fullname']));
            });
        }

        // Get the cog icon link target.
        $cogiconlinktarget = get_config('theme_boost_union', 'starredcourseslinktarget');
        switch ($cogiconlinktarget) {
            case THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_DASHBOARD:
                $cogiconlinktargeturl = new \core\url('/my/');
                $cogiconlinktargettitle =
                        get_string('shownavbarstarredcourses_config', 'theme_boost_union', get_string('myhome', 'core'));
                break;
            case THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_MYCOURSES:
            default:
                $cogiconlinktargeturl = new \core\url('/my/courses.php');
                $cogiconlinktargettitle =
                        get_string('shownavbarstarredcourses_config', 'theme_boost_union', get_string('mycourses', 'core'));
                break;
        }

        // Compose the popover menu.
        $html = $OUTPUT->render_from_template(
            'theme_boost_union/popover-favourites',
            [
                    'favourites' => $coursesfortemplate,
                    'cogiconlinktargeturl' => $cogiconlinktargeturl,
                    'cogiconlinktargettitle' => $cogiconlinktargettitle,
            ]
        );

        return $html;
    }
}
