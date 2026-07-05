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
 * Tests for cost estimation.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_helpmate\stats
 */
final class stats_test extends \advanced_testcase {

    /**
     * Il costo usa i prezzi personalizzati (per 1M token) quando forzati.
     */
    public function test_cost_with_custom_prices(): void {
        $this->resetAfterTest();
        set_config('priceoverride', 1, 'local_helpmate');
        set_config('priceinput', 2.0, 'local_helpmate');
        set_config('priceoutput', 10.0, 'local_helpmate');

        // 1M input * 2 + 1M output * 10 = 12.
        $this->assertEqualsWithDelta(12.0, stats::cost(1000000, 1000000), 0.0001);
        // 500k input * 2 = 1.0 ; nessun output.
        $this->assertEqualsWithDelta(1.0, stats::cost(500000, 0), 0.0001);
    }

    /**
     * Conteggio messaggi dal timestamp.
     */
    public function test_count_messages(): void {
        global $DB;
        $this->resetAfterTest();

        $now = time();
        $convid = repository::get_or_create_conversation(1, 1);
        repository::add_message($convid, 1, 'user', 'ciao');
        repository::add_message($convid, 1, 'bot', 'salve', 10, 5);

        $this->assertSame(2, stats::count_messages($now - 60));
        $this->assertSame(1, stats::count_messages($now - 60, 'bot'));
    }
}
