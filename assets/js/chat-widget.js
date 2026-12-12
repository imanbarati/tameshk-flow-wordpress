(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var root = document.querySelector('[data-tf-chat-root]');
        if (!root || typeof tameshkflowChat === 'undefined') {
            return;
        }

        var panel = root.querySelector('.tf-chat-panel');
        var toggleBtn = root.querySelector('[data-tf-chat-toggle]');
        var closeBtn = root.querySelector('[data-tf-chat-close]');
        var embedFrame = root.querySelector('[data-tf-embed-src]');
        var iframeWrap = root.querySelector('[data-tf-iframe-wrap]');

        function parseRgb(color) {
            if (!color || color === 'transparent' || color === 'rgba(0, 0, 0, 0)') {
                return null;
            }
            var match = color.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)(?:\s*,\s*([\d.]+))?\s*\)/i);
            if (!match) {
                return null;
            }
            if (typeof match[4] !== 'undefined' && parseFloat(match[4]) === 0) {
                return null;
            }
            return [parseInt(match[1], 10), parseInt(match[2], 10), parseInt(match[3], 10)];
        }

        function resolveTheme() {
            var setting = tameshkflowChat.theme || 'auto';
            if (setting === 'light' || setting === 'dark') {
                return setting;
            }

            var rgb = parseRgb(window.getComputedStyle(document.body).backgroundColor)
                || parseRgb(window.getComputedStyle(document.documentElement).backgroundColor);

            if (!rgb) {
                return 'light';
            }

            var luminance = (0.299 * rgb[0] + 0.587 * rgb[1] + 0.114 * rgb[2]) / 255;
            return luminance < 0.45 ? 'dark' : 'light';
        }

        function buildEmbedUrl(baseUrl) {
            var theme = resolveTheme();
            try {
                var parsed = new URL(baseUrl, window.location.href);
                parsed.searchParams.set('theme', theme);
                return parsed.toString();
            } catch (e) {
                var sep = baseUrl.indexOf('?') === -1 ? '?' : '&';
                return baseUrl + sep + 'theme=' + theme;
            }
        }

        if (embedFrame && iframeWrap) {
            embedFrame.addEventListener('load', function () {
                iframeWrap.classList.add('is-loaded');
            });
        }

        function setOpen(open) {
            root.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');

            if (open && embedFrame && !embedFrame.getAttribute('src')) {
                var targetUrl = embedFrame.getAttribute('data-tf-embed-src');
                if (targetUrl) {
                    embedFrame.setAttribute('src', buildEmbedUrl(targetUrl));
                    setTimeout(function () {
                        if (iframeWrap) {
                            iframeWrap.classList.add('is-loaded');
                        }
                    }, 8000);
                }
            }

            if (open && input) {
                setTimeout(function () {
                    input.focus();
                    messagesEl.scrollTop = messagesEl.scrollHeight;
                }, 150);
            }
        }

        toggleBtn.addEventListener('click', function () {
            setOpen(!root.classList.contains('is-open'));
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
            });
        }

        var resetBtn = root.querySelector('[data-tf-chat-reset]');
        var messagesEl = root.querySelector('[data-tf-chat-messages]');
        var form = root.querySelector('[data-tf-chat-form]');
        var input = root.querySelector('[data-tf-chat-input]');
        var sendBtn = root.querySelector('[data-tf-chat-send]');

        if (!form || !messagesEl || !input || !sendBtn) {
            return;
        }

        var storageKey = tameshkflowChat.storageKey || 'tameshkflow_chat_state';
        var state = loadState();
        var busy = false;

        function generateId() {
            if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                return window.crypto.randomUUID();
            }
            return 'tf_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
        }

        function loadState() {
            try {
                var raw = window.sessionStorage.getItem(storageKey);
                if (raw) {
                    var parsed = JSON.parse(raw);
                    if (parsed && typeof parsed.sessionId === 'string' && Array.isArray(parsed.messages)) {
                        return parsed;
                    }
                }
            } catch (e) {}

            return {
                sessionId: generateId(),
                messages: []
            };
        }

        function saveState() {
            try {
                window.sessionStorage.setItem(storageKey, JSON.stringify({
                    sessionId: state.sessionId,
                    messages: state.messages.slice(-40)
                }));
            } catch (e) {}
        }

        function appendBubble(role, text) {
            var div = document.createElement('div');
            div.className = 'tf-chat-msg tf-chat-msg-' + role;
            div.textContent = text;
            messagesEl.appendChild(div);
            messagesEl.scrollTop = messagesEl.scrollHeight;
            return div;
        }

        function showTyping() {
            var div = document.createElement('div');
            div.className = 'tf-chat-msg tf-chat-msg-bot tf-chat-typing';
            for (var i = 0; i < 3; i++) {
                div.appendChild(document.createElement('span'));
            }
            messagesEl.appendChild(div);
            messagesEl.scrollTop = messagesEl.scrollHeight;
            return div;
        }

        function renderAll() {
            messagesEl.innerHTML = '';
            if (tameshkflowChat.welcomeMessage) {
                appendBubble('bot', tameshkflowChat.welcomeMessage);
            }
            state.messages.forEach(function (item) {
                appendBubble(item.role, item.text);
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (busy) {
                    return;
                }
                state = {
                    sessionId: generateId(),
                    messages: []
                };
                saveState();
                renderAll();
                input.focus();
            });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (busy) {
                return;
            }

            var text = input.value.trim();
            if (!text) {
                return;
            }

            busy = true;
            input.value = '';
            input.disabled = true;
            sendBtn.disabled = true;

            state.messages.push({ role: 'user', text: text });
            saveState();
            appendBubble('user', text);

            var typingEl = showTyping();

            window.fetch(tameshkflowChat.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    chatInput: text,
                    sessionId: state.sessionId,
                    messages: state.messages.slice(-20).map(function (item) { return { role: item.role === 'bot' ? 'assistant' : item.role, content: item.text }; })
                })
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (typingEl && typingEl.parentNode) {
                        typingEl.parentNode.removeChild(typingEl);
                    }

                    if (result.ok && result.data && result.data.reply) {
                        if (result.data.sessionId) {
                            state.sessionId = result.data.sessionId;
                        }
                        state.messages.push({ role: 'bot', text: result.data.reply });
                        saveState();
                        appendBubble('bot', result.data.reply);
                    } else {
                        var errMsg = (result.data && result.data.message) ? result.data.message : tameshkflowChat.errorMessage;
                        appendBubble('error', errMsg);
                    }
                })
                .catch(function () {
                    if (typingEl && typingEl.parentNode) {
                        typingEl.parentNode.removeChild(typingEl);
                    }
                    appendBubble('error', tameshkflowChat.errorMessage);
                })
                .finally(function () {
                    busy = false;
                    input.disabled = false;
                    sendBtn.disabled = false;
                    input.focus();
                });
        });

        renderAll();
    });
})();
