/* ==========================================
   WEBSITE CHATBOT
   ========================================== */

const chatbotLeadEndpoint = document.currentScript?.dataset.leadEndpoint || '/chatbot-lead.php';
const chatbotAnswerEndpoint = document.currentScript?.dataset.answerEndpoint || '/chatbot-answer.php';

// Chat state
let chatOpen = false;
let conversationHistory = [];
let chatResponseTail = Promise.resolve();

// Initialize chatbot on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Chatbot: DOMContentLoaded fired');
    // Inject widget if not already present
    if (!document.getElementById('chatbot-widget')) {
        console.log('Chatbot: Widget not found, injecting...');
        injectChatWidget();
    } else {
        console.log('Chatbot: Widget already exists in HTML');
    }
    initializeChatEvents();

    // Show badge after 3 seconds
    setTimeout(() => {
        const badge = document.getElementById('chat-badge');
        if (badge && !chatOpen) {
            badge.style.display = 'flex';
        }
    }, 3000);
});

// Inject chatbot HTML into the page
function injectChatWidget() {
    console.log('Chatbot: injectChatWidget() called');
    const widgetHTML = `
    <div id="chatbot-widget" class="chatbot-widget">
        <button type="button" id="chatbot-toggle" class="chatbot-toggle" onclick="toggleChat()" aria-label="Open chat assistant" aria-expanded="false" aria-controls="chatbot-window">
            <i class="fas fa-comment-dots" id="chat-icon" aria-hidden="true"></i>
            <i class="fas fa-times" id="close-icon" style="display:none;" aria-hidden="true"></i>
            <span class="chatbot-badge" id="chat-badge">1</span>
        </button>
        <div id="chatbot-window" class="chatbot-window" style="display:none;" role="dialog" aria-label="Infinity Assistant">
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div>
                        <h4>Infinity Assistant</h4>
                        <span class="chatbot-status"><i class="fas fa-circle"></i> Online</span>
                    </div>
                </div>
                <button type="button" class="chatbot-close" onclick="toggleChat()" aria-label="Close chat assistant"><i class="fas fa-times" aria-hidden="true"></i></button>
            </div>
            <div class="chatbot-messages" id="chatbot-messages" aria-live="polite">
                <div class="chat-message bot-message">
                    <div class="message-content">
                        <p>Hello! I'm Infinity Assistant. How can I help you today? I can answer questions about our services, pricing, or help you get started with your project.</p>
                    </div>
                </div>
            </div>
            <div class="chatbot-input-area">
                <div class="chatbot-quick-actions">
                    <button class="quick-action" onclick="sendQuickMessage('What services do you offer?')">Services</button>
                    <button class="quick-action" onclick="sendQuickMessage('How can I get a quote?')">Get Quote</button>
                    <button class="quick-action" onclick="sendQuickMessage('What is your typical project timeline?')">Timeline</button>
                </div>
                <div class="chatbot-input-wrapper">
                    <input type="text" id="chatbot-input" maxlength="400" placeholder="Type your message..." aria-label="Chat message" onkeypress="handleChatKeyPress(event)">
                    <button type="button" class="chatbot-send" onclick="sendMessage()" aria-label="Send chat message"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </div>
    `;
    document.body.insertAdjacentHTML('beforeend', widgetHTML);
}

// Initialize event listeners
function initializeChatEvents() {
    // Close chat on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && chatOpen) {
            toggleChat();
        }
    });
}

// Toggle chat window
function toggleChat() {
    console.log('Chatbot: toggleChat() called, chatOpen =', chatOpen);
    const chatWindow = document.getElementById('chatbot-window');
    const chatIcon = document.getElementById('chat-icon');
    const closeIcon = document.getElementById('close-icon');
    const badge = document.getElementById('chat-badge');
    const toggle = document.getElementById('chatbot-toggle');

    console.log('Chatbot: Elements found - chatWindow:', !!chatWindow, 'chatIcon:', !!chatIcon, 'closeIcon:', !!closeIcon);

    if (!chatWindow) {
        console.error('Chatbot: chatWindow element not found!');
        return;
    }

    chatOpen = !chatOpen;
    chatWindow.style.display = chatOpen ? 'flex' : 'none';
    if (toggle) {
        toggle.setAttribute('aria-expanded', chatOpen ? 'true' : 'false');
        toggle.setAttribute('aria-label', chatOpen ? 'Close chat assistant' : 'Open chat assistant');
    }
    if (chatIcon) chatIcon.style.display = chatOpen ? 'none' : 'block';
    if (closeIcon) closeIcon.style.display = chatOpen ? 'block' : 'none';

    // Hide badge when opened
    if (chatOpen && badge) {
        badge.style.display = 'none';
    }
    console.log('Chatbot: chatOpen is now', chatOpen);
}

