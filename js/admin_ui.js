// admin_ui.js

// === UTILITY FUNCTIONS ===

// Toast Notification System
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    const icon = type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ';
    toast.innerHTML = `
        <div style="font-size: 1.5rem;">${icon}</div>
        <div>${message}</div>
    `;

    container.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Confirmation Dialog
function showConfirm(title, message, onConfirm) {
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmMessage').textContent = message;
    document.getElementById('confirmModal').classList.add('active');

    const confirmBtn = document.getElementById('confirmButton');
    confirmBtn.onclick = () => {
        closeModal('confirmModal');
        onConfirm();
    };
}

// Loading Overlay
function showLoading() {
    document.getElementById('loadingOverlay').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loadingOverlay').style.display = 'none';
}

// === MAIN APP ===

document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    loadDashboard();
    loadUsers();
    loadTypes(); // Also populates select dropdowns
    loadGlobalEvents();
    initAdminEmojiPicker();
});

// === EMOJI PICKER FOR ADMIN ===
function initAdminEmojiPicker() {
    const container = document.querySelector('#adminEmojiPicker > div');
    if (!container || typeof EMOJI_DATA === 'undefined') return;

    let html = '';
    for (const [category, emojis] of Object.entries(EMOJI_DATA)) {
        emojis.forEach(emoji => {
            html += `
                <button type="button" style="background: none; border: none; font-size: 1.8rem; cursor: pointer; padding: 5px; transition: transform 0.2s;" 
                        onmouseover="this.style.transform='scale(1.3)'" 
                        onmouseout="this.style.transform='scale(1)'"
                        onclick="selectAdminEmoji('${emoji}')">${emoji}</button>
            `;
        });
    }
    container.innerHTML = html;
}

function toggleAdminEmojiPicker() {
    const picker = document.getElementById('adminEmojiPicker');
    picker.style.display = picker.style.display === 'none' ? 'block' : 'none';
}

function selectAdminEmoji(emoji) {
    document.getElementById('eventEmoji').value = emoji;
    document.getElementById('adminEmojiBtn').textContent = emoji;
    document.getElementById('adminEmojiPicker').style.display = 'none';
}

// --- Tabs System ---
function initTabs() {
    const tabs = document.querySelectorAll('.nav-item');
    const sections = document.querySelectorAll('.tab-section');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            sections.forEach(s => s.style.display = 'none');

            tab.classList.add('active');
            const target = tab.dataset.tab;
            document.getElementById('tab-' + target).style.display = 'block';

            // Refresh data on switch
            if (target === 'users') loadUsers();
            if (target === 'events') loadGlobalEvents();
            if (target === 'types') loadTypes();
            if (target === 'dashboard') loadDashboard();
        });
    });
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}

// --- Data Lists ---
let allUsers = [];
let allTypes = [];
let currentGlobalEvents = [];
let currentUserEvents = [];

async function loadDashboard() {
    const res = await fetch('api/admin.php?action=stats');
    const data = await res.json();
    if (data.success) {
        document.getElementById('kpi-users').textContent = data.stats.users_total;
        document.getElementById('kpi-active').textContent = data.stats.users_active;
        document.getElementById('kpi-events').textContent = data.stats.events_total;
        document.getElementById('kpi-today').textContent = data.stats.events_today;
    }
}

async function loadUsers() {
    const res = await fetch('api/admin.php?action=list_users');
    const data = await res.json();
    if (data.success) {
        allUsers = data.users;
        renderUsers(data.users);
        populateUserSelects();
    }
}

function renderUsers(users) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = users.map(u => `
        <tr>
            <td>#${u.id}</td>
            <td><strong style="color:#fff">${u.username}</strong></td>
            <td><span class="badge ${u.role}">${u.role}</span></td>
            <td><span class="badge ${u.status === 'active' ? 'active' : 'inactive'}">${u.status}</span></td>
            <td style="font-family:monospace; color: var(--text-muted);">${u.created_at.split(' ')[0]}</td>
            <td>
                <button class="action-btn edit" onclick="editUser(${u.id})">EDIT</button>
                ${u.id != 1 ? `<button class="action-btn delete" onclick="deleteUser(${u.id})">DEL</button>` : ''}
                <button class="action-btn" onclick="filterEventsByUser(${u.id})">EVENTS</button>
            </td>
        </tr>
    `).join('');
}

