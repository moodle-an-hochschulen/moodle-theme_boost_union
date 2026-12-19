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
 * Theme Boost Union - Flavours library (deprecated)
 *
 * Since Boost Union 5.3, the flavours helper functions live in the autoloaded class \theme_boost_union\flavours\flavours.
 * This file is not included by Boost Union itself anymore. It only exists to keep child themes and plugins working
 * which still include this file and call the functions in it, and it will be removed in a future release.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  on behalf of Zurich University of Applied Sciences (ZHAW)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Helper function to check if any and which flavour should be applied to this page output.
 *
 * @return stdClass|null The flavour object if any flavour applies, otherwise null.
 * @deprecated since Boost Union 5.3. Use \theme_boost_union\flavours\flavours::get_flavour_which_applies() instead.
 */
function theme_boost_union_get_flavour_which_applies() {
    debugging('theme_boost_union_get_flavour_which_applies() is deprecated. ' .
            'Use \theme_boost_union\flavours\flavours::get_flavour_which_applies() instead.', DEBUG_DEVELOPER);
    return \theme_boost_union\flavours\flavours::get_flavour_which_applies();
}

/**
 * Helper function which gets the filename of the uploaded if to a given flavour filearea with the given itemid.
 * @param string $filearea The filearea (without the 'flavours_' prefix).
 * @param int $itemid The item id within the filearea.
 *
 * @return string|null The filename, if a file was uploaded, or null, if no file was uploaded to the filearea.
 * @deprecated since Boost Union 5.3. Use \theme_boost_union\flavours\flavours::get_filename() instead.
 */
function theme_boost_union_flavours_get_filename($filearea, $itemid) {
    debugging('theme_boost_union_flavours_get_filename() is deprecated. ' .
            'Use \theme_boost_union\flavours\flavours::get_filename() instead.', DEBUG_DEVELOPER);
    return \theme_boost_union\flavours\flavours::get_filename($filearea, $itemid);
}

/**
 * Helper function which checks if a user is a member of the given cohorts.
 * @param int $userid
 * @param array $cohorts
 *
 * @return bool
 * @deprecated since Boost Union 5.3. Use \theme_boost_union\flavours\flavours::cohorts_is_member() instead.
 */
function theme_boost_union_flavours_cohorts_is_member($userid, $cohorts) {
    debugging('theme_boost_union_flavours_cohorts_is_member() is deprecated. ' .
            'Use \theme_boost_union\flavours\flavours::cohorts_is_member() instead.', DEBUG_DEVELOPER);
    return \theme_boost_union\flavours\flavours::cohorts_is_member($userid, $cohorts);
}

/**
 * Helper function which checks if a flavour exists which is configured to apply to the given cohort.
 *
 * @param int $cohortid
 *
 * @return bool
 * @deprecated since Boost Union 5.3. Use \theme_boost_union\flavours\flavours::flavour_exists_for_cohort() instead.
 */
function theme_boost_union_flavour_exists_for_cohort($cohortid) {
    debugging('theme_boost_union_flavour_exists_for_cohort() is deprecated. ' .
            'Use \theme_boost_union\flavours\flavours::flavour_exists_for_cohort() instead.', DEBUG_DEVELOPER);
    return \theme_boost_union\flavours\flavours::flavour_exists_for_cohort($cohortid);
}

/**
 * Helper function to get a config item from the given flavour ID.
 *
 * @param string $flavourid The flavour id.
 * @param string $configkey The config key.
 * @return string|null The config item if it exists, otherwise null.
 * @deprecated since Boost Union 5.3. Use \theme_boost_union\flavours\flavours::get_flavour_config_item_for_flavourid() instead.
 */
function theme_boost_union_get_flavour_config_item_for_flavourid(string $flavourid, string $configkey) {
    debugging('theme_boost_union_get_flavour_config_item_for_flavourid() is deprecated. ' .
            'Use \theme_boost_union\flavours\flavours::get_flavour_config_item_for_flavourid() instead.', DEBUG_DEVELOPER);
    return \theme_boost_union\flavours\flavours::get_flavour_config_item_for_flavourid($flavourid, $configkey);
}
