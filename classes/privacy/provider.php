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

namespace local_helpmate\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use context;
use context_course;

/**
 * Privacy provider for HelpMate: stores conversations, messages and escalations.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Descrive i dati trattati.
     *
     * @param collection $collection Collezione da popolare.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_helpmate_message', [
            'userid' => 'privacy:metadata:message:userid',
            'role' => 'privacy:metadata:message:role',
            'content' => 'privacy:metadata:message:content',
            'timecreated' => 'privacy:metadata:message:timecreated',
        ], 'privacy:metadata:message');

        $collection->add_database_table('local_helpmate_escalation', [
            'userid' => 'privacy:metadata:escalation:userid',
            'reference' => 'privacy:metadata:escalation:reference',
            'timecreated' => 'privacy:metadata:escalation:timecreated',
        ], 'privacy:metadata:escalation');

        $collection->add_database_table(
            'local_helpmate_conversation',
            [
                'userid'       => 'privacy:metadata:local_helpmate_conversation:userid',
                'courseid'     => 'privacy:metadata:local_helpmate_conversation:courseid',
                'timecreated'  => 'privacy:metadata:local_helpmate_conversation:timecreated',
                'timemodified' => 'privacy:metadata:local_helpmate_conversation:timemodified',
            ],
            'privacy:metadata:local_helpmate_conversation'
        );

        $collection->add_external_location_link('ai_provider', [
            'message' => 'privacy:metadata:ai:message',
        ], 'privacy:metadata:ai');

        return $collection;
    }

    /**
     * Contesti (di corso) in cui l'utente ha dati.
     *
     * @param int $userid Utente.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT ctx.id
                  FROM {local_helpmate_conversation} c
                  JOIN {context} ctx ON ctx.instanceid = c.courseid AND ctx.contextlevel = :courselevel
                 WHERE c.userid = :userid";
        $contextlist->add_from_sql($sql, [
            'courselevel' => CONTEXT_COURSE,
            'userid' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * Utenti con dati in un contesto.
     *
     * @param userlist $userlist Lista da popolare.
     * @return void
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if (!$context instanceof context_course) {
            return;
        }
        $userlist->add_from_sql(
            'userid',
            "SELECT userid FROM {local_helpmate_conversation} WHERE courseid = :courseid",
            ['courseid' => $context->instanceid]
        );
    }

    /**
     * Esporta i dati dell'utente.
     *
     * @param approved_contextlist $contextlist Contesti approvati.
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;
        $userid = $contextlist->get_user()->id;

        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof context_course) {
                continue;
            }
            $conv = $DB->get_record(
                'local_helpmate_conversation',
                ['userid' => $userid, 'courseid' => $context->instanceid]
            );
            if (!$conv) {
                continue;
            }
            $messages = $DB->get_records(
                'local_helpmate_message',
                ['conversationid' => $conv->id],
                'timecreated ASC'
            );
            $data = [];
            foreach ($messages as $m) {
                $data[] = [
                    'role' => $m->role,
                    'content' => $m->content,
                    'timecreated' => \core_privacy\local\request\transform::datetime($m->timecreated),
                ];
            }
            writer::with_context($context)->export_data(
                [get_string('pluginname', 'local_helpmate')],
                (object)['messages' => $data]
            );
        }
    }

    /**
     * Cancella i dati di tutti gli utenti in un contesto.
     *
     * @param context $context Contesto.
     * @return void
     */
    public static function delete_data_for_all_users_in_context(context $context): void {
        global $DB;
        if (!$context instanceof context_course) {
            return;
        }
        $convids = $DB->get_fieldset_select(
            'local_helpmate_conversation',
            'id',
            'courseid = :courseid',
            ['courseid' => $context->instanceid]
        );
        self::delete_conversations($convids);
    }

    /**
     * Cancella i dati dell'utente nei contesti approvati.
     *
     * @param approved_contextlist $contextlist Contesti approvati.
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof context_course) {
                continue;
            }
            $convids = $DB->get_fieldset_select(
                'local_helpmate_conversation',
                'id',
                'userid = :userid AND courseid = :courseid',
                ['userid' => $userid, 'courseid' => $context->instanceid]
            );
            self::delete_conversations($convids);
        }
    }

    /**
     * Cancella i dati di un elenco di utenti in un contesto.
     *
     * @param approved_userlist $userlist Utenti approvati.
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;
        $context = $userlist->get_context();
        if (!$context instanceof context_course) {
            return;
        }
        $userids = $userlist->get_userids();
        if (empty($userids)) {
            return;
        }
        [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $inparams['courseid'] = $context->instanceid;
        $convids = $DB->get_fieldset_select(
            'local_helpmate_conversation',
            'id',
            "userid $insql AND courseid = :courseid",
            $inparams
        );
        self::delete_conversations($convids);
    }

    /**
     * Rimuove conversazioni e dati collegati.
     *
     * @param array<int, int> $convids Id conversazioni.
     * @return void
     */
    protected static function delete_conversations(array $convids): void {
        global $DB;
        if (empty($convids)) {
            return;
        }
        [$insql, $inparams] = $DB->get_in_or_equal($convids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('local_helpmate_message', "conversationid $insql", $inparams);
        $DB->delete_records_select('local_helpmate_escalation', "conversationid $insql", $inparams);
        $DB->delete_records_select('local_helpmate_conversation', "id $insql", $inparams);
    }
}