async function loadTypes() {
    // Uses public types API
    const res = await fetch('api/types.php');
    const data = await res.json();
    if (data.success) {
        allTypes = data.types;
        renderTypes(data.types);
        populateTypeSelects();
    }
}

function renderTypes(types) {
    const tbody = document.getElementById('typesTableBody');
    tbody.innerHTML = types.map(t => `
        <tr>
            <td>${t.id}</td>
            <td>${t.name}</td>
            <td><span style="background:${t.color}; padding: 2px 8px; border-radius: 4px; color: #000;">${t.color}</span></td>
            <td>
                <button class="action-btn edit" onclick="editType(${t.id})">EDIT</button>
                <button class="action-btn delete" onclick="deleteType(${t.id})">DEL</button>
            </td>
        </tr>
    `).join('');
}

async function loadGlobalEvents() {
    console.log('loadGlobalEvents called');
    const t = document.getElementById('filterType')?.value || '';
    const d = document.getElementById('filterDate')?.value || '';

    let url = 'api/events.php?system_only=1';
    if (t) url += '&type_id=' + t;
    if (d) url += '&start=' + d + '&end=' + d;

    try {
        const res = await fetch(url);
        const data = await res.json();
        if (data.success) {
            renderGlobalEvents(data.events);
        } else {
            showToast(data.message, 'error');
        }
    } catch (err) {
        showToast('Connection failed', 'error');
    }
}

function renderGlobalEvents(events) {
    const tbody = document.getElementById('globalEventsTableBody');
    if (!tbody) return;

    currentGlobalEvents = events;

    let html = `
        <tr>
            <td colspan="5" style="text-align: right; padding: 0.5rem; background: rgba(0, 243, 255, 0.05);">
                <button class="btn-neon secondary" style="font-size: 0.8rem; padding: 4px 12px;" onclick="openAddGlobalEvent()">+ New Event for User</button>
            </td>
        </tr>
    `;

    if (events.length === 0) {
        html += `<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding: 3rem;">No official system events found.</td></tr>`;
    } else {
        html += events.map(e => `
            <tr>
                <td>
                    <span style="font-size:1.2rem; margin-right:5px;">${e.emoji || '📅'}</span>
                    ${e.title}
                </td>
                <td>${e.owner_name}</td>
                <td><span style="color:${e.type_color}">${e.type_name}</span></td>
                <td>
                    <div>${e.event_date}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">${(e.start_time || '').substr(0, 5)} - ${(e.end_time || '').substr(0, 5)}</div>
                </td>
                <td>
                    <button class="action-btn edit" onclick="editEvent(${e.id})">EDIT</button>
                    <button class="action-btn delete" onclick="deleteEvent(${e.id})">DEL</button>
                </td>
            </tr>
        `).join('');
    }
    tbody.innerHTML = html;
}

function openAddGlobalEvent() {
    document.getElementById('adminEventModal').classList.add('active');
    document.getElementById('eventModalTitle').textContent = 'Create Global Event';
    // Reset all fields
    document.getElementById('eventId').value = '';
    document.getElementById('eventTitle').value = '';
    document.getElementById('eventDate').value = '';
    document.getElementById('eventStart').value = '';
    document.getElementById('eventEnd').value = '';
    document.getElementById('eventEmoji').value = '📅';
    document.getElementById('adminEmojiBtn').textContent = '📅';
    document.getElementById('eventDescription').value = '';
    document.getElementById('eventInstructor').value = '';
    document.getElementById('eventVenue').value = '';
    document.getElementById('eventAddress').value = '';
    document.getElementById('eventMode').value = 'in-person';
    document.getElementById('eventCapacity').value = '';
    document.getElementById('eventImageUrl').value = '';
    document.getElementById('eventVideoUrl').value = '';
}

