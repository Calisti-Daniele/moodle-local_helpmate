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
 * Italian strings for local_helpmate.
 *
 * @package    local_helpmate
 * @copyright  2026 Daniele Calisti <daniele.calisti03@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'HelpMate';
$string['privacy:metadata'] = 'Il plugin HelpMate al momento non memorizza dati personali.';

// Menu amministrazione.
$string['settings'] = 'Impostazioni';
$string['setuppage'] = 'Configurazione guidata';

// Intestazioni impostazioni.
$string['hdrgeneral'] = 'Generale';
$string['hdrbehaviour'] = 'Comportamento e controllo costi';
$string['hdrbehaviour_desc'] = 'Mantieni le risposte brevi e prevedibili per controllare il consumo di token.';
$string['hdrknowledge'] = 'Conoscenza e guardrail';
$string['hdrknowledge_desc'] = 'Fornisci basi all\'assistente e mantienilo in tema.';
$string['hdrcf'] = 'Lettura Codice Fiscale (opzionale)';
$string['hdrcf_desc'] = 'Se il Codice Fiscale degli utenti è già presente nel database, HelpMate può leggerlo per le escalation invece di chiederlo.';

$string['privacy:metadata:local_helpmate_conversation'] = 'Conversazioni avviate da un utente con l\'assistente all\'interno di un corso.';
$string['privacy:metadata:local_helpmate_conversation:userid'] = 'L\'ID dell\'utente proprietario della conversazione.';
$string['privacy:metadata:local_helpmate_conversation:courseid'] = 'L\'ID del corso in cui si è svolta la conversazione.';
$string['privacy:metadata:local_helpmate_conversation:timecreated'] = 'La data e ora di creazione della conversazione.';
$string['privacy:metadata:local_helpmate_conversation:timemodified'] = 'La data e ora dell\'ultimo aggiornamento della conversazione.';

// Campi impostazioni.
$string['setenabled'] = 'Abilita HelpMate';
$string['setenabled_desc'] = 'Mostra l\'assistente dentro i corsi.';
$string['setsupportemail'] = 'Email assistenza';
$string['setsupportemail_desc'] = 'Indirizzo a cui inviare le escalation. Lascia vuoto per usare l\'email di assistenza del sito.';
$string['setcontextwindow'] = 'Finestra di conversazione';
$string['setcontextwindow_desc'] = 'Quante battute recenti inviare al modello. Più basso costa meno.';
$string['setmaxchars'] = 'Caratteri massimi per messaggio';
$string['setmaxchars_desc'] = 'Limite massimo alla lunghezza di un messaggio utente.';
$string['setmaxmessages'] = 'Messaggi prima dell\'escalation';
$string['setmaxmessages_desc'] = 'Dopo questo numero di messaggi, l\'assistente propone di contattare l\'assistenza.';
$string['setguardrails'] = 'Guardrail';
$string['setguardrails_desc'] = 'Regole di ambito che mantengono l\'assistente in tema.';
$string['setfaq'] = 'FAQ / conoscenza';
$string['setfaq_desc'] = 'Domande e risposte frequenti sulla tua piattaforma. Tienile concise: questo testo viene inviato a ogni richiesta.';
$string['setwelcome'] = 'Messaggio di benvenuto';
$string['setwelcome_desc'] = 'Primo messaggio mostrato all\'apertura della chat.';
$string['setcfenabled'] = 'Il Codice Fiscale è censito';
$string['setcfenabled_desc'] = 'Abilita se il Codice Fiscale è già registrato in una tabella del database.';
$string['setcftable'] = 'Tabella';
$string['setcftable_desc'] = 'Tabella del database che contiene il Codice Fiscale.';
$string['setcfcolumn'] = 'Colonna Codice Fiscale';
$string['setcfcolumn_desc'] = 'Colonna che contiene il valore del Codice Fiscale.';
$string['setcfusercolumn'] = 'Colonna utente';
$string['setcfusercolumn_desc'] = 'Colonna che contiene l\'id utente di Moodle. Predefinita: userid.';

// Testi predefiniti.
$string['guardrailsdefault'] = 'Non fornire consulenza legale, medica o normativa, e non svolgere compiti o rispondere a domande di cultura generale non legate alla piattaforma o al corso.';
$string['welcomedefault'] = 'Ciao! Sono il tuo assistente. Chiedimi pure qualcosa su questo corso o sulla piattaforma; se non riesco ad aiutarti ti metto in contatto con l\'assistenza.';

