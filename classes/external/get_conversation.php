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
 * External function: carica la conversazione dell'utente per un corso.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_conversation extends external_api {

    /**
     * Parametri.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
        ]);
    }

    /**
     * Restituisce i messaggi salvati.
     *
     * @param int $courseid Corso.
     * @return array{messages: array}
     */
    public static function execute(int $courseid): array {
        global $USER, $DB;

        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        $context = \context_course::instance($params['courseid']);
        self::validate_context($context);
        require_capability('local/helpmate:usechat', $context);

        $conv = $DB->get_record('local_helpmate_conversation',
            ['userid' => (int)$USER->id, 'courseid' => (int)$params['courseid']], 'id');

        $messages = [];
        if ($conv) {
            foreach (\local_helpmate\repository::get_messages((int)$conv->id) as $m) {
                $messages[] = [
                    'id'      => (int)$m->id,
                    'role'    => $m->role,
                    'content' => $m->content,
                ];
            }
        }
        return ['messages' => $messages];
    }

    /**
     * Struttura restituita.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'messages' => new external_multiple_structure(
                new external_single_structure([
                    'id'      => new external_value(PARAM_INT, 'Message id'),
                    'role'    => new external_value(PARAM_ALPHA, 'user or bot'),
                    'content' => new external_value(PARAM_RAW, 'Message text'),
                ])
            ),
        ]);
    }
}
