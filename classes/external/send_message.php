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

namespace local_helpmate\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_multiple_structure;
use core_external\external_value;

defined('MOODLE_INTERNAL') || die();

/**
 * External function: invia un messaggio all'assistente e ottiene la risposta.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class send_message extends external_api {

    /**
     * Parametri accettati.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id where the assistant is used'),
            'message'  => new external_value(PARAM_RAW, 'The user message'),
            'history'  => new external_multiple_structure(
                new external_single_structure([
                    'role' => new external_value(PARAM_ALPHA, 'user or bot'),
                    'text' => new external_value(PARAM_RAW, 'message text'),
                ]),
                'Recent conversation turns',
                VALUE_DEFAULT,
                []
            ),
        ]);
    }

    /**
     * Esegue la richiesta.
     *
     * @param int    $courseid Corso.
     * @param string $message  Messaggio utente.
     * @param array  $history  Battute recenti.
     * @return array{success: bool, reply: string, escalate: bool, error: string}
     */
    public static function execute(int $courseid, string $message, array $history = []): array {
        global $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'courseid' => $courseid,
            'message'  => $message,
            'history'  => $history,
        ]);

        // Deve essere abilitato.
        if (empty(get_config('local_helpmate', 'enabled'))) {
            return ['success' => false, 'reply' => '', 'escalate' => false, 'error' => 'disabled'];
        }

        // Contesto di corso + controllo accesso.
        $context = \context_course::instance($params['courseid']);
        self::validate_context($context);
        require_capability('local/helpmate:usechat', $context);

        // Limite caratteri e pulizia (accettiamo RAW, quindi ripuliamo qui).
        $maxchars = (int)(get_config('local_helpmate', 'maxchars') ?: 500);
        $usermessage = \core_text::substr(trim(clean_param($params['message'], PARAM_NOTAGS)), 0, $maxchars);
        if ($usermessage === '') {
            return ['success' => false, 'reply' => '', 'messageid' => 0, 'escalate' => false, 'error' => 'empty'];
        }

        // Conversazione persistente (una per utente-corso).
        $convid = \local_helpmate\repository::get_or_create_conversation((int)$USER->id, (int)$params['courseid']);

        // Storia dal DB (piu' affidabile del client) e salvataggio del messaggio utente.
        $window = max(1, (int)(get_config('local_helpmate', 'contextwindow') ?: 6));
        $history = \local_helpmate\repository::get_recent_history($convid, $window);
        \local_helpmate\repository::add_message($convid, (int)$USER->id, 'user', $usermessage);

        // Contesto del corso (disattivabile per privacy).
        $coursecontext = '';
        if (!empty(get_config('local_helpmate', 'sendcontext'))) {
            $course = get_course($params['courseid']);
            $coursecontext = \local_helpmate\context_builder::for_course($course, (int)$USER->id);
        }

        // Costruzione prompt e chiamata AI.
        $prompt = \local_helpmate\ai_helper::build_prompt($history, $usermessage, $coursecontext);
        $result = \local_helpmate\ai_helper::generate($context, (int)$USER->id, $prompt);

        if ($result['success']) {
            $msgid = \local_helpmate\repository::add_message(
                $convid, (int)$USER->id, 'bot', $result['text'],
                $result['prompttokens'] ?? null, $result['completiontokens'] ?? null);
            return [
                'success'   => true,
                'reply'     => $result['text'],
                'messageid' => $msgid,
                'escalate'  => false,
                'error'     => '',
            ];
        }

        // Fallback: nessun provider o errore -> messaggio di cortesia + proposta escalation.
        $reply = get_string('ai_unavailable', 'local_helpmate');
        $msgid = \local_helpmate\repository::add_message($convid, (int)$USER->id, 'bot', $reply);
        return [
            'success'   => false,
            'reply'     => $reply,
            'messageid' => $msgid,
            'escalate'  => true,
            'error'     => $result['error'],
        ];
    }

    /**
     * Struttura del valore restituito.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'success'   => new external_value(PARAM_BOOL, 'Whether the AI answered successfully'),
            'reply'     => new external_value(PARAM_RAW, 'The assistant reply'),
            'messageid' => new external_value(PARAM_INT, 'Stored bot message id'),
            'escalate'  => new external_value(PARAM_BOOL, 'Whether the UI should offer escalation'),
            'error'     => new external_value(PARAM_TEXT, 'Internal error code/message, if any'),
        ]);
    }
}
