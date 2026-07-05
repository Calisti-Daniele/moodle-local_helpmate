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
 * Tests for the FAQ retriever (mini-RAG).
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_helpmate\faq_retriever
 */
final class faq_retriever_test extends \basic_testcase {

    /**
     * Una FAQ vuota restituisce stringa vuota.
     */
    public function test_empty_faq(): void {
        $this->assertSame('', faq_retriever::retrieve('', 'come accedo?', 3));
    }

    /**
     * Con pochi blocchi vengono restituiti tutti.
     */
    public function test_returns_all_when_few_blocks(): void {
        $faq = "Blocco uno sul login.\n\nBlocco due sui voti.";
        $result = faq_retriever::retrieve($faq, 'login', 3);
        $this->assertStringContainsString('Blocco uno', $result);
        $this->assertStringContainsString('Blocco due', $result);
    }

    /**
     * Con molti blocchi viene scelto quello pertinente alla domanda.
     */
    public function test_selects_relevant_block(): void {
        $faq = "Per scaricare l'attestato vai nella sezione certificati.\n\n"
            . "Per reimpostare la password usa il link recupero.\n\n"
            . "Gli orari delle lezioni sono nel calendario.\n\n"
            . "Il badge si ottiene completando tutte le attivita.";
        $result = faq_retriever::retrieve($faq, 'come recupero la password dimenticata?', 1);
        $this->assertStringContainsString('password', $result);
        $this->assertStringNotContainsString('calendario', $result);
    }
}
