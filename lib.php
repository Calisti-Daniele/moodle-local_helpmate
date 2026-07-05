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
 * Library functions for HelpMate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Serve i file dell'area del plugin (immagine del pulsante chat).
 *
 * @param mixed          $course        Corso o oggetto stdClass.
 * @param mixed          $cm            Course module.
 * @param \context       $context       Contesto.
 * @param string         $filearea      Area file.
 * @param array          $args          Argomenti (itemid/percorso/nome).
 * @param bool           $forcedownload Forza il download.
 * @param array          $options       Opzioni.
 * @return bool False se non gestito.
 */
function local_helpmate_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []): bool {
    if ($context->contextlevel !== CONTEXT_SYSTEM) {
        return false;
    }
    if ($filearea !== 'fabicon') {
        return false;
    }

    $filename = array_pop($args);
    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'local_helpmate', 'fabicon', 0, '/', $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, 86400, 0, $forcedownload, $options);
    return true;
}
