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

use core\hook\output\before_footer_html_generation;

/**
 * Hook callbacks for HelpMate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {

    /**
     * Inietta il widget della chat nelle pagine di corso.
     *
     * @param before_footer_html_generation $hook Hook di footer.
     * @return void
     */
    public static function before_footer(before_footer_html_generation $hook): void {
        global $PAGE;

        if (empty(get_config('local_helpmate', 'enabled'))) {
            return;
        }
        if (!isloggedin() || isguestuser()) {
            return;
        }
        if (strpos($PAGE->url->out_omit_querystring(), '/course/view.php') === false) {
            return;
        }
        // Solo chi ha la capability nel contesto del corso vede la chat.
        $coursecontext = \context_course::instance($PAGE->course->id);
        if (!has_capability('local/helpmate:usechat', $coursecontext)) {
            return;
        }

        $c = 'local_helpmate';
        $config = [
            'title'       => format_string(get_config($c, 'chattitle') ?: get_string('uititle', $c)),
            'welcome'     => get_config($c, 'welcome') ?: get_string('welcomedefault', $c),
            'placeholder' => get_string('uiplaceholder', $c),
            'sendlabel'   => get_string('uisend', $c),
            'openlabel'   => get_string('uiopen', $c),
            'closelabel'  => get_string('uiclose', $c),
            'testing'     => get_string('uitesting', $c),
            'escalate'    => get_string('uiescalate', $c),
            'maxchars'    => (int)(get_config($c, 'maxchars') ?: 500),
            'maxmessages' => (int)(get_config($c, 'maxmessages') ?: 8),
            'courseid'    => (int)$PAGE->course->id,
            'thinking'    => get_string('uithinking', $c),
            'errormsg'    => get_string('uierror', $c),
            'iconurl'     => self::fab_icon_url(),
            'usethemecolor' => !empty(get_config($c, 'usethemecolor')),
            'accent'      => (string)(get_config($c, 'accentcolor') ?: '#185fa5'),
            'transparency' => !empty(get_config($c, 'transparency')),
            'transparencytext' => get_string('uitransparency', $c),
            'escalatebtn'  => get_string('ui_escalatebtn', $c),
            'escalationon' => !empty(get_config($c, 'escalationenabled')),
            'consent'      => get_string('ui_consent', $c),
            'consentsend'  => get_string('ui_consentsend', $c),
            'consentcancel' => get_string('ui_consentcancel', $c),
            'escalated'    => get_string('ui_escalated', $c),
            'escalatefail' => get_string('ui_escalatefail', $c),
        ];

        // Rete di sicurezza inline.
        $json = json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
            | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $js = "(function(){var c={$json};function b(){"
            . "if(window.require){require(['local_helpmate/chat'],function(H){"
            . "if(H&&H.init){H.init(c);}});}else{window.setTimeout(b,150);}}b();})();";

        $hook->add_html(\html_writer::script($js));
    }

    /**
     * URL dell'immagine caricata per il pulsante chat, o stringa vuota.
     *
     * @return string
     */
    protected static function fab_icon_url(): string {
        $syscontext = \context_system::instance();
        $fs = get_file_storage();
        $files = $fs->get_area_files($syscontext->id, 'local_helpmate', 'fabicon', 0,
            'itemid, filepath, filename', false);
        if (empty($files)) {
            return '';
        }
        $file = reset($files);
        return \moodle_url::make_pluginfile_url(
            $syscontext->id, 'local_helpmate', 'fabicon', 0,
            $file->get_filepath(), $file->get_filename()
        )->out(false);
    }
}
