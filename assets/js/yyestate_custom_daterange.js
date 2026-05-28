
const input       = document.getElementById('dateRange');
const popup       = document.getElementById('calendarPopup');
const fromDisplay = document.getElementById('fromDisplay');
const toDisplay   = document.getElementById('toDisplay');
const clearBtn    = document.getElementById('clearBtn');
const applyBtn    = document.getElementById('applyBtn');

let start    = null;
let end      = null;
let baseDate = new Date(2026, 1, 1); // February 2026

const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];

function formatDate(d, withYear = true) {
    if (!d) return '—';
    const opt = withYear 
        ? { month: 'short', day: 'numeric', year: 'numeric' }
        : { month: 'short', day: 'numeric' };
    return d.toLocaleDateString('en-US', opt);
}

function updateDisplays() {
    fromDisplay.textContent = formatDate(start);
    toDisplay.textContent   = formatDate(end);
}

function createCalendar(container, offsetMonth) {
    container.innerHTML = '';

    const date = new Date(baseDate);
    date.setMonth(date.getMonth() + offsetMonth);

    const header = document.createElement('div');
    header.className = 'calendar-header';
    header.innerHTML = `
        <span class="month-nav" data-dir="-1">&#10094;</span>
        <span>${months[date.getMonth()]} ${date.getFullYear()}</span>
        <span class="month-nav" data-dir="1">&#10095;</span>
    `;
    container.appendChild(header);

    const grid = document.createElement('div');
    grid.className = 'calendar-grid';
    container.appendChild(grid);

    ['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(d => {
        const el = document.createElement('div');
        el.className = 'day-name';
        el.textContent = d;
        grid.appendChild(el);
    });

    const first = new Date(date.getFullYear(), date.getMonth(), 1);
    const last  = new Date(date.getFullYear(), date.getMonth() + 1, 0);
    let weekday = first.getDay();

    for (let i = 0; i < weekday; i++) {
        grid.appendChild(document.createElement('div'));
    }

    const today = new Date();

    for (let d = 1; d <= last.getDate(); d++) {
        const dayEl = document.createElement('div');
        dayEl.classList.add('dayss');
        dayEl.textContent = d;

        const thisDate = new Date(date.getFullYear(), date.getMonth(), d);

        if (thisDate.toDateString() === today.toDateString()) {
            dayEl.classList.add('today');
        }

        if (start && end && thisDate >= start && thisDate <= end) {
            dayEl.classList.add('in-range');
        }
        if (start && thisDate.toDateString() === start.toDateString()) {
            dayEl.classList.add('start');
        }
        if (end && thisDate.toDateString() === end.toDateString()) {
            dayEl.classList.add('end');
        }

        dayEl.addEventListener('click', () => {
            if (!start || end) {
                start = thisDate;
                end = null;
            } else {
                end = thisDate;
                if (end < start) [start, end] = [end, start];
            }
            renderBothCalendars();   // DO NOT CLOSE
        });

        grid.appendChild(dayEl);
    }

    header.querySelectorAll('.month-nav').forEach(nav => {
        nav.addEventListener('click', () => {
            const dir = parseInt(nav.dataset.dir);
            baseDate.setMonth(baseDate.getMonth() + dir);
            renderBothCalendars();
        });
    });
}

function renderBothCalendars() {
    createCalendar(document.getElementById('cal1'), 0);
    createCalendar(document.getElementById('cal2'), 1);
    updateDisplays();
}

function saveAndClose() {
    if (start && end) {
        const fmt = d => d.toLocaleDateString('en-US', {
            month: '2-digit',
            day: '2-digit',
            year: 'numeric'
        });
        input.value = `${fmt(start)} - ${fmt(end)}`;
    } else {
        input.value = '';
    }
    popup.style.display = 'none';
}

/* ------------------- BEHAVIOR CONTROL ------------------- */

// open popup
input.addEventListener('click', (e) => {
    e.stopPropagation();
    popup.style.display = 'block';
    renderBothCalendars();
});

// IMPORTANT — prevent date clicks from closing popup
popup.addEventListener('click', e => e.stopPropagation());

// click outside closes
document.addEventListener('click', () => {
    popup.style.display = 'none';
});

// clear button
clearBtn.onclick = () => {
    start = null;
    end   = null;
    input.value = '';
    renderBothCalendars();
};

// apply button
applyBtn.onclick = saveAndClose;
