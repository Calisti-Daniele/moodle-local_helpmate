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

/**
 * External services definition for HelpMate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_helpmate_send_message' => [
        'classname'     => 'local_helpmate\external\send_message',
        'methodname'    => 'execute',
        'description'   => 'Send a message to the HelpMate assistant and get a reply.',
        'type'          => 'write',
        'ajax'          => true,
        'loginrequired' => true,
    ],
    'local_helpmate_escalate' => [
        'classname'     => 'local_helpmate\external\escalate',
        'methodname'    => 'execute',
        'description'   => 'Escalate the conversation to human support by email.',
        'type'          => 'write',
        'ajax'          => true,
        'loginrequired' => true,
    ],
    'local_helpmate_get_conversation' => [
        'classname'     => 'local_helpmate\external\get_conversation',
        'methodname'    => 'execute',
        'description'   => 'Load the saved conversation for a course.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
];
