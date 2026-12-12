(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var colorInput = document.getElementById('tf_chat_primary_color');
        var colorPreview = document.querySelector('[data-tf-color-preview]');

        if (colorInput && colorPreview) {
            colorInput.addEventListener('input', function () {
                colorPreview.textContent = colorInput.value.toUpperCase();
            });
        }

        document.querySelectorAll('[data-tf-toggle-target]').forEach(function (selectEl) {
            var targetId = selectEl.getAttribute('data-tf-toggle-target');
            var target = document.getElementById(targetId);

            if (!target) {
                return;
            }

            var sync = function () {
                target.classList.toggle('tf-hidden', selectEl.value === 'all');
            };

            selectEl.addEventListener('change', sync);
            sync();
        });

        document.querySelectorAll('[data-tf-auth-select]').forEach(function (authSelect) {
            var syncAuth = function () {
                var value = authSelect.value;
                document.querySelectorAll('[data-tf-auth-panel]').forEach(function (panel) {
                    var type = panel.getAttribute('data-tf-auth-panel');
                    panel.classList.toggle('tf-hidden', type !== value);
                });
            };

            authSelect.addEventListener('change', syncAuth);
            syncAuth();
        });

        document.querySelectorAll('form[data-tf-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                var message = form.getAttribute('data-tf-confirm');
                if (message && !window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll('[data-tf-copy]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var selector = btn.getAttribute('data-tf-copy');
                var source = document.querySelector(selector);
                if (!source) {
                    return;
                }

                var text = source.textContent.trim();
                var label = btn.querySelector('span');

                var done = function () {
                    if (!label || typeof tameshkflowAdmin === 'undefined') {
                        return;
                    }
                    label.textContent = tameshkflowAdmin.copiedText;
                    setTimeout(function () {
                        label.textContent = tameshkflowAdmin.copyText;
                    }, 1600);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(done);
                } else {
                    var temp = document.createElement('textarea');
                    temp.value = text;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    document.body.removeChild(temp);
                    done();
                }
            });
        });

        document.querySelectorAll('[data-tf-dismiss]').forEach(function (closeBtn) {
            closeBtn.addEventListener('click', function () {
                var alertBox = closeBtn.closest('[data-tf-alert]');
                if (alertBox) {
                    alertBox.remove();
                }
            });
        });

        document.querySelectorAll('[data-tf-require-target]').forEach(function (checkbox) {
            var targetId = checkbox.getAttribute('data-tf-require-target');
            var target = document.getElementById(targetId);
            var indicator = document.querySelector('[data-tf-req-indicator="' + targetId + '"]');

            if (!target) {
                return;
            }

            var syncRequired = function () {
                var on = checkbox.checked;
                target.required = on;
                if (indicator) {
                    indicator.classList.toggle('tf-hidden', !on);
                }
            };

            checkbox.addEventListener('change', function () {
                syncRequired();
                if (checkbox.checked && !target.value.trim()) {
                    target.focus();
                }
            });
            syncRequired();
        });

        document.querySelectorAll('[data-tf-mode-select]').forEach(function (modeSelect) {
            var syncMode = function () {
                var val = modeSelect.value;
                document.querySelectorAll('[data-tf-mode-panel]').forEach(function (panel) {
                    panel.classList.toggle('tf-hidden', panel.getAttribute('data-tf-mode-panel') !== val);
                });
            };

            modeSelect.addEventListener('change', syncMode);
            syncMode();
        });

        document.querySelectorAll('[data-tf-provider-select]').forEach(function (providerSelect) {
            var enabledCheckbox = document.getElementById('tf_chat_enabled');
            var syncProvider = function () {
                var provider = providerSelect.value;
                var modeSelect = document.getElementById('tf_chat_widget_mode');
                if (provider === 'local_openai' && modeSelect && modeSelect.value !== 'native') {
                    modeSelect.value = 'native';
                    modeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                }
                document.querySelectorAll('[data-tf-provider-panel]').forEach(function (panel) {
                    panel.classList.toggle('tf-hidden', panel.getAttribute('data-tf-provider-panel') !== provider);
                });
                var enabled = !!(enabledCheckbox && enabledCheckbox.checked);
                var baseUrl = document.getElementById('tf_chat_base_url');
                var webhookUrl = document.getElementById('tf_chat_webhook_url');
                if (baseUrl) { baseUrl.required = enabled && provider === 'local_openai'; }
                if (webhookUrl) { webhookUrl.required = enabled && provider === 'webhook'; }
            };
            providerSelect.addEventListener('change', syncProvider);
            if (enabledCheckbox) { enabledCheckbox.addEventListener('change', syncProvider); }
            syncProvider();
        });

        var allDropdowns = [];

        function closeAllDropdowns(except) {
            allDropdowns.forEach(function (dd) {
                if (dd !== except) {
                    dd.classList.remove('is-open');
                    var btn = dd.querySelector('.tf-dropdown-trigger');
                    if (btn) {
                        btn.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        }

        function createChevronSvg() {
            var ns = 'http://www.w3.org/2000/svg';
            var svg = document.createElementNS(ns, 'svg');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('stroke', 'currentColor');
            svg.setAttribute('stroke-width', '2');
            svg.setAttribute('stroke-linecap', 'round');
            svg.setAttribute('stroke-linejoin', 'round');
            svg.setAttribute('class', 'tf-dropdown-chevron');
            var path = document.createElementNS(ns, 'path');
            path.setAttribute('d', 'M6 9l6 6l6 -6');
            svg.appendChild(path);
            return svg;
        }

        function createCheckSvg() {
            var ns = 'http://www.w3.org/2000/svg';
            var svg = document.createElementNS(ns, 'svg');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('stroke', 'currentColor');
            svg.setAttribute('stroke-width', '2.2');
            svg.setAttribute('stroke-linecap', 'round');
            svg.setAttribute('stroke-linejoin', 'round');
            svg.setAttribute('class', 'tf-dropdown-check');
            var path = document.createElementNS(ns, 'path');
            path.setAttribute('d', 'M5 12l5 5l10 -10');
            svg.appendChild(path);
            return svg;
        }

        document.querySelectorAll('.tf-wrap select.tf-select:not([multiple])').forEach(function (selectEl) {
            var wrapper = document.createElement('div');
            wrapper.className = 'tf-dropdown';
            if (selectEl.classList.contains('tf-ltr')) {
                wrapper.classList.add('tf-ltr');
            }

            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'tf-dropdown-trigger';
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');

            var labelSpan = document.createElement('span');
            labelSpan.className = 'tf-dropdown-label';
            trigger.appendChild(labelSpan);
            trigger.appendChild(createChevronSvg());

            var menu = document.createElement('div');
            menu.className = 'tf-dropdown-menu';
            menu.setAttribute('role', 'listbox');

            var optionButtons = [];

            function addOptionButton(opt) {
                var optBtn = document.createElement('button');
                optBtn.type = 'button';
                optBtn.className = 'tf-dropdown-option';
                optBtn.setAttribute('role', 'option');
                optBtn.setAttribute('data-value', opt.value);
                optBtn.disabled = opt.disabled;

                var textSpan = document.createElement('span');
                textSpan.textContent = opt.textContent;
                optBtn.appendChild(textSpan);

                optBtn.addEventListener('click', function () {
                    if (opt.disabled) {
                        return;
                    }
                    selectEl.value = opt.value;
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    syncSelection();
                    closeAllDropdowns(null);
                    trigger.focus();
                });

                menu.appendChild(optBtn);
                optionButtons.push(optBtn);
            }

            Array.prototype.slice.call(selectEl.children).forEach(function (child) {
                if (child.tagName === 'OPTGROUP') {
                    var groupEl = document.createElement('div');
                    groupEl.className = 'tf-dropdown-group';
                    groupEl.textContent = child.label;
                    menu.appendChild(groupEl);
                    Array.prototype.slice.call(child.children).forEach(addOptionButton);
                } else if (child.tagName === 'OPTION') {
                    addOptionButton(child);
                }
            });

            function syncSelection() {
                var selectedOpt = selectEl.options[selectEl.selectedIndex];
                labelSpan.textContent = selectedOpt ? selectedOpt.textContent : '';

                optionButtons.forEach(function (btn) {
                    var isSelected = btn.getAttribute('data-value') === selectEl.value;
                    btn.classList.toggle('is-selected', isSelected);
                    btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    var existingCheck = btn.querySelector('.tf-dropdown-check');
                    if (isSelected && !existingCheck) {
                        btn.appendChild(createCheckSvg());
                    } else if (!isSelected && existingCheck) {
                        existingCheck.remove();
                    }
                });
            }

            trigger.addEventListener('click', function (event) {
                event.stopPropagation();
                var opening = !wrapper.classList.contains('is-open');
                closeAllDropdowns(opening ? wrapper : null);
                wrapper.classList.toggle('is-open', opening);
                trigger.setAttribute('aria-expanded', opening ? 'true' : 'false');
            });

            trigger.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeAllDropdowns(null);
                }
            });

            selectEl.parentNode.insertBefore(wrapper, selectEl);
            wrapper.appendChild(selectEl);
            selectEl.classList.add('tf-dropdown-native');
            selectEl.setAttribute('aria-hidden', 'true');
            selectEl.tabIndex = -1;

            if (selectEl.id) {
                var linkedLabel = document.querySelector('label[for="' + selectEl.id + '"]');
                if (linkedLabel) {
                    linkedLabel.addEventListener('click', function (event) {
                        event.preventDefault();
                        trigger.focus();
                        trigger.click();
                    });
                }
            }
            wrapper.appendChild(trigger);
            wrapper.appendChild(menu);

            syncSelection();
            allDropdowns.push(wrapper);
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.tf-dropdown')) {
                closeAllDropdowns(null);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAllDropdowns(null);
            }
        });
    });
})();