// --- Helpers ---
function populateUserSelects() {
    // Populate the "Target User" dropdown in event modal
    const targetOpts = allUsers.map(u => `<option value="${u.id}">${u.username}</option>`).join('');
    document.getElementById('eventTargetUser').innerHTML = targetOpts;

    // Set up event listeners for filters (no user filter anymore, only type and date)
    document.getElementById('filterType').onchange = loadGlobalEvents;
    document.getElementById('filterDate').onchange = loadGlobalEvents;
}

function populateTypeSelects() {
    const opts = '<option value="">All Types</option>' + allTypes.map(t => `<option value="${t.id}">${t.name}</option>`).join('');
    document.getElementById('filterType').innerHTML = opts;

    const eventOpts = allTypes.map(t => `<option value="${t.id}">${t.name}</option>`).join('');
    document.getElementById('eventType').innerHTML = eventOpts;
}


// --- User Actions ---
function openUserModal() {
    document.getElementById('userModal').classList.add('active');
    document.getElementById('userModalTitle').textContent = 'Initialize New Entity';
    document.querySelector('#userModal [type="submit"]').textContent = 'Create Entity';
    document.getElementById('userId').value = '';
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
    document.getElementById('confirmPassword').value = '';
}

function editUser(id) {
    const u = allUsers.find(x => x.id == id);
    if (!u) return;

    document.getElementById('userModal').classList.add('active');
    document.getElementById('userModalTitle').textContent = 'Modify Core Entity';
    document.querySelector('#userModal [type="submit"]').textContent = 'Update Entity';
    document.getElementById('userId').value = u.id;
    document.getElementById('username').value = u.username;
    document.getElementById('role').value = u.role;
    document.getElementById('status').value = u.status;
    document.getElementById('password').value = '';
}

async function handleUserSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('userId').value;
    const action = id ? 'update_user' : 'create_user';
    const formData = new FormData();
    formData.append('action', action);
    if (id) formData.append('id', id);
    formData.append('username', document.getElementById('username').value);
    formData.append('role', document.getElementById('role').value);
    formData.append('status', document.getElementById('status').value);
    formData.append('password', document.getElementById('password').value);
    formData.append('confirm_password', document.getElementById('confirmPassword').value);

    showLoading();
    const res = await fetch('api/admin.php', { method: 'POST', body: formData });
    const data = await res.json();
    hideLoading();

    if (data.success) {
        showToast(id ? 'User updated successfully' : 'User created successfully', 'success');
        closeModal('userModal');
        loadUsers();
    } else {
        showToast(data.message, 'error');
    }
}

async function deleteUser(id) {
    showConfirm(
        'Terminate User?',
        'This will permanently delete the user and all their data. This action cannot be undone.',
        async () => {
            showLoading();
            const formData = new FormData();
            formData.append('action', 'delete_user');
            formData.append('id', id);
            await fetch('api/admin.php', { method: 'POST', body: formData });
            hideLoading();
            showToast('User deleted successfully', 'success');
            loadUsers();
        }
    );
}

// --- Type Actions ---
function openTypeModal() {
    document.getElementById('typeModal').classList.add('active');
    document.getElementById('typeId').value = '';
    document.getElementById('typeName').value = '';
    document.getElementById('typeColor').value = '#00f3ff';
}

function editType(id) {
    const t = allTypes.find(x => x.id == id);
    document.getElementById('typeModal').classList.add('active');
    document.getElementById('typeId').value = t.id;
    document.getElementById('typeName').value = t.name;
    document.getElementById('typeColor').value = t.color;
}

async function handleTypeSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('typeId').value;
    const formData = new FormData();
    formData.append('action', id ? 'update' : 'create');
    if (id) formData.append('id', id);
    formData.append('name', document.getElementById('typeName').value);
    formData.append('color', document.getElementById('typeColor').value);

    await fetch('api/types.php', { method: 'POST', body: formData });
    closeModal('typeModal');
    loadTypes();
}

async function deleteType(id) {
    showConfirm(
        'Delete Event Type?',
        'Events using this type may display incorrectly. Proceed with caution.',
        async () => {
            showLoading();
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            const res = await fetch('api/types.php', { method: 'POST', body: formData });
            const data = await res.json();
            hideLoading();
            if (data.success) {
                showToast('Event type deleted', 'success');
                loadTypes();
            } else {
                showToast(data.message, 'error');
            }
        }
    );
}

