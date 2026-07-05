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
 * Admin settings and guided setup page for HelpMate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// We build the admin tree ourselves, so tell core not to auto-add $settings.
$settings = null;

if ($hassiteconfig) {
    $p = 'local_helpmate';

    // A dedicated category grouping the guided setup and the settings.
    $ADMIN->add('localplugins', new admin_category('local_helpmate_cat',
        get_string('pluginname', $p)));

    // Guided setup page (checklist) shown first.
    $ADMIN->add('local_helpmate_cat', new admin_externalpage(
        'local_helpmate_setup',
        get_string('setuppage', $p),
        new moodle_url('/local/helpmate/setup.php')
    ));

    // Dashboard (analytics).
    $ADMIN->add('local_helpmate_cat', new admin_externalpage(
        'local_helpmate_dashboard',
        get_string('dashboard', $p),
        new moodle_url('/local/helpmate/dashboard.php')
    ));

    // Settings page.
    $page = new admin_settingpage('local_helpmate_settings', get_string('settings', $p));

    // --- General ---
    $page->add(new admin_setting_heading('local_helpmate/generalhdr',
        get_string('hdrgeneral', $p), ''));

    $page->add(new admin_setting_configcheckbox('local_helpmate/enabled',
        get_string('setenabled', $p), get_string('setenabled_desc', $p), 0));

    $page->add(new admin_setting_configtext('local_helpmate/chattitle',
        get_string('setchattitle', $p), get_string('setchattitle_desc', $p),
        get_string('uititle', $p), PARAM_TEXT));

    $page->add(new admin_setting_configtext('local_helpmate/supportemail',
        get_string('setsupportemail', $p), get_string('setsupportemail_desc', $p),
        $CFG->supportemail ?? '', PARAM_EMAIL));

    $page->add(new admin_setting_configcheckbox('local_helpmate/escalationenabled',
        get_string('setescalation', $p), get_string('setescalation_desc', $p), 1));

    // Aspetto del pulsante della chat.
    $page->add(new admin_setting_configstoredfile('local_helpmate/fabicon',
        get_string('setfabicon', $p), get_string('setfabicon_desc', $p),
        'fabicon', 0, ['maxfiles' => 1, 'accepted_types' => ['.png', '.jpg', '.jpeg', '.svg', '.webp']]));

    $page->add(new admin_setting_configcheckbox('local_helpmate/usethemecolor',
        get_string('setusethemecolor', $p), get_string('setusethemecolor_desc', $p), 1));

    $page->add(new admin_setting_configcolourpicker('local_helpmate/accentcolor',
        get_string('setaccentcolor', $p), get_string('setaccentcolor_desc', $p),
        '#185fa5'));

    // --- Behaviour / cost control ---
    $page->add(new admin_setting_heading('local_helpmate/behaviourhdr',
        get_string('hdrbehaviour', $p), get_string('hdrbehaviour_desc', $p)));

    $page->add(new admin_setting_configtext('local_helpmate/contextwindow',
        get_string('setcontextwindow', $p), get_string('setcontextwindow_desc', $p),
        3, PARAM_INT));

    $page->add(new admin_setting_configtext('local_helpmate/maxchars',
        get_string('setmaxchars', $p), get_string('setmaxchars_desc', $p),
        200, PARAM_INT));

    $page->add(new admin_setting_configtext('local_helpmate/maxmessages',
        get_string('setmaxmessages', $p), get_string('setmaxmessages_desc', $p),
        5, PARAM_INT));

    // --- Knowledge and guardrails ---
    $page->add(new admin_setting_heading('local_helpmate/knowledgehdr',
        get_string('hdrknowledge', $p), get_string('hdrknowledge_desc', $p)));

    $page->add(new admin_setting_configtextarea('local_helpmate/guardrails',
        get_string('setguardrails', $p), get_string('setguardrails_desc', $p),
        get_string('guardrailsdefault', $p), PARAM_RAW));

    $page->add(new admin_setting_configtextarea('local_helpmate/faq',
        get_string('setfaq', $p), get_string('setfaq_desc', $p), '', PARAM_RAW));

    $page->add(new admin_setting_configtext('local_helpmate/faqblocks',
        get_string('setfaqblocks', $p), get_string('setfaqblocks_desc', $p),
        3, PARAM_INT));

    $page->add(new admin_setting_configtextarea('local_helpmate/welcome',
        get_string('setwelcome', $p), get_string('setwelcome_desc', $p),
        get_string('welcomedefault', $p), PARAM_RAW));

    // --- Codice Fiscale lookup (optional) ---
    $page->add(new admin_setting_heading('local_helpmate/cfhdr',
        get_string('hdrcf', $p), get_string('hdrcf_desc', $p)));

    $page->add(new admin_setting_configcheckbox('local_helpmate/cfenabled',
        get_string('setcfenabled', $p), get_string('setcfenabled_desc', $p), 0));

    $page->add(new admin_setting_configtext('local_helpmate/cftable',
        get_string('setcftable', $p), get_string('setcftable_desc', $p),
        '', PARAM_ALPHANUMEXT));

    $page->add(new admin_setting_configtext('local_helpmate/cfcolumn',
        get_string('setcfcolumn', $p), get_string('setcfcolumn_desc', $p),
        '', PARAM_ALPHANUMEXT));

    $page->add(new admin_setting_configtext('local_helpmate/cfusercolumn',
        get_string('setcfusercolumn', $p), get_string('setcfusercolumn_desc', $p),
        'userid', PARAM_ALPHANUMEXT));

    // --- Privacy e retention ---
    $page->add(new admin_setting_heading('local_helpmate/privacyhdr',
        get_string('hdrprivacy', $p), get_string('hdrprivacy_desc', $p)));

    $page->add(new admin_setting_configtext('local_helpmate/retentiondays',
        get_string('setretentiondays', $p), get_string('setretentiondays_desc', $p),
        0, PARAM_INT));

    $page->add(new admin_setting_configcheckbox('local_helpmate/sendcontext',
        get_string('setsendcontext', $p), get_string('setsendcontext_desc', $p), 1));

    $page->add(new admin_setting_configcheckbox('local_helpmate/transparency',
        get_string('settransparency', $p), get_string('settransparency_desc', $p), 1));

    // --- Costi (per la dashboard) ---
    $hm_detected = \local_helpmate\stats::detect_model();
    if ($hm_detected['key'] !== null) {
        $hm_pr = \local_helpmate\stats::PRESETS[$hm_detected['key']];
        $hm_info = get_string('detectedmodelinfo', $p, (object)[
            'model' => $hm_pr[0],
            'in' => format_float($hm_pr[1], 2),
            'out' => format_float($hm_pr[2], 2),
        ]);
    } else {
        $hm_info = get_string('detectedmodelnone', $p);
    }
    $page->add(new admin_setting_heading('local_helpmate/costhdr',
        get_string('hdrcost', $p),
        get_string('hdrcost_desc', $p) . '<div class="alert alert-info mt-2 mb-0">' . $hm_info . '</div>'));

    $page->add(new admin_setting_configcheckbox('local_helpmate/priceoverride',
        get_string('setpriceoverride', $p), get_string('setpriceoverride_desc', $p), 0));

    $page->add(new admin_setting_configtext('local_helpmate/priceinput',
        get_string('setpriceinput', $p), get_string('setpriceinput_desc', $p),
        0, PARAM_FLOAT));

    $page->add(new admin_setting_configtext('local_helpmate/priceoutput',
        get_string('setpriceoutput', $p), get_string('setpriceoutput_desc', $p),
        0, PARAM_FLOAT));

    $page->add(new admin_setting_configtext('local_helpmate/currency',
        get_string('setcurrency', $p), get_string('setcurrency_desc', $p),
        '€', PARAM_TEXT));

    $ADMIN->add('local_helpmate_cat', $page);
}
