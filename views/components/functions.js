// Helper untuk menghindari XSS
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}


// FUNGSI Component card

function createSensorCardElement(title, value, unit) {
    const cardDiv = document.createElement('div');
    cardDiv.className = 'bg-white rounded-xl shadow p-4 flex items-center justify-between transition hover:shadow-md';
    cardDiv.innerHTML = `
        <div class="flex items-center gap-3">
            <div>
                <h3 class="text-gray-500 text-sm">${escapeHtml(title)}</h3>
                <p class="text-2xl font-bold" id="val-${title.replace(/\s/g, '')}">${value} <span class="text-sm font-normal">${escapeHtml(unit)}</span></p>
            </div>
        </div>
        <div class="text-gray-400"><i class="fas fa-microchip"></i></div>
    `;
    return cardDiv;
}

function createGaugeCardElement(id, title, sensorType) {
    const cardDiv = document.createElement('div');
    cardDiv.id = id;
    cardDiv.className = 'bg-white rounded-xl shadow p-4';
    cardDiv.innerHTML = `<h3 class="text-gray-500 text-sm mb-2">${escapeHtml(title)}</h3><div id="gaugeContainer-${id}" class="flex justify-center"></div>`;
    cardDiv.dataset.sensorType = sensorType;
    cardDiv.dataset.gaugeId = id;
    return cardDiv;
}

function createChartCardElement(id, title, sensorType) {
    const cardDiv = document.createElement('div');
    cardDiv.id = id;
    cardDiv.className = 'bg-white rounded-xl shadow p-4';
    cardDiv.innerHTML = `<h3 class="text-gray-500 text-sm mb-2">${escapeHtml(title)}</h3><canvas id="chartCanvas-${id}" width="400" height="200"></canvas>`;
    cardDiv.dataset.sensorType = sensorType;
    cardDiv.dataset.chartId = id;
    return cardDiv;
}

function createButtonCardElement(id, title) {
    const cardDiv = document.createElement('div');
    cardDiv.id = id;
    cardDiv.className = 'bg-white rounded-xl shadow p-4';
    cardDiv.innerHTML = `<h3 class="text-gray-500 text-sm mb-2">${escapeHtml(title)}</h3><div id="toggleContainer-${id}"></div>`;
    cardDiv.dataset.buttonId = id;
    return cardDiv;
}


// FUNGSI GAUGE (dengan multiple instance support)

if (!window.gaugeUpdaters) window.gaugeUpdaters = {};

function createGaugeWithId(containerId, value, label, gaugeId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';
    const canvas = document.createElement('canvas');
    canvas.width = 200;
    canvas.height = 200;
    canvas.classList.add('gauge-canvas');
    container.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    
    function drawGauge(val) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const startAngle = -0.5 * Math.PI;
        const endAngle = startAngle + (val / 100) * 2 * Math.PI;
        ctx.beginPath();
        ctx.arc(100, 100, 80, 0, 2 * Math.PI);
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 15;
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(100, 100, 80, startAngle, endAngle);
        ctx.strokeStyle = '#22c55e';
        ctx.lineWidth = 15;
        ctx.stroke();
        ctx.font = 'bold 28px sans-serif';
        ctx.fillStyle = '#1f2937';
        ctx.fillText(`${Math.round(val)}%`, 75, 115);
        ctx.font = '12px sans-serif';
        ctx.fillStyle = '#6b7280';
        ctx.fillText(label, 75, 145);
    }
    drawGauge(value);
    window.gaugeUpdaters[gaugeId] = drawGauge;
}


// FUNGSI LAMA 
function createSensorCard(containerId, title, value, unit, iconClass) {
    const container = document.getElementById(containerId);
    const card = createSensorCardElement(title, value, unit, iconClass);
    container.appendChild(card);
    return card;
}

function updateSensorCardValue(title, newValue) {
    const spanId = `val-${title.replace(/\s/g, '')}`;
    const span = document.getElementById(spanId);
    if (span) {
        const unitSpan = span.querySelector('span.text-sm');
        const unit = unitSpan ? unitSpan.innerText : '';
        span.innerHTML = `${newValue} <span class="text-sm font-normal">${unit}</span>`;
    }
}

function createGauge(containerId, value, label = 'Kelembaban') {
    // Versi lama langsung pakai containerId, tidak menyimpan updater secara global dengan id
    // Kita buat ulang agar tetap bisa dipakai di dashboard lama
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';
    const canvas = document.createElement('canvas');
    canvas.width = 200;
    canvas.height = 200;
    canvas.classList.add('gauge-canvas');
    container.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    function drawGauge(val) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const startAngle = -0.5 * Math.PI;
        const endAngle = startAngle + (val / 100) * 2 * Math.PI;
        ctx.beginPath();
        ctx.arc(100, 100, 80, 0, 2 * Math.PI);
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 15;
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(100, 100, 80, startAngle, endAngle);
        ctx.strokeStyle = '#22c55e';
        ctx.lineWidth = 15;
        ctx.stroke();
        ctx.font = 'bold 28px sans-serif';
        ctx.fillStyle = '#1f2937';
        ctx.fillText(`${Math.round(val)}%`, 75, 115);
        ctx.font = '12px sans-serif';
        ctx.fillStyle = '#6b7280';
        ctx.fillText(label, 75, 145);
    }
    drawGauge(value);
    window.updateGauge = drawGauge; // untuk kompatibilitas lama (satu gauge)
}

function createToggleButton(containerId, initialState, onChange) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';
    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-center gap-4';
    const label = document.createElement('span');
    label.innerText = 'Pompa Irigasi: ';
    label.className = 'font-medium';
    const toggle = document.createElement('div');
    toggle.className = `toggle-switch ${initialState ? 'active' : ''}`;
    const knob = document.createElement('div');
    knob.className = 'knob';
    toggle.appendChild(knob);
    toggle.addEventListener('click', () => {
        const newState = !toggle.classList.contains('active');
        if (newState) toggle.classList.add('active');
        else toggle.classList.remove('active');
        if (onChange) onChange(newState);
    });
    wrapper.appendChild(label);
    wrapper.appendChild(toggle);
    container.appendChild(wrapper);
    return toggle;
}

let chartInstance = null;

function renderLineChart(canvasId, labels, data, label = 'Nilai Sensor') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (chartInstance) {
        chartInstance.destroy();
    }
    chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: data,
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}