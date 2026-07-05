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
 * Gestisce l'escalation verso l'assistenza: dati utente, trascrizione,
 * invio email e registrazione del ticket.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class escalation_manager {

    /** @var string Componente. */
    const C = 'local_helpmate';

    /**
     * Crea l'escalation, invia la mail all'assistenza e registra il ticket.
     *
     * @param int $courseid Corso.
     * @param int $userid   Utente.
     * @return array{success: bool, reference: string, error: string}
     */
    public static function create_and_send(int $courseid, int $userid): array {
        global $DB, $CFG;

        $convid = repository::get_or_create_conversation($userid, $courseid);
        $messages = repository::get_messages($convid);

        $user = \core_user::get_user($userid);
        $course = get_course($courseid);

        // Destinatario: email di assistenza del plugin, altrimenti quella del sito.
        $supportemail = trim((string)get_config(self::C, 'supportemail'));
        if ($supportemail === '') {
            $supportemail = trim((string)($CFG->supportemail ?? ''));
        }
        if ($supportemail === '') {
            return ['success' => false, 'reference' => '', 'error' => 'nosupportemail'];
        }

        $reference = self::make_reference($convid);
        $cf = self::cf_lookup($userid);
        $transcript = self::build_transcript($messages);

        // Corpo dell'email.
        $a = (object)[
            'reference' => $reference,
            'fullname'  => fullname($user),
            'email'     => $user->email,
            'cf'        => $cf !== '' ? $cf : '-',
            'course'    => format_string($course->fullname),
            'transcript' => $transcript,
        ];
        $subject = get_string('email_subject', self::C, $reference);
        $body = get_string('email_body', self::C, $a);
        $html = self::render_email_html($a, self::build_transcript_html($messages));

        // Destinatario come utente "fittizio" con l'email di assistenza.
        // mailformat = 1 (HTML) e' necessario, altrimenti email_to_user invia solo testo.
        $to = \core_user::get_support_user();
        $to = clone $to;
        $to->email = $supportemail;
        $to->mailformat = 1;

        $sent = email_to_user($to, $user, $subject, $body, $html);

        // Registra il ticket.
        $DB->insert_record('local_helpmate_escalation', (object)[
            'conversationid' => $convid,
            'userid' => $userid,
            'courseid' => $courseid,
            'reference' => $reference,
            'status' => $sent ? 'sent' : 'failed',
            'timecreated' => time(),
        ]);

        if (!$sent) {
            return ['success' => false, 'reference' => $reference, 'error' => 'sendfailed'];
        }
        return ['success' => true, 'reference' => $reference, 'error' => ''];
    }

    /**
     * Genera un riferimento ticket leggibile.
     *
     * @param int $convid Conversazione.
     * @return string
     */
    protected static function make_reference(int $convid): string {
        return 'HM-' . $convid . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 4));
    }

    /**
     * Compone la trascrizione testuale della conversazione.
     *
     * @param array<int, \stdClass> $messages Messaggi.
     * @return string
     */
    protected static function build_transcript(array $messages): string {
        if (empty($messages)) {
            return '-';
        }
        $lines = [];
        foreach ($messages as $m) {
            $who = ($m->role === 'user') ? 'Utente' : 'Assistente';
            $lines[] = $who . ': ' . $m->content;
        }
        return implode("\n", $lines);
    }

    /**
     * Trascrizione in HTML: ogni messaggio come "fumetto" leggibile.
     *
     * @param array<int, \stdClass> $messages Messaggi.
     * @return string
     */
    protected static function build_transcript_html(array $messages): string {
        if (empty($messages)) {
            return '<p style="color:#6b7280;">-</p>';
        }
        $accent = '#185fa5';
        $rows = '';
        foreach ($messages as $m) {
            $isuser = ($m->role === 'user');
            $who = $isuser ? 'Utente' : 'Assistente';
            $bg = $isuser ? '#eef4fb' : '#f6f5f2';
            $bar = $isuser ? $accent : '#9ca3af';
            $text = nl2br(s($m->content));
            $rows .= '<tr><td style="padding:6px 0;">'
                . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
                . '<td style="width:4px;background:' . $bar . ';border-radius:3px;">&nbsp;</td>'
                . '<td style="padding:10px 12px;background:' . $bg . ';border-radius:6px;'
                . 'font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#111827;">'
                . '<div style="font-weight:bold;font-size:12px;color:' . $bar . ';margin-bottom:4px;">'
                . $who . '</div>' . $text . '</td></tr></table></td></tr>';
        }
        return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $rows . '</table>';
    }

    /**
     * Costruisce il corpo HTML dell'email di escalation.
     *
     * @param \stdClass $a           Dati (reference, fullname, email, cf, course).
     * @param string    $transcripthtml Trascrizione gia' in HTML.
     * @return string
     */
    protected static function render_email_html(\stdClass $a, string $transcripthtml): string {
        $accent = '#185fa5';
        $row = function(string $label, string $value) {
            return '<tr>'
                . '<td style="padding:6px 12px 6px 0;color:#6b7280;font-size:13px;white-space:nowrap;">'
                . s($label) . '</td>'
                . '<td style="padding:6px 0;color:#111827;font-size:14px;font-weight:600;">'
                . s($value) . '</td></tr>';
        };

        $details = '<table role="presentation" cellpadding="0" cellspacing="0">'
            . $row(get_string('email_lbl_name', self::C), $a->fullname)
            . $row(get_string('email_lbl_email', self::C), $a->email)
            . $row(get_string('email_lbl_cf', self::C), $a->cf)
            . $row(get_string('email_lbl_course', self::C), $a->course)
            . '</table>';

        return '<div style="background:#f3f4f6;padding:24px;font-family:Arial,Helvetica,sans-serif;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" '
            . 'style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:10px;overflow:hidden;'
            . 'box-shadow:0 1px 4px rgba(0,0,0,0.08);">'
            // Header.
            . '<tr><td style="background:' . $accent . ';padding:18px 24px;">'
            . '<div style="color:#ffffff;font-size:18px;font-weight:bold;">'
            . s(get_string('email_title', self::C)) . '</div>'
            . '<div style="color:#dbeafe;font-size:13px;margin-top:2px;">'
            . s(get_string('email_ref', self::C)) . ' <b>' . s($a->reference) . '</b></div>'
            . '</td></tr>'
            // Intro.
            . '<tr><td style="padding:20px 24px 0 24px;color:#374151;font-size:14px;">'
            . s(get_string('email_intro', self::C)) . '</td></tr>'
            // Dettagli utente.
            . '<tr><td style="padding:16px 24px 0 24px;">' . $details . '</td></tr>'
            // Conversazione.
            . '<tr><td style="padding:20px 24px 4px 24px;color:#111827;font-size:15px;font-weight:bold;'
            . 'border-top:1px solid #e5e7eb;margin-top:12px;">'
            . s(get_string('email_conversation', self::C)) . '</td></tr>'
            . '<tr><td style="padding:4px 24px 24px 24px;">' . $transcripthtml . '</td></tr>'
            . '</table></div>';
    }

    /**
     * Legge il Codice Fiscale dell'utente dalla tabella configurata, se attiva.
     *
     * Nomi tabella/colonne validati e verificati nello schema prima dell'uso.
     *
     * @param int $userid Utente.
     * @return string CF o stringa vuota.
     */
    public static function cf_lookup(int $userid): string {
        global $DB;

        if (empty(get_config(self::C, 'cfenabled'))) {
            return '';
        }
        $table = strtolower(trim((string)get_config(self::C, 'cftable')));
        $col   = strtolower(trim((string)get_config(self::C, 'cfcolumn')));
        $ucol  = strtolower(trim((string)get_config(self::C, 'cfusercolumn')));

        $safe = '/^[a-z][a-z0-9_]*$/';
        foreach ([$table, $col, $ucol] as $name) {
            if (!preg_match($safe, $name)) {
                return '';
            }
        }
        if (!$DB->get_manager()->table_exists($table)) {
            return '';
        }
        $cols = $DB->get_columns($table);
        if (!isset($cols[$col]) || !isset($cols[$ucol])) {
            return '';
        }

        $from = '{' . $table . '}';
        $value = $DB->get_field_sql(
            "SELECT $col FROM $from WHERE $ucol = :uid",
            ['uid' => $userid], IGNORE_MULTIPLE);
        return $value ? (string)$value : '';
    }
}
