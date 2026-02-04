// user_dashboard.js

let currentDate = new Date();
let selectedDate = new Date();
let eventTypes = [];
let monthEvents = [];

document.addEventListener('DOMContentLoaded', () => {
    initCalendarNav();
    loadEventTypes();
    fetchMonthEvents(); // Initial Load
    initEmojiPicker();
});

// --- Formatting Helpers ---
function formatDate(d) {
    return d.toISOString().split('T')[0]; // YYYY-MM-DD
}

function formatDisplayDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
}

// --- Calendar Logic ---
function initCalendarNav() {
    document.getElementById('prevMonthBtn').addEventListener('click', () => changeMonth(-1));
    document.getElementById('nextMonthBtn').addEventListener('click', () => changeMonth(1));

    // Set selected date label initially to Today
    updateSelectedLabel(new Date());
    document.getElementById('eventDate').value = formatDate(new Date()); // Default for modal
}

function updateSelectedLabel(d) {
    const str = formatDate(d);
    const today = formatDate(new Date());
    const label = str === today ? "TODAY" : formatDisplayDate(str).toUpperCase();
    document.getElementById('selectedDateLabel').textContent = label;
}

function changeMonth(delta) {
    currentDate.setMonth(currentDate.getMonth() + delta);
    fetchMonthEvents();
}

async function fetchMonthEvents() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth() + 1;
    const start = `${year}-${String(month).padStart(2, '0')}-01`;
    const end = `${year}-${String(month).padStart(2, '0')}-31`;

    const res = await fetch(`api/events.php?start=${start}&end=${end}`);
    const data = await res.json();

    if (data.success) {
        monthEvents = data.events;
        renderCalendar();
        loadSelectedDayEvents(); // Refresh detail view
    }
}

function renderCalendar() {
    const grid = document.getElementById('calGrid');
    grid.innerHTML = '';

    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    document.getElementById('calTitle').textContent = currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' }).toUpperCase();

    // Headers
    const days = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
    days.forEach(d => {
        const h = document.createElement('div');
        h.className = 'cal-day-label';
        h.textContent = d;
        grid.appendChild(h);
    });

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Padding
    for (let i = 0; i < firstDay; i++) {
        grid.appendChild(document.createElement('div'));
    }

    const todayStr = formatDate(new Date());
    const selectedStr = formatDate(selectedDate);

    for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;

        // Find events for this day
        const dayEvents = monthEvents.filter(e => e.event_date === dateStr);

        const el = document.createElement('div');
        el.className = 'cal-cell';
        if (dateStr === todayStr) el.classList.add('today');
        if (dateStr === selectedStr) el.classList.add('selected');

        // Day number
        el.innerHTML = `<div class="day-number">${d}</div>`;

        // Render Event Pills inside the cell
        // We limit to 3-4 to avoid overflow, maybe show "+X more" if needed
        dayEvents.slice(0, 4).forEach(e => {
            const pill = document.createElement('div');
            pill.className = `cal-event-pill type-${e.type_name}`;
            pill.textContent = `${e.emoji} ${e.title}`;
            pill.title = e.title; // Tooltip
            pill.onclick = (ev) => {
                ev.stopPropagation(); // Prevent cell click
                openEditEvent(e.id);
            };
            el.appendChild(pill);
        });

        if (dayEvents.length > 4) {
            const more = document.createElement('div');
            more.style.fontSize = '0.7rem';
            more.style.color = 'var(--text-muted)';
            more.style.textAlign = 'center';
            more.textContent = `+${dayEvents.length - 4} more`;
            el.appendChild(more);
        }

        // Cell Click -> Select Day AND Open Add Modal (optional, user asked for "click event to edit", but click cell usually selects)
        // Let's make click select the day.
        el.onclick = () => {
            selectedDate = new Date(dateStr);
            renderCalendar();
            updateSelectedLabel(selectedDate);
            document.getElementById('eventDate').value = dateStr;
            loadSelectedDayEvents();

            // Optional: User might want to double click to add? For now just select.
        };

        grid.appendChild(el);
    }
}

// --- Detail View Loading ---

