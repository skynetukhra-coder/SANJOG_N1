/**
 * SANJOG 2.0 - Interactive AI Help Desk & Query Assistant (2026)
 * Handles floating trigger, category triage, instant query responses,
 * case tracking guidance, and GIGW 3.0 accessible conversation logs.
 */
(function() {
    'use strict';

    function initAssistant() {
        var container = document.getElementById('sanjogAssistantContainer');
        var toggleBtn = document.getElementById('sanjogAssistantToggle');
        var chatWindow = document.getElementById('sanjogAssistantWindow');
        var closeBtn = document.getElementById('sanjogAssistantClose');
        var clearBtn = document.getElementById('sanjogAssistantClear');
        var restartBtn = document.getElementById('sanjogAssistantRestart');
        var queryForm = document.getElementById('assistantQueryForm');
        var queryInput = document.getElementById('assistantQueryInput');
        var messagesList = document.getElementById('assistantMessagesList');
        var mainMenuGrid = document.getElementById('assistantMainMenuGrid');

        // Resolve application base path reliably across localhost environments
        var BASEPATH = window.SANJOG_BASE_URL || (function() {
            var pathParts = window.location.pathname.split('/').filter(Boolean);
            var rootSegment = pathParts.length > 0 ? pathParts[0] : '';
            return window.location.origin + '/' + rootSegment + (rootSegment ? '/' : '');
        })();

        if (!toggleBtn || !chatWindow) return;

        var isToggling = false;

        function isAssistantOpen() {
            return chatWindow.classList.contains('is-open') || chatWindow.style.display === 'flex';
        }

        function openAssistant() {
            chatWindow.classList.add('is-open');
            chatWindow.style.display = 'flex';
            toggleBtn.setAttribute('aria-expanded', 'true');
            toggleBtn.classList.add('active');
            if (queryInput) {
                setTimeout(function() { queryInput.focus(); }, 150);
            }
            scrollToBottom();
        }

        function closeAssistant() {
            chatWindow.classList.remove('is-open');
            chatWindow.style.display = 'none';
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.classList.remove('active');
        }

        function toggleAssistant() {
            if (isToggling) return;
            isToggling = true;
            setTimeout(function() { isToggling = false; }, 250);

            if (isAssistantOpen()) {
                closeAssistant();
            } else {
                openAssistant();
            }
        }

        // Expose globally for instant button access
        window.toggleSanjogAssistant = toggleAssistant;
        window.openSanjogAssistant = openAssistant;
        window.closeSanjogAssistant = closeAssistant;

        // Toggle Open / Close
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleAssistant();
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                closeAssistant();
            });
        }

        // Close when clicking outside chat window
        document.addEventListener('click', function(e) {
            if (isAssistantOpen()) {
                if (container && !container.contains(e.target)) {
                    closeAssistant();
                }
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isAssistantOpen()) {
                closeAssistant();
            }
        });

        function scrollToBottom() {
            if (messagesList) {
                messagesList.scrollTop = messagesList.scrollHeight;
            }
        }

        function getTimeStamp() {
            var now = new Date();
            var hours = now.getHours();
            var minutes = now.getMinutes();
            var ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            return hours + ':' + minutes + ' ' + ampm;
        }

        function appendUserMessage(text) {
            var msgDiv = document.createElement('div');
            msgDiv.className = 'assistant-msg user';
            msgDiv.innerHTML = 
                '<div class="assistant-msg-bubble user">' + escapeHtml(text) + '</div>' +
                '<span class="assistant-msg-time">' + getTimeStamp() + '</span>';
            messagesList.appendChild(msgDiv);
            scrollToBottom();
        }

        function appendBotMessage(htmlContent, badgeText, responseMeta, originalQuery) {
            badgeText = badgeText || 'Official Advisory';
            var msgDiv = document.createElement('div');
            msgDiv.className = 'assistant-msg bot';

            var extraHtml = '';
            if (responseMeta) {
                if (Array.isArray(responseMeta.menu_items) && responseMeta.menu_items.length) {
                    extraHtml += '<div class="assistant-submenu-list" style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">';
                    responseMeta.menu_items.forEach(function(item) {
                        var qAttr = escapeHtml(item.query || '');
                        var tAttr = escapeHtml(item.title || '');
                        extraHtml += '<button type="button" class="assistant-chip assistant-submenu-btn" data-query="' + qAttr + '" data-title="' + tAttr + '" style="text-align:left; justify-content:space-between; display:flex; align-items:center; width:100%;">' +
                            '<span><i class="fa ' + escapeHtml(item.icon || 'fa-angle-right') + '"></i> <strong>' + tAttr + '</strong>' +
                            (item.desc ? '<br/><small style="opacity:0.8; font-weight:400;">' + escapeHtml(item.desc) + '</small>' : '') +
                            '</span><i class="fa fa-chevron-right"></i></button>';
                    });
                    extraHtml += '</div>';
                }
                if (Array.isArray(responseMeta.action_links) && responseMeta.action_links.length) {
                    extraHtml += '<div style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">';
                    responseMeta.action_links.forEach(function(link) {
                        extraHtml += '<a href="' + escapeHtml(link.url || '#') + '" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="text-align:left; background:#1e40af; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none;">' +
                            '<i class="fa ' + escapeHtml(link.icon || 'fa-external-link') + '"></i> ' + escapeHtml(link.title || 'Open Link') + ' &raquo;</a>';
                    });
                    extraHtml += '</div>';
                }
                if (Array.isArray(responseMeta.suggestions) && responseMeta.suggestions.length) {
                    extraHtml += '<div style="display:flex; flex-wrap:wrap; gap:5px; margin-top:10px;">';
                    responseMeta.suggestions.forEach(function(sug) {
                        var sEsc = escapeHtml(sug);
                        extraHtml += '<button type="button" class="assistant-chip assistant-sug-btn" data-query="' + sEsc + '">' + sEsc + '</button>';
                    });
                    extraHtml += '</div>';
                }
                if (originalQuery && responseMeta.type !== 'main_menu') {
                    extraHtml += '<div class="assistant-feedback-bar" style="margin-top:8px; padding-top:6px; border-top:1px solid #e2e8f0; display:flex; align-items:center; gap:8px; font-size:11px; color:#64748b;">' +
                        '<span>Was this helpful?</span>' +
                        '<button type="button" class="assistant-fb-btn" data-helpful="1" data-query="' + escapeHtml(originalQuery) + '" data-source="' + escapeHtml(responseMeta.source || '') + '" style="border:1px solid #cbd5e1; background:#fff; border-radius:4px; padding:1px 7px; cursor:pointer;">&#128077; Yes</button>' +
                        '<button type="button" class="assistant-fb-btn" data-helpful="0" data-query="' + escapeHtml(originalQuery) + '" data-source="' + escapeHtml(responseMeta.source || '') + '" style="border:1px solid #cbd5e1; background:#fff; border-radius:4px; padding:1px 7px; cursor:pointer;">&#128078; No</button>' +
                        '</div>';
                }
            }

            msgDiv.innerHTML =
                '<div class="assistant-msg-header">' +
                    '<span class="assistant-avatar-sm bot"><i class="fa fa-shield"></i></span>' +
                    '<span class="assistant-author-name">SANJOG Assistant</span>' +
                    '<span class="assistant-wing-badge">' + escapeHtml(badgeText) + '</span>' +
                '</div>' +
                '<div class="assistant-msg-bubble">' + htmlContent + extraHtml + '</div>' +
                '<span class="assistant-msg-time">' + getTimeStamp() + '</span>';

            msgDiv.querySelectorAll('.assistant-submenu-btn, .assistant-sug-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    sendAssistantQuery(this.getAttribute('data-query'), this.getAttribute('data-title') || this.getAttribute('data-query'));
                });
            });
            msgDiv.querySelectorAll('.assistant-fb-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var bar = this.parentNode;
                    submitAssistantFeedback(
                        this.getAttribute('data-query'),
                        parseInt(this.getAttribute('data-helpful'), 10),
                        this.getAttribute('data-source'),
                        bar
                    );
                });
            });

            messagesList.appendChild(msgDiv);
            scrollToBottom();
        }

        function showTypingIndicator(callback) {
            var typingDiv = document.createElement('div');
            typingDiv.className = 'assistant-msg bot assistant-typing-indicator';
            typingDiv.id = 'assistantTypingIndicator';
            typingDiv.innerHTML = 
                '<div class="assistant-msg-bubble" style="padding:10px 16px; display:inline-flex; gap:4px; align-items:center;">' +
                    '<span class="pulse-dot" style="width:8px; height:8px; background:#2563eb; border-radius:50%; display:inline-block;"></span>' +
                    '<span style="font-size:12px; color:#64748b; font-style:italic; margin-left:6px;">Retrieving advisory...</span>' +
                '</div>';
            messagesList.appendChild(typingDiv);
            scrollToBottom();

            setTimeout(function() {
                var el = document.getElementById('assistantTypingIndicator');
                if (el) el.remove();
                if (typeof callback === 'function') callback();
            }, 350);
        }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }

        function getCsrfToken() {
            var tokenName = window.SANJOG_CSRF_NAME || 'aegwbtk';
            var cookieName = window.SANJOG_CSRF_COOKIE || 'agwb_aegwbcsrf';
            var val = (typeof window.sanjogGetCookie === 'function' ? window.sanjogGetCookie(cookieName) : '') || window.SANJOG_CSRF_HASH || '';
            return { name: tokenName, value: val };
        }

        function submitAssistantFeedback(query, helpful, source, barEl) {
            var csrf = getCsrfToken();
            var params = new URLSearchParams();
            params.append('query', query || '');
            params.append('helpful', helpful === 1 ? '1' : '0');
            params.append('source', source || '');
            if (csrf.value) {
                params.append(csrf.name, csrf.value);
            }
            fetch(BASEPATH + 'ajax/assistant_feedback', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                credentials: 'same-origin',
                body: params.toString()
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data && data.csrf_hash) {
                    window.SANJOG_CSRF_HASH = data.csrf_hash;
                }
                if (barEl) {
                    barEl.innerHTML = '<span style="color:#059669;"><i class="fa fa-check"></i> Feedback recorded. Thank you!</span>';
                }
            }).catch(function() {
                if (barEl) {
                    barEl.innerHTML = '<span>Thank you for your feedback.</span>';
                }
            });
        }

        // Global functions for inline onclick handlers
        window.selectAssistantCategory = function(category, title) {
            var map = {
                pension: 'MENU_PENSION',
                fund: 'MENU_FUND',
                accounts: 'MENU_ACCOUNTS',
                administration: 'MENU_ADMINISTRATION'
            };
            sendAssistantQuery(map[category] || category, title || category);
        };

        window.sendAssistantQuery = function(query, title) {
            appendUserMessage(title || query);
            queryServerAssistant(query);
        };

        window.handleAssistantSubmit = function(e) {
            if (e) e.preventDefault();
            var text = (queryInput ? queryInput.value : '').trim();
            if (!text) return false;

            queryInput.value = '';
            appendUserMessage(text);
            queryServerAssistant(text);

            return false;
        };

        function queryServerAssistant(query) {
            var typingDiv = document.createElement('div');
            typingDiv.className = 'assistant-msg bot assistant-typing-indicator';
            typingDiv.innerHTML =
                '<div class="assistant-msg-bubble" style="padding:10px 16px; display:inline-flex; gap:4px; align-items:center;">' +
                    '<span class="pulse-dot" style="width:8px; height:8px; background:#2563eb; border-radius:50%; display:inline-block;"></span>' +
                    '<span style="font-size:12px; color:#64748b; font-style:italic; margin-left:6px;">Retrieving advisory...</span>' +
                '</div>';
            messagesList.appendChild(typingDiv);
            scrollToBottom();

            var csrf = getCsrfToken();
            var params = new URLSearchParams();
            params.append('query', query);
            if (csrf.value) {
                params.append(csrf.name, csrf.value);
            }

            fetch(BASEPATH + 'ajax/query_assistant', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                credentials: 'same-origin',
                body: params.toString()
            }).then(function(res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            }).then(function(data) {
                if (typingDiv && typingDiv.parentNode) typingDiv.remove();
                if (data && data.csrf_hash) {
                    window.SANJOG_CSRF_HASH = data.csrf_hash;
                }
                if (data && data.success && data.reply) {
                    var badge = data.source || (data.wing ? data.wing.toUpperCase() : 'Official Advisory');
                    appendBotMessage(data.reply, badge, data, query);
                } else {
                    handleFallbackLocal(query);
                }
            }).catch(function() {
                if (typingDiv && typingDiv.parentNode) typingDiv.remove();
                handleFallbackLocal(query);
            });
        }

        function handleFallbackLocal(query) {
            var q = (query || '').toLowerCase();
            var responseHtml = '';
            var badge = 'Offline Advisory';

            if (q.indexOf('pension') !== -1 || q.indexOf('ppo') !== -1 || q.indexOf('gratuity') !== -1) {
                badge = 'Pension Desk';
                responseHtml = 'You can track pension cases or download your PPO on the Pension Portal.<br/><br/>' +
                    '<a href="' + BASEPATH + 'pension/final_payment_cases" class="btn btn-primary btn-sm" style="background:#2563eb; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;">Track Pension Case &raquo;</a>';
            } else if (q.indexOf('gpf') !== -1 || q.indexOf('fund') !== -1 || q.indexOf('interest') !== -1) {
                badge = 'GPF Desk';
                responseHtml = 'Subscribers can log in with GPF series, account number, and DOB to download statements.<br/><br/>' +
                    '<a href="' + BASEPATH + 'subs/login" class="btn btn-primary btn-sm" style="background:#0284c7; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;">GPF Subscriber Login &raquo;</a>';
            } else {
                responseHtml = 'Unable to reach the assistant server right now. Please try again or visit the Helpdesk / <a href="https://e-hrms.gov.in" target="_blank" rel="noopener">e-HRMS 2.0</a>.';
            }
            appendBotMessage(responseHtml, badge);
        }

        // Clear Conversation
        if (clearBtn) {
            clearBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (messagesList) {
                    messagesList.innerHTML = 
                        '<div class="assistant-msg bot">' +
                            '<div class="assistant-msg-header">' +
                                '<span class="assistant-avatar-sm bot"><i class="fa fa-shield"></i></span>' +
                                '<span class="assistant-author-name">SANJOG Assistant</span>' +
                                '<span class="assistant-wing-badge">Official Advisory</span>' +
                            '</div>' +
                            '<div class="assistant-msg-bubble">' +
                                'Conversation cleared. Namaskar! Welcome to the <strong>SANJOG AI Help Desk</strong>.<br/><br/>' +
                                'Please choose a category below or type your query:' +
                            '</div>' +
                            '<span class="assistant-msg-time">' + getTimeStamp() + '</span>' +
                        '</div>';
                    if (mainMenuGrid) {
                        messagesList.appendChild(mainMenuGrid);
                    }
                }
            });
        }

        // Restart to Category Menu
        if (restartBtn) {
            restartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                appendBotMessage('Here are the main assistance wings. Please select your area of concern:', 'Main Menu');
                if (mainMenuGrid) {
                    var clone = mainMenuGrid.cloneNode(true);
                    messagesList.appendChild(clone);
                    scrollToBottom();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAssistant);
    } else {
        initAssistant();
    }
})();
