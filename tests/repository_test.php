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
 * Tests for the conversation repository.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_helpmate\repository
 */
final class repository_test extends \advanced_testcase {

    /**
     * Una sola conversazione per coppia utente-corso.
     */
    public function test_single_conversation_per_user_course(): void {
        $this->resetAfterTest();
        $a = repository::get_or_create_conversation(7, 3);
        $b = repository::get_or_create_conversation(7, 3);
        $this->assertSame($a, $b);
        $other = repository::get_or_create_conversation(7, 4);
        $this->assertNotSame($a, $other);
    }

    /**
     * Messaggi salvati e riletti in ordine, con finestra recente.
     */
    public function test_messages_and_history(): void {
        $this->resetAfterTest();
        $convid = repository::get_or_create_conversation(5, 2);
        repository::add_message($convid, 5, 'user', 'domanda 1');
        repository::add_message($convid, 5, 'bot', 'risposta 1', 12, 8);
        repository::add_message($convid, 5, 'user', 'domanda 2');
        repository::add_message($convid, 5, 'bot', 'risposta 2', 20, 10);

        $messages = repository::get_messages($convid);
        $this->assertCount(4, $messages);
        $this->assertSame('user', $messages[0]->role);
        $this->assertSame('domanda 1', $messages[0]->content);

        $history = repository::get_recent_history($convid, 1);
        $this->assertCount(2, $history);
        $this->assertSame('domanda 2', $history[0]['text']);
        $this->assertSame('risposta 2', $history[1]['text']);
    }
}