// Send a typed message or a quick action through the same routing.
function sendMessage() {
    const input = document.getElementById('chatbot-input');
    if (!input || !input.value.trim()) return;

    const message = input.value;
    input.value = '';
    return sendQuickMessage(message);
}

function sendQuickMessage(message) {
    const question = [...message.trim()].slice(0, 400).join('');
    if (!question) return;

    addMessage(question, 'user');
    return processMessage(question);
}

// Handle Enter key press
function handleChatKeyPress(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
}

// Add message to chat UI
function addMessage(text, sender) {
    const messagesContainer = document.getElementById('chatbot-messages');
    if (!messagesContainer) return;

    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}-message`;

    messageDiv.innerHTML = `
        <div class="message-content">
            <p>${escapeHtml(text)}</p>
        </div>
    `;

    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    return messageDiv;
}

// Show typing indicator
function showTypingIndicator() {
    const messagesContainer = document.getElementById('chatbot-messages');
    if (!messagesContainer) return;

    const typingDiv = document.createElement('div');
    typingDiv.className = 'chat-message bot-message';
    typingDiv.id = 'typing-indicator';

    typingDiv.innerHTML = `
        <div class="typing-indicator">
            <span></span>
            <span></span>
            <span></span>
        </div>
    `;

    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Remove typing indicator
function removeTypingIndicator() {
    const typingIndicator = document.getElementById('typing-indicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

const greetingOnly = /^(?:(?:hii*|hello+|heyy*|namaste|namaskar)(?:\s+(?:there|ji|team|sir|bhai))?|good\s+(?:morning|afternoon|evening))[\s.,!?\u{1F44B}\u{1F64F}]*$/iu;
const agencyTopic = /\b(?:infinity\s*soft\s*hub(?:\s+technologies)?|moodle|iomad|learndash|lms|edtech|e[- ]?learning|online\s+(?:course|learning|training)|virtual\s+classroom|course\s+(?:delivery|platform|migration)|(?:web(?:site)?|software|app|mobile|product)\s+(?:development|design)|website|mobile\s+apps?|sso|scorm|h5p|plugins?|hosting|migration|api\s+integration|coding\s+labs?|(?:sql|python)\s+labs?|ai\s+(?:learning|assistants?|integration|automation)|corporate\s+training|project\s+(?:timeline|scope|quote)|aap\s+(?:kya\s+karte|kya\s+services|kya\s+offer)|(?:your|our|aapki|apki)\s+(?:services?|pricing|portfolio|case\s+studies)|what\s+(?:do\s+you\s+(?:offer|build|do|provide)|services?\s+do\s+you\s+offer))\b|^(?:services?|pricing|portfolio|case\s+studies)[\s.!?]*$/i;
const directEnquiry = /(?:^(?:contact|quote|quotation|consultation|enquiry|inquiry)[\s.!?]*$|\b(?:contact|call|reach)\s+(?:me|us|you|your\s+team)\b|\b(?:get\s+in\s+touch|speak\s+to\s+(?:someone|your\s+team)|talk\s+to\s+(?:someone|your\s+team))\b|\b(?:get|need|want|send|request|book|schedule)\s+(?:(?:me|an?|the|your|free|project)\s+){0,3}(?:quote|quotation|consultation|estimate|callback|call|enquiry|inquiry)\b|\b(?:quote|quotation|consultation|estimate|enquiry|inquiry)\s+(?:chahiye|chahie|chahiy[eai]|bhejo|dijiye|dena|de\s+do)\b|\b(?:mujhe|mujhse|humse|mujhko)\s+(?:(?:aap|please)\s+)?(?:contact|call|phone|quote|quotation|consultation)\b|\b(?:call|contact|phone|baat)\s+(?:karo|karein|karen|karna|kar\s+lo|karni\s+hai)\b|संपर्क\s+करें|कॉल\s+करो|कोटेशन\s+चाहिए)/i;
const contactDetails = /(?:\b(?:(?:your|office|business|company|support)\s+)?(?:contact\s+(?:details|information|info|number|email)|(?:phone|mobile|whatsapp|telephone)\s+(?:number|no)|email\s+(?:address|id))\b|\b(?:aapka|aapki|apna)\s+(?:number|phone|email|address)\b|^(?:phone|email|address|number)[\s.!?]*$)/i;
const contactData = /(?:[^\s@]+@[^\s@]+\.[^\s@]+|(?:\+?\d[\d ().-]{6,}\d)|\b(?:my name is|mera naam|my phone is|my number is)\b)/i;
const agencyFollowUp = /^(?:and\s+)?(?:how\s+much(?:\s+(?:does|would)\s+(?:it|that)\s+cost)?|what\s+does\s+it\s+cost|how\s+long(?:\s+(?:does|would)\s+(?:it|that)\s+take)?|can\s+you\s+do\s+that|kitna\s+(?:kharcha|time|samay)(?:\s+(?:hoga|lagega))?)[\s.!?,]*$/i;

function renderLocalAnswer(local, question) {
    const fixed = {
        greeting: 'Hi! I can help with Infinity SoftHub Technologies and our services. Aap Moodle, LMS, web, ya mobile development ke baare mein pooch sakte hain.',
        unrelated: 'I can help with Infinity SoftHub Technologies and our website services. Aap Moodle, IOMAD, LMS, web ya mobile development ke baare mein pooch sakte hain.',
        details: getOfflineResponse('contact'),
        general: getOfflineResponse('services'),
        pricing: getOfflineResponse('pricing'),
        timeline: getOfflineResponse('timeline'),
    };
    const reply = Object.prototype.hasOwnProperty.call(fixed, local) ? fixed[local] : getOfflineResponse(question);
    addMessage(reply, 'bot');
    return reply;
}

function rememberChatExchange(question, reply) {
    for (const [role, content] of [['user', question], ['assistant', reply]]) {
        if (!contactData.test(content)) {
            conversationHistory.push({ role, content: [...content].slice(0, 200).join('') });
        }
    }
    conversationHistory = conversationHistory.slice(-6);
}

function renderBridgeAnswer(answer) {
    const bubble = addMessage(answer.reply, 'bot');
    const content = bubble?.querySelector('.message-content');
    if (!content) return;

    const seen = new Set();
    if (Array.isArray(answer.sources)) {
        for (const source of answer.sources.slice(0, 6)) {
            if (seen.size >= 3) break;
            const label = typeof source?.label === 'string' ? source.label.trim() : '';
            const path = source?.path;
            if (!label || typeof path !== 'string' || path.length > 300 ||
                !/^\/(?!\/)/.test(path) || /[\s\\\x00-\x1f\x7f]/.test(path)) continue;

            const url = new URL(path, window.location.origin);
            if (url.origin !== window.location.origin || seen.has(url.href)) continue;
            seen.add(url.href);

            const item = document.createElement('p');
            const link = document.createElement('a');
            link.href = url.href;
            link.textContent = label.slice(0, 100);
            item.appendChild(link);
            content.appendChild(item);
        }
    }

    if (answer.offer_enquiry === true) {
        const action = document.createElement('button');
        action.type = 'button';
        action.className = 'quick-action';
        action.textContent = 'Get a Free Consultation';
        action.addEventListener('click', showLeadForm);
        content.appendChild(action);
    }

    const messages = document.getElementById('chatbot-messages');
    if (messages) messages.scrollTop = messages.scrollHeight;
}

async function requestBridgeAnswer(question, deadline) {
    const remaining = deadline - Date.now();
    if (remaining <= 0) return null;
    const endpoint = new URL(chatbotAnswerEndpoint, window.location.href);
    if (endpoint.origin !== window.location.origin) return null;

    const controller = new AbortController();
    const signal = controller.signal;
    let timer;
    let fallback = null;
    const timeout = new Promise(resolve => {
        timer = window.setTimeout(() => {
            controller.abort();
            resolve(fallback);
        }, remaining);
    });

    const post = async payload => {
        const response = await fetch(endpoint.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            cache: 'no-store',
            credentials: 'same-origin',
            redirect: 'error',
            signal,
            body: JSON.stringify(payload),
        });
        if (!response.ok) return null;
        const data = await response.json();
        if (data === null || typeof data !== 'object' || Array.isArray(data)) return null;
        return { status: response.status, data };
    };

    const request = async () => {
        const first = await post({ question, history: conversationHistory, page: window.location.pathname });
        if (first?.data.available === false) return { local: first.data.local };
        const ticket = first?.data.ticket;
        if (first?.status !== 202 || typeof ticket !== 'string' || !/^[a-z0-9_-]{1,128}$/i.test(ticket)) return null;
        const fixedReply = first.data.fallback;
        if (typeof fixedReply?.reply === 'string' && fixedReply.reply.trim() && fixedReply.reply.length <= 3200) {
            fallback = fixedReply;
        }

        while (!signal.aborted && Date.now() < deadline) {
            await new Promise(resolve => window.setTimeout(resolve, 600));
            if (signal.aborted || Date.now() >= deadline) return null;
            const next = await post({ ticket });
            if (next?.data.available === false) return { local: next.data.local };
            if (next?.data.pending === true) continue;
            const reply = typeof next?.data.reply === 'string' ? next.data.reply.trim() : '';
            if (next?.status === 200 && reply && reply.length <= 3200) return { ...next.data, reply };
            return null;
        }
        return null;
    };

    try {
        const answer = await Promise.race([request(), timeout]);
        return answer?.reply || answer?.local ? answer : fallback;
    } catch {
        return fallback;
    } finally {
        window.clearTimeout(timer);
    }
}

// Keep the enquiry form and obvious local replies independent of the bridge.
function processMessage(question) {
    if (greetingOnly.test(question)) {
        renderLocalAnswer('greeting', question);
        return;
    }
    if (contactDetails.test(question)) {
        renderLocalAnswer('details', question);
        return;
    }
    if (directEnquiry.test(question) || contactData.test(question)) {
        showLeadForm();
        return;
    }
    const hasAgencyContext = conversationHistory.some(item => item.role === 'user');
    if (!agencyTopic.test(question) && !(agencyFollowUp.test(question) && hasAgencyContext)) {
        renderLocalAnswer('unrelated', question);
        return;
    }

    // Count waiting time toward the deadline and share one typing indicator.
    const deadline = Date.now() + 17000;
    const queued = chatResponseTail.then(async () => {
        showTypingIndicator();
        let answer;
        try {
            answer = await requestBridgeAnswer(question, deadline);
        } catch {
            // The current fixed response is also the fallback for bridge errors.
        } finally {
            removeTypingIndicator();
        }
        if (answer?.local === 'contact') {
            showLeadForm();
        } else if (answer?.reply) {
            renderBridgeAnswer(answer);
            rememberChatExchange(question, answer.reply);
        } else {
            const reply = renderLocalAnswer(answer?.local, question);
            if (answer?.local === undefined || answer.local === 'general') {
                rememberChatExchange(question, reply);
            }
        }
    });
    chatResponseTail = queued.catch(() => {});
    return queued;
}

// Offline response system (when no API key is configured)
function getOfflineResponse(message) {
    const msg = message.toLowerCase();

    if (msg.includes('service') || msg.includes('offer') || msg.includes('what do you')) {
        return "We help with custom LMS development, plugins, SQL and Python coding labs, AI learning assistants, integrations, migrations, performance optimization, and cloud deployment. Tell us what you are building, or email info@infinitysofthub.com.";
    }
    if (msg.includes('quote') || msg.includes('pricing') || msg.includes('cost')) {
        return "For a custom quote, please email us at info@infinitysofthub.com or call +91-129-2985010. We'll respond within 24 hours with a tailored solution for your needs.";
    }
    if (msg.includes('timeline') || msg.includes('time') || msg.includes('long')) {
        return "Project timelines depend on the LMS, integrations, learner volume, and custom functionality required. Send your requirements to info@infinitysofthub.com and we will recommend a practical delivery plan.";
    }
    if (msg.includes('contact') || msg.includes('phone') || msg.includes('email')) {
        return "You can reach us at: Email: info@infinitysofthub.com, Phone: +91-129-2985010, Address: Plot No. 6 & 7, Wazirpur Road, Jeevan Nagar, Sector 87, Neharpar, Faridabad, Haryana 121014.";
    }
    if (msg.includes('hello') || msg.includes('hi ') || msg.includes('hey')) {
        return "Hello! Welcome to Infinity SoftHub Technologies. How can I help you today? You can ask about our services, request a quote, or get our contact information.";
    }

    return "Thank you for your message! For detailed assistance, please contact our team at info@infinitysofthub.com or call +91-129-2985010. We typically respond within 24 hours.";
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Show lead form in chatbot
function showLeadForm() {
    const messagesContainer = document.getElementById('chatbot-messages');
    if (!messagesContainer) return;

    // Check if form already exists
    if (document.getElementById('lead-form-container')) return;

    const formDiv = document.createElement('div');
    formDiv.className = 'chat-message bot-message';
    formDiv.id = 'lead-form-container';

    formDiv.innerHTML = `
        <div class="message-content lead-form-content">
            <p style="margin-bottom:1rem;"><strong>Get a Free Consultation!</strong></p>
            <p style="font-size:0.8rem; margin-bottom:1rem;">Please fill in your details and our team will contact you within 24 hours.</p>
            <div class="chatbot-form-group">
                <input type="text" id="lead-name" placeholder="Your Name *" class="chatbot-form-input">
            </div>
            <div class="chatbot-form-group">
                <input type="email" id="lead-email" placeholder="Email Address *" class="chatbot-form-input">
            </div>
            <div class="chatbot-form-group">
                <input type="tel" id="lead-mobile" placeholder="Mobile Number *" class="chatbot-form-input">
            </div>
            <div class="chatbot-form-group">
                <textarea id="lead-message" placeholder="Your Message (Optional)" class="chatbot-form-textarea" rows="3"></textarea>
            </div>
            
            <!-- Honeypot anti-spam field -->
            <div style="display: none; visibility: hidden; opacity: 0; position: absolute; left: -9999px;">
                <input type="text" id="lead-honey" tabindex="-1" autocomplete="off" value="">
            </div>
            
            <button class="chatbot-form-submit" onclick="submitLeadForm()">Submit & Get Free Consultation</button>
            <div id="lead-form-error" class="lead-form-error"></div>
        </div>
    `;

    messagesContainer.appendChild(formDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Submit lead form
async function submitLeadForm() {
    const name = document.getElementById('lead-name')?.value.trim();
    const email = document.getElementById('lead-email')?.value.trim();
    const mobile = document.getElementById('lead-mobile')?.value.trim();
    const message = document.getElementById('lead-message')?.value.trim() || '';
    const honey = document.getElementById('lead-honey')?.value.trim() || '';
    const errorDiv = document.getElementById('lead-form-error');

    // Validate
    if (!name || !email || !mobile) {
        if (errorDiv) {
            errorDiv.textContent = 'Please fill in all required fields.';
            errorDiv.style.display = 'block';
        }
        return;
    }

    if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
        if (errorDiv) {
            errorDiv.textContent = 'Please enter a valid email address.';
            errorDiv.style.display = 'block';
        }
        return;
    }

    // Disable button
    const submitBtn = document.querySelector('.chatbot-form-submit');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
    }

    try {
        const response = await fetch(chatbotLeadEndpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ name, email, mobile, message, honey })
        });

        const result = await response.json();
        if (!response.ok || result.success !== true) {
            if (errorDiv) {
                errorDiv.textContent = result.message || 'Submission failed. Please email us at info@infinitysofthub.com';
                errorDiv.style.display = 'block';
            }
            return;
        }

        const messagesContainer = document.getElementById('chatbot-messages');
        const formContainer = document.getElementById('lead-form-container');

        if (formContainer) {
            formContainer.remove();
        }

        // Show success message
        const successDiv = document.createElement('div');
        successDiv.className = 'chat-message bot-message';
        successDiv.innerHTML = `
            <div class="message-content">
                <p><i class="fas fa-check-circle" style="color:#10B981;"></i> ${escapeHtml(result.message || 'Thank you! Our team will contact you within 24 hours.')}</p>
            </div>
        `;
        messagesContainer?.appendChild(successDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

    } catch (error) {
        console.error('Lead submission error:', error);
        if (errorDiv) {
            errorDiv.textContent = 'Submission failed. Please email us at info@infinitysofthub.com';
            errorDiv.style.display = 'block';
        }
    } finally {
        if (submitBtn?.isConnected) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit & Get Free Consultation';
        }
    }
}

