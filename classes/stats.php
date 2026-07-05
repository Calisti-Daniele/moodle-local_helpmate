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
 * Aggregazioni statistiche per la dashboard (messaggi, token, costi, chiusura).
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stats {

    /** @var string Componente. */
    const C = 'local_helpmate';

    /**
     * Prezzi predefiniti dei modelli piu' comuni, per 1.000.000 di token
     * (input, output) in USD. Fonti ufficiali/di settore, verificate a
     * luglio 2026 — i prezzi possono cambiare: l'admin puo' sempre usare
     * "Personalizzato".
     *
     * @var array<string, array{0: string, 1: float, 2: float}>
     */
    const PRESETS = [
        'openai_gpt4o'      => ['OpenAI GPT-4o', 2.50, 10.00],
        'openai_gpt4o_mini' => ['OpenAI GPT-4o mini', 0.15, 0.60],
        'openai_gpt41'      => ['OpenAI GPT-4.1', 2.00, 8.00],
        'openai_gpt41_mini' => ['OpenAI GPT-4.1 mini', 0.40, 1.60],
        'openai_gpt41_nano' => ['OpenAI GPT-4.1 nano', 0.10, 0.40],
        'openai_gpt5'       => ['OpenAI GPT-5', 1.25, 10.00],
        'openai_gpt5_mini'  => ['OpenAI GPT-5 mini', 0.25, 2.00],
        'claude_opus48'     => ['Claude Opus 4.8', 5.00, 25.00],
        'claude_sonnet46'   => ['Claude Sonnet 4.6', 3.00, 15.00],
        'claude_haiku45'    => ['Claude Haiku 4.5', 1.00, 5.00],
        'gemini_35_flash'   => ['Gemini 3.5 Flash', 1.50, 9.00],
        'gemini_31_pro'     => ['Gemini 3.1 Pro', 2.00, 12.00],
        'gemini_25_flash'   => ['Gemini 2.5 Flash', 0.30, 2.50],
        'gemini_25_flashlite' => ['Gemini 2.5 Flash-Lite', 0.10, 0.40],
        'gemini_25_pro'     => ['Gemini 2.5 Pro', 1.25, 10.00],
    ];

    /**
     * Mappa: sottostringa dell'identificativo modello => chiave preset.
     * Ordine importante: le varianti piu' specifiche vanno prima.
     *
     * @var array<string, string>
     */
    const MODEL_MAP = [
        'gpt-4o-mini'          => 'openai_gpt4o_mini',
        'gpt-4o'               => 'openai_gpt4o',
        'gpt-4.1-nano'         => 'openai_gpt41_nano',
        'gpt-4.1-mini'         => 'openai_gpt41_mini',
        'gpt-4.1'              => 'openai_gpt41',
        'gpt-5-mini'           => 'openai_gpt5_mini',
        'gpt-5'                => 'openai_gpt5',
        'claude-opus-4-8'      => 'claude_opus48',
        'claude-sonnet-4-6'    => 'claude_sonnet46',
        'claude-haiku-4-5'     => 'claude_haiku45',
        'gemini-3.5-flash'     => 'gemini_35_flash',
        'gemini-3-5-flash'     => 'gemini_35_flash',
        'gemini-3.1-pro'       => 'gemini_31_pro',
        'gemini-2.5-flash-lite' => 'gemini_25_flashlite',
        'gemini-2.5-flash'     => 'gemini_25_flash',
        'gemini-2.5-pro'       => 'gemini_25_pro',
    ];

    /**
     * Rileva il modello configurato nell'AI subsystem di Moodle e la relativa
     * chiave di preset prezzi, cercando l'identificativo nelle configurazioni
     * dei provider (robusto rispetto alle differenze tra versioni 4.5.x).
     *
     * @return array{key: string|null, model: string, label: string}
     */
    public static function detect_model(): array {
        global $DB;

        $haystacks = [];

        // 1. Tabelle possibili del sottosistema AI (config in JSON).
        foreach (['ai_providers', 'ai_provider_instances'] as $table) {
            if ($DB->get_manager()->table_exists($table)) {
                try {
                    foreach ($DB->get_records($table) as $r) {
                        foreach ((array)$r as $v) {
                            if (is_string($v) && $v !== '') {
                                $haystacks[] = $v;
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    $ignore = true;
                }
            }
        }

        // 2. Config dei plugin aiprovider_* (installazioni a istanza singola).
        try {
            $rows = $DB->get_records_select('config_plugins',
                $DB->sql_like('plugin', ':p'), ['p' => 'aiprovider\\_%'], '', 'id, value');
            foreach ($rows as $r) {
                if (is_string($r->value) && $r->value !== '') {
                    $haystacks[] = $r->value;
                }
            }
        } catch (\Throwable $e) {
            $ignore = true;
        }

        $blob = \core_text::strtolower(implode("\n", $haystacks));
        foreach (self::MODEL_MAP as $needle => $presetkey) {
            if (strpos($blob, $needle) !== false) {
                return [
                    'key' => $presetkey,
                    'model' => $needle,
                    'label' => self::PRESETS[$presetkey][0],
                ];
            }
        }
        return ['key' => null, 'model' => '', 'label' => ''];
    }

    /**
     * Numero di messaggi dal timestamp indicato (opzionalmente per ruolo).
     *
     * @param int         $since Timestamp di partenza.
     * @param string|null $role  'user', 'bot' o null (tutti).
     * @return int
     */
    public static function count_messages(int $since, ?string $role = null): int {
        global $DB;
        $where = 'timecreated >= :since';
        $params = ['since' => $since];
        if ($role !== null) {
            $where .= ' AND role = :role';
            $params['role'] = $role;
        }
        return (int)$DB->count_records_select('local_helpmate_message', $where, $params);
    }

    /**
     * Prezzi effettivi (input/output per 1M token), valuta e info modello.
     *
     * Usa i prezzi del modello rilevato da Moodle; se non riconosciuto,
     * ricade sui prezzi personalizzati di fallback.
     *
     * @return array{in: float, out: float, currency: string, model: string, detected: bool}
     */
    public static function pricing(): array {
        $detected = self::detect_model();
        $override = !empty(get_config(self::C, 'priceoverride'));

        if (!$override && $detected['key'] !== null && isset(self::PRESETS[$detected['key']])) {
            // Prezzi del modello rilevato.
            $in = (float)self::PRESETS[$detected['key']][1];
            $out = (float)self::PRESETS[$detected['key']][2];
            $model = $detected['label'];
            $source = 'detected';
        } else if ($override) {
            // Prezzi personalizzati forzati dall'admin.
            $in = (float)get_config(self::C, 'priceinput');
            $out = (float)get_config(self::C, 'priceoutput');
            $model = $detected['label'];
            $source = 'override';
        } else {
            // Modello non riconosciuto: ripiego sui personalizzati.
            $in = (float)get_config(self::C, 'priceinput');
            $out = (float)get_config(self::C, 'priceoutput');
            $model = '';
            $source = 'fallback';
        }

        return [
            'in'  => $in,
            'out' => $out,
            'currency' => (string)(get_config(self::C, 'currency') ?: '&euro;'),
            'model' => $model,
            'detected' => ($detected['key'] !== null),
            'source' => $source,
        ];
    }

    /**
     * Costo dato un totale di token input/output (prezzo per 1M token).
     *
     * @param int $ptok Token di prompt.
     * @param int $ctok Token di completamento.
     * @return float
     */
    public static function cost(int $ptok, int $ctok): float {
        $p = self::pricing();
        return ($ptok / 1000000.0) * $p['in'] + ($ctok / 1000000.0) * $p['out'];
    }

    /**
     * Aggregazione per giorno dei token e messaggi del bot.
     *
     * @param int $since Timestamp di partenza.
     * @return array<int, array{day: int, pt: int, ct: int, cnt: int}> indicizzato per giorno (Ymd).
     */
    protected static function per_day(int $since): array {
        global $DB;
        $rows = $DB->get_records_select('local_helpmate_message',
            "role = 'bot' AND timecreated >= :since",
            ['since' => $since],
            'timecreated ASC',
            'id, prompttokens, completiontokens, timecreated');

        $buckets = [];
        foreach ($rows as $r) {
            $key = (int)date('Ymd', $r->timecreated);
            if (!isset($buckets[$key])) {
                $buckets[$key] = ['day' => (int)$r->timecreated, 'pt' => 0, 'ct' => 0, 'cnt' => 0];
            }
            $buckets[$key]['pt'] += (int)$r->prompttokens;
            $buckets[$key]['ct'] += (int)$r->completiontokens;
            $buckets[$key]['cnt']++;
        }
        return $buckets;
    }

    /**
     * Serie temporale per la dashboard secondo la granularita' scelta.
     *
     * @param string $range 'daily' | 'weekly' | 'monthly'.
     * @return array{labels: string[], cost: float[], tokens: int[], messages: int[]}
     */
    public static function series(string $range): array {
        // Numero di periodi e funzioni di etichetta/chiave.
        if ($range === 'monthly') {
            $periods = 12; $since = strtotime('first day of -11 months midnight');
            $keyfmt = 'Ym'; $labelfmt = 'm/Y';
        } else if ($range === 'weekly') {
            $periods = 12; $since = strtotime('-11 weeks monday this week midnight') ?: (time() - 12 * 7 * DAYSECS);
            $keyfmt = 'oW'; $labelfmt = '\WW';
        } else {
            $range = 'daily'; $periods = 30; $since = strtotime('-29 days midnight');
            $keyfmt = 'Ymd'; $labelfmt = 'd/m';
        }

        $days = self::per_day($since);

        // Prepara i bucket vuoti ordinati.
        $labels = [];
        $cost = [];
        $tokens = [];
        $messages = [];
        $keys = [];

        $cursor = $since;
        $now = time();
        $seen = [];
        // Genera i periodi in ordine.
        for ($i = 0; $i < $periods; $i++) {
            if ($range === 'monthly') {
                $ts = strtotime("first day of +$i months", $since);
            } else if ($range === 'weekly') {
                $ts = $since + $i * 7 * DAYSECS;
            } else {
                $ts = $since + $i * DAYSECS;
            }
            if ($ts > $now + DAYSECS) {
                break;
            }
            $k = date($keyfmt, $ts);
            if (isset($seen[$k])) {
                continue;
            }
            $seen[$k] = count($labels);
            $keys[] = $k;
            $labels[] = date($labelfmt, $ts);
            $cost[] = 0.0;
            $tokens[] = 0;
            $messages[] = 0;
        }

        // Riempi dai dati giornalieri.
        foreach ($days as $d) {
            $k = date($keyfmt, $d['day']);
            if (!isset($seen[$k])) {
                continue;
            }
            $idx = $seen[$k];
            $tokens[$idx] += $d['pt'] + $d['ct'];
            $messages[$idx] += $d['cnt'];
            $cost[$idx] += self::cost($d['pt'], $d['ct']);
        }

        // Arrotonda i costi.
        foreach ($cost as $i => $c) {
            $cost[$i] = round($c, 2);
        }

        return ['labels' => $labels, 'cost' => $cost, 'tokens' => $tokens, 'messages' => $messages];
    }

    /**
     * KPI principali per le card in cima alla dashboard.
     *
     * @return array<string, mixed>
     */
    public static function kpis(): array {
        global $DB;

        $todaystart = strtotime('today midnight');
        $monthstart = strtotime('first day of this month midnight');

        // Token e costo del mese corrente.
        $monthdays = self::per_day($monthstart);
        $pt = 0; $ct = 0;
        foreach ($monthdays as $d) {
            $pt += $d['pt']; $ct += $d['ct'];
        }

        $totalconv = (int)$DB->count_records('local_helpmate_conversation');
        $escalatedconv = (int)$DB->count_records_sql(
            "SELECT COUNT(DISTINCT conversationid) FROM {local_helpmate_escalation}");
        $closure = null;
        if ($totalconv > 0) {
            $closure = round((1 - ($escalatedconv / $totalconv)) * 100, 1);
        }

        return [
            'messagestoday' => self::count_messages($todaystart),
            'messagesmonth' => self::count_messages($monthstart),
            'tokensmonth'   => $pt + $ct,
            'costmonth'     => round(self::cost($pt, $ct), 2),
            'conversations' => $totalconv,
            'escalations'   => $escalatedconv,
            'closure'       => $closure,
        ];
    }
}