// Configurazione guidata.
$string['setupintro'] = 'Completa questi passaggi per rendere HelpMate operativo. Ogni voce rimanda alla pagina dove sistemarla.';
$string['setupprogress'] = '{$a->done} di {$a->total} controlli superati';
$string['setupallok'] = 'Tutto configurato. HelpMate è pronto.';
$string['gotoai'] = 'Apri impostazioni IA';
$string['gotosettings'] = 'Apri impostazioni';

$string['checkai'] = 'Provider IA';
$string['checkaiok'] = 'Un provider IA è abilitato e pronto.';
$string['checkaimissing'] = 'Nessun provider IA abilitato. Configurane uno (ad esempio OpenAI) nella sezione IA.';
$string['checkainosubsystem'] = 'Questa versione di Moodle non espone l\'AI subsystem.';

$string['checkemail'] = 'Email assistenza';
$string['checkemailok'] = 'Le escalation saranno inviate a {$a}.';
$string['checkemailmissing'] = 'Nessuna email di assistenza impostata. Aggiungila, oppure imposta l\'email di assistenza del sito.';

$string['checkfaq'] = 'FAQ / conoscenza';
$string['checkfaqok'] = 'Una base di conoscenza è presente.';
$string['checkfaqmissing'] = 'Nessuna FAQ. Inserirla migliora molto le risposte e riduce le escalation.';

$string['checkguardrails'] = 'Guardrail';
$string['checkguardrailsok'] = 'I guardrail sono impostati.';
$string['checkguardrailsmissing'] = 'I guardrail sono vuoti. Aggiungi regole di ambito per mantenere l\'assistente in tema.';

$string['checkcf'] = 'Lettura Codice Fiscale';
$string['checkcfdisabled'] = 'Non utilizzata. Nessun Codice Fiscale verrà richiesto.';
$string['checkcfinvalid'] = 'I nomi di tabella o colonna non sono identificatori validi.';
$string['checkcfnotable'] = 'La tabella configurata non esiste.';
$string['checkcfnocolumn'] = 'Le colonne configurate non esistono nella tabella.';
$string['checkcfok'] = 'La lettura del Codice Fiscale è configurata e valida.';

$string['checkenabled'] = 'Stato assistente';
$string['checkenabledon'] = 'HelpMate è abilitato.';
$string['checkenabledoff'] = 'HelpMate è disabilitato. Attivalo quando il resto è pronto.';

// Interfaccia della chat.
$string['uititle'] = 'HelpMate';
$string['uiplaceholder'] = 'Scrivi la tua domanda…';
$string['uisend'] = 'Invia';
$string['uiopen'] = 'Apri l\'assistente';
$string['uiclose'] = 'Chiudi';
$string['uitesting'] = '(prova) Ho ricevuto il tuo messaggio:';
$string['uiescalate'] = 'Ho raggiunto il limite di messaggi per questa chat. Nella prossima versione da qui inoltrerò la tua richiesta all\'assistenza.';

// IA (Tappa 3).
$string['ai_unavailable'] = 'Mi dispiace, al momento non riesco a rispondere. Se vuoi, posso inoltrare la tua domanda all\'assistenza.';
$string['uithinking'] = 'Sto scrivendo…';
$string['uierror'] = 'Qualcosa è andato storto. Riprova tra un istante.';

// Aspetto (Tappa 5).
$string['setfabicon'] = 'Immagine del pulsante chat';
$string['setfabicon_desc'] = 'Immagine facoltativa mostrata sul pulsante della chat al posto dell\'icona predefinita (PNG, JPG, SVG o WEBP).';
$string['setusethemecolor'] = 'Usa il colore del tema';
$string['setusethemecolor_desc'] = 'Abbina i colori della chat al colore primario del tema del sito. Disattiva per usare un colore personalizzato qui sotto.';
$string['setaccentcolor'] = 'Colore personalizzato';
$string['setaccentcolor_desc'] = 'Colore esadecimale (es. #185fa5) usato quando "Usa il colore del tema" è disattivato.';