// --- Event Actions ---
function editEvent(id) {
    // We need to fetch details for this specific event or find it in current list
    // Since we reload global list often, we can try to find it in DOM or fetch detail
    // For simplicity, let's fetch list again or find in rendered list if we had it in variable
    // We didn't store global list in var, let's just use what we have (not efficient but robust: fetch single)
    // Actually we don't have single fetch. Let's reuse global load or pass data.
    // Let's implement finding from the last loaded batch.

    // Better: Fetch single event details? No endpoint.
    // WORKAROUND: We will iterate the DOM rows? No. 
    // Let's just assume we clicked it from the global table, so we have data there. 
    // We can attach data to the edit button.

    // Actually, let's just make the user list row click trigger a fetch for that user's events.
    // For global table, we need data. 
    // Data is stored in currentGlobalEvents via renderGlobalEvents.
}

// Consolidated Edit function
function openEditEventModal(id, source = 'global') {
    console.log('openEditEventModal triggered:', { id, source });
    const pool = (source === 'global') ? currentGlobalEvents : currentUserEvents;

    if (!Array.isArray(pool)) {
        console.error('Event pool is not an array!', { source, pool });
        showToast('System error: Event list inaccessible', 'error');
        return;
    }

    const e = pool.find(x => x.id == id);

    if (!e) {
        console.error('Event not found in pool', { id, source, poolSize: pool.length });
        showToast('Event data not found', 'error');
        return;
    }

    console.log('Found event:', e);

    const modal = document.getElementById('adminEventModal');
    if (!modal) {
        console.error('adminEventModal not found');
        return;
    }

    modal.classList.add('active');
    document.getElementById('eventModalTitle').textContent = (source === 'global') ? 'Edit System Event' : 'Edit User Event';

    // Fill basic fields
    document.getElementById('eventId').value = e.id || '';
    document.getElementById('eventTargetUser').value = e.user_id || '';
    document.getElementById('eventTitle').value = e.title || '';
    document.getElementById('eventType').value = e.type_id || '';
    document.getElementById('eventDate').value = e.event_date || '';
    document.getElementById('eventStart').value = e.start_time || '';
    document.getElementById('eventEnd').value = e.end_time || '';
    document.getElementById('eventEmoji').value = e.emoji || '📅';
    document.getElementById('adminEmojiBtn').textContent = e.emoji || '📅';

    // Fill advanced fields (Ensure they exist in HTML)
    const advancedFields = {
        'eventDescription': e.description,
        'eventInstructor': e.instructor,
        'eventVenue': e.venue,
        'eventAddress': e.address,
        'eventMode': e.event_mode,
        'eventCapacity': e.capacity,
        'eventImageUrl': '', // Reset media for now
        'eventVideoUrl': ''
    };

    for (const [id, val] of Object.entries(advancedFields)) {
        const el = document.getElementById(id);
        if (el) el.value = val || '';
    }
}

// Keep old names as aliases for compatibility with current HTML/JS calls
function editEvent(id) { openEditEventModal(id, 'global'); }
function editUserEvent(id) { openEditEventModal(id, 'user'); }

async function handleEventSubmit(e) {
    e.preventDefault();
    const formData = new FormData();
    const id = document.getElementById('eventId').value;
    formData.append('action', 'save'); // Create or Edit
    if (id) formData.append('id', id);

    formData.append('user_id', document.getElementById('eventTargetUser').value);
    formData.append('title', document.getElementById('eventTitle').value);
    formData.append('type_id', document.getElementById('eventType').value);
    formData.append('date', document.getElementById('eventDate').value);
    formData.append('start_time', document.getElementById('eventStart').value);
    formData.append('end_time', document.getElementById('eventEnd').value);
    formData.append('emoji', document.getElementById('eventEmoji').value);

    // Add missing fields
    formData.append('description', document.getElementById('eventDescription')?.value || '');
    formData.append('instructor', document.getElementById('eventInstructor')?.value || '');
    formData.append('venue', document.getElementById('eventVenue')?.value || '');
    formData.append('address', document.getElementById('eventAddress')?.value || '');
    formData.append('event_mode', document.getElementById('eventMode')?.value || 'in-person');
    formData.append('capacity', document.getElementById('eventCapacity')?.value || '');
    formData.append('image_url', document.getElementById('eventImageUrl')?.value || '');
    formData.append('video_url', document.getElementById('eventVideoUrl')?.value || '');

    showLoading();
    const res = await fetch('api/events.php', { method: 'POST', body: formData });
    const data = await res.json();
    hideLoading();

    if (data.success) {
        showToast(id ? 'Event updated' : 'Event created successfully', 'success');
        closeModal('adminEventModal');

        // Refresh appropriate lists
        loadGlobalEvents();
        if (window.adminContext && window.adminContext.currentViewingUserId) {
            loadUserEvents(window.adminContext.currentViewingUserId);
        }

        loadDashboard(); // Update stats
    } else {
        showToast(data.message, 'error');
    }
}

