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
 * English strings for local_helpmate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'HelpMate';
$string['privacy:metadata'] = 'The HelpMate plugin does not store any personal data yet.';

// Admin tree.
$string['settings'] = 'Settings';
$string['setuppage'] = 'Guided setup';

// Settings headings.
$string['hdrgeneral'] = 'General';
$string['hdrbehaviour'] = 'Behaviour and cost control';
$string['hdrbehaviour_desc'] = 'Keep answers short and predictable to control token usage.';
$string['hdrknowledge'] = 'Knowledge and guardrails';
$string['hdrknowledge_desc'] = 'Ground the assistant and keep it on topic.';
$string['hdrcf'] = 'Codice Fiscale lookup (optional)';
$string['hdrcf_desc'] = 'If your users\' tax code is already stored in the database, HelpMate can read it for support escalations instead of asking for it.';

$string['privacy:metadata:local_helpmate_conversation'] = 'Conversations started by a user with the assistant within a course.';
$string['privacy:metadata:local_helpmate_conversation:userid'] = 'The ID of the user who owns the conversation.';
$string['privacy:metadata:local_helpmate_conversation:courseid'] = 'The ID of the course in which the conversation took place.';
$string['privacy:metadata:local_helpmate_conversation:timecreated'] = 'The time when the conversation was created.';
$string['privacy:metadata:local_helpmate_conversation:timemodified'] = 'The time when the conversation was last updated.';

// Settings fields.
$string['setenabled'] = 'Enable HelpMate';
$string['setenabled_desc'] = 'Show the assistant inside courses.';
$string['setsupportemail'] = 'Support email';
$string['setsupportemail_desc'] = 'Address where escalations are sent. Leave empty to use the site support email.';
$string['setcontextwindow'] = 'Conversation window';
$string['setcontextwindow_desc'] = 'How many recent turns to send to the model. Lower is cheaper.';
$string['setmaxchars'] = 'Max characters per message';
$string['setmaxchars_desc'] = 'Upper limit on the length of a user message.';
$string['setmaxmessages'] = 'Messages before escalation';
$string['setmaxmessages_desc'] = 'After this many user messages, the assistant offers to contact support.';
$string['setguardrails'] = 'Guardrails';
$string['setguardrails_desc'] = 'Scope rules that keep the assistant on topic.';
$string['setfaq'] = 'FAQ / knowledge';
$string['setfaq_desc'] = 'Common questions and answers about your platform. Keep it concise: this text is sent on every request.';
$string['setwelcome'] = 'Welcome message';
$string['setwelcome_desc'] = 'First message shown when the chat opens.';
$string['setcfenabled'] = 'Codice Fiscale is stored';
$string['setcfenabled_desc'] = 'Enable if the tax code is already recorded in a database table.';
$string['setcftable'] = 'Table';
$string['setcftable_desc'] = 'Database table holding the tax code.';
$string['setcfcolumn'] = 'Codice Fiscale column';
$string['setcfcolumn_desc'] = 'Column that holds the tax code value.';
$string['setcfusercolumn'] = 'User column';
$string['setcfusercolumn_desc'] = 'Column that holds the Moodle user id. Default: userid.';

// Default texts.
$string['guardrailsdefault'] = 'Do not give legal, medical or regulatory advice, and do not do homework or answer general-knowledge questions unrelated to the platform or the course.';
$string['welcomedefault'] = 'Hi! I\'m your assistant. Ask me anything about this course or the platform, and if I can\'t help I\'ll pass you to support.';

// Guided setup.
$string['setupintro'] = 'Complete these steps to get HelpMate ready. Each item links to the page where you can fix it.';
$string['setupprogress'] = '{$a->done} of {$a->total} checks passed';
$string['setupallok'] = 'Everything is configured. HelpMate is ready to go.';
$string['gotoai'] = 'Open AI settings';
$string['gotosettings'] = 'Open settings';

$string['checkai'] = 'AI provider';
$string['checkaiok'] = 'An AI provider is enabled and ready.';
$string['checkaimissing'] = 'No AI provider is enabled yet. Configure one (for example OpenAI) in the AI section.';
$string['checkainosubsystem'] = 'This Moodle version does not expose the AI subsystem.';

$string['checkemail'] = 'Support email';
$string['checkemailok'] = 'Escalations will be sent to {$a}.';
$string['checkemailmissing'] = 'No support email set. Add one, or set the site support email.';

$string['checkfaq'] = 'FAQ / knowledge';
$string['checkfaqok'] = 'A knowledge base is in place.';
$string['checkfaqmissing'] = 'No FAQ yet. Adding one greatly improves answers and reduces escalations.';

