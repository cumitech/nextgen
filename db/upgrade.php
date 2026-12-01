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
 * Upgrade steps for the NextGen LMS theme.
 *
 * @package   theme_nextgen
 * @copyright 2026 NextGen LMS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Add the commercial course fields used on course cards.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_theme_nextgen_upgrade($oldversion) {
    global $CFG, $DB;

    if ($oldversion < 2026100106) {
        theme_nextgen_install_commercial_fields();
        upgrade_plugin_savepoint(true, 2026100106, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100111) {
        theme_nextgen_upgrade_public_pages();
        upgrade_plugin_savepoint(true, 2026100111, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100112) {
        upgrade_plugin_savepoint(true, 2026100112, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100113) {
        theme_nextgen_install_fact_fields();
        upgrade_plugin_savepoint(true, 2026100113, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100114) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026100114, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100115) {
        theme_nextgen_install_fact_fields();
        upgrade_plugin_savepoint(true, 2026100115, 'theme', 'nextgen');
    }

    if ($oldversion < 2026100116) {
        $dbman = $DB->get_manager();
        if (!$dbman->table_exists('theme_nextgen_review')) {
            $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'theme_nextgen_review');
        }
        upgrade_plugin_savepoint(true, 2026100116, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101400) {
        \theme_nextgen\local\social::install_defaults();
        upgrade_plugin_savepoint(true, 2026101400, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101401) {
        \theme_nextgen\local\organisation::install_defaults();
        upgrade_plugin_savepoint(true, 2026101401, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101402) {
        $accent = get_config('theme_nextgen', 'accentcolor');
        if ($accent === false || $accent === '' || strtoupper($accent) === '#C4842A') {
            set_config('accentcolor', '#FCD116', 'theme_nextgen');
        }
        upgrade_plugin_savepoint(true, 2026101402, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101403) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026101403, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101404) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026101404, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101500) {
        theme_nextgen_open_public_blog();
        upgrade_plugin_savepoint(true, 2026101500, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101501) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026101501, 'theme', 'nextgen');
    }

    if ($oldversion < 2026101600) {
        theme_nextgen_enable_languages();
        upgrade_plugin_savepoint(true, 2026101600, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102000) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026102000, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102001) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026102001, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102201) {
        theme_nextgen_publish_public_paths();
        upgrade_plugin_savepoint(true, 2026102201, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102400) {
        theme_nextgen_publish_public_paths();
        get_string_manager()->reset_caches();
        upgrade_plugin_savepoint(true, 2026102400, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102700) {
        upgrade_plugin_savepoint(true, 2026102700, 'theme', 'nextgen');
    }

    if ($oldversion < 2026102800) {
        $dbman = $DB->get_manager();
        $eventtable = new xmldb_table('theme_nextgen_event');
        if ($dbman->table_exists($eventtable)) {
            require_once($CFG->dirroot . '/calendar/lib.php');
            foreach ($DB->get_records('theme_nextgen_event') as $event) {
                \theme_nextgen\local\events::migrate_legacy_event($event);
            }
            $dbman->drop_table($eventtable);
        }
        upgrade_plugin_savepoint(true, 2026102800, 'theme', 'nextgen');
    }

    if ($oldversion < 2026110500) {
        $dbman = $DB->get_manager();
        if (!$dbman->table_exists('theme_nextgen_team')) {
            $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'theme_nextgen_team');
        }
        upgrade_plugin_savepoint(true, 2026110500, 'theme', 'nextgen');
    }

    if ($oldversion < 2026120101) {
        \theme_nextgen\local\organisation::install_defaults();
        upgrade_plugin_savepoint(true, 2026120101, 'theme', 'nextgen');
    }

    return true;
}
