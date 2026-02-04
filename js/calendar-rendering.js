// Enhanced Calendar Rendering Functions

// Render Weekly Calendar
function renderCalendar() {
    const container = document.getElementById('weeklyCalendar');
    if (!container) return;

    const days = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
    const today = new Date();

    let html = '';

    for (let i = 0; i < 7; i++) {
        const currentDay = new Date(currentWeekStart);
        currentDay.setDate(currentWeekStart.getDate() + i);

        const isToday = currentDay.toDateString() === today.toDateString();
        const dateStr = formatDate(currentDay);

        // Get events for this day and sort by time
        const dayEvents = calendarEvents
            .filter(e => e.scheduled_date === dateStr)
            .sort((a, b) => {
                const timeA = a.start_time || '00:00:00';
                const timeB = b.start_time || '00:00:00';
                return timeA.localeCompare(timeB);
            });

        html += `
            <div class="calendar-day ${isToday ? 'today' : ''}" 
                 data-date="${dateStr}"
                 ondrop="handleDrop(event)" 
                 ondragover="handleDragOver(event)"
                 ondragleave="handleDragLeave(event)">
                
                <div class="day-header">${days[i]}</div>
                <div class="day-number">${currentDay.getDate()}</div>
                
                <div class="day-events">
                    ${dayEvents.map(event => `
                        <div class="scheduled-event ${event.type_name}" 
                             onclick="showEventDetails(${event.id})"
                             data-event-id="${event.id}">
                            
                            <button class="event-remove-btn" onclick="removeEventFromCalendar(event, ${event.id})">×</button>
                            
                            <div class="event-time">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                ${event.start_time.substr(0, 5)}${event.end_time ? ' - ' + event.end_time.substr(0, 5) : ''}
                            </div>
                            
                            <div class="event-title">${event.emoji} ${event.title}</div>
                            
                            <div class="event-category" style="background: ${getCategoryColor(event.type_name)}20; color: ${getCategoryColor(event.type_name)};">
                                ${event.type_name}
                            </div>
                        </div>
                    `).join('')}
                </div>
                
                <div class="add-event-placeholder" 
                     onclick="createEventForDay('${dateStr}')"
                     ondrop="handleDrop(event)" 
                     ondragover="handleDragOver(event)"
                     ondragleave="handleDragLeave(event)">
                    + Add event
                </div>
            </div>
        `;
    }

    container.innerHTML = html;
    updateCalendarTitle();
}

// Get category color
function getCategoryColor(category) {
    const colors = {
        'Concert': '#00f3ff',
        'Workshop': '#0aff0a',
        'Film': '#bc13fe',
        'Exhibition': '#ff003c'
    };
    return colors[category] || '#00f3ff';
}

// Update calendar title
function updateCalendarTitle() {
    const endDate = new Date(currentWeekStart);
    endDate.setDate(endDate.getDate() + 6);

    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const startMonth = monthNames[currentWeekStart.getMonth()];
    const endMonth = monthNames[endDate.getMonth()];

    const title = `Week of ${startMonth} ${currentWeekStart.getDate()} - ${endMonth} ${endDate.getDate()}`;
    document.getElementById('calendarTitle').textContent = title;
}

// Remove event from calendar
async function removeEventFromCalendar(e, eventId) {
    e.stopPropagation();

    const formData = new FormData();
    formData.append('action', 'remove_from_calendar');
    formData.append('event_id', eventId);
    formData.append('user_id', userId);

    const res = await fetch('api/events.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
        await fetchCalendarEvents();
        await fetchRecommendedEvents();
    } else {
        alert(data.message || 'Failed to remove event');
    }
}

// Create event for specific day
function createEventForDay(dateStr) {
    document.getElementById('newEventDate').value = dateStr;
    openCreateEventModal();
}

// Drag and drop handlers
function handleDragOver(e) {
    e.preventDefault();
    e.currentTarget.classList.add('drag-over');
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('drag-over');
}

function handleDrop(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('drag-over');

    const eventId = e.dataTransfer.getData('eventId');
    const targetDate = e.currentTarget.closest('.calendar-day')?.dataset.date;

    if (eventId && targetDate) {
        addEventToCalendar(eventId, targetDate);
    }
}

// Add event to calendar
async function addEventToCalendar(eventId, date) {
    const formData = new FormData();
    formData.append('action', 'add_to_calendar');
    formData.append('event_id', eventId);
    formData.append('user_id', userId);
    formData.append('scheduled_date', date);

    const res = await fetch('api/events.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
        await fetchCalendarEvents();
        await fetchRecommendedEvents();
    } else {
        alert(data.message || 'Failed to add event');
    }
}
