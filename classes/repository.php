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

namespace local_helpmate;

/**
 * Accesso ai dati di HelpMate: conversazioni e messaggi.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class repository {

    /**
     * Restituisce (creandola se serve) la conversazione dell'utente per il corso.
     *
     * @param int $userid   Utente.
     * @param int $courseid Corso.
     * @return int Id della conversazione.
     */
    public static function get_or_create_conversation(int $userid, int $courseid): int {
        global $DB;
        $existing = $DB->get_record('local_helpmate_conversation',
            ['userid' => $userid, 'courseid' => $courseid], 'id');
        if ($existing) {
            return (int)$existing->id;
        }
        $now = time();
        return (int)$DB->insert_record('local_helpmate_conversation', (object)[
            'userid' => $userid,
            'courseid' => $courseid,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * Salva un messaggio nella conversazione.
     *
     * @param int      $convid  Conversazione.
     * @param int      $userid  Utente proprietario.
     * @param string   $role    'user' o 'bot'.
     * @param string   $content Testo.
     * @param int|null $ptok    Token del prompt.
     * @param int|null $ctok    Token della risposta.
     * @return int Id del messaggio.
     */
    public static function add_message(int $convid, int $userid, string $role, string $content,
            ?int $ptok = null, ?int $ctok = null): int {
        global $DB;
        $now = time();
        $id = (int)$DB->insert_record('local_helpmate_message', (object)[
            'conversationid' => $convid,
            'userid' => $userid,
            'role' => ($role === 'user') ? 'user' : 'bot',
            'content' => $content,
            'prompttokens' => $ptok,
            'completiontokens' => $ctok,
            'timecreated' => $now,
        ]);
        $DB->set_field('local_helpmate_conversation', 'timemodified', $now, ['id' => $convid]);
        return $id;
    }

    /**
     * Messaggi di una conversazione in ordine cronologico.
     *
     * @param int $convid Conversazione.
     * @return array<int, \stdClass>
     */
    public static function get_messages(int $convid): array {
        global $DB;
        return array_values($DB->get_records('local_helpmate_message',
            ['conversationid' => $convid], 'timecreated ASC',
            'id, role, content, timecreated'));
    }

    /**
     * Ultime N battute come storia per il prompt (coppie user/bot).
     *
     * @param int $convid Conversazione.
     * @param int $turns  Numero di battute (per lato).
     * @return array<int, array{role: string, text: string}>
     */
    public static function get_recent_history(int $convid, int $turns): array {
        global $DB;
        $limit = max(1, $turns) * 2;
        $records = $DB->get_records('local_helpmate_message',
            ['conversationid' => $convid], 'timecreated DESC',
            'id, role, content', 0, $limit);
        $records = array_reverse($records);
        $history = [];
        foreach ($records as $r) {
            $history[] = ['role' => $r->role, 'text' => $r->content];
        }
        return $history;
    }
}
