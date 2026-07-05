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
 * HelpMate chat widget.
 *
 * @module     local_helpmate/chat
 * @copyright  2026 Daniele Calisti
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/ajax'], function(Ajax) {
    'use strict';

    var cfg = {};
    var usercount = 0;
    var closed = true;
    var busy = false;
    var els = {};

    var el = function(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) {
            n.className = cls;
        }
        if (text !== undefined) {
            n.textContent = text;
        }
        return n;
    };

    var scrollDown = function() {
        els.body.scrollTop = els.body.scrollHeight;
    };

    var courseId = function() {
        if (cfg.courseid) {
            return cfg.courseid;
        }
        if (window.M && window.M.cfg && window.M.cfg.courseId) {
            return parseInt(window.M.cfg.courseId, 10);
        }
        return 0;
    };

    var escapeHtml = function(s) {
        return s.replace(/[&<>"']/g, function(ch) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[ch];
        });
    };

    // Markdown minimale e sicuro: prima si esegue l'escape di tutto l'HTML,
    // poi si reintroducono SOLO tag noti; i link sono validati (http/https o relativi).
    var renderMarkdown = function(src) {
        var out = escapeHtml(src);
        out = out.replace(/`([^`]+)`/g, '<code>$1</code>');
        out = out.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        out = out.replace(/(^|[^*])\*([^*\n]+)\*(?!\*)/g, '$1<em>$2</em>');
        out = out.replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, function(match, text, url) {
            var raw = url.replace(/&amp;/g, '&');
            if (!/^(https?:\/\/|\/)/i.test(raw)) {
                return text;
            }
            var external = /^https?:/i.test(raw);
            return '<a href="' + url + '"'
                + (external ? ' target="_blank" rel="noopener noreferrer"' : '')
                + '>' + text + '</a>';
        });
        out = out.replace(/\n/g, '<br>');
        return out;
    };

    var doEscalate = function() {
        setBusy(true);
        Ajax.call([{
            methodname: 'local_helpmate_escalate',
            args: {courseid: courseId()}
        }])[0].then(function(resp) {
            setBusy(false);
            if (resp.success) {
                var msg = (cfg.escalated || '').replace('{ref}', resp.reference || '');
                addMessage(msg, 'bot');
            } else {
                addMessage(cfg.escalatefail || cfg.errormsg, 'bot');
            }
            return resp;
        }).catch(function() {
            setBusy(false);
            addMessage(cfg.escalatefail || cfg.errormsg, 'bot');
        });
    };

    // Mostra un messaggio di consenso con i pulsanti Invia/Annulla.
    var requestEscalation = function() {
        var wrap = el('div', 'lh-msg lh-msg-bot', cfg.consent);
        var actions = el('div', 'lh-consent');
        var yes = el('button', 'lh-consent-yes', cfg.consentsend);
        yes.type = 'button';
        var no = el('button', 'lh-consent-no', cfg.consentcancel);
        no.type = 'button';
        yes.addEventListener('click', function() {
            actions.remove();
            doEscalate();
        });
        no.addEventListener('click', function() {
            actions.remove();
        });
        actions.appendChild(yes);
        actions.appendChild(no);
        wrap.appendChild(actions);
        els.body.appendChild(wrap);
        scrollDown();
    };

    var addMessage = function(text, who) {
        var wrap = el('div', 'lh-msg lh-msg-' + who);
        if (who === 'bot') {
            wrap.innerHTML = renderMarkdown(text);
        } else {
            wrap.textContent = text;
        }
        els.body.appendChild(wrap);
        scrollDown();
        return wrap;
    };

    var updateCounter = function() {
        els.counter.textContent = cfg.maxchars - els.input.value.length;
    };

    var setOpen = function(open) {
        closed = !open;
        els.panel.style.display = open ? 'flex' : 'none';
        els.fab.setAttribute('aria-expanded', open ? 'true' : 'false');
        els.fab.classList.remove('lh-blink');
        if (open) {
            els.input.focus();
        }
    };

    var setBusy = function(on) {
        busy = on;
        els.sendbtn.disabled = on;
        els.input.disabled = on;
        if (on) {
            els.typing = addMessage(cfg.thinking, 'bot');
            els.typing.classList.add('lh-typing');
        } else if (els.typing) {
            els.typing.remove();
            els.typing = null;
        }
    };

    var ask = function(text) {
        setBusy(true);
        Ajax.call([{
            methodname: 'local_helpmate_send_message',
            args: {courseid: courseId(), message: text, history: []}
        }])[0].then(function(resp) {
            setBusy(false);
            addMessage(resp.reply || cfg.errormsg, 'bot');
            if (!els.input.disabled) {
                els.input.focus();
            }
            return resp;
        }).catch(function() {
            setBusy(false);
            addMessage(cfg.errormsg, 'bot');
        });
    };

    var send = function() {
        if (busy) {
            return;
        }
        var text = els.input.value.trim();
        if (!text) {
            return;
        }
        if (text.length > cfg.maxchars) {
            text = text.substring(0, cfg.maxchars);
        }
        addMessage(text, 'user');
        els.input.value = '';
        updateCounter();
        usercount++;

        if (usercount >= cfg.maxmessages) {
            addMessage(cfg.escalate, 'bot');
            if (cfg.escalationon) {
                requestEscalation();
            } else {
                els.input.disabled = true;
                els.sendbtn.disabled = true;
            }
            return;
        }
        ask(text);
    };

    var loadConversation = function() {
        Ajax.call([{
            methodname: 'local_helpmate_get_conversation',
            args: {courseid: courseId()}
        }])[0].then(function(resp) {
            if (resp.messages && resp.messages.length) {
                resp.messages.forEach(function(m) {
                    addMessage(m.content, m.role);
                });
            } else {
                addMessage(cfg.welcome, 'bot');
            }
            if (cfg.transparency && cfg.transparencytext) {
                var note = el('div', 'lh-note', cfg.transparencytext);
                els.body.insertBefore(note, els.body.firstChild);
            }
            return resp;
        }).catch(function() {
            addMessage(cfg.welcome, 'bot');
        });
    };

    var build = function() {
        var reduced = window.matchMedia
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        els.fab = el('button', 'lh-fab');
        els.fab.type = 'button';
        els.fab.setAttribute('aria-label', cfg.openlabel);
        els.fab.setAttribute('aria-expanded', 'false');
        if (cfg.iconurl) {
            var img = document.createElement('img');
            img.src = cfg.iconurl;
            img.alt = '';
            img.className = 'lh-fab-img';
            els.fab.appendChild(img);
        } else {
            els.fab.innerHTML = '<svg viewBox="0 0 24 24" width="24" height="24" fill="none"'
                + ' stroke="currentColor" stroke-width="2" stroke-linecap="round"'
                + ' stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0'
                + ' 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';
        }
        if (!reduced) {
            els.fab.classList.add('lh-blink');
        }

        els.panel = el('div', 'lh-panel');
        els.panel.setAttribute('role', 'dialog');
        els.panel.setAttribute('aria-label', cfg.title);
        els.panel.style.display = 'none';

        var header = el('div', 'lh-header');
        header.appendChild(el('span', 'lh-title', cfg.title));
        if (cfg.escalatebtn && cfg.escalationon) {
            var escbtn = el('button', 'lh-esc', cfg.escalatebtn);
            escbtn.type = 'button';
            escbtn.addEventListener('click', requestEscalation);
            header.appendChild(escbtn);
        }
        var closebtn = el('button', 'lh-close');
        closebtn.type = 'button';
        closebtn.setAttribute('aria-label', cfg.closelabel);
        closebtn.innerHTML = '&times;';
        closebtn.addEventListener('click', function() {
            setOpen(false);
        });
        header.appendChild(closebtn);

        els.body = el('div', 'lh-body');

        var footer = el('div', 'lh-footer');
        els.input = el('textarea', 'lh-input');
        els.input.setAttribute('rows', '1');
        els.input.setAttribute('maxlength', String(cfg.maxchars));
        els.input.setAttribute('placeholder', cfg.placeholder);
        els.input.addEventListener('input', updateCounter);
        els.input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                send();
            }
        });
        els.counter = el('span', 'lh-counter', String(cfg.maxchars));
        els.sendbtn = el('button', 'lh-send', cfg.sendlabel);
        els.sendbtn.type = 'button';
        els.sendbtn.addEventListener('click', send);

        footer.appendChild(els.input);
        footer.appendChild(els.counter);
        footer.appendChild(els.sendbtn);

        els.panel.appendChild(header);
        els.panel.appendChild(els.body);
        els.panel.appendChild(footer);

        els.fab.addEventListener('click', function() {
            setOpen(closed);
        });

        document.body.appendChild(els.panel);
        document.body.appendChild(els.fab);

        loadConversation();

        try {
            if (!window.sessionStorage.getItem('local_helpmate_opened')) {
                window.sessionStorage.setItem('local_helpmate_opened', '1');
                window.setTimeout(function() {
                    setOpen(true);
                }, 600);
            }
        } catch (e) {
            closed = true;
        }
    };

    var init = function(config) {
        cfg = config || {};
        if (document.getElementById('lh-loaded')) {
            return;
        }
        if (!cfg.usethemecolor && cfg.accent) {
            document.documentElement.style.setProperty('--lh-accent', cfg.accent);
        }
        var flag = el('span');
        flag.id = 'lh-loaded';
        flag.style.display = 'none';
        document.body.appendChild(flag);
        build();
    };

    return {init: init};
});
