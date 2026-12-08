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

        function appendBotMessage(htmlContent, badgeText) {
            badgeText = badgeText || 'Official Advisory';
            var msgDiv = document.createElement('div');
            msgDiv.className = 'assistant-msg bot';
            msgDiv.innerHTML = 
                '<div class="assistant-msg-header">' +
                    '<span class="assistant-avatar-sm bot"><i class="fa fa-shield"></i></span>' +
                    '<span class="assistant-author-name">SANJOG Assistant</span>' +
                    '<span class="assistant-wing-badge">' + escapeHtml(badgeText) + '</span>' +
                '</div>' +
                '<div class="assistant-msg-bubble">' + htmlContent + '</div>' +
                '<span class="assistant-msg-time">' + getTimeStamp() + '</span>';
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

        // Global functions for inline onclick handlers
        window.selectAssistantCategory = function(category, title) {
            appendUserMessage(title || category);

            showTypingIndicator(function() {
                var responseHtml = '';
                var badge = 'Verified Guidance';

                switch(category) {
                    case 'pension':
                        badge = 'Pension Wing';
                        responseHtml = 
                            '<strong>Pension Services &amp; Settlement Guidance:</strong><br/>' +
                            'Under West Bengal Services (Death-cum-Retirement Benefit) Rules 1971, retirement benefits and qualifying service are settled by DAG (Pension).<br/><br/>' +
                            '<ul style="padding-left:16px; margin:0 0 10px 0; font-size:12.5px; line-height:1.6;">' +
                                '<li><strong>Track Case Status:</strong> Check receipt and dispatch of PPO/GPO/CPO cases.</li>' +
                                '<li><strong>Pensioner Copy:</strong> Download digital authenticated half copy.</li>' +
                                '<li><strong>Facilitation Cell:</strong> Ground Floor, Treasury Buildings, Kolkata.</li>' +
                            '</ul>' +
                            '<div style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">' +
                                '<a href="' + BASEPATH + 'pension/final_payment_cases" class="btn btn-primary btn-sm" style="text-align:left; background:#2563eb; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-search"></i> Track Pension Case Status &raquo;</a>' +
                                '<a href="' + BASEPATH + 'pension/pensioners_copy" class="btn btn-default btn-sm" style="text-align:left; background:#fff; border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-download"></i> Download Pensioner Copy &raquo;</a>' +
                            '</div>';
                        break;

                    case 'fund':
                        badge = 'GPF Fund Wing';
                        responseHtml = 
                            '<strong>General Provident Fund (GPF) Advisory:</strong><br/>' +
                            'The current rate of interest on GPF accumulations for West Bengal State Government employees is <strong>7.1% per annum</strong>.<br/><br/>' +
                            '<ul style="padding-left:16px; margin:0 0 10px 0; font-size:12.5px; line-height:1.6;">' +
                                '<li><strong>Annual Statements:</strong> Download certified e-GPF statements online.</li>' +
                                '<li><strong>Missing Credits:</strong> Register uncredited GPF deductions with treasury schedules.</li>' +
                                '<li><strong>Final Payment:</strong> Apply within 12 months prior to superannuation.</li>' +
                            '</ul>' +
                            '<div style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">' +
                                '<a href="' + BASEPATH + 'subs/login" class="btn btn-primary btn-sm" style="text-align:left; background:#0284c7; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-calculator"></i> GPF Subscriber Login &raquo;</a>' +
                                '<a href="' + BASEPATH + 'agae/page/rates_of_interest" class="btn btn-default btn-sm" style="text-align:left; background:#fff; border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-line-chart"></i> Historical Interest Rates &raquo;</a>' +
                            '</div>' +
                            '<div style="margin-top:8px; font-size:11.5px; color:#64748b;"><i class="fa fa-envelope"></i> Email Help: <a href="mailto:edpfnd-agae-wb@nic.in">edpfnd-agae-wb@nic.in</a></div>';
                        break;

                    case 'accounts':
                        badge = 'Accounts & VLC Wing';
                        responseHtml = 
                            '<strong>State Accounts &amp; Treasury Reconciliation:</strong><br/>' +
                            'The VLC (Voucher Level Computerization) system compiles civil accounts for West Bengal based on treasury submissions and AC/DC bills.<br/><br/>' +
                            '<ul style="padding-left:16px; margin:0 0 10px 0; font-size:12.5px; line-height:1.6;">' +
                                '<li><strong>DDO Schedule Uploads:</strong> Online upload for departmental schedules.</li>' +
                                '<li><strong>Treasury Officers:</strong> View inspection reports, audit matrices &amp; objection slips.</li>' +
                                '<li><strong>Reconciliation:</strong> Monthly departmental reconciliation with treasury accounts.</li>' +
                            '</ul>' +
                            '<div style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">' +
                                '<a href="' + BASEPATH + 'ddo/login" class="btn btn-primary btn-sm" style="text-align:left; background:#d97706; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-building-o"></i> DDO Portal Login &raquo;</a>' +
                                '<a href="' + BASEPATH + 'treasury/login" class="btn btn-default btn-sm" style="text-align:left; background:#fff; border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-university"></i> Treasury Portal Login &raquo;</a>' +
                            '</div>';
                        break;

                    case 'administration':
                        badge = 'Admin & Support';
                        responseHtml = 
                            '<strong>Administration &amp; Employee Self-Service:</strong><br/>' +
                            'Office timings: <strong>09:30 AM to 06:00 PM</strong> (Monday to Friday, closed on Government Holidays).<br/><br/>' +
                            '<ul style="padding-left:16px; margin:0 0 10px 0; font-size:12.5px; line-height:1.6;">' +
                                '<li><strong>Employee Portal:</strong> Access monthly salary slips, leave balances, and Form-16 certificates.</li>' +
                                '<li><strong>DA Cadre Portal:</strong> Postings, gradation lists, and APAR e-filing.</li>' +
                                '<li><strong>Right to Information:</strong> Direct application to designated PIO / APIO.</li>' +
                            '</ul>' +
                            '<div style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">' +
                                '<a href="' + BASEPATH + 'emp/login_page" class="btn btn-primary btn-sm" style="text-align:left; background:#1e40af; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-user"></i> Employee &amp; Cadre Gateway &raquo;</a>' +
                                '<a href="' + BASEPATH + 'feedback" class="btn btn-default btn-sm" style="text-align:left; background:#fff; border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600;"><i class="fa fa-commenting-o"></i> Feedback &amp; Grievances &raquo;</a>' +
                            '</div>' +
                            '<div style="margin-top:8px; font-size:11.5px; color:#64748b;"><i class="fa fa-map-marker"></i> Treasury Buildings, 2 Government Place West, Kolkata - 700001</div>';
                        break;

                    default:
                        responseHtml = 'Please select a specific category or type your question below.';
                }

                appendBotMessage(responseHtml, badge);
            });
        };

        window.sendAssistantQuery = function(query, title) {
            appendUserMessage(title || query);

            showTypingIndicator(function() {
                handleQueryLogic(query);
            });
        };

        window.handleAssistantSubmit = function(e) {
            if (e) e.preventDefault();
            var text = (queryInput ? queryInput.value : '').trim();
            if (!text) return false;

            queryInput.value = '';
            appendUserMessage(text);

            showTypingIndicator(function() {
                handleQueryLogic(text);
            });

            return false;
        };

        function handleQueryLogic(query) {
            var q = query.toLowerCase();
            var responseHtml = '';
            var badge = 'Automated Answer';

            if (q.indexOf('pension') !== -1 || q.indexOf('ppo') !== -1 || q.indexOf('gratuity') !== -1 || q.indexOf('retire') !== -1) {
                badge = 'Pension Desk';
                responseHtml = 
                    'You can track the live dispatch and settlement status of pension, family pension, gratuity, and commutation cases on the online tracker.<br/><br/>' +
                    '<a href="' + BASEPATH + 'pension/final_payment_cases" class="btn btn-primary btn-sm" style="background:#2563eb; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;"><i class="fa fa-search"></i> Open Pension Tracking &raquo;</a>';
            } else if (q.indexOf('gpf') !== -1 || q.indexOf('fund') !== -1 || q.indexOf('interest') !== -1 || q.indexOf('missing credit') !== -1) {
                badge = 'GPF Desk';
                responseHtml = 
                    'The current GPF interest rate is <strong>7.1% per annum</strong>. Subscribers can log in with their GPF series code, account number, and date of birth to download certified annual statements or register missing credits.<br/><br/>' +
                    '<a href="' + BASEPATH + 'subs/login" class="btn btn-primary btn-sm" style="background:#0284c7; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;"><i class="fa fa-calculator"></i> GPF Subscriber Login &raquo;</a>';
            } else if (q.indexOf('leave') !== -1 || q.indexOf('holiday') !== -1 || q.indexOf('working hour') !== -1 || q.indexOf('timing') !== -1 || q.indexOf('address') !== -1) {
                badge = 'Office Info';
                responseHtml = 
                    '<strong>Office Hours:</strong> 09:30 AM to 06:00 PM (Monday to Friday).<br/>' +
                    '<strong>Address:</strong> Office of the Principal Accountant General (A&amp;E), West Bengal, Treasury Buildings, 2 Government Place West, Kolkata - 700001.<br/><br/>' +
                    '<a href="' + BASEPATH + 'agae/page/working-hours" class="btn btn-default btn-sm" style="border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;"><i class="fa fa-clock-o"></i> View Holidays &amp; Working Hours &raquo;</a>';
            } else if (q.indexOf('ddo') !== -1 || q.indexOf('treasury') !== -1 || q.indexOf('schedule') !== -1 || q.indexOf('reconciliation') !== -1) {
                badge = 'DDO / Treasury';
                responseHtml = 
                    'Drawing &amp; Disbursing Officers and Treasury Officials can access dedicated portals for monthly schedule uploads, AC/DC bills, and accounts compilation.<br/><br/>' +
                    '<a href="' + BASEPATH + 'ddo/login" class="btn btn-warning btn-sm" style="background:#d97706; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block; margin-right:6px;"><i class="fa fa-building-o"></i> DDO Portal &raquo;</a>' +
                    '<a href="' + BASEPATH + 'treasury/login" class="btn btn-default btn-sm" style="border:1px solid #cbd5e1; color:#0f172a; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;"><i class="fa fa-university"></i> Treasury Portal &raquo;</a>';
            } else if (q.indexOf('salary') !== -1 || q.indexOf('payslip') !== -1 || q.indexOf('form 16') !== -1 || q.indexOf('employee') !== -1 || q.indexOf('staff') !== -1) {
                badge = 'Staff ESS';
                responseHtml = 
                    'A&amp;E Officers and Staff can download monthly salary payslips, Form-16 tax certificates, and submit leave requests on the Employee Self-Service portal.<br/><br/>' +
                    '<a href="' + BASEPATH + 'emp/login_page" class="btn btn-primary btn-sm" style="background:#1e40af; color:#fff; padding:6px 12px; border-radius:6px; font-weight:600; text-decoration:none; display:inline-block;"><i class="fa fa-user"></i> Access Employee Gateway &raquo;</a>';
            } else {
                badge = 'General Help';
                responseHtml = 
                    'Thank you for your inquiry. For specific information, please select one of the core categories above or choose a direct portal link:<br/><br/>' +
                    '<div style="display:flex; flex-wrap:wrap; gap:6px;">' +
                        '<button type="button" class="assistant-chip" onclick="selectAssistantCategory(\'pension\', \'Pension Concern\')"><i class="fa fa-university"></i> Pension</button>' +
                        '<button type="button" class="assistant-chip" onclick="selectAssistantCategory(\'fund\', \'GPF Fund\')"><i class="fa fa-calculator"></i> GPF</button>' +
                        '<button type="button" class="assistant-chip" onclick="selectAssistantCategory(\'administration\', \'Staff ESS\')"><i class="fa fa-user"></i> Staff ESS</button>' +
                    '</div>';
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
