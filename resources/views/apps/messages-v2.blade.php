<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Messaging Demo (User ↔ Customer)</title>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
<div class="max-w-5xl mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold mb-6">Messaging Demo</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Config -->
        <div class="md:col-span-1 bg-white rounded-xl shadow p-4 space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700">User ID</label>
                <input id="user_id" class="mt-1 w-full border rounded p-2" placeholder="e.g. 1">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Customer ID</label>
                <input id="customer_id" class="mt-1 w-full border rounded p-2" placeholder="e.g. 1">
            </div>
            <button id="loadBtn" class="w-full mt-2 bg-indigo-600 text-white rounded p-2">Load / Create Conversation</button>
            <p class="text-xs text-gray-500">This demo skips auth and is meant for local testing.</p>
        </div>

        <!-- Conversation / Messages -->
        <div class="md:col-span-2 bg-white rounded-xl shadow p-4 flex flex-col">
            <div id="convHeader" class="text-sm text-gray-600 mb-2">No conversation loaded</div>
            <div id="messages" class="flex-1 overflow-y-auto space-y-2 border rounded p-3 bg-gray-50"></div>

            <form id="sendForm" class="mt-3 grid grid-cols-5 gap-2">
                <select id="sender_type" class="col-span-1 border rounded p-2">
                    <option value="user">User</option>
                    <option value="customer">Customer</option>
                </select>
                <input id="sender_id" class="col-span-1 border rounded p-2" placeholder="sender_id">
                <input id="body" class="col-span-2 border rounded p-2" placeholder="Type a message...">
                <button class="col-span-1 bg-green-600 text-white rounded p-2">Send</button>
            </form>
        </div>
    </div>
</div>

<script>
let conversationId = null;
let poller = null;

async function fetchJSON(url, opts = {}) {
    const res = await fetch(url, Object.assign({headers: {'Content-Type':'application/json'}}, opts));
    if (!res.ok) throw new Error(await res.text());
    return res.json();
}

async function loadOrCreate() {
    const user_id = document.getElementById('user_id').value.trim();
    const customer_id = document.getElementById('customer_id').value.trim();
    if (!user_id || !customer_id) { alert("Provide user_id and customer_id"); return; }

    // find an existing conversation
    const list = await fetchJSON(`/conversations?user_id=${user_id}&customer_id=${customer_id}`);
    let conv = list.data.find(c => c.user_id == user_id && c.customer_id == customer_id);

    if (!conv) {
        // create by sending an empty message (or a hello)
        conv = await fetchJSON(`/messages/send`, {
            method: 'POST',
            body: JSON.stringify({
                user_id: Number(user_id),
                customer_id: Number(customer_id),
                sender_type: 'user',
                sender_id: Number(user_id),
                body: 'Hello! (auto-created)'
            })
        });
        conv = conv.conversation;
    }

    conversationId = conv.id;
    document.getElementById('convHeader').textContent = `Conversation #${conversationId} (User ${conv.user_id} ↔ Customer ${conv.customer_id})`;
    startPolling();
}

async function loadMessages() {
    if (!conversationId) return;
    const out = await fetchJSON(`/conversations/${conversationId}/messages`);
    const list = out.messages.data;

    const box = document.getElementById('messages');
    box.innerHTML = '';
    list.forEach(m => {
        const div = document.createElement('div');
        const me = m.sender_type === 'user' ? 'User' : 'Customer';
        div.className = `p-2 rounded ${m.sender_type==='user' ? 'bg-indigo-100 self-end' : 'bg-gray-200'}`;
        div.textContent = `${me}#${m.sender_id}: ${m.body}`;
        box.appendChild(div);
    });
    box.scrollTop = box.scrollHeight;
}

function startPolling() {
    if (poller) clearInterval(poller);
    loadMessages();
    poller = setInterval(loadMessages, 2000);
}

document.getElementById('loadBtn').addEventListener('click', loadOrCreate);

document.getElementById('sendForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const body = document.getElementById('body').value.trim();
    const sender_type = document.getElementById('sender_type').value;
    const sender_id = Number(document.getElementById('sender_id').value);
    const user_id = Number(document.getElementById('user_id').value);
    const customer_id = Number(document.getElementById('customer_id').value);
    if (!conversationId) { alert('Load a conversation first'); return; }
    if (!body) return;
    await fetchJSON('/messages/send', {
        method: 'POST',
        body: JSON.stringify({ user_id, customer_id, sender_type, sender_id, body })
    });
    document.getElementById('body').value = '';
    loadMessages();
});
</script>
</body>
</html>
