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
 * Theme Boost Union - Autoloader utility class
 *
 * This class holds a fallback autoloader for the classes of Boost Union.
 *
 * Moodle core's autoloader looks up the class files in a class map which is cached on disk. On a production site,
 * this cache is only rebuilt when the Moodle upgrade is run. Thus, if the plugin files have been updated to a release
 * which brings new classes, but the Moodle upgrade has not been run yet, Moodle core's autoloader does not know these
 * new classes and every page which uses one of them dies with a 'Class not found' error.
 *
 * The fallback autoloader closes this gap. It is registered after Moodle core's autoloader and is therefore only asked
 * for classes which Moodle core's autoloader could not load. In this case, it looks for the class file directly on disk.
 *
 * Please note: The file of this class has to be loaded with require_once(), as this class might be unknown to
 * Moodle core's autoloader itself.
 *
 * @package    theme_boost_union
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class autoloader {
    /**
     * Registers the fallback autoloader.
     *
     * This function can be called multiple times, the fallback autoloader will be registered only once.
     *
     * @return void
     */
    public static function register(): void {
        // Register the fallback autoloader.
        // It is appended to the end of the autoloader queue and is thus called after Moodle core's autoloader.
        // PHP does not register the same callable twice, so we do not have to remember if we have registered it already.
        spl_autoload_register([self::class, 'autoload']);
    }

    /**
     * Loads the given class from the classes directory of Boost Union if it is a class of Boost Union.
     *
     * @param string $classname The fully qualified class name (without leading backslash).
     * @return void
     */
    public static function autoload(string $classname): void {
        // The class files expect that $CFG is available in the scope in which they are included,
        // just like it is the case in Moodle core's autoloader.
        global $CFG;

        // If the class is not within the namespace of Boost Union, return directly.
        // The trailing backslash makes sure that we do not pick the classes of other plugins
        // whose component name just starts with the same string (like theme_boost_union_child).
        $namespace = 'theme_boost_union\\';
        if (strncmp($classname, $namespace, strlen($namespace)) !== 0) {
            return;
        }

        // Get the class name relative to the namespace of Boost Union.
        $relativeclassname = substr($classname, strlen($namespace));

        // Compose the path to the class file, following the same scheme as Moodle core's autoloader.
        // Just like Moodle core's autoloader, we do not validate the class name here. PHP validates the class name
        // itself before it calls an autoloader and does not pass on class names which contain dots or slashes.
        // Thus, we can't compose a path outside of the classes directory here.
        $classfile = $CFG->dirroot . '/theme/boost_union/classes/' . str_replace('\\', '/', $relativeclassname) . '.php';

        // If the class file exists, load it.
        if (is_readable($classfile)) {
            include_once($classfile);
        }
    }
}
