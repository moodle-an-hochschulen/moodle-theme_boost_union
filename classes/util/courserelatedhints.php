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
 * Theme Boost Union - Course related hints utility class
 *
 * This class composes the course related hints which may appear on a course page below the course header.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courserelatedhints {
    /**
     * Build the course related hints HTML code.
     * This function evaluates and composes all course related hints which may appear on a course page below the course header.
     *
     * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
     * @copyright  based on code from theme_boost_campus by Kathrin Osswald.
     *
     * @return string.
     */
    public static function get_course_related_hints() {
        global $CFG, $COURSE, $PAGE, $USER, $OUTPUT;

        // Require user library.
        require_once($CFG->dirroot . '/user/lib.php');

        // Initialize HTML code.
        $html = '';

        // If the setting showhintcoursehidden is set and the visibility of the course is hidden
        // a hint for the visibility will be shown.
        if (
            get_config('theme_boost_union', 'showhintcoursehidden') == THEME_BOOST_UNION_SETTING_SELECT_YES
                && has_capability('theme/boost_union:viewhintinhiddencourse', \context_course::instance($COURSE->id))
                && $PAGE->has_set_url()
                && $COURSE->visible == false
        ) {
            // Initialize hint text.
            $hintcoursehiddentext = '';

            // The general hint will only be shown when the course is viewed.
            if ($PAGE->url->compare(new \core\url('/course/view.php'), URL_MATCH_BASE)) {
                // Use the default hint text for hidden courses.
                $hintcoursehiddentext = get_string('showhintcoursehiddengeneral', 'theme_boost_union');
            }

            // If the setting showhintcoursehiddennotifications is set too and we view a forum (e.g. announcement) within a hidden
            // course a hint will be shown that no notifications via forums will be sent out to students.
            if (
                get_config('theme_boost_union', 'showhintforumnotifications') == THEME_BOOST_UNION_SETTING_SELECT_YES
                    && ($PAGE->url->compare(new \core\url('/mod/forum/view.php'), URL_MATCH_BASE)
                            || $PAGE->url->compare(new \core\url('/mod/forum/discuss.php'), URL_MATCH_BASE)
                            || $PAGE->url->compare(new \core\url('/mod/forum/post.php'), URL_MATCH_BASE))
            ) {
                // Use the specialized hint text for hidden courses on forum pages.
                $hintcoursehiddentext = get_string('showhintforumnotifications', 'theme_boost_union');
            }

            // If we show any kind of hint for the hidden course, construct the hints HTML item via mustache.
            if ($hintcoursehiddentext) {
                // Prepare the templates context.
                $templatecontext = [
                    'courseid' => $COURSE->id,
                    'hintcoursehiddentext' => $hintcoursehiddentext,
                    // If the user has the capability to change the course settings, an additional link to the course settings
                    // is shown.
                    'showcoursesettingslink' => has_capability('moodle/course:update', \context_course::instance($COURSE->id)),
                ];

                // Render template and add it to HTML code.
                $html .= $OUTPUT->render_from_template('theme_boost_union/course-hint-hidden', $templatecontext);
            }
        }

        // If the setting showhintcourseguestaccess is set and the user is accessing the course with guest access,
        // a hint for users is shown.
        // We also check that the user did not switch the role. This is a special case for roles that can fully access the course
        // without being enrolled. A role switch would show the guest access hint additionally in that case and this is not
        // intended.
        if (
            get_config('theme_boost_union', 'showhintcourseguestaccess') == THEME_BOOST_UNION_SETTING_SELECT_YES
                && is_guest(\context_course::instance($COURSE->id), $USER->id)
                && $PAGE->has_set_url()
                && $PAGE->url->compare(new \core\url('/course/view.php'), URL_MATCH_BASE)
                && !is_role_switched($COURSE->id)
        ) {
            // Require self enrolment library.
            require_once($CFG->dirroot . '/enrol/self/lib.php');

            // Prepare template context.
            $templatecontext = ['courseid' => $COURSE->id,
                    'role' => role_get_name(get_guest_role()), ];

            // Search for an available self enrolment link in this course.
            $templatecontext['showselfenrollink'] = false;
            $instances = enrol_get_instances($COURSE->id, true);
            $plugins = enrol_get_plugins(true);
            foreach ($instances as $instance) {
                // If the enrolment plugin isn't enabled currently, skip it.
                if (!isset($plugins[$instance->enrol])) {
                    continue;
                }

                // Remember the enrolment plugin.
                $plugin = $plugins[$instance->enrol];

                // If there is a self enrolment link.
                if ($plugin->show_enrolme_link($instance)) {
                    $templatecontext['showselfenrollink'] = true;
                    break;
                }
            }

            // Render template and add it to HTML code.
            $html .= $OUTPUT->render_from_template('theme_boost_union/course-hint-guestaccess', $templatecontext);
        }

        // If the setting showhintcourseguestenrol is set, a hint for users is shown that the course allows guest access.
        // This hint is only shown if the course is visible, the guest acess is enabled and if the user has the
        // capability "theme/boost_union:viewhintcourseguestenrol".
        $showhintcourseguestenrol = get_config('theme_boost_union', 'showhintcourseguestenrol');
        if (
            ($showhintcourseguestenrol == THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD ||
             $showhintcourseguestenrol == THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_ALWAYS) &&
                has_capability('theme/boost_union:viewhintcourseguestenrol', \context_course::instance($COURSE->id)) &&
                $PAGE->has_set_url() &&
                $PAGE->url->compare(new \core\url('/course/view.php'), URL_MATCH_BASE) &&
                $COURSE->visible == true
        ) {
            // Get the active enrol instances for this course.
            $enrolinstances = enrol_get_instances($COURSE->id, true);

            // Iterate over the instances.
            foreach ($enrolinstances as $instance) {
                // Check if guest access is possible based on setting.
                // If WITHOUTPASSWORD is set, only show hint when no password is set.
                // If ALWAYS is set, show hint regardless of password.
                if (
                    $instance->enrol == 'guest' &&
                    ($showhintcourseguestenrol == THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_ALWAYS ||
                     (empty($instance->password) &&
                            $showhintcourseguestenrol == THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD))
                ) {
                    // Prepare template context.
                    $templatecontext = ['courseid' => $COURSE->id];

                    // Add the flag if guest auth is enabled (and users without Moodle accounts can access the course as well).
                    if ($CFG->guestloginbutton == 1) {
                        $templatecontext['guestauthenabled'] = true;
                    } else {
                        $templatecontext['guestauthenabled'] = false;
                    }

                    // Add the flag if the guest access password is set.
                    if (!empty($instance->password)) {
                        $templatecontext['guestpasswordset'] = true;
                    } else {
                        $templatecontext['guestpasswordset'] = false;
                    }

                    // If the user has the capability to config guest enrolments, add the call for action to the template context.
                    if (has_capability('enrol/guest:config', \context_course::instance($COURSE->id))) {
                        $templatecontext['showenrolsettingslink'] = true;
                    } else {
                        $templatecontext['showenrolsettingslink'] = false;
                    }

                    // Render template and add it to HTML code.
                    $html .= $OUTPUT->render_from_template('theme_boost_union/course-hint-guestenrol', $templatecontext);

                    // Skip the rest of the loop.
                    break;
                }
            }
        }

        // If the setting showhintcourseselfenrol is set, a hint for users is shown that the course allows unrestricted self
        // enrolment. This hint is only shown if the course is visible, the self enrolment is visible and if the user has the
        // capability "theme/boost_union:viewhintcourseselfenrol".
        if (
            get_config('theme_boost_union', 'showhintcourseselfenrol') == THEME_BOOST_UNION_SETTING_SELECT_YES
                && has_capability('theme/boost_union:viewhintcourseselfenrol', \context_course::instance($COURSE->id))
                && $PAGE->has_set_url()
                && $PAGE->url->compare(new \core\url('/course/view.php'), URL_MATCH_BASE)
                && $COURSE->visible == true
        ) {
            // Get the active enrol instances for this course.
            $enrolinstances = enrol_get_instances($COURSE->id, true);
            $selfenrolplugin = enrol_get_plugin('self');

            // Prepare to remember when self enrolment is / will be possible.
            $selfenrolmentpossiblecurrently = false;
            $selfenrolmentpossiblefuture = false;
            foreach ($enrolinstances as $instance) {
                // Check if unrestricted self enrolment is possible currently or in the future.
                $now = (new \DateTime("now", \core_date::get_server_timezone_object()))->getTimestamp();
                if (
                    $instance->enrol == 'self' && empty($instance->password) && $instance->customint6 == 1 &&
                        (empty($instance->enrolenddate) || $instance->enrolenddate > $now)
                ) {
                    // Build enrol instance object with all necessary information for rendering the note later.
                    $instanceobject = new \stdClass();

                    // Remember instance name.
                    $instanceobject->name = $selfenrolplugin->get_instance_name($instance);

                    // Remember type of unrestrictedness.
                    if (empty($instance->enrolenddate) && empty($instance->enrolstartdate)) {
                        $instanceobject->unrestrictedness = 'unlimited';
                        $selfenrolmentpossiblecurrently = true;
                    } else if (
                        empty($instance->enrolstartdate) &&
                            !empty($instance->enrolenddate) && $instance->enrolenddate > $now
                    ) {
                        $instanceobject->unrestrictedness = 'until';
                        $selfenrolmentpossiblecurrently = true;
                    } else if (
                        empty($instance->enrolenddate) &&
                            !empty($instance->enrolstartdate) && $instance->enrolstartdate > $now
                    ) {
                        $instanceobject->unrestrictedness = 'from';
                        $selfenrolmentpossiblefuture = true;
                    } else if (
                        empty($instance->enrolenddate) &&
                            !empty($instance->enrolstartdate) && $instance->enrolstartdate <= $now
                    ) {
                        $instanceobject->unrestrictedness = 'since';
                        $selfenrolmentpossiblecurrently = true;
                    } else if (
                        !empty($instance->enrolstartdate) && $instance->enrolstartdate > $now &&
                            !empty($instance->enrolenddate) && $instance->enrolenddate > $now
                    ) {
                        $instanceobject->unrestrictedness = 'fromuntil';
                        $selfenrolmentpossiblefuture = true;
                    } else if (
                        !empty($instance->enrolstartdate) && $instance->enrolstartdate <= $now &&
                            !empty($instance->enrolenddate) && $instance->enrolenddate > $now
                    ) {
                        $instanceobject->unrestrictedness = 'sinceuntil';
                        $selfenrolmentpossiblecurrently = true;
                    } else {
                        // This should not happen, thus continue to next instance.
                        continue;
                    }

                    // Remember enrol start date.
                    if (!empty($instance->enrolstartdate)) {
                        $instanceobject->startdate = $instance->enrolstartdate;
                    } else {
                        $instanceobject->startdate = null;
                    }

                    // Remember enrol end date.
                    if (!empty($instance->enrolenddate)) {
                        $instanceobject->enddate = $instance->enrolenddate;
                    } else {
                        $instanceobject->enddate = null;
                    }

                    // Remember this instance.
                    $selfenrolinstances[$instance->id] = $instanceobject;
                }
            }

            // If there is at least one unrestricted enrolment instance,
            // show the hint with information about each unrestricted active self enrolment in the course.
            if (
                !empty($selfenrolinstances) &&
                    ($selfenrolmentpossiblecurrently == true || $selfenrolmentpossiblefuture == true)
            ) {
                // Prepare template context.
                $templatecontext = [];

                // Add the start of the hint t the template context
                // depending on the fact if enrolment is already possible currently or will be in the future.
                if ($selfenrolmentpossiblecurrently == true) {
                    $templatecontext['selfenrolhintstart'] =
                            get_string('showhintcourseselfenrolstartcurrently', 'theme_boost_union');
                } else if ($selfenrolmentpossiblefuture == true) {
                    $templatecontext['selfenrolhintstart'] = get_string('showhintcourseselfenrolstartfuture', 'theme_boost_union');
                }

                // Iterate over all enrolment instances to output the details.
                foreach ($selfenrolinstances as $selfenrolinstanceid => $selfenrolinstanceobject) {
                    // If the user has the capability to config self enrolments, enrich the instance name with the settings link.
                    if (has_capability('enrol/self:config', \context_course::instance($COURSE->id))) {
                        $url = new \core\url('/enrol/editinstance.php', ['courseid' => $COURSE->id,
                                'id' => $selfenrolinstanceid, 'type' => 'self', ]);
                        $selfenrolinstanceobject->name = \core\output\html_writer::link($url, $selfenrolinstanceobject->name);
                    }

                    // Add the enrolment instance information to the template context depending on the instance configuration.
                    if ($selfenrolinstanceobject->unrestrictedness == 'unlimited') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenrolunlimited',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name]
                        );
                    } else if ($selfenrolinstanceobject->unrestrictedness == 'until') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenroluntil',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name,
                            'until' => userdate($selfenrolinstanceobject->enddate),
                            ]
                        );
                    } else if ($selfenrolinstanceobject->unrestrictedness == 'from') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenrolfrom',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name,
                            'from' => userdate($selfenrolinstanceobject->startdate),
                            ]
                        );
                    } else if ($selfenrolinstanceobject->unrestrictedness == 'since') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenrolsince',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name,
                            'since' => userdate($selfenrolinstanceobject->startdate),
                            ]
                        );
                    } else if ($selfenrolinstanceobject->unrestrictedness == 'fromuntil') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenrolfromuntil',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name,
                                        'until' => userdate($selfenrolinstanceobject->enddate),
                            'from' => userdate($selfenrolinstanceobject->startdate),
                            ]
                        );
                    } else if ($selfenrolinstanceobject->unrestrictedness == 'sinceuntil') {
                        $templatecontext['selfenrolinstances'][] = get_string(
                            'showhintcourseselfenrolsinceuntil',
                            'theme_boost_union',
                            ['name' => $selfenrolinstanceobject->name,
                                        'until' => userdate($selfenrolinstanceobject->enddate),
                            'since' => userdate($selfenrolinstanceobject->startdate),
                            ]
                        );
                    }
                }

                // If the user has the capability to config self enrolments, add the call for action to the template context.
                if (has_capability('enrol/self:config', \context_course::instance($COURSE->id))) {
                    $templatecontext['calltoaction'] = true;
                } else {
                    $templatecontext['calltoaction'] = false;
                }

                // Render template and add it to HTML code.
                $html .= $OUTPUT->render_from_template('theme_boost_union/course-hint-selfenrol', $templatecontext);
            }
        }

        // If the setting showswitchedroleincourse is set and the user has switched his role,
        // a hint for the role switch will be shown.
        if (
            get_config('theme_boost_union', 'showswitchedroleincourse') === THEME_BOOST_UNION_SETTING_SELECT_YES
                && is_role_switched($COURSE->id)
        ) {
            // Get the role name switched to.
            $opts = \core\user::get_user_navigation_info($USER, $PAGE);
            $role = $opts->metadata['rolename'];

            // Get the URL to switch back (normal role).
            $url = new \core\url(
                '/course/switchrole.php',
                ['id' => $COURSE->id,
                            'sesskey' => sesskey(),
                            'switchrole' => 0,
                'returnurl' => $PAGE->url->out_as_local_url(false),
                ]
            );

            // Prepare template context.
            $templatecontext = ['role' => $role,
                    'url' => $url->out(), ];

            // Render template and add it to HTML code.
            $html .= $OUTPUT->render_from_template('theme_boost_union/course-hint-switchedrole', $templatecontext);
        }

        // Return HTML code.
        return $html;
    }
}
