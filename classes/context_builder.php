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
 * Raccoglie il contesto del corso e l'avanzamento dell'utente, in forma
 * compatta, da inserire nel prompt dell'assistente.
 *
 * Vengono inclusi solo dati dell'utente stesso, e in modo sintetico per
 * contenere i token.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class context_builder {

    /** @var int Numero massimo di attivita' elencate (controllo token). */
    const MAX_ACTIVITIES = 40;

    /**
     * Costruisce il blocco di contesto testuale per un corso e un utente.
     *
     * @param \stdClass $course Il corso.
     * @param int       $userid L'utente.
     * @return string Testo compatto da inserire nel prompt.
     */
    public static function for_course(\stdClass $course, int $userid): string {
        global $DB;

        $lines = [];

        // Utente (solo nome: sufficiente per personalizzare, minimo dato).
        $user = \core_user::get_user($userid, 'firstname, lastname');
        if ($user) {
            $lines[] = 'Learner first name: ' . $user->firstname;
        }

        // Corso.
        $lines[] = 'Course: ' . format_string($course->fullname);
        $lines[] = 'Course URL: ' . (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
        $summary = trim(html_to_text($course->summary ?? '', 0, false));
        if ($summary !== '') {
            $lines[] = 'Course summary: ' . \core_text::substr($summary, 0, 300);
        }

        // Ultimo accesso al corso.
        $last = $DB->get_field('user_lastaccess', 'timeaccess',
            ['courseid' => $course->id, 'userid' => $userid]);
        if (!empty($last)) {
            $lines[] = 'Last course access: ' . userdate($last, '%d/%m/%Y');
        }

        // Avanzamento: completamento attivita'.
        $modinfo = get_fast_modinfo($course, $userid);
        $completion = new \completion_info($course);
        $completionon = $completion->is_enabled();

        $activities = [];
        $done = 0;
        $tracked = 0;
        $count = 0;
        foreach ($modinfo->get_cms() as $cm) {
            if (!$cm->uservisible || $cm->deletioninprogress) {
                continue;
            }
            if ($count >= self::MAX_ACTIVITIES) {
                break;
            }
            $count++;
            $name = format_string($cm->get_formatted_name());
            $status = '';
            if ($completionon && $completion->is_enabled($cm) != COMPLETION_TRACKING_NONE) {
                $tracked++;
                $data = $completion->get_data($cm, false, $userid);
                $state = (int)$data->completionstate;
                $iscomplete = ($state == COMPLETION_COMPLETE || $state == COMPLETION_COMPLETE_PASS);
                if ($iscomplete) {
                    $done++;
                }
                $status = $iscomplete ? ' [completed]' : ' [not completed]';
            }

            // Condizioni di accesso (mostrate quando non ancora soddisfatte).
            $access = '';
            if (!empty($cm->availableinfo)) {
                $info = trim(html_to_text((string)$cm->availableinfo, 0, false));
                if ($info !== '') {
                    $access = ' {access: ' . \core_text::substr($info, 0, 200) . '}';
                }
            } else if (isset($cm->available) && !$cm->available) {
                $access = ' {access: restricted}';
            }

            $url = $cm->url ? $cm->url->out(false) : '';
            $urlpart = $url !== '' ? ' URL: ' . $url : '';
            $activities[] = '- ' . $name . ' (' . $cm->modname . ')' . $status . $access . $urlpart;
        }

        if ($completionon && $tracked > 0) {
            $percent = (int)round(($done / $tracked) * 100);
            $lines[] = "Progress: {$done} of {$tracked} tracked activities completed ({$percent}%).";
        } else {
            $lines[] = 'Progress: activity completion is not tracked in this course.';
        }

        if (!empty($activities)) {
            $lines[] = 'Activities in this course:';
            $lines = array_merge($lines, $activities);
        }

        return implode("\n", $lines);
    }
}
