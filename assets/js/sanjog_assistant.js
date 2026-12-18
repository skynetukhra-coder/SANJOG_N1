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
        var sendBtn = document.getElementById('assistantSendBtn');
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
        var justOpenedViaApi = false;
        var conversationHistory = [];
        var quickSuggestionsEl = document.getElementById('assistantQuickSuggestions');

        function isAssistantOpen() {
            return chatWindow.classList.contains('is-open') || chatWindow.style.display === 'flex';
        }

        function openAssistant(e) {
            if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
            justOpenedViaApi = true;
            setTimeout(function() { justOpenedViaApi = false; }, 100);
            chatWindow.classList.add('is-open');
            chatWindow.style.display = 'flex';
            toggleBtn.setAttribute('aria-expanded', 'true');
            toggleBtn.classList.add('active');
            if (queryInput) {
                setTimeout(function() { queryInput.focus(); }, 120);
            }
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
            if (justOpenedViaApi) return;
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

        function scrollToMessageTop(el) {
            if (!messagesList || !el) return;
            var snap = function() {
                var listRect = messagesList.getBoundingClientRect();
                var elRect = el.getBoundingClientRect();
                var delta = elRect.top - listRect.top;
                messagesList.scrollTop = Math.max(0, messagesList.scrollTop + delta - 12);
            };
            requestAnimationFrame(function() {
                snap();
                setTimeout(snap, 40);
            });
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
            scrollToMessageTop(msgDiv);
            return msgDiv;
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
                    extraHtml += '<div class="assistant-action-links">';
                    responseMeta.action_links.forEach(function(link) {
                        var rawUrl = String((link && link.url) || '').trim();
                        var safeHref = /^(?:https?:\/\/|mailto:|\/(?!\/)|#)/i.test(rawUrl) ? escapeHtml(rawUrl) : '#';
                        extraHtml += '<a href="' + safeHref + '" target="_blank" rel="noopener noreferrer" class="assistant-action-link">' +
                            '<i class="fa ' + escapeHtml(link.icon || 'fa-external-link') + '"></i> <span>' + escapeHtml(link.title || 'Open Link') + '</span> <i class="fa fa-angle-double-right"></i></a>';
                    });
                    extraHtml += '</div>';
                }
                if (Array.isArray(responseMeta.suggestions) && responseMeta.suggestions.length) {
                    extraHtml += '<div class="assistant-suggestions-row">';
                    responseMeta.suggestions.forEach(function(sug) {
                        var sEsc = escapeHtml(sug);
                        extraHtml += '<button type="button" class="assistant-chip assistant-sug-btn" data-query="' + sEsc + '">' + sEsc + '</button>';
                    });
                    extraHtml += '</div>';
                }
                if (originalQuery && responseMeta.type !== 'main_menu') {
                    extraHtml += '<div class="assistant-feedback-bar">' +
                        '<span>Was this helpful?</span>' +
                        '<button type="button" class="assistant-fb-btn" data-helpful="1" data-query="' + escapeHtml(originalQuery) + '" data-source="' + escapeHtml(responseMeta.source || '') + '"><i class="fa fa-thumbs-o-up"></i> Yes</button>' +
                        '<button type="button" class="assistant-fb-btn" data-helpful="0" data-query="' + escapeHtml(originalQuery) + '" data-source="' + escapeHtml(responseMeta.source || '') + '"><i class="fa fa-thumbs-o-down"></i> No</button>' +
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
            scrollToMessageTop(msgDiv);
            return msgDiv;
        }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }

        function getCsrfToken() {
            var tokenName = window.SANJOG_CSRF_NAME || 'aegwbtk';
            var cookieName = window.SANJOG_CSRF_COOKIE || 'agwb_aegwbcsrf';
            var val = (typeof window.sanjogGetCsrfToken === 'function' ? window.sanjogGetCsrfToken() : ((typeof window.sanjogGetCookie === 'function' ? window.sanjogGetCookie(cookieName) : '') || window.SANJOG_CSRF_HASH || ''));
            return { name: tokenName, value: val };
        }
        function syncCsrfFromResponse(res, data) {
            var hash = (data && data.csrf_hash) || (res && res.headers && typeof res.headers.get === 'function' ? res.headers.get('X-CSRF-Hash') : '');
            if (hash) {
                if (typeof window.sanjogUpdateCsrf === 'function') {
                    window.sanjogUpdateCsrf(hash);
                } else {
                    window.SANJOG_CSRF_HASH = hash;
                }
            }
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
            }).then(function(r) {
                syncCsrfFromResponse(r, null);
                if (!r.ok) {
                    throw new Error('HTTP ' + r.status);
                }
                return r.json().then(function(data) {
                    syncCsrfFromResponse(r, data);
                    return data;
                });
            }).then(function(data) {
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

        var lastSubmitStamp = 0;
        var lastSubmitText = '';

        window.handleAssistantSubmit = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            var text = (queryInput ? queryInput.value : '').trim();
            if (!text) return false;

            var now = Date.now();
            if (text === lastSubmitText && (now - lastSubmitStamp) < 250) {
                return false;
            }
            lastSubmitStamp = now;
            lastSubmitText = text;

            queryInput.value = '';
            appendUserMessage(text);
            queryServerAssistant(text);

            return false;
        };

        if (queryForm) {
            queryForm.addEventListener('submit', window.handleAssistantSubmit);
        }
        if (sendBtn) {
            sendBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                window.handleAssistantSubmit(e);
            });
        }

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
            if (conversationHistory.length > 0) {
                params.append('history', JSON.stringify(conversationHistory.slice(-6)));
            }
            if (csrf.value) {
                params.append(csrf.name, csrf.value);
            }

            fetch(BASEPATH + 'ajax/query_assistant', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                credentials: 'same-origin',
                body: params.toString()
            }).then(function(res) {
                syncCsrfFromResponse(res, null);
                if (res.status === 429) {
                    return res.json().then(function(d) {
                        syncCsrfFromResponse(res, d);
                        d._rateLimited = true;
                        return d;
                    }).catch(function() {
                        return { _rateLimited: true, reply: 'Too many requests in a short time. Please wait a minute before trying again.' };
                    });
                }
                if (res.status === 403) {
                    return { _csrfError: true };
                }
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json().then(function(d) {
                    syncCsrfFromResponse(res, d);
                    return d;
                });
            }).then(function(data) {
                if (typingDiv && typingDiv.parentNode) typingDiv.remove();
                if (data && data._csrfError) {
                    appendBotMessage('Your browser security token expired due to inactivity or another open tab. Please refresh this page once and try again.', 'Session Refresh Needed', null, null);
                    return;
                }
                if (data && data._rateLimited && data.reply) {
                    appendBotMessage(escapeHtml(data.reply), 'Rate Limit', data, query);
                    return;
                }
                if (data && data.success && data.reply) {
                    if (query && query.indexOf('MENU_') !== 0 && query !== 'MAIN_MENU') {
                        conversationHistory.push({ role: 'user', content: String(query).slice(0, 300) });
                        var plainReply = '';
                        if (typeof DOMParser !== 'undefined') {
                            var parsed = new DOMParser().parseFromString(String(data.reply), 'text/html');
                            plainReply = (parsed.body && (parsed.body.textContent || parsed.body.innerText) || '').trim();
                        } else {
                            plainReply = String(data.reply).replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
                        }
                        conversationHistory.push({ role: 'assistant', content: plainReply.slice(0, 400) });
                        if (conversationHistory.length > 8) conversationHistory = conversationHistory.slice(-6);
                    }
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
                conversationHistory = [];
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
                    if (quickSuggestionsEl) {
                        messagesList.appendChild(quickSuggestionsEl);
                    }
                    messagesList.scrollTop = 0;
                }
            });
        }

        // Restart to Category Menu
        if (restartBtn) {
            restartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var botMsg = appendBotMessage('Here are the main assistance wings. Please select your area of concern:', 'Main Menu');
                if (mainMenuGrid) {
                    var clone = mainMenuGrid.cloneNode(true);
                    clone.removeAttribute('id');
                    messagesList.appendChild(clone);
                    scrollToMessageTop(botMsg);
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
