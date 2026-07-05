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
 * Costruisce il prompt e chiama il sottosistema AI di Moodle.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class ai_helper {

    /** @var string Componente. */
    const C = 'local_helpmate';

    /**
     * Compone il prompt: ruolo + guardrail + contesto corso/utente + FAQ + finestra.
     *
     * @param array<int, array{role: string, text: string}> $history Ultime battute.
     * @param string $usermessage Messaggio corrente dell'utente.
     * @param string $coursecontext Contesto compatto del corso e dell'avanzamento.
     * @return string Prompt testuale da inviare al modello.
     */
    public static function build_prompt(array $history, string $usermessage, string $coursecontext = ''): string {
        $cfg = get_config('local_helpmate');
        $guardrails = trim($cfg->guardrails ?? '');
        $faq = trim($cfg->faq ?? '');
        $window = max(1, (int)($cfg->contextwindow ?? 6));

        $parts = [];

        // Ruolo e stile (caloroso, non robotico).
        $parts[] = "# CHI SEI";
        $parts[] = "Sei l'assistente di supporto di questa piattaforma di formazione. "
            . "Sei cordiale, umano e diretto: saluti con naturalezza, ti rivolgi alla persona per nome "
            . "quando lo conosci, e vai dritto al punto senza formule rigide o ripetitive. "
            . "Rispondi sempre nella stessa lingua dell'utente e resti conciso.";

        // Cosa puo' e non puo' fare.
        $parts[] = "\n# COSA PUOI FARE";
        $parts[] = "Aiuti sull'uso della piattaforma e sul corso attuale: dove trovare le attivita', "
            . "a che punto e' la persona, cosa le manca, voti, attestati, scadenze, problemi tecnici. "
            . "Per le domande sull'avanzamento usa il CONTESTO qui sotto e rispondi in modo concreto "
            . "(es. elenca cosa ha completato e cosa no). "
            . "Se un'attivita' riporta {access: ...}, quello e' il motivo per cui non e' ancora accessibile: "
            . "spiegalo alla persona con parole semplici. "
            . "Quando citi un'attivita' o una pagina, inserisci il link in formato markdown [nome](URL) "
            . "usando l'URL indicato nel CONTESTO. Puoi usare markdown semplice (grassetto, elenchi, link). "
            . "Un saluto o una domanda di cortesia meritano una risposta breve e gentile, non un rifiuto.";
        if ($guardrails !== '') {
            $parts[] = $guardrails;
        }
        $parts[] = "Rifiuta con garbo solo le richieste chiaramente estranee (cultura generale, compiti, "
            . "argomenti non legati alla piattaforma o al corso). In quel caso proponi di contattare l'assistenza.";

        // Contesto reale del corso e dell'utente.
        if (trim($coursecontext) !== '') {
            $parts[] = "\n# CONTESTO (dati reali del corso e dell'avanzamento di questa persona)";
            $parts[] = $coursecontext;
        }

        // Base di conoscenza: solo i blocchi pertinenti alla domanda (mini-RAG).
        if ($faq !== '') {
            $maxblocks = (int)($cfg->faqblocks ?? 3);
            $relevant = faq_retriever::retrieve($faq, $usermessage, $maxblocks);
            if (trim($relevant) !== '') {
                $parts[] = "\n# FAQ (usa queste informazioni per le procedure della piattaforma)";
                $parts[] = $relevant;
            }
        }

        // Finestra di conversazione.
        $recent = array_slice($history, -($window * 2));
        if (!empty($recent)) {
            $parts[] = "\n# CONVERSAZIONE RECENTE";
            foreach ($recent as $turn) {
                $who = ($turn['role'] === 'user') ? 'Utente' : 'Assistente';
                $parts[] = $who . ': ' . $turn['text'];
            }
        }

        $parts[] = "\n# NUOVO MESSAGGIO UTENTE";
        $parts[] = $usermessage;
        $parts[] = "\n# RISPOSTA (cordiale, concreta, nella lingua dell'utente)";

        return implode("\n", $parts);
    }

    /**
     * Esegue la richiesta al sottosistema AI e ritorna il testo o un errore.
     *
     * @param \context $context Contesto (di corso).
     * @param int      $userid  Utente.
     * @param string   $prompt  Prompt completo.
     * @return array{success: bool, text: string, error: string}
     */
    public static function generate(\context $context, int $userid, string $prompt): array {
        if (!class_exists('\core_ai\manager')) {
            return ['success' => false, 'text' => '', 'error' => 'nosubsystem',
                'prompttokens' => null, 'completiontokens' => null];
        }

        try {
            $action = new \core_ai\aiactions\generate_text(
                contextid: $context->id,
                userid: $userid,
                prompttext: $prompt,
            );
            $manager = \core\di::get(\core_ai\manager::class);
            $response = $manager->process_action($action);

            if ($response->get_success()) {
                $data = $response->get_response_data();
                return [
                    'success' => true,
                    'text' => trim($data['generatedcontent'] ?? ''),
                    'error' => '',
                    'prompttokens' => isset($data['prompttokens']) ? (int)$data['prompttokens'] : null,
                    'completiontokens' => isset($data['completiontokens']) ? (int)$data['completiontokens'] : null,
                ];
            }
            return ['success' => false, 'text' => '', 'error' => (string)$response->get_errormessage(),
                'prompttokens' => null, 'completiontokens' => null];
        } catch (\Throwable $e) {
            return ['success' => false, 'text' => '', 'error' => $e->getMessage(),
                'prompttokens' => null, 'completiontokens' => null];
        }
    }
}
