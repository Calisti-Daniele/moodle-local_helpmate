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
 * Mini-RAG leggero: seleziona i blocchi di FAQ piu' pertinenti alla domanda.
 *
 * Nessuna dipendenza esterna: la FAQ viene divisa in blocchi e si sceglie
 * quelli con maggiore sovrapposizione di parole con la domanda dell'utente.
 * Cosi' nel prompt finisce solo il pertinente, non tutta la FAQ (meno token).
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class faq_retriever {

    /** @var int Lunghezza minima di una parola per contare come chiave. */
    const MIN_WORD = 3;

    /**
     * Restituisce i blocchi di FAQ piu' rilevanti per la domanda.
     *
     * @param string $faq      Testo completo della FAQ.
     * @param string $question Domanda dell'utente.
     * @param int    $maxblocks Numero massimo di blocchi da restituire.
     * @return string Blocchi selezionati (o stringa vuota).
     */
    public static function retrieve(string $faq, string $question, int $maxblocks = 3): string {
        $faq = trim($faq);
        if ($faq === '') {
            return '';
        }

        $blocks = self::split_blocks($faq);
        if (count($blocks) <= $maxblocks) {
            // Poca FAQ: la mando tutta, non vale la pena filtrare.
            return implode("\n\n", $blocks);
        }

        $qwords = self::keywords($question);
        if (empty($qwords)) {
            return implode("\n\n", array_slice($blocks, 0, $maxblocks));
        }

        // Punteggio per blocco: quante parole-chiave della domanda vi compaiono.
        $scored = [];
        foreach ($blocks as $i => $block) {
            $bwords = self::keywords($block);
            $score = 0;
            foreach ($qwords as $w => $n) {
                if (isset($bwords[$w])) {
                    $score += $bwords[$w];
                }
            }
            $scored[] = ['i' => $i, 'score' => $score, 'text' => $block];
        }

        // Ordino per punteggio (decrescente), mantenendo stabile l'ordine originale a parita'.
        usort($scored, function($a, $b) {
            if ($a['score'] === $b['score']) {
                return $a['i'] <=> $b['i'];
            }
            return $b['score'] <=> $a['score'];
        });

        $selected = [];
        foreach (array_slice($scored, 0, $maxblocks) as $s) {
            if ($s['score'] > 0) {
                $selected[] = $s;
            }
        }
        if (empty($selected)) {
            // Nessuna corrispondenza: meglio i primi blocchi che niente.
            return implode("\n\n", array_slice($blocks, 0, $maxblocks));
        }

        // Ripristino l'ordine originale per leggibilita'.
        usort($selected, fn($a, $b) => $a['i'] <=> $b['i']);
        return implode("\n\n", array_column($selected, 'text'));
    }

    /**
     * Divide la FAQ in blocchi (per riga vuota, o per riga se non ce ne sono).
     *
     * @param string $faq Testo.
     * @return array<int, string>
     */
    protected static function split_blocks(string $faq): array {
        $faq = str_replace(["\r\n", "\r"], "\n", $faq);
        $parts = preg_split('/\n\s*\n/', $faq);
        $blocks = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p !== '') {
                $blocks[] = $p;
            }
        }
        if (count($blocks) <= 1) {
            // Nessun paragrafo: provo a spezzare per riga.
            $blocks = [];
            foreach (explode("\n", $faq) as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $blocks[] = $line;
                }
            }
        }
        return $blocks;
    }

    /**
     * Estrae le parole-chiave da un testo con conteggio occorrenze.
     *
     * @param string $text Testo.
     * @return array<string, int> parola => occorrenze.
     */
    protected static function keywords(string $text): array {
        $text = \core_text::strtolower($text);
        // Sostituisco tutto cio' che non e' lettera/numero con spazio (unicode-aware).
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);
        $words = preg_split('/\s+/', trim($text));
        $stop = self::stopwords();
        $result = [];
        foreach ($words as $w) {
            if (\core_text::strlen($w) < self::MIN_WORD || isset($stop[$w])) {
                continue;
            }
            $result[$w] = ($result[$w] ?? 0) + 1;
        }
        return $result;
    }

    /**
     * Stopword comuni (IT + EN) da ignorare nel match.
     *
     * @return array<string, bool>
     */
    protected static function stopwords(): array {
        static $stop = null;
        if ($stop !== null) {
            return $stop;
        }
        $list = ['the', 'and', 'for', 'you', 'your', 'with', 'from', 'this', 'that', 'have',
            'not', 'are', 'was', 'how', 'can', 'come', 'dove', 'quando', 'perche', 'perché',
            'come', 'cosa', 'con', 'per', 'del', 'della', 'dei', 'delle', 'una', 'uno', 'gli',
            'che', 'non', 'sono', 'nel', 'nella', 'mio', 'mia', 'miei', 'devo', 'posso', 'quale'];
        $stop = array_fill_keys($list, true);
        return $stop;
    }
}
