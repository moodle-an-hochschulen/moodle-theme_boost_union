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
 * Theme Boost Union - Renamed classes.
 *
 * This file maps the old names of classes which have been moved to another namespace to their new names.
 * The Moodle autoloader keeps the old names working this way, but shows a debugging message if they are used.
 *
 * @package    theme_boost_union
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$renamedclasses = [
    // Since Boost Union 5.3: The smart menu classes live in the smartmenu namespace.
    'theme_boost_union\\smartmenu' => \theme_boost_union\smartmenu\smartmenu::class,
    'theme_boost_union\\smartmenu_item' => \theme_boost_union\smartmenu\smartmenu_item::class,
    'theme_boost_union\\smartmenu_helper' => \theme_boost_union\smartmenu\smartmenu_helper::class,
    // Since Boost Union 5.3: The SCSS snippets class lives in the snippets namespace.
    'theme_boost_union\\snippets' => \theme_boost_union\snippets\snippets::class,
    // Since Boost Union 5.3: The course settings classes live in the coursesettings namespace.
    'theme_boost_union\\coursesettings' => \theme_boost_union\coursesettings\coursesettings::class,
    'theme_boost_union\\util\\course_settings_transfer' => \theme_boost_union\coursesettings\course_settings_transfer::class,
];
