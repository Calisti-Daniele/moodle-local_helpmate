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
 * HelpMate analytics dashboard.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_helpmate_dashboard');

$range = optional_param('range', 'monthly', PARAM_ALPHA);
if (!in_array($range, ['daily', 'weekly', 'monthly'], true)) {
    $range = 'monthly';
}

$c = 'local_helpmate';
$output = $PAGE->get_renderer('core');
$pricing = \local_helpmate\stats::pricing();
$kpis = \local_helpmate\stats::kpis();
$series = \local_helpmate\stats::series($range);
$escalationon = !empty(get_config($c, 'escalationenabled'));
$cur = $pricing['currency'];

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('dashboard', $c));
echo html_writer::start_div('local-helpmate-dashboard');
echo html_writer::tag('p', get_string('dashboardintro', $c), ['class' => 'text-muted']);

// ------- KPI cards -------
$cards = [
    ['label' => get_string('kpimessagestoday', $c), 'value' => $kpis['messagestoday']],
    ['label' => get_string('kpimessagesmonth', $c), 'value' => $kpis['messagesmonth']],
    ['label' => get_string('kpitokensmonth', $c), 'value' => number_format($kpis['tokensmonth'])],
    ['label' => get_string('kpicostmonth', $c), 'value' => $cur . ' ' . number_format($kpis['costmonth'], 2)],
    ['label' => get_string('kpiconversations', $c), 'value' => $kpis['conversations']],
];
if ($escalationon && $kpis['closure'] !== null) {
    $cards[] = [
        'label' => get_string('kpiclosure', $c),
        'value' => $kpis['closure'] . '%',
        'help'  => get_string('closurehelp', $c),
    ];
}

echo html_writer::start_div('row mb-4');
foreach ($cards as $card) {
    echo html_writer::start_div('col-6 col-md-4 col-lg-2 mb-3');
    echo html_writer::start_div('card h-100');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('div', $card['value'], ['class' => 'h3 mb-1']);
    echo html_writer::tag('div', $card['label'], ['class' => 'text-muted small']);
    if (!empty($card['help'])) {
        echo html_writer::tag('div', $card['help'], ['class' => 'text-muted', 'style' => 'font-size:11px;']);
    }
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
}
echo html_writer::end_div();

// ------- Range selector -------
$ranges = ['monthly' => 'rangemonthly', 'weekly' => 'rangeweekly', 'daily' => 'rangedaily'];
echo html_writer::start_div('btn-group mb-3', ['role' => 'group']);
foreach ($ranges as $key => $strkey) {
    $url = new moodle_url('/local/helpmate/dashboard.php', ['range' => $key]);
    $cls = 'btn btn-sm ' . ($key === $range ? 'btn-primary' : 'btn-outline-primary');
    echo html_writer::link($url, get_string($strkey, $c), ['class' => $cls]);
}
echo html_writer::end_div();

// ------- Price note -------
$haspricing = ($pricing['in'] > 0 || $pricing['out'] > 0);
if ($pricing['source'] === 'detected') {
    $note = get_string('modeldetected', $c, $pricing['model']) . ' ' . get_string('pricenote', $c);
} else if ($pricing['source'] === 'override') {
    $note = get_string('modeloverride', $c) . ' ' . get_string('pricenote', $c);
} else {
    $note = get_string('modelcustom', $c) . ' ' . get_string('pricenote', $c);
}
echo $OUTPUT->notification($note, \core\output\notification::NOTIFY_INFO);

// ------- Charts side by side -------
echo html_writer::start_div('row');

// Cost chart (left).
echo html_writer::start_div('col-12 col-lg-6 mb-4');
echo html_writer::start_div('card h-100');
echo html_writer::tag('div', get_string('chartcost', $c) . ' (' . $cur . ')', ['class' => 'card-header font-weight-bold']);
echo html_writer::start_div('card-body');
if ($haspricing) {
    $costchart = new \core\chart_bar();
    $costseries = new \core\chart_series(get_string('chartcost', $c), array_map('floatval', $series['cost']));
    $costchart->add_series($costseries);
    $costchart->set_labels($series['labels']);
    echo $output->render($costchart);
} else {
    echo $OUTPUT->notification(get_string('nopricing', $c), \core\output\notification::NOTIFY_INFO);
}
echo html_writer::end_div();
echo html_writer::end_div();
echo html_writer::end_div();

// Messages chart (right).
echo html_writer::start_div('col-12 col-lg-6 mb-4');
echo html_writer::start_div('card h-100');
echo html_writer::tag('div', get_string('chartmessages', $c), ['class' => 'card-header font-weight-bold']);
echo html_writer::start_div('card-body');
$msgchart = new \core\chart_line();
$msgseries = new \core\chart_series(get_string('chartmessages', $c), array_map('intval', $series['messages']));
$msgchart->add_series($msgseries);
$msgchart->set_labels($series['labels']);
$msgchart->set_smooth(true);
echo $output->render($msgchart);
echo html_writer::end_div();
echo html_writer::end_div();
echo html_writer::end_div();

echo html_writer::end_div();

echo html_writer::end_div();

echo $OUTPUT->footer();
