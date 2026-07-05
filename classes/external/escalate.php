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
use core_external\external_value;

defined('MOODLE_INTERNAL') || die();

/**
 * External function: inoltra la conversazione all'assistenza (escalation).
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class escalate extends external_api {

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
     * Esegue l'escalation.
     *
     * @param int $courseid Corso.
     * @return array{success: bool, reference: string, error: string}
     */
    public static function execute(int $courseid): array {
        global $USER;

        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        $context = \context_course::instance($params['courseid']);
        self::validate_context($context);
        require_capability('local/helpmate:usechat', $context);

        if (empty(get_config('local_helpmate', 'enabled'))) {
            return ['success' => false, 'reference' => '', 'error' => 'disabled'];
        }
        if (empty(get_config('local_helpmate', 'escalationenabled'))) {
            return ['success' => false, 'reference' => '', 'error' => 'escalationoff'];
        }

        return \local_helpmate\escalation_manager::create_and_send(
            (int)$params['courseid'], (int)$USER->id);
    }

    /**
     * Struttura restituita.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'success'   => new external_value(PARAM_BOOL, 'Whether the email was sent'),
            'reference' => new external_value(PARAM_TEXT, 'Ticket reference'),
            'error'     => new external_value(PARAM_TEXT, 'Error code, if any'),
        ]);
    }
}