$string['checkguardrails'] = 'Guardrails';
$string['checkguardrailsok'] = 'Guardrails are set.';
$string['checkguardrailsmissing'] = 'Guardrails are empty. Add scope rules to keep the assistant on topic.';

$string['checkcf'] = 'Codice Fiscale lookup';
$string['checkcfdisabled'] = 'Not used. No tax code will be requested.';
$string['checkcfinvalid'] = 'The table or column names are not valid identifiers.';
$string['checkcfnotable'] = 'The configured table does not exist.';
$string['checkcfnocolumn'] = 'The configured columns do not exist in the table.';
$string['checkcfok'] = 'Tax code lookup is configured and valid.';

$string['checkenabled'] = 'Assistant status';
$string['checkenabledon'] = 'HelpMate is enabled.';
$string['checkenabledoff'] = 'HelpMate is disabled. Turn it on when the rest is ready.';

// Chat widget UI.
$string['uititle'] = 'HelpMate';
$string['uiplaceholder'] = 'Type your question…';
$string['uisend'] = 'Send';
$string['uiopen'] = 'Open the assistant';
$string['uiclose'] = 'Close';
$string['uitesting'] = '(test) I received your message:';
$string['uiescalate'] = 'I\'ve reached the message limit for this chat. In the next version I\'ll forward your request to support here.';

// AI (Tappa 3).
$string['ai_unavailable'] = 'Sorry, I can\'t answer right now. I can pass your question to support if you like.';
$string['uithinking'] = 'Typing…';
$string['uierror'] = 'Something went wrong. Please try again in a moment.';

// Appearance (Tappa 5).
$string['setfabicon'] = 'Chat button image';
$string['setfabicon_desc'] = 'Optional image shown on the chat button instead of the default icon (PNG, JPG, SVG or WEBP).';
$string['setusethemecolor'] = 'Use theme colour';
$string['setusethemecolor_desc'] = 'Match the chat colours to the site theme primary colour. Turn off to use a custom colour below.';
$string['setaccentcolor'] = 'Custom colour';
$string['setaccentcolor_desc'] = 'Hex colour (e.g. #185fa5) used when "Use theme colour" is off.';

// Privacy & retention (Tappa DB).
$string['hdrprivacy'] = 'Privacy and retention';
$string['hdrprivacy_desc'] = 'Control how conversation data is stored and shared.';
$string['setretentiondays'] = 'Retention (days)';
$string['setretentiondays_desc'] = 'Automatically delete conversations after this many days of inactivity. 0 = keep indefinitely.';
$string['setsendcontext'] = 'Send course progress to the AI';
$string['setsendcontext_desc'] = 'Include the learner\'s activity/progress in the prompt so answers are specific. Turn off if you must not send this data to the AI provider.';
$string['settransparency'] = 'Show AI transparency notice';
$string['settransparency_desc'] = 'Inform users they are chatting with an AI and that messages are sent to the configured AI provider.';
$string['uitransparency'] = 'You\'re chatting with an AI assistant. Messages are sent to the site\'s AI provider to generate answers.';
$string['task_cleanup'] = 'HelpMate: delete old conversations';

// Privacy metadata.
$string['privacy:metadata:message'] = 'Messages exchanged with the HelpMate assistant.';
$string['privacy:metadata:message:userid'] = 'The user who owns the message.';
$string['privacy:metadata:message:role'] = 'Who sent the message (user or assistant).';
$string['privacy:metadata:message:content'] = 'The message text.';
$string['privacy:metadata:message:timecreated'] = 'When the message was sent.';
$string['privacy:metadata:escalation'] = 'Support escalations created from the assistant.';
$string['privacy:metadata:escalation:userid'] = 'The user who was escalated to support.';
$string['privacy:metadata:escalation:reference'] = 'The ticket reference.';
$string['privacy:metadata:escalation:timecreated'] = 'When the escalation was created.';
$string['privacy:metadata:ai'] = 'Messages are sent to the configured AI provider to generate replies.';
$string['privacy:metadata:ai:message'] = 'The message and course context sent to the AI provider.';

// Mini-RAG (Tappa 8).
$string['setfaqblocks'] = 'FAQ blocks per answer';
$string['setfaqblocks_desc'] = 'How many of the most relevant FAQ blocks to send with each question. Lower means cheaper. The FAQ is split on blank lines.';

// Escalation (Tappa email).
$string['email_subject'] = 'HelpMate — new support request {$a}';
$string['email_body'] = 'A learner asked for help through HelpMate and could not be assisted automatically.

Reference: {$a->reference}
Name: {$a->fullname}
Email: {$a->email}
Codice Fiscale: {$a->cf}
Course: {$a->course}

