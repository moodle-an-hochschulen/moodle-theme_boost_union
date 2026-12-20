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
 * Theme Boost Union - Info banner utility class
 *
 * This class holds the helper functions for the info banners.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class infobanner {
    /**
     * Helper function to check if a given info banner should be shown on this page.
     * This function checks
     * a) if the banner is enabled at all
     * b) if the banner has any content (i.e. is not empty)
     * b) if the banner is configured to be shown on the given page
     * c) if the banner is configured to be shown now (in case it is a time-based banner)
     *
     * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
     * @copyright  based on code from theme_boost_campus by Kathrin Osswald.
     *
     * @param int $bannerno The counting number of the info banner.
     *
     * @return boolean.
     */
    public static function infobanner_is_shown_on_page($bannerno) {
        global $PAGE;

        // Get theme config.
        $config = get_config('theme_boost_union');

        // If the info banner is enabled.
        $enabledsettingname = 'infobanner' . $bannerno . 'enabled';
        if ($config->{$enabledsettingname} == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // If the info banner has any content.
            $contentsettingname = 'infobanner' . $bannerno . 'content';
            if (!empty($config->{$contentsettingname})) {
                // If the info banner should be shown on this page.
                $pagessettingname = 'infobanner' . $bannerno . 'pages';
                $showonpage = false;
                $pages = explode(',', $config->{$pagessettingname});
                foreach ($pages as $page) {
                    if ($PAGE->pagelayout == $page) {
                        $showonpage = true;
                        break;
                    }
                }
                if ($showonpage == true) {
                    // If this is a time-based-banner.
                    $modesettingname = 'infobanner' . $bannerno . 'mode';
                    if ($config->{$modesettingname} == THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED) {
                        $startsettingname = 'infobanner' . $bannerno . 'start';
                        $endsettingname = 'infobanner' . $bannerno . 'end';
                        // Check if time settings are empty and try to convert the time strings to a unix timestamp.
                        if (empty($config->{$startsettingname})) {
                            $startempty = true;
                            $start = 0;
                        } else {
                            $startempty = false;
                            $start = $config->{$startsettingname};
                        }
                        if (empty($config->{$endsettingname})) {
                            $endempty = true;
                            $end = 0;
                        } else {
                            $endempty = false;
                            $end = $config->{$endsettingname};
                        }

                        // The banner is shown if
                        // a) now is between start and end time OR
                        // b) start is not set but end is not reached yet OR
                        // c) end is not set, but start lies in the past OR
                        // d) no dates are set, so there's no time restriction.
                        $now = time();
                        if (
                            ($now >= $start && $now <= $end ||
                                ($now <= $end && $startempty) ||
                                ($now >= $start && $endempty) ||
                                ($startempty && $endempty))
                        ) {
                            return true;
                        }

                        // Otherwise this is a perpetual banner.
                    } else {
                        // If the banner was not dismissed by the user.
                        if (get_user_preferences('theme_boost_union_infobanner' . $bannerno . '_dismissed') != true) {
                            return true;
                        }
                    }
                }
            }
        }

        // Apparently, the banner should not be shown on this page.
        return false;
    }

    /**
     * Helper function to reset the visibility of a given info banner.
     *
     * @param int $no The number of the info banner.
     *
     * @return bool True if everything went fine, false if at least one user couldn't be resetted.
     */
    public static function infobanner_reset_visibility($no) {
        global $DB;

        // Clean the no parameter, just to be sure as we will use it within a user preference label (hence in a SQL query).
        $no = clean_param($no, PARAM_INT);

        // Get all users that have dismissed the info banner once and therefore the user preference.
        $whereclause = 'name = :name AND value = :value';
        $params = ['name' => 'theme_boost_union_infobanner' . $no . '_dismissed', 'value' => '1'];
        $users = $DB->get_records_select('user_preferences', $whereclause, $params, '', 'userid');

        // Initialize variable for feedback messages.
        $somethingwentwrong = false;
        // Store coding exception.
        $codingexception[] = [];

        foreach ($users as $user) {
            try {
                unset_user_preference('theme_boost_union_infobanner' . $no . '_dismissed', $user->userid);
            } catch (\coding_exception $e) {
                $somethingwentwrong = true;
            }
        }

        if (!$somethingwentwrong) {
            return true;
        } else {
            return false;
        }
    }
}
