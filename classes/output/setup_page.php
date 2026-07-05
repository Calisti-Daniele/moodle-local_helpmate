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

namespace local_helpmate\output;

use renderable;
use templatable;
use renderer_base;
use moodle_url;

/**
 * Builds the guided setup checklist for HelpMate.
 *
 * Ogni voce riporta uno stato (ok / warning / info) e un link diretto
 * alla pagina di configurazione pertinente, per guidare l'amministratore.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setup_page implements renderable, templatable {

    /** @var string Componente per get_string. */
    const C = 'local_helpmate';

    /**
     * Costruisce il contesto per il template.
     *
     * @param renderer_base $output Renderer corrente.
     * @return array<string, mixed>
     */
    public function export_for_template(renderer_base $output): array {
        $cfg = get_config('local_helpmate');
        $settingsurl = new moodle_url('/admin/settings.php', ['section' => 'local_helpmate_settings']);

        $items = [];
        $done = 0;

        // 1. AI subsystem e provider.
        [$aistate, $aimsg, $aiurl] = $this->check_ai_provider();
        $items[] = $this->item('checkai', $aistate, $aimsg, $aiurl, get_string('gotoai', self::C));

        // 2. Email assistenza.
        $email = $cfg->supportemail ?? '';
        if (!empty($email)) {
            $items[] = $this->item('checkemail', 'ok',
                get_string('checkemailok', self::C, s($email)), $settingsurl, get_string('gotosettings', self::C));
        } else {
            $items[] = $this->item('checkemail', 'warning',
                get_string('checkemailmissing', self::C), $settingsurl, get_string('gotosettings', self::C));
        }

        // 2b. Escalation via email + verifica SMTP.
        $mailurl = new moodle_url('/admin/settings.php', ['section' => 'outgoingmailconfig']);
        $escon = !empty($cfg->escalationenabled);
        $smtpok = $this->smtp_configured();
        if ($escon) {
            $items[] = $this->item('checkescalation', 'ok',
                get_string('checkescalationon', self::C), $settingsurl, get_string('gotosettings', self::C));
            if ($smtpok) {
                $items[] = $this->item('checksmtp', 'ok',
                    get_string('checksmtpok', self::C), $mailurl, get_string('gotomail', self::C));
            } else {
                // Escalation attiva ma SMTP mancante: errore bloccante.
                $items[] = $this->item('checksmtp', 'error',
                    get_string('checksmtperror', self::C), $mailurl, get_string('gotomail', self::C));
            }
        } else {
            $items[] = $this->item('checkescalation', 'info',
                get_string('checkescalationoff', self::C), $settingsurl, get_string('gotosettings', self::C));
            if ($smtpok) {
                $items[] = $this->item('checksmtp', 'ok',
                    get_string('checksmtpok', self::C), $mailurl, get_string('gotomail', self::C));
            } else {
                // Escalation disattivata: SMTP solo consigliato.
                $items[] = $this->item('checksmtp', 'warning',
                    get_string('checksmtpwarn', self::C), $mailurl, get_string('gotomail', self::C));
            }
        }

        // 3. FAQ / knowledge.
        if (!empty(trim($cfg->faq ?? ''))) {
            $items[] = $this->item('checkfaq', 'ok',
                get_string('checkfaqok', self::C), $settingsurl, get_string('gotosettings', self::C));
        } else {
            $items[] = $this->item('checkfaq', 'warning',
                get_string('checkfaqmissing', self::C), $settingsurl, get_string('gotosettings', self::C));
        }

        // 4. Guardrail.
        if (!empty(trim($cfg->guardrails ?? ''))) {
            $items[] = $this->item('checkguardrails', 'ok',
                get_string('checkguardrailsok', self::C), $settingsurl, get_string('gotosettings', self::C));
        } else {
            $items[] = $this->item('checkguardrails', 'warning',
                get_string('checkguardrailsmissing', self::C), $settingsurl, get_string('gotosettings', self::C));
        }

        // 5. Lookup Codice Fiscale (opzionale).
        [$cfstate, $cfmsg] = $this->check_cf($cfg);
        $items[] = $this->item('checkcf', $cfstate, $cfmsg, $settingsurl, get_string('gotosettings', self::C));

        // 6. Assistente attivo.
        if (!empty($cfg->enabled)) {
            $items[] = $this->item('checkenabled', 'ok',
                get_string('checkenabledon', self::C), $settingsurl, get_string('gotosettings', self::C));
        } else {
            $items[] = $this->item('checkenabled', 'warning',
                get_string('checkenabledoff', self::C), $settingsurl, get_string('gotosettings', self::C));
        }

        // Conteggio delle voci "ok" (le info opzionali non contano come mancanti).
        foreach ($items as $it) {
            if ($it['isok']) {
                $done++;
            }
        }
        $total = count($items);

        return [
            'intro'   => get_string('setupintro', self::C),
            'items'   => $items,
            'done'    => $done,
            'total'   => $total,
            'allok'   => ($done === $total),
        ];
    }

    /**
     * Normalizza una voce della checklist per il template.
     *
     * @param string      $key     Chiave della stringa (titolo voce).
     * @param string      $state   ok | warning | info.
     * @param string      $message Messaggio di stato.
     * @param moodle_url  $url     Link d'azione.
     * @param string      $action  Etichetta del link.
     * @return array<string, mixed>
     */
    protected function item(string $key, string $state, string $message, moodle_url $url, string $action): array {
        return [
            'title'     => get_string($key, self::C),
            'message'   => $message,
            'isok'      => ($state === 'ok'),
            'iswarning' => ($state === 'warning'),
            'iserror'   => ($state === 'error'),
            'isinfo'    => ($state === 'info'),
            'url'       => $url->out(false),
            'action'    => $action,
        ];
    }

    /**
     * Verifica se e' configurato un server SMTP con credenziali.
     *
     * @return bool
     */
    protected function smtp_configured(): bool {
        $host = trim((string)get_config('moodle', 'smtphosts'));
        $user = trim((string)get_config('moodle', 'smtpuser'));
        return $host !== '' && $user !== '';
    }

    /**
     * Verifica la presenza di un provider dell'AI subsystem.
     *
     * @return array{0: string, 1: string, 2: moodle_url}
     */
    protected function check_ai_provider(): array {
        $aiurl = new moodle_url('/admin/category.php', ['category' => 'ai']);

        if (!class_exists('\core_ai\manager')) {
            return ['warning', get_string('checkainosubsystem', self::C), $aiurl];
        }

        $enabled = false;
        try {
            $plugins = \core_plugin_manager::instance()->get_plugins_of_type('aiprovider');
            foreach ($plugins as $plugin) {
                if (method_exists($plugin, 'is_enabled') && $plugin->is_enabled()) {
                    $enabled = true;
                    break;
                }
            }
        } catch (\Throwable $e) {
            $enabled = false;
        }

        if ($enabled) {
            return ['ok', get_string('checkaiok', self::C), $aiurl];
        }
        return ['warning', get_string('checkaimissing', self::C), $aiurl];
    }

    /**
     * Verifica la configurazione (opzionale) del lookup Codice Fiscale.
     *
     * @param \stdClass $cfg Configurazione del plugin.
     * @return array{0: string, 1: string}
     */
    protected function check_cf(\stdClass $cfg): array {
        global $DB;

        if (empty($cfg->cfenabled)) {
            return ['info', get_string('checkcfdisabled', self::C)];
        }

        $table = strtolower(trim($cfg->cftable ?? ''));
        $col   = strtolower(trim($cfg->cfcolumn ?? ''));
        $ucol  = strtolower(trim($cfg->cfusercolumn ?? ''));
        $safe  = '/^[a-z][a-z0-9_]*$/';

        foreach ([$table, $col, $ucol] as $name) {
            if (!preg_match($safe, $name)) {
                return ['warning', get_string('checkcfinvalid', self::C)];
            }
        }
        if (!$DB->get_manager()->table_exists($table)) {
            return ['warning', get_string('checkcfnotable', self::C)];
        }
        $cols = $DB->get_columns($table);
        if (!isset($cols[$col]) || !isset($cols[$ucol])) {
            return ['warning', get_string('checkcfnocolumn', self::C)];
        }
        return ['ok', get_string('checkcfok', self::C)];
    }
}
