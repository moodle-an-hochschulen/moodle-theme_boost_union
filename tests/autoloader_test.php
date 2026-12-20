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

namespace theme_boost_union;

use advanced_testcase;
use theme_boost_union\util\autoloader;

/**
 * Theme Boost Union - Tests for the fallback autoloader.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class autoloader_test extends advanced_testcase {
    /**
     * Counts how often the fallback autoloader is registered in the autoloader queue of PHP.
     *
     * @return int
     */
    private function count_registrations(): int {
        $count = 0;
        foreach (spl_autoload_functions() as $function) {
            if ($function === [autoloader::class, 'autoload']) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Test that the fallback autoloader is registered by the after_config hook callback, that it is registered only once
     * and that it is called after Moodle core's autoloader.
     *
     * @covers \theme_boost_union\local\hook\after_config::callback
     * @covers \theme_boost_union\util\autoloader::register
     */
    public function test_register(): void {
        // Call the hook callback (which might have been called during the bootstrap already).
        \theme_boost_union\local\hook\after_config::callback(new \core\hook\after_config());

        // The fallback autoloader must be registered exactly once now.
        $this->assertEquals(1, $this->count_registrations());

        // Register the fallback autoloader again.
        autoloader::register();

        // The fallback autoloader must still be registered exactly once.
        $this->assertEquals(1, $this->count_registrations());

        // The fallback autoloader must be called after Moodle core's autoloader.
        $functions = spl_autoload_functions();
        $coreposition = array_search([\core\component::class, 'classloader'], $functions);
        $fallbackposition = array_search([autoloader::class, 'autoload'], $functions);
        $this->assertNotFalse($coreposition);
        $this->assertGreaterThan($coreposition, $fallbackposition);
    }

    /**
     * Test that the fallback autoloader loads a class of Boost Union from its class file.
     *
     * @covers \theme_boost_union\util\autoloader::autoload
     */
    public function test_autoload_loads_boost_union_class(): void {
        // Use a class which is most probably not loaded yet in this PHP process.
        $classname = 'theme_boost_union\util\advertisementtiles';

        // Call the fallback autoloader directly, like PHP would do it if Moodle core's autoloader did not know the class.
        autoloader::autoload($classname);

        // The class must exist now, without asking any autoloader again.
        $this->assertTrue(class_exists($classname, false));

        // Calling the fallback autoloader again for a class which is already loaded must not harm.
        autoloader::autoload($classname);
        $this->assertTrue(class_exists($classname, false));
    }

    /**
     * Test that the fallback autoloader ignores classes which it is not responsible for or which do not exist.
     *
     * @dataProvider autoload_ignores_provider
     * @covers \theme_boost_union\util\autoloader::autoload
     * @param string $classname The class name which is passed to the fallback autoloader.
     */
    public function test_autoload_ignores(string $classname): void {
        // Call the fallback autoloader directly. This must neither throw an error nor output anything.
        autoloader::autoload($classname);

        // The class must not exist afterwards.
        $this->assertFalse(class_exists($classname, false));
    }

    /**
     * Data provider for test_autoload_ignores().
     *
     * @return array
     */
    public static function autoload_ignores_provider(): array {
        return [
            'Boost Union class which does not exist' => ['theme_boost_union\util\doesnotexist'],
            'Boost Union namespace which does not exist' => ['theme_boost_union\doesnotexist\doesnotexist'],
            'Class of another plugin whose name starts with the name of Boost Union' =>
                    ['theme_boost_union_child\util\doesnotexist'],
            'Class of Moodle core' => ['core\doesnotexist'],
            'Class in the global namespace' => ['theme_boost_union'],
            'Legacy frankenstyle class name' => ['theme_boost_union_doesnotexist'],
            'Empty relative class name' => ['theme_boost_union\\'],
            'Empty namespace part' => ['theme_boost_union\util\\\\doesnotexist'],
        ];
    }

    /**
     * Test that PHP does not pass class names to the fallback autoloader which could be used to compose a path outside
     * of the classes directory of Boost Union.
     *
     * The fallback autoloader does not validate the class name itself, it relies on the fact that PHP validates
     * the class name before it calls an autoloader. This test verifies this assumption.
     *
     * @dataProvider autoload_invalid_classnames_provider
     * @covers \theme_boost_union\util\autoloader::autoload
     * @param string $classname The class name which is looked up.
     */
    public function test_autoload_invalid_classnames(string $classname): void {
        // Make sure that the fallback autoloader is registered.
        autoloader::register();

        // Register a spy autoloader at the beginning of the autoloader queue which records the class names
        // which PHP passes on to the autoloaders.
        $askedclassnames = [];
        $spy = function (string $askedclassname) use (&$askedclassnames): void {
            $askedclassnames[] = $askedclassname;
        };
        spl_autoload_register($spy, true, true);

        // Look up the class, this time with autoloading.
        try {
            $classexists = class_exists($classname);
        } finally {
            spl_autoload_unregister($spy);
        }

        // The class must not exist and PHP must not have asked any autoloader for it.
        $this->assertFalse($classexists);
        $this->assertEmpty($askedclassnames);
    }

    /**
     * Data provider for test_autoload_invalid_classnames().
     *
     * @return array
     */
    public static function autoload_invalid_classnames_provider(): array {
        return [
            'Path traversal with dots' => ['theme_boost_union\..\lib'],
            'Path traversal with slashes' => ['theme_boost_union\../../lib'],
            'Path with a slash instead of a backslash' => ['theme_boost_union\util/doesnotexist'],
            'File extension' => ['theme_boost_union\util\login.php'],
        ];
    }
}
