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

namespace local_helpmate\task;

/**
 * Cancella conversazioni e messaggi oltre il periodo di retention.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cleanup_task extends \core\task\scheduled_task {

    /**
     * Nome visibile.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('task_cleanup', 'local_helpmate');
    }

    /**
     * Esegue la pulizia.
     *
     * @return void
     */
    public function execute(): void {
        global $DB;

        $days = (int)get_config('local_helpmate', 'retentiondays');
        if ($days <= 0) {
            // 0 = conservazione illimitata.
            return;
        }
        $cutoff = time() - ($days * DAYSECS);

        // Conversazioni inattive da piu' del periodo scelto.
        $oldconvs = $DB->get_fieldset_select('local_helpmate_conversation', 'id',
            'timemodified < :cutoff', ['cutoff' => $cutoff]);

        if (!empty($oldconvs)) {
            [$insql, $inparams] = $DB->get_in_or_equal($oldconvs, SQL_PARAMS_NAMED);
            $DB->delete_records_select('local_helpmate_message', "conversationid $insql", $inparams);
            $DB->delete_records_select('local_helpmate_escalation', "conversationid $insql", $inparams);
            $DB->delete_records_select('local_helpmate_conversation', "id $insql", $inparams);
            mtrace('HelpMate: rimosse ' . count($oldconvs) . ' conversazioni oltre retention.');
        }
    }
}
