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
 * Upgrade steps for HelpMate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Esegue gli step di aggiornamento del plugin.
 *
 * @param int $oldversion Versione attualmente installata.
 * @return bool
 */
function xmldb_local_helpmate_upgrade($oldversion): bool {
    global $DB;
    $dbman = $DB->get_manager();

    // Introduzione delle tabelle di conversazione, messaggi ed escalation.
    if ($oldversion < 2026070412) {

        // Tabella conversazione.
        $table = new xmldb_table('local_helpmate_conversation');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
            $table->add_index('user_course', XMLDB_INDEX_UNIQUE, ['userid', 'courseid']);
            $table->add_index('timemodified', XMLDB_INDEX_NOTUNIQUE, ['timemodified']);
            $dbman->create_table($table);
        }

        // Tabella messaggi.
        $table = new xmldb_table('local_helpmate_message');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('conversationid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('role', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('content', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
            $table->add_field('prompttokens', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
            $table->add_field('completiontokens', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
            $table->add_field('feedback', XMLDB_TYPE_INTEGER, '4', null, null, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('conversationid', XMLDB_KEY_FOREIGN, ['conversationid'],
                'local_helpmate_conversation', ['id']);
            $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_index('conv_time', XMLDB_INDEX_NOTUNIQUE, ['conversationid', 'timecreated']);
            $table->add_index('timecreated', XMLDB_INDEX_NOTUNIQUE, ['timecreated']);
            $dbman->create_table($table);
        }

        // Tabella escalation.
        $table = new xmldb_table('local_helpmate_escalation');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('conversationid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('reference', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
            $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'sent');
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('conversationid', XMLDB_KEY_FOREIGN, ['conversationid'],
                'local_helpmate_conversation', ['id']);
            $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
            $table->add_index('timecreated', XMLDB_INDEX_NOTUNIQUE, ['timecreated']);
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026070412, 'local', 'helpmate');
    }

    // Rimozione del feedback (funzione eliminata).
    if ($oldversion < 2026070413) {
        $table = new xmldb_table('local_helpmate_message');
        $field = new xmldb_field('feedback', XMLDB_TYPE_INTEGER, '4', null, null, null, null);
        if ($dbman->field_exists($table, $field)) {
            $dbman->drop_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026070413, 'local', 'helpmate');
    }

    // Aggiornamento dei default (solo se ancora ai vecchi valori).
    if ($oldversion < 2026070517) {
        if ((int)get_config('local_helpmate', 'contextwindow') === 6) {
            set_config('contextwindow', 3, 'local_helpmate');
        }
        if ((int)get_config('local_helpmate', 'maxchars') === 500) {
            set_config('maxchars', 200, 'local_helpmate');
        }
        if ((int)get_config('local_helpmate', 'maxmessages') === 8) {
            set_config('maxmessages', 5, 'local_helpmate');
        }
        upgrade_plugin_savepoint(true, 2026070517, 'local', 'helpmate');
    }

    return true;
}
