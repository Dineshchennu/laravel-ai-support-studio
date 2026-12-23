<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel AI Support & Triage Studio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f1f5f9; color: #1e293b; min-height: 100vh; display: flex; flex-direction: column; }
        header { background: #0f172a; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        header h1 { font-size: 18px; font-weight: 700; }
        header p { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        .badges span { font-size: 11px; padding: 4px 10px; border-radius: 999px; background: #1e293b; color: #93c5fd; border: 1px solid #334155; margin-left: 6px; }
        main { max-width: 1280px; width: 100%; margin: 24px auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; flex: 1; }
        @media (max-width: 900px) { main { grid-template-columns: 1fr; } }
        .panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; flex-direction: column; height: 78vh; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .panel-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .panel-header h2 { font-size: 15px; font-weight: 600; }
        .panel-header small { font-size: 12px; color: #64748b; display: block; margin-top: 2px; }
        .samples { padding: 10px 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .samples span { font-size: 11px; color: #64748b; font-weight: 600; }
        .chip { font-size: 11px; background: #fff; border: 1px solid #cbd5e1; color: #334155; padding: 4px 10px; border-radius: 999px; cursor: pointer; }
        .chip:hover { background: #eef2ff; border-color: #6366f1; color: #4338ca; }
        .feed { flex: 1; padding: 16px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
        .empty { text-align: center; color: #94a3b8; font-size: 13px; margin-top: 60px; }
        .msg { max-width: 82%; padding: 10px 14px; border-radius: 14px; font-size: 13px; line-height: 1.5; white-space: pre-line; }
        .msg.user { align-self: flex-end; background: #4f46e5; color: #fff; border-bottom-right-radius: 2px; }
        .msg.bot { align-self: flex-start; background: #f1f5f9; color: #1e293b; border: 1px solid #e2e8f0; border-bottom-left-radius: 2px; }
        .form-bar { padding: 12px 16px; border-top: 1px solid #e2e8f0; display: flex; gap: 8px; background: #fff; }
        input[type="text"] { flex: 1; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; }
        input[type="text"]:focus { border-color: #4f46e5; }
        button.primary { background: #4f46e5; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; }
        button.primary:disabled { opacity: 0.5; cursor: not-allowed; }
        button.dark { background: #0f172a; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; }
        button.secondary { background: #fff; color: #475569; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 6px; font-size: 11px; cursor: pointer; }
        .ticket-card { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; padding: 12px; font-size: 13px; }
        .ticket-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap; gap: 6px; }
        .tag { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; text-transform: uppercase; }
        .tag.pending { background: #fef3c7; color: #92400e; }
        .tag.completed { background: #dcfce7; color: #166534; }
        .tag.failed { background: #fee2e2; color: #991b1b; }
        .tag.info { background: #e0e7ff; color: #3730a3; }
        .tag.high { background: #ffe4e6; color: #be123c; }
        .summary { margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #475569; }
    </style>
</head>
<body>

<header>
    <div>
        <h1>Laravel AI Support &amp; Triage Studio</h1>
        <p>Agentic Tool-Calling &bull; Vector RAG &bull; Structured Output &bull; Redis Queues</p>
    </div>
    <div class="badges">
        <span>Laravel AI SDK</span>
        <span>Gemini Flash</span>
        <span>MySQL + Redis</span>
    </div>
</header>

<main>
    <!-- LEFT PANEL: Agentic Support Chat -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>1. Agentic Support Chat</h2>
                <small>Uses LookupOrder SQL tool, SearchPolicies RAG &amp; DB memory</small>
            </div>
            <div>
                <span id="conv-badge" style="font-size:11px; color:#64748b; margin-right:6px;"></span>
                <button class="secondary" onclick="resetChat()">New Chat</button>
            </div>
        </div>

        <div class="samples">
            <span>Try:</span>
            <button class="chip" onclick="sendPrompt('Where is my order ORD-1001 and what is the tracking ID?')">Check ORD-1001 (SQL Tool)</button>
            <button class="chip" onclick="sendPrompt('ORD-1002 was refunded—how many days until the money arrives?')">Order + Policy (Multi-Tool)</button>
            <button class="chip" onclick="sendPrompt('What was the total amount of the first order I asked about?')">Follow-up (Memory)</button>
        </div>

        <div class="feed" id="chat-feed">
            <div class="empty" id="chat-empty">Ask a question about an order or store policy using the buttons above or input below.</div>
        </div>

        <form class="form-bar" onsubmit="handleChatSubmit(event)">
            <input type="text" id="chat-input" placeholder="Ask about ORD-1001, ORD-1002, returns, shipping..." required>
            <button type="submit" class="primary" id="chat-btn">Send</button>
        </form>
    </section>

    <!-- RIGHT PANEL: Async Ticket Triage -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>2. Async Ticket Triage Queue</h2>
                <small>Returns 202 Accepted instantly; Redis worker fills JSON schema</small>
            </div>
            <span id="worker-status" style="font-size:11px; color:#64748b;">Auto-refreshing</span>
        </div>

        <div class="samples">
            <span>Samples:</span>
            <button class="chip" onclick="fillTicket('I was charged twice for my subscription today and nobody is replying!')">Angry Billing</button>
            <button class="chip" onclick="fillTicket('The mobile app crashes every time I export an invoice to PDF.')">App Bug</button>
            <button class="chip" onclick="fillTicket('Love the new dashboard! How do I add a team member?')">Positive Question</button>
        </div>

        <form class="form-bar" style="border-top:none; border-bottom:1px solid #e2e8f0; background:#f8fafc;" onsubmit="handleTicketSubmit(event)">
            <input type="text" id="ticket-input" placeholder="Paste a customer support ticket..." required>
            <button type="submit" class="dark" id="ticket-btn">Queue Ticket</button>
        </form>

        <div class="feed" id="ticket-feed">
            <div class="empty">Loading tickets...</div>
        </div>
    </section>
</main>

<script>
    let conversationId = null;

    function addBubble(role, text) {
        const empty = document.getElementById('chat-empty');
        if (empty) empty.remove();

        const feed = document.getElementById('chat-feed');
        const div = document.createElement('div');
        div.className = 'msg ' + role;
        div.textContent = text;
        feed.appendChild(div);
        feed.scrollTop = feed.scrollHeight;
        return div;
    }

    function resetChat() {
        conversationId = null;
        document.getElementById('conv-badge').textContent = '';
        document.getElementById('chat-feed').innerHTML = '<div class="empty" id="chat-empty">New conversation started. Ask a question below.</div>';
    }

    function handleChatSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('chat-input');
        sendPrompt(input.value);
    }

    async function sendPrompt(text) {
        const question = text.trim();
        if (!question) return;

        const input = document.getElementById('chat-input');
        const btn = document.getElementById('chat-btn');
        input.value = '';
        btn.disabled = true;

        addBubble('user', question);
        const loadingBubble = addBubble('bot', 'Agent is thinking & querying tools...');

        try {
            const res = await fetch('/api/support/ask', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ question: question, conversation_id: conversationId })
            });
            const data = await res.json();
            if (data.conversation_id) {
                conversationId = data.conversation_id;
                document.getElementById('conv-badge').textContent = 'Chat: ' + conversationId.slice(0, 8) + '...';
            }
            loadingBubble.textContent = data.reply || data.message || 'No response received.';
        } catch (err) {
            loadingBubble.textContent = 'Error contacting support agent.';
        } finally {
            btn.disabled = false;
        }
    }

    function fillTicket(text) {
        document.getElementById('ticket-input').value = text;
    }

    async function handleTicketSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('ticket-input');
        const btn = document.getElementById('ticket-btn');
        const ticketText = input.value.trim();
        if (!ticketText) return;

        btn.disabled = true;
        input.value = '';

        try {
            const res = await fetch('/api/tickets', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ message: ticketText })
            });
            const data = await res.json();
            if (!res.ok) {
                alert(data.errors?.message?.[0] || data.message || 'Failed to queue ticket.');
                return;
            }

            if (!data.data?.id) throw new Error('Unexpected response while queueing ticket.');

            addTicketCard(data.data);
        } catch (err) {
            alert(err instanceof Error ? err.message : 'Error submitting ticket.');
        } finally {
            btn.disabled = false;
        }
    }

    async function fetchTickets() {
        const feed = document.getElementById('ticket-feed');

        try {
            const res = await fetch('/api/tickets', {
                headers: { 'Accept': 'application/json' }
            });
            const response = await res.json();

            if (!res.ok) throw new Error(response.message || `Request failed (${res.status}).`);
            if (!Array.isArray(response.data)) throw new Error('Unexpected ticket response format.');

            const tickets = response.data;
            feed.innerHTML = '';
            if (tickets.length === 0) {
                feed.innerHTML = '<div class="empty">No tickets in the queue.</div>';
                return;
            }

            tickets.forEach(ticket => addTicketCard(ticket));
        } catch (err) {
            console.error('Error fetching tickets:', err);
            feed.textContent = 'Unable to load tickets. Please try again.';
        }
    }

    function addTicketCard(ticket) {
        const feed = document.getElementById('ticket-feed');
        const div = document.createElement('div');
        div.className = 'ticket-card';

        const top = document.createElement('div');
        top.className = 'ticket-top';
        const title = document.createElement('strong');
        title.textContent = `Ticket #${ticket.id}`;
        const status = document.createElement('span');
        status.className = `tag ${ticket.status}`;
        status.textContent = ticket.status;
        top.append(title, status);

        const body = document.createElement('div');
        body.textContent = ticket.body;
        div.append(top, body);

        if (ticket.summary) {
            const summary = document.createElement('div');
            summary.className = 'summary';
            const label = document.createElement('strong');
            label.textContent = 'Summary:';
            summary.append(label, ` ${ticket.summary}`);
            div.append(summary);
        }

        feed.prepend(div);
    }

    // Auto-refresh tickets every 5 seconds
    setInterval(fetchTickets, 5000);
    fetchTickets();
</script>

</body>
</html> 