// Privacy e retention (Tappa DB).
$string['hdrprivacy'] = 'Privacy e conservazione';
$string['hdrprivacy_desc'] = 'Controlla come vengono conservati e condivisi i dati delle conversazioni.';
$string['setretentiondays'] = 'Conservazione (giorni)';
$string['setretentiondays_desc'] = 'Cancella automaticamente le conversazioni dopo questo numero di giorni di inattività. 0 = conserva sempre.';
$string['setsendcontext'] = 'Invia l\'avanzamento del corso all\'IA';
$string['setsendcontext_desc'] = 'Includi attività e avanzamento della persona nel prompt, per risposte specifiche. Disattiva se questi dati non devono essere inviati al provider IA.';
$string['settransparency'] = 'Mostra avviso di trasparenza IA';
$string['settransparency_desc'] = 'Informa gli utenti che stanno parlando con un\'IA e che i messaggi vengono inviati al provider IA configurato.';
$string['uitransparency'] = 'Stai parlando con un assistente IA. I messaggi vengono inviati al provider IA del sito per generare le risposte.';
$string['task_cleanup'] = 'HelpMate: cancella conversazioni vecchie';

// Metadati privacy.
$string['privacy:metadata:message'] = 'Messaggi scambiati con l\'assistente HelpMate.';
$string['privacy:metadata:message:userid'] = 'L\'utente proprietario del messaggio.';
$string['privacy:metadata:message:role'] = 'Chi ha inviato il messaggio (utente o assistente).';
$string['privacy:metadata:message:content'] = 'Il testo del messaggio.';
$string['privacy:metadata:message:timecreated'] = 'Quando è stato inviato il messaggio.';
$string['privacy:metadata:escalation'] = 'Escalation verso l\'assistenza create dall\'assistente.';
$string['privacy:metadata:escalation:userid'] = 'L\'utente inoltrato all\'assistenza.';
$string['privacy:metadata:escalation:reference'] = 'Il numero di ticket.';
$string['privacy:metadata:escalation:timecreated'] = 'Quando è stata creata l\'escalation.';
$string['privacy:metadata:ai'] = 'I messaggi vengono inviati al provider IA configurato per generare le risposte.';
$string['privacy:metadata:ai:message'] = 'Il messaggio e il contesto del corso inviati al provider IA.';

// Mini-RAG (Tappa 8).
$string['setfaqblocks'] = 'Blocchi FAQ per risposta';
$string['setfaqblocks_desc'] = 'Quanti dei blocchi FAQ più pertinenti inviare a ogni domanda. Più basso costa meno. La FAQ viene divisa sulle righe vuote.';

// Escalation (Tappa email).
$string['email_subject'] = 'HelpMate — nuova richiesta di assistenza {$a}';
$string['email_body'] = 'Un utente ha chiesto aiuto tramite HelpMate e non è stato assistito automaticamente.

Riferimento: {$a->reference}
Nome: {$a->fullname}
Email: {$a->email}
Codice Fiscale: {$a->cf}
Corso: {$a->course}

--- Trascrizione della conversazione ---
{$a->transcript}
';
$string['ui_escalatebtn'] = 'Contatta l\'assistenza';
$string['ui_consent'] = 'Per inoltrare la richiesta all\'assistenza invierò i tuoi dati di profilo (nome, email) e la trascrizione di questa chat. Vuoi procedere?';
$string['ui_consentsend'] = 'Invia all\'assistenza';
$string['ui_consentcancel'] = 'Annulla';
$string['ui_escalated'] = 'Ho inoltrato la tua richiesta all\'assistenza. Riferimento: {ref}. Ti risponderanno via email.';
$string['ui_escalatefail'] = 'Spiacente, non sono riuscito a contattare l\'assistenza. Riprova più tardi.';

// Toggle escalation + verifica SMTP (Tappa 9.3).
$string['setescalation'] = 'Abilita escalation via email';
$string['setescalation_desc'] = 'Consente all\'assistente di inoltrare le richieste non risolte all\'email di assistenza. Richiede un server di posta in uscita (SMTP) configurato.';
$string['checksmtp'] = 'Posta in uscita (SMTP)';
$string['checksmtpok'] = 'La posta in uscita è configurata.';
$string['checksmtperror'] = 'L\'escalation via email è ATTIVA ma non c\'è alcun server SMTP configurato. Le email non possono essere inviate.';
$string['checksmtpwarn'] = 'Nessun server SMTP configurato. Serve solo se attivi l\'escalation via email.';
$string['gotomail'] = 'Apri impostazioni email';
$string['checkescalation'] = 'Escalation via email';
$string['checkescalationon'] = 'L\'escalation via email è abilitata.';
$string['checkescalationoff'] = 'L\'escalation via email è disabilitata.';

