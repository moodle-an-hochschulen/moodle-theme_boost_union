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
 * Theme Boost Union - Upgrade script.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  on behalf of Zurich University of Applied Sciences (ZHAW)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_boost_union\snippets\snippets;

/**
 * Function to upgrade theme_boost_union
 * @param int $oldversion the version we are upgrading from
 * @return bool result
 */
function xmldb_theme_boost_union_upgrade($oldversion) {
    global $CFG, $DB, $OUTPUT;

    $dbman = $DB->get_manager();

    if ($oldversion < 2022080916) {
        // Define table theme_boost_union_flavours to be created.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Adding fields to table theme_boost_union_flavours.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('title', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('description_format', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('sort', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('applytocohorts', XMLDB_TYPE_INTEGER, '1', null, null, null, null);
        $table->add_field('applytocohorts_ids', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('applytocategories', XMLDB_TYPE_INTEGER, '1', null, null, null, null);
        $table->add_field('applytocategories_ids', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('applytocategories_subcats', XMLDB_TYPE_INTEGER, '1', null, null, null, null);
        $table->add_field('look_logo', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('look_logocompact', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('look_favicon', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('look_backgroundimage', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('look_rawscss', XMLDB_TYPE_TEXT, null, null, null, null, null);

        // Adding keys to table theme_boost_union_flavours.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for theme_boost_union_flavours.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2022080916, 'theme', 'boost_union');
    }

    if ($oldversion < 2022080922) {
        // Start composing the notification to inform the admin.
        $message = \core\output\html_writer::tag('p', get_string('upgradenotice_2022080922', 'theme_boost_union'));

        // Handle the logo and compact logo (which have got now new settings in Boost Union).
        foreach (['logo', 'logocompact'] as $setting) {
            // Initialize the logo copying status.
            $logocopied = false;

            // Fetch the logo config from Moodle core.
            $logocore = get_config('core_admin', $setting);

            // If a logo exists in Moodle core.
            if (!empty($logocore)) {
                // Get the system context.
                $systemcontext = \context_system::instance();

                // Get file storage.
                $fs = get_file_storage();

                // Get the files.
                $files = $fs->get_area_files($systemcontext->id, 'core_admin', $setting, false, 'itemid', false);
                if ($files) {
                    // Just pick the first file - we are sure that there is just one file.
                    $file = reset($files);

                    // Create the filerecord with the modified information.
                    $filerecord = [
                            'component' => 'theme_boost_union',
                            'filearea' => $setting,
                    ];

                    // Copy the logo file to Boost Union.
                    $newfile = $fs->create_file_from_storedfile($filerecord, $file);

                    // Set the theme config to the file name.
                    set_config($setting, '/' . $newfile->get_filename(), 'theme_boost_union');

                    // Remember the logo copying status.
                    $logocopied = true;
                }
            }

            // If the logo has been copied.
            if ($logocopied == true) {
                // Add the corresponding note to the notification.
                $message .= \core\output\html_writer::tag('p', get_string(
                    'upgradenotice_2022080922_copied',
                    'theme_boost_union',
                    get_string('upgradenotice_2022080922_' . $setting, 'theme_boost_union')
                ));

                // Otherwise, if no logo was copied.
            } else {
                // Add the corresponding note to the notification.
                $message .= \core\output\html_writer::tag('p', get_string(
                    'upgradenotice_2022080922_notcopied',
                    'theme_boost_union',
                    get_string('upgradenotice_2022080922_' . $setting, 'theme_boost_union')
                ));
            }
        }

        // Show the notification.
        // (If this notification is shown during a CLI upgrade, the p and strong HTML tags are shown as well.
        // We accept this glitch as it's just a one-time glitch and the admin can still read the notification.
        $notification = new \core\output\notification($message, \core\output\notification::NOTIFY_SUCCESS, false);
        echo $OUTPUT->render($notification);

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2022080922, 'theme', 'boost_union');
    }

    if ($oldversion < 2023010517) {
        // Define table theme_boost_union_menus to be created.
        $table = new xmldb_table('theme_boost_union_menus');

        // Adding fields to table theme_boost_union_menus.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '18', XMLDB_UNSIGNED, XMLDB_NOTNULL, XMLDB_SEQUENCE);
        $table->add_field('title', XMLDB_TYPE_CHAR, '255', null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null, 'title');
        $table->add_field('description_format', XMLDB_TYPE_INTEGER, 9, null, null, null, null, 'description');
        $table->add_field('showdesc', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'description_format');
        $table->add_field('sortorder', XMLDB_TYPE_INTEGER, '18', XMLDB_UNSIGNED, null, null, null, 'showdesc');
        $table->add_field('location', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, null, 'sortorder');
        $table->add_field('type', XMLDB_TYPE_INTEGER, '9', null, XMLDB_NOTNULL, null, '1', 'location');
        $table->add_field('mode', XMLDB_TYPE_INTEGER, '9', null, null, null, '1', 'type');
        $table->add_field('cssclass', XMLDB_TYPE_CHAR, '50', null, null, null, null, 'mode');
        $table->add_field('moremenubehavior', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, null, 'cssclass');
        $table->add_field('cardsize', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, null, 'moremenubehavior');
        $table->add_field('cardform', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, null, 'cardsize');
        $table->add_field('overflowbehavior', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, null, 'cardform');
        $table->add_field('roles', XMLDB_TYPE_TEXT, null, null, null, null, null, 'overflowbehavior');
        $table->add_field('rolecontext', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'roles');
        $table->add_field('cohorts', XMLDB_TYPE_TEXT, null, null, null, null, null, 'rolecontext');
        $table->add_field('operator', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'cohorts');
        $table->add_field('languages', XMLDB_TYPE_TEXT, null, null, null, null, null, 'operator');
        $table->add_field('start_date', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'languages');
        $table->add_field('end_date', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'start_date');
        $table->add_field('visible', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, XMLDB_NOTNULL, null, '1', 'end_date');

        // Adding keys to table theme_boost_union_menus.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for theme_boost_union_menus.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Define table theme_boost_union_menuitems to be created.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Adding fields to table theme_boost_union_menuitems.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '18', XMLDB_UNSIGNED, XMLDB_NOTNULL, XMLDB_SEQUENCE);
        $table->add_field('title', XMLDB_TYPE_CHAR, '255', null, null);
        $table->add_field('menu', XMLDB_TYPE_INTEGER, '18', XMLDB_UNSIGNED, XMLDB_NOTNULL, null, null, 'title');
        $table->add_field('type', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, '1', 'menu');
        $table->add_field('sortorder', XMLDB_TYPE_INTEGER, '18', XMLDB_UNSIGNED, null, null, null, 'type');
        $table->add_field('url', XMLDB_TYPE_TEXT, null, null, null, null, null, 'sortorder');
        $table->add_field('category', XMLDB_TYPE_TEXT, null, null, null, null, null, 'url');
        $table->add_field('enrolmentrole', XMLDB_TYPE_TEXT, null, null, null, null, null, 'category');
        $table->add_field('completionstatus', XMLDB_TYPE_CHAR, '20', null, null, null, null, 'enrolmentrole');
        $table->add_field('daterange', XMLDB_TYPE_CHAR, '20', null, null, null, null, 'completionstatus');
        $table->add_field('customfields', XMLDB_TYPE_TEXT, null, null, null, null, null, 'daterange');
        $table->add_field('displayfield', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'customfields');
        $table->add_field('textcount', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'displayfield');
        $table->add_field('mode', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, XMLDB_NOTNULL, null, null, 'textcount');
        $table->add_field('menuicon', XMLDB_TYPE_CHAR, '50', null, null, null, null, 'mode');
        $table->add_field('display', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, null, 'menuicon');
        $table->add_field('tooltip', XMLDB_TYPE_CHAR, '255', null, null);
        $table->add_field('target', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'tooltip');
        $table->add_field('cssclass', XMLDB_TYPE_CHAR, '50', null, null, null, null, 'target');
        $table->add_field('textposition', XMLDB_TYPE_INTEGER, '9', null, null, null, '0', 'cssclass');
        $table->add_field('textcolor', XMLDB_TYPE_CHAR, '10', null, null, null, null, 'textposition');
        $table->add_field('backgroundcolor', XMLDB_TYPE_CHAR, '10', null, null, null, null, 'textcolor');
        $table->add_field('desktop', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, '1', 'backgroundcolor');
        $table->add_field('tablet', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, '1', 'desktop');
        $table->add_field('mobile', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, null, null, '1', 'tablet');
        $table->add_field('roles', XMLDB_TYPE_TEXT, null, null, null, null, null, 'mobile');
        $table->add_field('rolecontext', XMLDB_TYPE_INTEGER, '9', null, null, null, '1', 'roles');
        $table->add_field('cohorts', XMLDB_TYPE_TEXT, null, null, null, null, null, 'rolecontext');
        $table->add_field('operator', XMLDB_TYPE_INTEGER, '9', null, null, null, '1', 'cohorts');
        $table->add_field('languages', XMLDB_TYPE_TEXT, null, null, null, null, null, 'operator');
        $table->add_field('start_date', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'languages');
        $table->add_field('end_date', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'start_date');
        $table->add_field('visible', XMLDB_TYPE_INTEGER, '9', XMLDB_UNSIGNED, XMLDB_NOTNULL, null, '1', 'end_date');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'visible');

        // Adding keys to table theme_boost_union_menuitems.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for theme_boost_union_menuitems.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023010517, 'theme', 'boost_union');
    }

    if ($oldversion < 2023010519) {
        // Define table theme_boost_union_menus to be altered.
        $table = new xmldb_table('theme_boost_union_menus');

        // Define field overflowbehavior to be altered.
        $field = new xmldb_field('overflowbehavior', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'cardform');

        // Launch rename field to cardoverflowbehavior.
        $dbman->rename_field($table, $field, 'cardoverflowbehavior');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023010519, 'theme', 'boost_union');
    }

    if ($oldversion < 2023010521) {
        // Remove the THEME_BOOST_UNION_SETTING_COURSEBREADCRUMBS_DONTCHANGE option from the categorybreadcrumbs setting
        // and replace it with THEME_BOOST_UNION_SETTING_SELECT_NO if necessary.
        $oldconfig = get_config('theme_boost_union', 'categorybreadcrumbs');
        if ($oldconfig == 'dontchange') {
            set_config('categorybreadcrumbs', THEME_BOOST_UNION_SETTING_SELECT_NO, 'theme_boost_union');
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023010521, 'theme', 'boost_union');
    }

    if ($oldversion < 2023090100) {
        // Remove the files from the FontAwesome filearea of Boost Union as this setting was removed.
        $systemcontext = context_system::instance();
        $fs = get_file_storage();
        $fs->delete_area_files($systemcontext->id, 'theme_boost_union', 'fontawesome');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023090100, 'theme', 'boost_union');
    }

    if ($oldversion < 2023102008) {
        // Define table theme_boost_union_menus to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field listsort to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('listsort', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'customfields');

        // Conditionally launch add field listsort.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023102008, 'theme', 'boost_union');
    }

    if ($oldversion < 2023102009) {
        // Changing precision of field description_format on table theme_boost_union_flavours to (2).
        $table = new xmldb_table('theme_boost_union_flavours');
        $field = new xmldb_field('description_format', XMLDB_TYPE_INTEGER, '2', null, null, null, null, 'description');

        // Launch change of precision for field description_format.
        $dbman->change_field_precision($table, $field);

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023102009, 'theme', 'boost_union');
    }

    if ($oldversion < 2023102021) {
        // Remove the preset setting from Boost Union.
        unset_config('preset', 'theme_boost_union');

        // Remove the presetfiles setting from Boost Union.
        unset_config('presetfiles', 'theme_boost_union');

        // Remove the files from the preset filearea of Boost Union as this setting was removed.
        $systemcontext = context_system::instance();
        $fs = get_file_storage();
        $fs->delete_area_files($systemcontext->id, 'theme_boost_union', 'preset');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023102021, 'theme', 'boost_union');
    }

    if ($oldversion < 2023102027) {
        // Define table theme_boost_union_menuitems to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field listsort to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('category_subcats', XMLDB_TYPE_INTEGER, '1', null, null, null, null, 'category');

        // Conditionally launch add field listsort.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2023102027, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100702) {
        // Define field byadmin to be added to theme_boost_union_menus.
        $table = new xmldb_table('theme_boost_union_menus');
        $field = new xmldb_field('byadmin', XMLDB_TYPE_INTEGER, '9', null, XMLDB_NOTNULL, null, '0', 'visible');

        // Conditionally launch add field byadmin.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field byadmin to be added to theme_boost_union_menuitems.
        $table = new xmldb_table('theme_boost_union_menuitems');
        $field = new xmldb_field('byadmin', XMLDB_TYPE_INTEGER, '9', null, XMLDB_NOTNULL, null, '0', 'timemodified');

        // Conditionally launch add field byadmin.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100702, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100706) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field look_rawscsspre to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_rawscsspre', XMLDB_TYPE_TEXT, null, null, null, null, null);

        // Conditionally launch add field look_rawscsspre.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_brandcolor to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_brandcolor', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_brandcolor.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_bootstrapcolorsuccess to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_bootstrapcolorsuccess', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_bootstrapcolorsuccess.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_bootstrapcolorinfo to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_bootstrapcolorinfo', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_bootstrapcolorinfo.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_bootstrapcolorwarning to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_bootstrapcolorwarning', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_bootstrapcolorwarning.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_bootstrapcolordanger to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_bootstrapcolordanger', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_bootstrapcolordanger.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100706, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100707) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field look_backgroundimagepos to be added to theme_boost_union_flavours.
        $field = new xmldb_field(
            'look_backgroundimagepos',
            XMLDB_TYPE_CHAR,
            '32',
            null,
            null,
            null,
            null,
            'look_backgroundimage'
        );

        // Conditionally launch add field look_backgroundimagepos.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicoladministration to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicoladministration', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicoladministration.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolassessment to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolassessment', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolassessment.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolcollaboration to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolcollaboration', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolcollaboration.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolcommunication to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolcommunication', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolcommunication.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolcontent to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolcontent', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolcontent.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolinteractivecontent to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolinteractivecontent', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolinteractivecontent.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_aicolinterface to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_aicolinterface', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_aicolinterface.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_navbarcolor to be added to theme_boost_union_flavours.
        $field = new xmldb_field('look_navbarcolor', XMLDB_TYPE_CHAR, '32', null, null, null, null);

        // Conditionally launch add field look_navbarcolor.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100707, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100709) {
        // Define table theme_boost_union_menuitems to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field imagealt to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('imagealt', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'menuicon');

        // Conditionally launch add field imagealt.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100709, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100712) {
        // Set the smart menu item mode to inline for all menu items which are not of the dynamic courses type.
        // This is necessary as the smart menu item mode setting has been removed from these menu item types and the
        // smart menu item form only saves the inline mode as default since then.
        $DB->execute('UPDATE {theme_boost_union_menuitems}
                      SET mode = ' . \theme_boost_union\smartmenu\smartmenu_item::MODE_INLINE . '
                      WHERE type != ' . \theme_boost_union\smartmenu\smartmenu_item::TYPEDYNAMIC);

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100712, 'theme', 'boost_union');
    }

    if ($oldversion < 2024100716) {
        // Remove the activitypurposesubsection setting from Boost Union.
        unset_config('activitypurposesubsection', 'theme_boost_union');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2024100716, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041400) {
        // Remove the mediumcontentmaxwidth setting from Boost Union.
        unset_config('mediumcontentmaxwidth', 'theme_boost_union');

        // Remove the activitiestintenabled setting from Boost Union.
        unset_config('activitiestintenabled', 'theme_boost_union');

        // Remove the activityiconcolorfidelity setting from Boost Union.
        unset_config('activityiconcolorfidelity', 'theme_boost_union');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041400, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041401) {
        // Set the guestroleupgradedfrompre500 marker to be used by the settings_update_guestrole.php script.
        set_config('guestroleupgradedfrompre500', 1, 'theme_boost_union');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041401, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041402) {
        // Remove the THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_NONE option from the slideranimation setting.
        $oldconfig = get_config('theme_boost_union', 'slideranimation');
        if ($oldconfig == 0) {
            set_config('slideranimation', THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_SLIDE, 'theme_boost_union');
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041402, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041406) {
        // Define table theme_boost_union_menus to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field display hidden courses to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('displayhiddencourses', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'listsort');

        // Conditionally launch add field listsort.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field hiddencoursesort to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('hiddencoursesort', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'displayhiddencourses');

        // Conditionally launch add field listsort.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041406, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041410) {
        // Get the current showhintcourseguestenrol setting.
        $oldsetting = get_config('theme_boost_union', 'showhintcourseguestenrol');

        // If the setting was set to THEME_BOOST_UNION_SETTING_SELECT_YES.
        if ($oldsetting === THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // Update it to THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD.
            set_config('showhintcourseguestenrol', THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD, 'theme_boost_union');

            // Show an upgrade notice about this change.
            $message = get_string('upgradenotice_2025041410', 'theme_boost_union');
            echo $OUTPUT->notification($message, 'info');
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041410, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041413) {
        // Get the current courselistinghowfields setting.
        $oldsetting = get_config('theme_boost_union', 'courselistinghowfields');

        // If the old setting exists, migrate it to the new setting name.
        if ($oldsetting !== false) {
            // Set the new config.
            set_config('courselistingshowfields', $oldsetting, 'theme_boost_union');

            // Delete the old config.
            unset_config('courselistinghowfields', 'theme_boost_union');

            // Show an upgrade notice about this change.
            $message = get_string('upgradenotice_2025041413', 'theme_boost_union');
            echo $OUTPUT->notification($message, 'info');
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041413, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041415) {
        // Define table theme_boost_union_snippets to be created.
        $table = new xmldb_table('theme_boost_union_snippets');

        // Adding fields to table theme_boost_union_snippets.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('sortorder', XMLDB_TYPE_INTEGER, '18', null, XMLDB_NOTNULL, null, null);
        $table->add_field('source', XMLDB_TYPE_CHAR, '255', null, null, null, 'theme_boost_union');
        $table->add_field('enabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table theme_boost_union_snippets.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for theme_boost_union_snippets.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025041415, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041416) {
        // Convert existing hash-based dividers to real dividers.
        // These were created by using TYPEHEADING with a title of "###".
        $dividers = $DB->get_records_sql(
            "SELECT * FROM {theme_boost_union_menuitems}
                WHERE type = :type AND title LIKE :title",
            ['type' => \theme_boost_union\smartmenu\smartmenu_item::TYPEHEADING, 'title' => '###%']
        );

        // Update each divider to use the new divider type.
        foreach ($dividers as $divider) {
            $divider->type = \theme_boost_union\smartmenu\smartmenu_item::TYPEDIVIDER;
            $divider->title = ''; // Empty title to clear the existing hashes in the title.
            $DB->update_record('theme_boost_union_menuitems', $divider);
        }

        // Show an upgrade notice about this change.
        $message = get_string('upgradenotice_2025041416', 'theme_boost_union');
        echo $OUTPUT->notification($message, 'info');

        // Savepoint reached.
        upgrade_plugin_savepoint(true, 2025041416, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041419) {
        // The old smart menu item icon picker stored the value '0' for no icon.
        // We need to update these to an empty string to match the new icon picker behavior.
        // Find all menu items where menuicon is '0' and update them to have an empty string.
        $DB->execute("UPDATE {theme_boost_union_menuitems}
                SET menuicon = ''
                WHERE menuicon = '0'");

        // Savepoint reached.
        upgrade_plugin_savepoint(true, 2025041419, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041428) {
        // Define table theme_boost_union_menuitems to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field to be added to theme_boost_union_menuitems.
        $field = new xmldb_field('email', XMLDB_TYPE_TEXT, null, null, null, null, null, 'url');

        // Conditionally launch adding field.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Savepoint reached.
        upgrade_plugin_savepoint(true, 2025041428, 'theme', 'boost_union');
    }

    if ($oldversion < 2025041429) {
        // Fix the sortorder field definition in theme_boost_union_snippets table.
        // The field was incorrectly created as NOTNULL in version 2025041415,
        // but should be nullable to match the install.xml definition.
        $table = new xmldb_table('theme_boost_union_snippets');
        $field = new xmldb_field('sortorder', XMLDB_TYPE_INTEGER, '18', null, null, null, null);

        // Change the field to allow NULL values.
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_notnull($table, $field);
        }

        // Savepoint reached.
        upgrade_plugin_savepoint(true, 2025041429, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100600) {
        // Remove the timelinetintenabled setting from Boost Union.
        unset_config('timelinetintenabled', 'theme_boost_union');

        // Remove the upcomingeventstintenabled setting from Boost Union.
        unset_config('upcomingeventstintenabled', 'theme_boost_union');

        // Boost_union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100600, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100601) {
        // Rename slide and tile background image fileareas to match config setting names.
        // Config stays: slide1backgroundimage, slide2backgroundimage, etc.
        // Old filearea: slidebackgroundimage1, slidebackgroundimage2, etc.
        // New filearea: slide1backgroundimage, slide2backgroundimage, etc.
        // Same applies for tile background images.
        // This makes filearea names consistent with config names and simplifies the code.

        // Require the theme's lib.php.
        // Note: We can't rely on the fact that it has been loaded already as this is only the case if Boost Union (or a child
        // theme of it) is the currently active theme. However, we need the constants which are defined in it.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // Get file storage.
        $fs = get_file_storage();

        // Define migration configurations: [type => [prefix, count]].
        $migrations = [
            'slide' => THEME_BOOST_UNION_SETTING_SLIDES_COUNT,
            'tile' => THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COUNT,
        ];

        // Migrate files for each type.
        foreach ($migrations as $type => $count) {
            for ($i = 1; $i <= $count; $i++) {
                $oldfilearea = $type . 'backgroundimage' . $i;
                $newfilearea = $type . $i . 'backgroundimage';

                // Get all files in the old filearea (excluding directories).
                $oldfiles = $fs->get_area_files(
                    context_system::instance()->id,
                    'theme_boost_union',
                    $oldfilearea,
                    false,
                    'itemid, filepath, filename',
                    false
                );

                // Move each file to the new filearea using File API.
                foreach ($oldfiles as $oldfile) {
                    // Create file record for new location.
                    $filerecord = [
                        'contextid' => $oldfile->get_contextid(),
                        'component' => $oldfile->get_component(),
                        'filearea' => $newfilearea,
                        'itemid' => $oldfile->get_itemid(),
                        'filepath' => $oldfile->get_filepath(),
                        'filename' => $oldfile->get_filename(),
                    ];

                    // Create file in new filearea (File API handles pathnamehash automatically).
                    if (
                        !$fs->file_exists(
                            $filerecord['contextid'],
                            $filerecord['component'],
                            $filerecord['filearea'],
                            $filerecord['itemid'],
                            $filerecord['filepath'],
                            $filerecord['filename']
                        )
                    ) {
                        $fs->create_file_from_storedfile($filerecord, $oldfile);
                    }

                    // Delete the old file.
                    $oldfile->delete();
                }
            }
        }

        // Savepoint reached.
        upgrade_plugin_savepoint(true, 2025100601, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100605) {
        // Define table theme_boost_union_course to be created.
        $table = new xmldb_table('theme_boost_union_course');

        // Adding fields to table.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('value', XMLDB_TYPE_TEXT, null, null, null, null, null);

        // Adding keys to table.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

        // Adding indexes for performance.
        $table->add_index('courseidname', XMLDB_INDEX_UNIQUE, ['courseid', 'name']);

        // Create the table if it doesn't exist.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Additionally, rename multiple course header settings.
        $oldvalue = get_config('theme_boost_union', 'courseheaderimageenabled');
        if ($oldvalue !== false) {
            set_config('courseheaderenabled', $oldvalue, 'theme_boost_union');
            unset_config('courseheaderimageenabled', 'theme_boost_union');
        }
        $oldvalue = get_config('theme_boost_union', 'courseheaderimagelayout');
        if ($oldvalue !== false) {
            set_config('courseheaderlayout', $oldvalue, 'theme_boost_union');
            unset_config('courseheaderimagelayout', 'theme_boost_union');
        }
        $oldvalue = get_config('theme_boost_union', 'courseheaderimageheight');
        if ($oldvalue !== false) {
            set_config('courseheaderheight', $oldvalue, 'theme_boost_union');
            unset_config('courseheaderimageheight', 'theme_boost_union');
        }
        $oldvalue = get_config('theme_boost_union', 'courseheaderimagefallback');
        if ($oldvalue !== false) {
            set_config('courseheaderimageglobal', $oldvalue, 'theme_boost_union');
            unset_config('courseheaderimagefallback', 'theme_boost_union');
        }

        // Move any existing file in the courseheaderimagefallback filearea to the new courseheaderimageglobal filearea.
        // Get file storage.
        $fs = get_file_storage();

        // Get all files in the old filearea (excluding directories).
        $oldfiles = $fs->get_area_files(
            context_system::instance()->id,
            'theme_boost_union',
            'courseheaderimagefallback',
            false,
            'itemid, filepath, filename',
            false
        );

        // Move each file to the new filearea using File API.
        foreach ($oldfiles as $oldfile) {
            // Create file record for new location.
            $filerecord = [
                'contextid' => $oldfile->get_contextid(),
                'component' => $oldfile->get_component(),
                'filearea' => 'courseheaderimageglobal',
                'itemid' => $oldfile->get_itemid(),
                'filepath' => $oldfile->get_filepath(),
                'filename' => $oldfile->get_filename(),
            ];

            // Create file in new filearea (File API handles pathnamehash automatically).
            if (
                !$fs->file_exists(
                    $filerecord['contextid'],
                    $filerecord['component'],
                    $filerecord['filearea'],
                    $filerecord['itemid'],
                    $filerecord['filepath'],
                    $filerecord['filename']
                )
            ) {
                $fs->create_file_from_storedfile($filerecord, $oldfile);
            }

            // Delete the old file.
            $oldfile->delete();
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100605, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100606) {
        // Change course header layout settings from stackeddark/stackedlight to unified stacked layout.
        // The old layouts had the text style embedded in the layout choice.
        // Now we have a separate text style setting, so we need to split the old setting values.
        $oldlayout = get_config('theme_boost_union', 'courseheaderlayout');
        if ($oldlayout === 'stackeddark') {
            set_config('courseheaderlayout', THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_STACKED, 'theme_boost_union');
            set_config('courseheadertextonimagestyle', THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHTSHADOW, 'theme_boost_union');
        } else if ($oldlayout === 'stackedlight') {
            set_config('courseheaderlayout', THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_STACKED, 'theme_boost_union');
            set_config('courseheadertextonimagestyle', THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARKSHADOW, 'theme_boost_union');
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100606, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100615) {
        // Define table theme_boost_union_menuitems to be altered.
        $table = new xmldb_table('theme_boost_union_menuitems');

        // Define field starredcourses to be added.
        $field = new xmldb_field('starredcourses', XMLDB_TYPE_INTEGER, '1', null, null, null, '0', 'daterange');

        // Conditionally launch add field starredcourses.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100615, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100617) {
        // Define fields email* to be added to theme_boost_union_menuitems.
        $table = new xmldb_table('theme_boost_union_menuitems');
        $field = new xmldb_field('email_cc', XMLDB_TYPE_TEXT, null, null, null, null, null, 'email');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('email_bcc', XMLDB_TYPE_TEXT, null, null, null, null, null, 'email_cc');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('email_subject', XMLDB_TYPE_TEXT, null, null, null, null, null, 'email_bcc');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('email_body', XMLDB_TYPE_TEXT, null, null, null, null, null, 'email_subject');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100617, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100618) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field look_linkcolor to be added.
        $field = new xmldb_field('look_linkcolor', XMLDB_TYPE_CHAR, '32', null, null, null, null, 'look_brandcolor');

        // Conditionally launch add field look_linkcolor.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field look_buttonbrandcolor to be added.
        $field = new xmldb_field(
            'look_buttonbrandcolor',
            XMLDB_TYPE_CHAR,
            '32',
            null,
            null,
            null,
            null,
            'look_linkcolor'
        );

        // Conditionally launch add field look_buttonbrandcolor.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100618, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100619) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field content_footnote to be added.
        $field = new xmldb_field('content_footnote', XMLDB_TYPE_TEXT, null, null, null, null, null, 'look_navbarcolor');

        // Conditionally launch add field content_footnote.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field content_footnote_format to be added.
        $field = new xmldb_field('content_footnote_format', XMLDB_TYPE_INTEGER, '2', null, null, null, null, 'content_footnote');

        // Conditionally launch add field content_footnote_format.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100619, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100621) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field look_brandedgraytones to be added.
        $field = new xmldb_field('look_brandedgraytones', XMLDB_TYPE_CHAR, '32', null, null, null, null, 'look_brandcolor');

        // Conditionally launch add field look_brandedgraytones.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100621, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100623) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field look_navbartint to be added.
        $field = new xmldb_field('look_navbartint', XMLDB_TYPE_CHAR, '32', null, null, null, null, 'look_navbarcolor');

        // Conditionally launch add field look_navbartint.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Track if any navbarcolor value was migrated from the old primary color options.
        $tintmigrated = false;

        // Migrate the global navbarcolor setting from old 'primarylight'/'primarydark' to new 'coloredlight'/'coloreddark'.
        $navbarcolor = get_config('theme_boost_union', 'navbarcolor');
        if ($navbarcolor === 'primarylight') {
            set_config('navbarcolor', 'coloredlight', 'theme_boost_union');
            $tintmigrated = true;
        } else if ($navbarcolor === 'primarydark') {
            set_config('navbarcolor', 'coloreddark', 'theme_boost_union');
            $tintmigrated = true;
        }

        // If the global navbarcolor was migrated, copy the primary brand color to the navbar tint setting.
        if ($tintmigrated) {
            $brandcolor = get_config('theme_boost_union', 'brandcolor');
            if (!empty($brandcolor)) {
                set_config('navbartint', $brandcolor, 'theme_boost_union');
            }
        }

        // Migrate all flavours where look_navbarcolor is 'primarylight' or 'primarydark'.
        $flavours = $DB->get_records_select(
            'theme_boost_union_flavours',
            "look_navbarcolor IN ('primarylight', 'primarydark')"
        );
        foreach ($flavours as $flavour) {
            if ($flavour->look_navbarcolor === 'primarylight') {
                $flavour->look_navbarcolor = 'coloredlight';
            } else if ($flavour->look_navbarcolor === 'primarydark') {
                $flavour->look_navbarcolor = 'coloreddark';
            }
            // If the flavour has a brand color set and no navbar tint set yet, copy the brand color to the navbar tint.
            if (!empty($flavour->look_brandcolor) && empty($flavour->look_navbartint)) {
                $flavour->look_navbartint = $flavour->look_brandcolor;
            }
            $DB->update_record('theme_boost_union_flavours', $flavour);
            $tintmigrated = true;
        }

        // If any navbarcolor value was migrated, show an upgrade notice.
        if ($tintmigrated) {
            // Show an upgrade notice about this change.
            $message = get_string('upgradenotice_2025100623', 'theme_boost_union');
            echo $OUTPUT->notification($message, 'info');
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100623, 'theme', 'boost_union');
    }

    if ($oldversion < 2025100624) {
        // Migrate old yes/no value to the new Shibboleth source selector values.
        $oldsetting = get_config('theme_boost_union', 'loginshibbolethinternalwayf');
        if ($oldsetting === THEME_BOOST_UNION_SETTING_SELECT_YES) {
            set_config('loginshibbolethinternalwayf', THEME_BOOST_UNION_SETTING_SHIBBOLETH_CONFIG, 'theme_boost_union');
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2025100624, 'theme', 'boost_union');
    }

    if ($oldversion < 2026042000) {
        // Set the login arrangement to legacy for existing installations if no value exists yet.
        if (get_config('theme_boost_union', 'loginarrangement') === false) {
            set_config('loginarrangement', THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY, 'theme_boost_union');
        }

        // Set the login page brand to loginheading for existing installations if the setting was set to logootherwiseheading
        // previously.
        if (get_config('theme_boost_union', 'loginpagebrand') == 'logootherwiseheading') {
            set_config('loginpagebrand', THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADING, 'theme_boost_union');
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026042000, 'theme', 'boost_union');
    }

    if ($oldversion < 2026042003) {
        // Define field displayfieldcustomfield to be added to theme_boost_union_menuitems.
        $table = new xmldb_table('theme_boost_union_menuitems');
        $field = new xmldb_field('displayfieldcustomfield', XMLDB_TYPE_INTEGER, '18', null, null, null, null, 'displayfield');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field displayfieldsecond to be added to theme_boost_union_menuitems.
        $table = new xmldb_table('theme_boost_union_menuitems');
        $field = new xmldb_field('displayfieldsecond', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'displayfield');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field displayfieldsecondcustomfield to be added to theme_boost_union_menuitems.
        $field = new xmldb_field(
            'displayfieldsecondcustomfield',
            XMLDB_TYPE_INTEGER,
            '18',
            null,
            null,
            null,
            null,
            'displayfieldsecond'
        );
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field textcountsecond to be added to theme_boost_union_menuitems.
        $table = new xmldb_table('theme_boost_union_menuitems');
        $field = new xmldb_field('textcountsecond', XMLDB_TYPE_INTEGER, '9', null, null, null, null, 'textcount');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026042003, 'theme', 'boost_union');
    }

    if ($oldversion < 2026042011) {
        // Remove all activitypurpose* settings from Boost Union which are still set to the deprecated 'interface' purpose.
        // This purpose has been deprecated in Moodle 4.4 and has been removed in Moodle 5.2. As Moodle core does not hold a color
        // for this purpose in the $activity-icon-colors SCSS map since Moodle 4.4, these settings would break the SCSS
        // compilation of the whole theme.
        // The affected activities will simply fall back to their default purpose again.
        $boostunionconfig = get_config('theme_boost_union');
        foreach ($boostunionconfig as $name => $value) {
            if (str_starts_with($name, 'activitypurpose') && $value === 'interface') {
                unset_config($name, 'theme_boost_union');
            }
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026042011, 'theme', 'boost_union');
    }

    if ($oldversion < 2026042015) {
        // Define table theme_boost_union_flavours to be altered.
        $table = new xmldb_table('theme_boost_union_flavours');

        // Define field content_footerpopoverstart to be added.
        $field = new xmldb_field(
            'content_footerpopoverstart',
            XMLDB_TYPE_TEXT,
            null,
            null,
            null,
            null,
            null,
            'content_footnote_format'
        );

        // Conditionally launch add field content_footerpopoverstart.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field content_footerpopoverstart_format to be added.
        $field = new xmldb_field(
            'content_footerpopoverstart_format',
            XMLDB_TYPE_INTEGER,
            '2',
            null,
            null,
            null,
            null,
            'content_footerpopoverstart'
        );

        // Conditionally launch add field content_footerpopoverstart_format.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field content_footerpopoverend to be added.
        $field = new xmldb_field(
            'content_footerpopoverend',
            XMLDB_TYPE_TEXT,
            null,
            null,
            null,
            null,
            null,
            'content_footerpopoverstart_format'
        );

        // Conditionally launch add field content_footerpopoverend.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field content_footerpopoverend_format to be added.
        $field = new xmldb_field(
            'content_footerpopoverend_format',
            XMLDB_TYPE_INTEGER,
            '2',
            null,
            null,
            null,
            null,
            'content_footerpopoverend'
        );

        // Conditionally launch add field content_footerpopoverend_format.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026042015, 'theme', 'boost_union');
    }

    if ($oldversion < 2026042017) {
        // Change the default of the field type on table theme_boost_union_menus to 0 (list type).
        // The field was defined with the default 1 (card type) which contradicted the code default (list type).
        $table = new xmldb_table('theme_boost_union_menus');
        $field = new xmldb_field('type', XMLDB_TYPE_INTEGER, '9', null, XMLDB_NOTNULL, null, '0', 'location');

        // Launch change of default for field type.
        $dbman->change_field_default($table, $field);

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026042017, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100500) {
        // Remove the activitynavigation setting from Boost Union.
        // Moodle 5.3 ships a course linear navigation in its core course formats which covers the same use case.
        unset_config('activitynavigation', 'theme_boost_union');

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100500, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100501) {
        // Remove all flags to purge the flavours cache from the user preferences.
        // These flags were never reset after the flavours cache had been purged, so that the flavours cache was purged
        // on every page load for all users who had been added to or removed from a cohort which is used by a flavour.
        // Removing the flags is safe as the flavours cache is a session cache which is rebuilt after the next login anyway.
        $DB->delete_records('user_preferences', ['name' => 'theme_boost_union_flavours_purgesessioncache']);

        // Remove all reset flags to purge the smart menus cache from the user preferences.
        // These flags were reset to false (which is stored as an empty string) instead of being removed, so that a preference
        // row was left behind for every user who had ever seen a smart menu. Flags which are still set to 1 are kept as their
        // purge is still pending.
        // The value column is a text column which must be compared with sql_compare_text().
        $DB->delete_records_select(
            'user_preferences',
            'name = :name AND ' . $DB->sql_compare_text('value') . ' <> :pending',
            ['name' => 'theme_boost_union_menu_purgesessioncache', 'pending' => '1']
        );

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100501, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100504) {
        // Require the theme library for the info banner count constant.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        // The info banner start and end times are stored as unix timestamps, with 0 meaning that no date and time is set.
        // Earlier versions of the plugin might have stored an empty string instead, so we convert these values to 0.
        // Settings which have not been stored at all yet are left alone as Moodle core applies their default
        // right after this upgrade.
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_INFOBANNER_COUNT; $i++) {
            foreach (['start', 'end'] as $suffix) {
                $settingname = 'infobanner' . $i . $suffix;
                $value = get_config('theme_boost_union', $settingname);
                if ($value !== false && !is_numeric($value)) {
                    set_config($settingname, 0, 'theme_boost_union');
                }
            }
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100504, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100508) {
        // The smart menu locations and the smart menu presentations have been turned into providers which are identified
        // by string keys instead of integer IDs and which store their settings in generic JSON fields.
        // This step migrates the existing menus and menu items to this data model.
        // (The smart menu caches do not need to be purged here as Moodle purges all caches after an upgrade anyway).
        require_once($CFG->dirroot . '/theme/boost_union/db/upgradelib.php');

        $menustable = new xmldb_table('theme_boost_union_menus');
        $itemstable = new xmldb_table('theme_boost_union_menuitems');

        // Add the locationdata field to the menus table.
        $field = new xmldb_field('locationdata', XMLDB_TYPE_TEXT, null, null, null, null, null, 'location');
        if (!$dbman->field_exists($menustable, $field)) {
            $dbman->add_field($menustable, $field);
        }

        // Add the presentation field to the menus table which replaces the type field.
        $field = new xmldb_field('presentation', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, 'list', 'locationdata');
        if (!$dbman->field_exists($menustable, $field)) {
            $dbman->add_field($menustable, $field);
        }

        // Add the presentationdata field to the menus table.
        $field = new xmldb_field('presentationdata', XMLDB_TYPE_TEXT, null, null, null, null, null, 'presentation');
        if (!$dbman->field_exists($menustable, $field)) {
            $dbman->add_field($menustable, $field);
        }

        // Add the locationdata field to the menu items table.
        $field = new xmldb_field('locationdata', XMLDB_TYPE_TEXT, null, null, null, null, null, 'cssclass');
        if (!$dbman->field_exists($itemstable, $field)) {
            $dbman->add_field($itemstable, $field);
        }

        // Add the presentationdata field to the menu items table.
        $field = new xmldb_field('presentationdata', XMLDB_TYPE_TEXT, null, null, null, null, null, 'locationdata');
        if (!$dbman->field_exists($itemstable, $field)) {
            $dbman->add_field($itemstable, $field);
        }

        // Migrate the menus (if this has not been done yet).
        // Please note: The migration is done in stages which can be repeated safely if the upgrade is interrupted and
        // started again. The type field is the marker that the menus have not been converted completely yet. It is
        // dropped before the former location field is replaced, so that the menus are never converted again from a
        // location field which does not hold the former location IDs anymore.
        $typefield = new xmldb_field('type');
        $locationkeysfield = new xmldb_field('locationkeys', XMLDB_TYPE_TEXT, null, null, null, null, null, 'location');
        if ($dbman->field_exists($menustable, $typefield)) {
            // Add a temporary field for the location keys. The location field cannot be converted in place as it has to
            // become a text field and as its content has to be converted at the same time.
            if (!$dbman->field_exists($menustable, $locationkeysfield)) {
                $dbman->add_field($menustable, $locationkeysfield);
            }

            // Convert all menus.
            // The conversion of a menu is done by a function in the upgrade library which is covered by unit tests.
            $menus = $DB->get_recordset('theme_boost_union_menus');
            foreach ($menus as $menu) {
                $converted = theme_boost_union_upgrade_smartmenu_to_providers($menu);
                $DB->update_record('theme_boost_union_menus', (object) [
                    'id' => $menu->id,
                    'locationkeys' => $converted->location,
                    'presentation' => $converted->presentation,
                    'presentationdata' => $converted->presentationdata,
                ]);
            }
            $menus->close();

            // All menus have been converted, drop the type field.
            $dbman->drop_field($menustable, $typefield);
        }

        // Drop the card fields of the menus which are not needed anymore.
        foreach (['cardsize', 'cardform', 'cardoverflowbehavior'] as $cardfield) {
            $field = new xmldb_field($cardfield);
            if ($dbman->field_exists($menustable, $field)) {
                $dbman->drop_field($menustable, $field);
            }
        }

        // Replace the location field by the temporary field (if this has not been done yet).
        if ($dbman->field_exists($menustable, $locationkeysfield)) {
            // If the temporary field and the location field exist both, the location field is still the former one.
            $locationfield = new xmldb_field('location');
            if ($dbman->field_exists($menustable, $locationfield)) {
                $dbman->drop_field($menustable, $locationfield);
            }
            $dbman->rename_field($menustable, $locationkeysfield, 'location');
        }

        // Make sure that the location field must not be empty.
        $locationfield = new xmldb_field('location', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null, 'sortorder');
        $dbman->change_field_notnull($menustable, $locationfield);

        // Migrate the menu items (if this has not been done yet).
        // The card settings of the menu items are moved to the presentation data as well.
        // The imagealt field is the marker that the menu items have not been converted completely yet.
        // Please note: The card images of the menu items are kept untouched in the legacy file area
        // theme_boost_union / smartmenus_itemimage so that a plugin which provides the card presentation again can
        // move them into a file area of its own. This file area is not used by Boost Union anymore and is not meant
        // to be used by presentation providers for new files.
        $itemcardfields = ['imagealt', 'textposition', 'textcolor', 'backgroundcolor'];
        if ($dbman->field_exists($itemstable, new xmldb_field('imagealt'))) {
            // Get all menu items, regardless of the presentation of their menu.
            // The card fields could also be filled for items of list menus (e.g. if a menu had been switched from card
            // to list). These settings are kept so that they are available again if the menu is switched back to card.
            $items = $DB->get_recordset(
                'theme_boost_union_menuitems',
                null,
                '',
                'id, presentationdata, ' . implode(', ', $itemcardfields)
            );
            foreach ($items as $item) {
                // Convert the card settings of the item.
                // This is done by a function in the upgrade library which is covered by unit tests.
                $presentationdata = theme_boost_union_upgrade_smartmenu_item_to_providers($item);

                // Skip the item if it does not have any card settings.
                if ($presentationdata === null) {
                    continue;
                }

                // Store the presentation data of the item.
                $DB->set_field('theme_boost_union_menuitems', 'presentationdata', $presentationdata, ['id' => $item->id]);
            }
            $items->close();

            // All menu items have been converted, drop the imagealt field.
            $dbman->drop_field($itemstable, new xmldb_field('imagealt'));
        }

        // Drop the card fields of the menu items which are not needed anymore.
        foreach ($itemcardfields as $itemcardfield) {
            $field = new xmldb_field($itemcardfield);
            if ($dbman->field_exists($itemstable, $field)) {
                $dbman->drop_field($itemstable, $field);
            }
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100508, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100515) {
        // Remove the recentlyaccesseditemstintenabled setting from Boost Union.
        // The setting was already removed for Moodle 5.0, but its stored value was left behind.
        unset_config('recentlyaccesseditemstintenabled', 'theme_boost_union');

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100515, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100517) {
        // Add the dark mode color fields to the flavours table.
        // These store the per-flavour overrides for the dark mode brand, link, button, Bootstrap and activity icon
        // colors which were added to Boost Union's look settings.
        $table = new xmldb_table('theme_boost_union_flavours');
        $darkmodecolorfields = [
            'look_brandcolordarkmode' => 'look_brandcolor',
            'look_linkcolordarkmode' => 'look_linkcolor',
            'look_buttonbrandcolordarkmode' => 'look_buttonbrandcolor',
            'look_bootstrapcolorsuccessdarkmode' => 'look_bootstrapcolorsuccess',
            'look_bootstrapcolorinfodarkmode' => 'look_bootstrapcolorinfo',
            'look_bootstrapcolorwarningdarkmode' => 'look_bootstrapcolorwarning',
            'look_bootstrapcolordangerdarkmode' => 'look_bootstrapcolordanger',
            'look_aicoladministrationdarkmode' => 'look_aicoladministration',
            'look_aicolassessmentdarkmode' => 'look_aicolassessment',
            'look_aicolcollaborationdarkmode' => 'look_aicolcollaboration',
            'look_aicolcommunicationdarkmode' => 'look_aicolcommunication',
            'look_aicolcontentdarkmode' => 'look_aicolcontent',
            'look_aicolinteractivecontentdarkmode' => 'look_aicolinteractivecontent',
            'look_aicolinterfacedarkmode' => 'look_aicolinterface',
        ];
        foreach ($darkmodecolorfields as $fieldname => $previousfield) {
            $field = new xmldb_field($fieldname, XMLDB_TYPE_CHAR, '32', null, null, null, null, $previousfield);
            // Conditionally launch add field.
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        // Add the dark mode logo filename fields to the flavours table.
        // These store the filename of the per-flavour dark mode (compact) logo which is served as a dedicated image
        // and swapped in when the dark color mode is active.
        $table = new xmldb_table('theme_boost_union_flavours');
        $darkmodelogofields = [
            'look_logodarkmode' => 'look_logo',
            'look_logocompactdarkmode' => 'look_logocompact',
        ];
        foreach ($darkmodelogofields as $fieldname => $previousfield) {
            $field = new xmldb_field($fieldname, XMLDB_TYPE_CHAR, '255', null, null, null, null, $previousfield);
            // Conditionally launch add field.
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100517, 'theme', 'boost_union');
    }

    if ($oldversion < 2026100518) {
        // Define field look_backgroundimagedarkmode to be added to theme_boost_union_flavours.
        // This stores the filename of the per-flavour dark mode background image which is shown instead of the
        // flavour's background image when the dark color mode is active.
        $table = new xmldb_table('theme_boost_union_flavours');
        $field = new xmldb_field(
            'look_backgroundimagedarkmode',
            XMLDB_TYPE_CHAR,
            '255',
            null,
            null,
            null,
            null,
            'look_backgroundimage'
        );

        // Conditionally launch add field look_backgroundimagedarkmode.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Boost Union savepoint reached.
        upgrade_plugin_savepoint(true, 2026100518, 'theme', 'boost_union');
    }

    // Load the builtin SCSS snippets into the database.
    // This is done with every plugin update, regardless of the plugin version.
    snippets::add_builtin_snippets();

    return true;
}
