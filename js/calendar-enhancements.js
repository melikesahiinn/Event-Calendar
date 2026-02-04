// Calendar Enhancement Functions
let currentMiniMonth = new Date();
let selectedDate = null;

// Render Mini Calendar
function renderMiniCalendar() {
    const year = currentMiniMonth.getFullYear();
    const month = currentMiniMonth.getMonth();

    // Update month display
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    document.getElementById('miniCalendarMonth').textContent = `${monthNames[month]} ${year}`;

    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startingDayOfWeek = firstDay.getDay();

    // Get previous month's last days
    const prevMonthLastDay = new Date(year, month, 0).getDate();

    const grid = document.getElementById('miniCalendarGrid');
    let html = '';

    // Day headers
    const dayHeaders = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
    dayHeaders.forEach(day => {
        html += `<div class="mini-calendar-day header">${day}</div>`;
    });

    // Previous month days
    for (let i = startingDayOfWeek - 1; i >= 0; i--) {
        const day = prevMonthLastDay - i;
        html += `<div class="mini-calendar-day other-month">${day}</div>`;
    }

    // Current month days
    const today = new Date();
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        const isToday = date.toDateString() === today.toDateString();
        const isSelected = selectedDate && date.toDateString() === selectedDate.toDateString();

        let classes = 'mini-calendar-day';
        if (isToday) classes += ' today';
        if (isSelected) classes += ' selected';

        html += `<div class="${classes}" onclick="selectMiniDate(${year}, ${month}, ${day})">${day}</div>`;
    }

    // Next month days
    const remainingCells = 42 - (startingDayOfWeek + daysInMonth);
    for (let day = 1; day <= remainingCells; day++) {
        html += `<div class="mini-calendar-day other-month">${day}</div>`;
    }

    grid.innerHTML = html;
}

// Change mini calendar month
function changeMiniMonth(delta) {
    currentMiniMonth.setMonth(currentMiniMonth.getMonth() + delta);
    renderMiniCalendar();
}

// Select date from mini calendar
function selectMiniDate(year, month, day) {
    selectedDate = new Date(year, month, day);

    // Find the Monday of the week containing this date
    const dayOfWeek = selectedDate.getDay();
    const diff = selectedDate.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1);
    currentWeekStart = new Date(selectedDate);
    currentWeekStart.setDate(diff);

    renderMiniCalendar();
    fetchCalendarEvents();
}

// Go to today
function goToToday() {
    const today = new Date();
    currentWeekStart = new Date(today);
    const dayOfWeek = today.getDay();
    const diff = today.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1);
    currentWeekStart.setDate(diff);

    currentMiniMonth = new Date(today);
    selectedDate = today;

    renderMiniCalendar();
    fetchCalendarEvents();
}

// Change week
function changeWeek(delta) {
    currentWeekStart.setDate(currentWeekStart.getDate() + (delta * 7));
    fetchCalendarEvents();
}

// Toggle mini calendar visibility
function toggleMiniCalendar() {
    const calendar = document.getElementById('miniCalendar');
    const btn = document.getElementById('calendarToggleBtn');

    if (calendar.style.display === 'none') {
        calendar.style.display = 'block';
        btn.style.background = 'rgba(0, 243, 255, 0.2)';
        btn.style.borderColor = 'var(--neon-blue)';
    } else {
        calendar.style.display = 'none';
        btn.style.background = 'rgba(0, 243, 255, 0.1)';
        btn.style.borderColor = 'rgba(0, 243, 255, 0.3)';
    }
}

// Format date helper
function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}
