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
 * Standalone check that the enrolment role help text escapes the '<any>' option.
 *
 * Run with: php tests/smartmenu/enrolmentrole_help_check.php
 * It needs no Moodle install: it only reads the English language file.
 *
 * @package    theme_boost_union
 * @copyright  2026 Moodle
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('MOODLE_INTERNAL', true);
$string = [];
require(__DIR__ . '/../../lang/en/theme_boost_union.php');

$help = $string['smartmenusdynamiccoursesenrolmentrole_help'] ?? '';

if (strpos($help, '<any>') !== false) {
    fwrite(STDERR, "FAIL: help text contains a raw <any> tag, which the browser strips.\n");
    exit(1);
}
if (strpos($help, '&lt;any&gt;') === false) {
    fwrite(STDERR, "FAIL: help text does not contain the escaped &lt;any&gt; option.\n");
    exit(1);
}

echo "OK: enrolment role help text escapes <any>.\n";
exit(0);