// Dashboard (Tappa 10).
$string['dashboard'] = 'Dashboard';
$string['hdrcost'] = 'Costi';
$string['hdrcost_desc'] = 'La dashboard legge il modello configurato nel provider IA di Moodle e ne applica i prezzi automaticamente. Questi prezzi di riserva servono solo se il modello non viene riconosciuto.';
$string['setpriceinput'] = 'Prezzo per 1K token input';
$string['setpriceinput_desc'] = 'Costo di riserva per 1.000.000 di token di prompt (input). Usato solo se il modello configurato in Moodle non viene riconosciuto automaticamente.';
$string['setpriceoutput'] = 'Prezzo per 1K token output';
$string['setpriceoutput_desc'] = 'Costo di riserva per 1.000.000 di token di risposta (output). Usato solo se il modello configurato in Moodle non viene riconosciuto automaticamente.';
$string['setcurrency'] = 'Simbolo valuta';
$string['setcurrency_desc'] = 'Mostrato accanto ai costi (es. €, $, £).';
$string['kpimessagestoday'] = 'Messaggi oggi';
$string['kpimessagesmonth'] = 'Messaggi questo mese';
$string['kpitokensmonth'] = 'Token questo mese';
$string['kpicostmonth'] = 'Costo stimato questo mese';
$string['kpiconversations'] = 'Conversazioni totali';
$string['kpiclosure'] = 'Tasso di chiusura casi (stim.)';
$string['closurehelp'] = 'Stimato come conversazioni che non hanno avuto bisogno dell\'assistenza umana.';
$string['rangedaily'] = 'Giornaliero (30 giorni)';
$string['rangeweekly'] = 'Settimanale (12 settimane)';
$string['rangemonthly'] = 'Mensile (12 mesi)';
$string['chartcost'] = 'Costo stimato';
$string['chartmessages'] = 'Messaggi del bot';
$string['dashboardintro'] = 'Utilizzo, spesa in token ed esiti dell\'assistenza per HelpMate.';
$string['nopricing'] = 'Imposta i prezzi dei token nelle impostazioni per vedere la stima dei costi.';


$string['modeldetected'] = 'Modello rilevato: {$a}.';
$string['modelcustom'] = 'Modello non riconosciuto automaticamente: uso i prezzi di riserva.';
$string['pricenote'] = 'I prezzi sono indicativi e possono variare - verifica sempre la pagina prezzi ufficiale del provider.';

// Layout email HTML.
$string['email_title'] = 'Nuova richiesta di assistenza';
$string['email_ref'] = 'Riferimento';
$string['email_intro'] = 'Un utente ha chiesto aiuto tramite HelpMate e non è stato assistito automaticamente.';
$string['email_conversation'] = 'Conversazione';
$string['email_lbl_name'] = 'Nome';
$string['email_lbl_email'] = 'Email';
$string['email_lbl_cf'] = 'Codice Fiscale';
$string['email_lbl_course'] = 'Corso';

$string['setpriceoverride'] = 'Usa prezzi personalizzati';
$string['setpriceoverride_desc'] = 'Ignora il modello rilevato e usa i prezzi input/output personalizzati qui sotto (per 1.000.000 di token).';
$string['detectedmodelinfo'] = 'Modello rilevato: <b>{$a->model}</b> - input {$a->in} / output {$a->out} per 1.000.000 di token (USD). I prezzi sono indicativi e possono variare.';
$string['detectedmodelnone'] = 'Nessun modello noto rilevato dal provider IA di Moodle. Verranno usati i prezzi personalizzati qui sotto.';

$string['modeloverride'] = 'Uso i prezzi personalizzati.';

$string['helpmate:usechat'] = 'Usare la chat dell\'assistente HelpMate';

$string['setchattitle'] = 'Titolo della chat';
$string['setchattitle_desc'] = 'Il titolo mostrato in alto nel riquadro della chat. Predefinito: HelpMate.';