--- Conversation transcript ---
{$a->transcript}
';
$string['ui_escalatebtn'] = 'Contact support';
$string['ui_consent'] = 'To forward your request to support I will send your profile details (name, email) and this chat transcript. Do you want to proceed?';
$string['ui_consentsend'] = 'Send to support';
$string['ui_consentcancel'] = 'Cancel';
$string['ui_escalated'] = 'I\'ve forwarded your request to support. Reference: {ref}. They\'ll get back to you by email.';
$string['ui_escalatefail'] = 'Sorry, I couldn\'t reach support right now. Please try again later.';

// Escalation toggle + SMTP check (Tappa 9.3).
$string['setescalation'] = 'Enable email escalation';
$string['setescalation_desc'] = 'Let the assistant forward unresolved requests to the support email. Requires a configured outgoing mail (SMTP) server.';
$string['checksmtp'] = 'Outgoing mail (SMTP)';
$string['checksmtpok'] = 'Outgoing mail is configured.';
$string['checksmtperror'] = 'Email escalation is ON but no SMTP server is configured. Escalation emails cannot be sent.';
$string['checksmtpwarn'] = 'No SMTP server configured. Needed only if you enable email escalation.';
$string['gotomail'] = 'Open mail settings';
$string['checkescalation'] = 'Email escalation';
$string['checkescalationon'] = 'Email escalation is enabled.';
$string['checkescalationoff'] = 'Email escalation is disabled.';

// Dashboard (Tappa 10).
$string['dashboard'] = 'Dashboard';
$string['hdrcost'] = 'Costs';
$string['hdrcost_desc'] = 'The dashboard reads the model configured in Moodle\'s AI provider and applies its prices automatically. These fallback prices are used only if the model is not recognised.';
$string['setpriceinput'] = 'Price per 1K input tokens';
$string['setpriceinput_desc'] = 'Fallback cost per 1,000,000 prompt (input) tokens. Used only if the model configured in Moodle is not recognised automatically.';
$string['setpriceoutput'] = 'Price per 1K output tokens';
$string['setpriceoutput_desc'] = 'Fallback cost per 1,000,000 completion (output) tokens. Used only if the model configured in Moodle is not recognised automatically.';
$string['setcurrency'] = 'Currency symbol';
$string['setcurrency_desc'] = 'Shown next to costs (e.g. €, $, £).';
$string['kpimessagestoday'] = 'Messages today';
$string['kpimessagesmonth'] = 'Messages this month';
$string['kpitokensmonth'] = 'Tokens this month';
$string['kpicostmonth'] = 'Estimated cost this month';
$string['kpiconversations'] = 'Total conversations';
$string['kpiclosure'] = 'Case closure rate (est.)';
$string['closurehelp'] = 'Estimated as conversations that did not need human support.';
$string['rangedaily'] = 'Daily (30 days)';
$string['rangeweekly'] = 'Weekly (12 weeks)';
$string['rangemonthly'] = 'Monthly (12 months)';
$string['chartcost'] = 'Estimated cost';
$string['chartmessages'] = 'Bot messages';
$string['dashboardintro'] = 'Usage, token spend and support outcomes for HelpMate.';
$string['nopricing'] = 'Set token prices in the settings to see cost estimates.';


$string['modeldetected'] = 'Detected model: {$a}.';
$string['modelcustom'] = 'Model not recognised automatically: using fallback prices.';
$string['pricenote'] = 'Prices are indicative and may change - always check your provider\'s official pricing page.';

// Email HTML layout.
$string['email_title'] = 'New support request';
$string['email_ref'] = 'Reference';
$string['email_intro'] = 'A learner asked for help through HelpMate and could not be assisted automatically.';
$string['email_conversation'] = 'Conversation';
$string['email_lbl_name'] = 'Name';
$string['email_lbl_email'] = 'Email';
$string['email_lbl_cf'] = 'Codice Fiscale';
$string['email_lbl_course'] = 'Course';

$string['setpriceoverride'] = 'Use custom prices';
$string['setpriceoverride_desc'] = 'Ignore the detected model and use the custom input/output prices below (per 1,000,000 tokens).';
$string['detectedmodelinfo'] = 'Detected model: <b>{$a->model}</b> - input {$a->in} / output {$a->out} per 1,000,000 tokens (USD). Prices are indicative and may change.';
$string['detectedmodelnone'] = 'No known model detected from Moodle\'s AI provider. The custom prices below will be used.';

$string['modeloverride'] = 'Using custom prices.';

$string['helpmate:usechat'] = 'Use the HelpMate assistant chat';

$string['setchattitle'] = 'Chat title';
$string['setchattitle_desc'] = 'The title shown at the top of the chat window. Defaults to HelpMate.';