async function deleteEvent(id) {
    showConfirm(
        'Delete Event?',
        'This event will be permanently removed from the timeline.',
        async () => {
            showLoading();
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            await fetch('api/events.php', { method: 'POST', body: formData });
            hideLoading();
            showToast('Event deleted', 'success');
            loadGlobalEvents();
            loadDashboard();
        }
    );
}

async function filterEventsByUser(userId) {
    const user = allUsers.find(u => u.id == userId);
    const username = user ? user.username : 'User #' + userId;

    if (window.adminContext) window.adminContext.currentViewingUserId = userId;

    document.getElementById('userEventsTitle').textContent = `Events for: ${username}`;
    document.getElementById('userEventsListModal').classList.add('active');

    await loadUserEvents(userId);
}

async function loadUserEvents(userId) {
    const tbody = document.getElementById('userEventsTableBody');
    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding: 2rem;">Loading events...</td></tr>';

    try {
        const res = await fetch(`api/events.php?user_id=${userId}`);
        const data = await res.json();

        if (data.success) {
            console.log(`Loaded ${data.events.length} events for user ${userId}`);
            currentUserEvents = data.events;
            renderUserEventsList(data.events, userId);
        } else {
            showToast(data.message, 'error');
        }
    } catch (err) {
        showToast('Failed to load user events', 'error');
    }
}

function renderUserEventsList(events, userId) {
    const tbody = document.getElementById('userEventsTableBody');

    if (events.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:var(--text-muted); padding: 3rem;">No events found for this user.</td></tr>';
        return;
    }

    tbody.innerHTML = events.map(e => `
        <tr>
            <td>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="font-size:1.2rem;">${e.emoji || '📅'}</span>
                    <span style="font-weight:600; color:#fff;">${e.title}</span>
                </div>
            </td>
            <td><span class="badge" style="background: ${e.type_color}22; color:${e.type_color}; border:1px solid ${e.type_color}44;">${e.type_name}</span></td>
            <td>
                <div style="color:var(--neon-blue); font-size:0.9rem;">${e.event_date}</div>
                <div style="font-size: 0.75rem; color: var(--text-muted);">${(e.start_time || '').substr(0, 5)}</div>
            </td>
            <td style="text-align:right;">
                <button class="action-btn edit" style="padding: 4px 10px; font-size:0.75rem;" onclick="editUserEvent(${e.id})">EDIT</button>
                <button class="action-btn delete" style="padding: 4px 10px; font-size:0.75rem;" onclick="deleteUserEvent(${e.id}, ${userId})">DEL</button>
            </td>
        </tr>
    `).join('');
}

async function deleteUserEvent(eventId, userId) {
    showConfirm(
        'Delete User Event?',
        'This will remove the event from this user\'s schedule.',
        async () => {
            showLoading();
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', eventId);

            try {
                const res = await fetch('api/events.php', { method: 'POST', body: formData });
                const data = await res.json();
                hideLoading();

                if (data.success) {
                    showToast('Event removed', 'success');
                    loadUserEvents(userId); // Reload list
                    loadDashboard(); // Update stats
                } else {
                    showToast(data.message, 'error');
                }
            } catch (err) {
                hideLoading();
                showToast('Failed to delete event', 'error');
            }
        }
    );
}