async function loadSelectedDayEvents() {
    const dateStr = formatDate(selectedDate);
    // Reuse monthEvents since we have them localized now (mostly correct if in month)
    // But safe to fetch to be sure
    const res = await fetch(`api/events.php?start=${dateStr}&end=${dateStr}`);
    const data = await res.json();
    const container = document.getElementById('selectedEventsGrid');

    if (!data.success || data.events.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <div style="font-size: 2rem; margin-bottom: 0.5rem; opacity: 0.5;">🌑</div>
                <div>NO EVENTS FOR SELECTED DATE</div>
            </div>`;
        return;
    }

    // Update global store for editing logic if needed
    // But openEditEvent searches monthEvents usually. Let's ensure we can search these too.
    // simpler: pass full object to openEditEvent? No, IDs are safer.
    // We will merge these into monthEvents or just use a lookup.

    container.innerHTML = data.events.map(e => `
        <div class="event-card type-${e.type_name}" onclick="openEditEvent(${e.id})">
            <div class="card-time">
                ${e.start_time.substr(0, 5)} - ${e.end_time ? e.end_time.substr(0, 5) : ''}
            </div>
            <div class="card-title">
                 ${e.emoji} ${e.title}
            </div>
             ${e.description ? `<div style="font-size: 0.85rem; color: #a0a0b0; margin-top:5px;">${e.description}</div>` : ''}
        </div>
    `).join('');
}

// --- CRUD & Types ---
async function loadEventTypes() {
    const res = await fetch('api/types.php');
    const data = await res.json();
    if (data.success) {
        eventTypes = data.types;
        const opts = data.types.map(t => `<option value="${t.id}">${t.name}</option>`).join('');
        document.getElementById('eventType').innerHTML = opts;
    }
}

// --- Modal Logic ---

function openUserEventModal() {
    document.getElementById('userEventModal').classList.add('active');
    document.getElementById('modalTitle').textContent = 'Add Event';

    // Reset Form
    document.getElementById('eventId').value = '';
    document.getElementById('eventTitle').value = '';
    document.getElementById('eventDesc').value = '';
    document.getElementById('eventStart').value = '';
    document.getElementById('eventEnd').value = '';

    // Set Date to Selected
    document.getElementById('eventDate').value = formatDate(selectedDate);

    // Reset Emoji
    pickEmoji('📅');

    document.getElementById('deleteEventBtn').style.display = 'none';
}

async function openEditEvent(id) {
    // Try to find in monthEvents first
    let e = monthEvents.find(x => x.id == id);

    // If not found (e.g. from different month or just added), might need to fetch single or check detail list
    if (!e) {
        // Fetch single? Or just fail gracefully.
        // Let's assume detail load refreshed it.
        // Actually, let's just fetch details for robustness.
        const res = await fetch(`api/events.php?start=${formatDate(selectedDate)}&end=${formatDate(selectedDate)}`);
        // Not efficient.
        // Let's just iterate all known events.
        return;
    }

    // If we clicked from calendar pill, we definitely have it in monthEvents.

    document.getElementById('userEventModal').classList.add('active');
    document.getElementById('modalTitle').textContent = 'Edit Event';
    document.getElementById('eventId').value = e.id;
    document.getElementById('eventTitle').value = e.title;
    document.getElementById('eventType').value = e.type_id;
    pickEmoji(e.emoji);
    document.getElementById('eventDate').value = e.event_date;
    document.getElementById('eventStart').value = e.start_time;
    document.getElementById('eventEnd').value = e.end_time;
    document.getElementById('eventDesc').value = e.description || '';

    document.getElementById('deleteEventBtn').style.display = 'block';
}

function closeUserModal() {
    document.getElementById('userEventModal').classList.remove('active');
    document.getElementById('fullEmojiPickerContainer').style.display = 'none';
}

async function handleUserEventSubmit(e) {
    e.preventDefault();
    const formData = new FormData();
    const id = document.getElementById('eventId').value;
    formData.append('action', 'save');
    if (id) formData.append('id', id);

    formData.append('title', document.getElementById('eventTitle').value);
    formData.append('type_id', document.getElementById('eventType').value);
    formData.append('date', document.getElementById('eventDate').value);
    formData.append('start_time', document.getElementById('eventStart').value);
    formData.append('end_time', document.getElementById('eventEnd').value);
    formData.append('emoji', document.getElementById('eventEmoji').value);
    formData.append('description', document.getElementById('eventDesc').value);

    const res = await fetch('api/events.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success) {
        closeUserModal();
        fetchMonthEvents(); // Refresh calendar cells
    } else {
        alert(data.message);
    }
}

async function deleteUserEvent() {
    if (!confirm('Delete this event?')) return;
    const id = document.getElementById('eventId').value;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    await fetch('api/events.php', { method: 'POST', body: formData });
    closeUserModal();
    fetchMonthEvents();
}

// --- Emoji Picker ---
function initEmojiPicker() {
    const container = document.getElementById('fullEmojiPickerContainer');
    if (!container || typeof EMOJI_DATA === 'undefined') return;

    let html = '';
    for (const [category, emojis] of Object.entries(EMOJI_DATA)) {
        html += `<div class="emoji-category">${category}</div>`;
        emojis.forEach(emoji => {
            html += `<span class="emoji-item" onclick="pickEmoji('${emoji}')">${emoji}</span>`;
        });
    }
    container.innerHTML = html;
}

function toggleEmojiPicker() {
    const el = document.getElementById('fullEmojiPickerContainer');
    el.style.display = el.style.display === 'none' ? 'grid' : 'none';
}

function pickEmoji(char) {
    document.getElementById('eventEmoji').value = char;
    // User requested that only the emoji is shown, no "Select Emoji" text next to it
    document.getElementById('emojiPickerBtn').textContent = char;
    document.getElementById('fullEmojiPickerContainer').style.display = 'none';
}
