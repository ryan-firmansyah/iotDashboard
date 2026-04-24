<?php
// views/dashboard.php
$isViewOnly = isset($_GET['viewonly']) && $_GET['viewonly'] == '1';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Dashboard <?php echo $isViewOnly ? '(View Only)' : ''; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .toggle-switch {
            width: 60px;
            height: 30px;
            background-color: #ccc;
            border-radius: 30px;
            position: relative;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
        }
        .toggle-switch.active {
            background-color: #4caf50;
        }
        .toggle-switch .knob {
            width: 26px;
            height: 26px;
            background-color: white;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: 0.3s;
        }
        .toggle-switch.active .knob {
            left: 32px;
        }
        .gauge-canvas {
            width: 200px;
            height: 200px;
        }
        .delete-card-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            text-align: center;
            cursor: pointer;
            z-index: 10;
            line-height: 24px;
            font-weight: bold;
        }
        /* Mode normal */
        .sidebar-fixed { width: 12rem; position: fixed; top: 3rem; left: 0; bottom: 0; background-color: #1f2937; z-index: 10; }
        .main-content { margin-left: 12rem; margin-top: 4rem; padding: 1rem; }
        
        /* Mode view-only */
        body.view-only .main-content { margin-left: 0; margin-top: 1rem; }
        
        @media (max-width: 768px) {
            .sidebar-fixed { width: 100%; height: auto; position: relative; top: 0; }
            .main-content { margin-left: 0; margin-top: 0; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans <?php echo $isViewOnly ? 'view-only' : ''; ?>">

<?php if (!$isViewOnly): ?>
<?php include 'navbar.php'; ?>
<?php include 'sidebar.php'; ?>
<?php endif; ?>

<div class="main-content">
    <div class="container mx-auto px-4 py-6 max-w-6xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Panel Kontrol</h1>
            <?php if (!$isViewOnly): ?>
            <div>
                <button id="addCardNavBtn" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition hidden">+ Tambah Card</button>
                <button id="shareBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">Share</button>
                <button id="navbarEditMode" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">Mode Edit</button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Container untuk semua card -->
        <div id="dashboardContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
    </div>
</div>

<!-- Modal -->
<div id="cardModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <!-- Panel Modal -->
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Tambah Card Baru</h3>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">Jenis Card</label>
                            <select id="cardTypeSelect" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="sensor">Value Display</option>
                                <option value="gauge">Gauge</option>
                                <option value="chart">Chart</option>
                                <option value="button">Button/Toggle</option>
                            </select>
                        </div>
                        <div id="dynamicFields" class="mt-4 space-y-3">
                            <!-- Field dinamis akan diisi JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button id="modalSubmitBtn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Tambah</button>
                <button id="modalCancelBtn" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
            </div>
        </div>
    </div>
</div>

<script src="/iot-dashboard/views/components/functions.js"></script>

<script>
    // ====================== LOGIKA DASHBOARD DINAMIS ======================
    let editMode = false;
    let currentCards = [];
    const isViewOnly = <?php echo $isViewOnly ? 'true' : 'false'; ?>;

    async function loadConfig() {
        try {
            const response = await fetch('?route=api/config');
            const data = await response.json();
            if (data.success) {
                currentCards = data.cards;
                renderDashboard();
            } else {
                console.error('Gagal load config');
            }
        } catch (err) {
            console.error('Error load config:', err);
        }
    }

    function renderDashboard() {
        const container = document.getElementById('dashboardContainer');
        container.innerHTML = '';

        if (currentCards.length === 0) {
            container.innerHTML = '<div class="col-span-full text-center text-gray-400 py-10">Belum ada card. Tambahkan card di mode edit.</div>';
            return;
        }

        currentCards.forEach(card => {
            const cardData = JSON.parse(card.card_data);
            let cardElement = null;

            if (card.card_type === 'sensor') {
                cardElement = createSensorCardElement(
                    cardData.title,
                    '--',
                    cardData.unit || ''
                );
                cardElement.dataset.sensorType = cardData.sensorType;
                cardElement.dataset.valueId = `val-${cardData.title.replace(/\s/g, '')}`;
            } 
            else if (card.card_type === 'gauge') {
                const gaugeId = `gauge-${card.id}`;
                cardElement = createGaugeCardElement(gaugeId, cardData.title, cardData.sensorType);
                setTimeout(() => {
                    createGaugeWithId(`gaugeContainer-${gaugeId}`, 0, cardData.label || cardData.title, gaugeId);
                }, 0);
            }
            else if (card.card_type === 'chart') {
                const chartId = `chart-${card.id}`;
                cardElement = createChartCardElement(chartId, cardData.title, cardData.sensorType);
                setTimeout(() => {
                    renderLineChart(`chartCanvas-${chartId}`, [], [], cardData.label || 'Nilai');
                }, 0);
            }
            else if (card.card_type === 'button') {
                const buttonId = `toggle-${card.id}`;
                cardElement = createButtonCardElement(buttonId, cardData.title);
                setTimeout(() => {
                    createToggleButton(`toggleContainer-${buttonId}`, false, async (newState) => {
                        if (!isViewOnly) {
                            await fetch('?route=api/switch', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/json'},
                                body: JSON.stringify({state: newState})
                            });
                        } else {
                            alert('Mode view only, tidak dapat mengontrol.');
                        }
                    });
                    fetch('?route=api/data').then(res => res.json()).then(data => {
                        const toggleDiv = document.querySelector(`#toggleContainer-${buttonId} .toggle-switch`);
                        if (toggleDiv && data.switch !== undefined) {
                            if (data.switch && !toggleDiv.classList.contains('active')) toggleDiv.classList.add('active');
                            else if (!data.switch && toggleDiv.classList.contains('active')) toggleDiv.classList.remove('active');
                        }
                    });
                }, 0);
            }

            if (cardElement) {
                if (editMode && !isViewOnly) {
                    cardElement.classList.add('relative');
                    const delBtn = document.createElement('div');
                    delBtn.className = 'delete-card-btn';
                    delBtn.innerHTML = '✕';
                    delBtn.onclick = async (e) => {
                        e.stopPropagation();

                        const confirm = await Swal.fire({
                            title: 'Hapus Card?',
                            text: "Card ini akan dihapus secara permanen!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal',
                            width: '28rem',
                            padding: '1rem'
                        });

                        if (confirm.isConfirmed) {
                            await fetch('?route=api/config/delete', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/json'},
                                body: JSON.stringify({id: card.id})
                            });
                            loadConfig();

                            Swal.fire({
                                position: "top-end",
                                text: 'Card telah dihapus.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                width: '24rem'
                            });
                        }
                    };
                    cardElement.appendChild(delBtn);
                }
                container.appendChild(cardElement);
            }
        });
    }

    async function refreshSensorData() {
        try {
            const response = await fetch('?route=api/data');
            const data = await response.json();
            if (!data.sensors) return;

            document.querySelectorAll('#dashboardContainer > div').forEach(cardDiv => {
                const sensorType = cardDiv.dataset.sensorType;
                if (sensorType && data.sensors[sensorType] !== undefined) {
                    const valueSpan = cardDiv.querySelector(`[id^="val-"]`);
                    if (valueSpan) {
                        const unitSpan = valueSpan.querySelector('span.text-sm');
                        const unit = unitSpan ? unitSpan.innerText : '';
                        valueSpan.innerHTML = `${data.sensors[sensorType]} <span class="text-sm font-normal">${unit}</span>`;
                    }
                }
                if (cardDiv.dataset.gaugeId && data.sensors.kelembaban !== undefined) {
                    const gaugeId = cardDiv.dataset.gaugeId;
                    if (window.gaugeUpdaters && window.gaugeUpdaters[gaugeId]) {
                        window.gaugeUpdaters[gaugeId](data.sensors.kelembaban);
                    }
                }
                if (cardDiv.dataset.chartId && data.history) {
                    const chartId = cardDiv.dataset.chartId;
                    const canvasId = `chartCanvas-${chartId}`;
                    if (document.getElementById(canvasId) && data.history.labels && data.history.values) {
                        renderLineChart(canvasId, data.history.labels, data.history.values, 'Nilai');
                    }
                }
            });
        } catch (err) {
            console.error('Gagal refresh data sensor:', err);
        }
    }

    // ========== MODAL TAMBAH CARD ==========
    const modal = document.getElementById('cardModal');
    const cardTypeSelect = document.getElementById('cardTypeSelect');
    const dynamicFieldsDiv = document.getElementById('dynamicFields');

    // Fungsi render field dinamis berdasarkan jenis card
    function renderDynamicFields() {
        const type = cardTypeSelect.value;
        let html = '';
        if (type === 'sensor') {
            html = `
                <div><label class="block text-sm font-medium">Judul Sensor</label><input type="text" id="sensorTitle" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Suhu Tanah"></div>
                <div><label class="block text-sm font-medium">Tipe Sensor</label><select id="sensorType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"><option value="suhu">suhu</option><option value="kelembaban">kelembaban</option><option value="cahaya">cahaya</option></select></div>
                <div><label class="block text-sm font-medium">Satuan</label><input type="text" id="sensorUnit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="°C, %, lux"></div>
                
            `;
        } else if (type === 'gauge') {
            html = `
                <div><label class="block text-sm font-medium">Judul Gauge</label><input type="text" id="gaugeTitle" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Kelembaban Tanah"></div>
                <div><label class="block text-sm font-medium">Tipe Sensor</label><select id="gaugeSensorType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"><option value="suhu">suhu</option><option value="kelembaban" selected>kelembaban</option><option value="cahaya">cahaya</option></select></div>
            `;
        } else if (type === 'chart') {
            html = `
                <div><label class="block text-sm font-medium">Judul Chart</label><input type="text" id="chartTitle" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Tren Suhu"></div>
                <div><label class="block text-sm font-medium">Tipe Sensor</label><select id="chartSensorType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"><option value="suhu">suhu</option><option value="kelembaban">kelembaban</option><option value="cahaya">cahaya</option></select></div>
            `;
        } else if (type === 'button') {
            html = `
                <div><label class="block text-sm font-medium">Judul Tombol</label><input type="text" id="buttonTitle" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Pompa Irigasi"></div>
            `;
        }
        dynamicFieldsDiv.innerHTML = html;
    }

    // Event saat ganti jenis card
    cardTypeSelect.addEventListener('change', renderDynamicFields);

    // Batal
    document.getElementById('modalCancelBtn').addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // Submit tambah card
    document.getElementById('modalSubmitBtn').addEventListener('click', async () => {
        const type = cardTypeSelect.value;
        let cardData = {};
        if (type === 'sensor') {
            const title = document.getElementById('sensorTitle')?.value;
            const sensorType = document.getElementById('sensorType')?.value;
            const unit = document.getElementById('sensorUnit')?.value;
            const icon = document.getElementById('sensorIcon')?.value;
            if (!title || !sensorType) {
                alert('Judul dan tipe sensor wajib diisi');
                return;
            }
            cardData = { title, sensorType, unit: unit || '', icon: icon || 'fa-microchip' };
        } else if (type === 'gauge') {
            const title = document.getElementById('gaugeTitle')?.value;
            const sensorType = document.getElementById('gaugeSensorType')?.value;
            if (!title || !sensorType) {
                alert('Judul gauge wajib diisi');
                return;
            }
            cardData = { title, sensorType, label: title };
        } else if (type === 'chart') {
            const title = document.getElementById('chartTitle')?.value;
            const sensorType = document.getElementById('chartSensorType')?.value;
            if (!title || !sensorType) {
                alert('Judul chart wajib diisi');
                return;
            }
            cardData = { title, sensorType, label: title };
        } else if (type === 'button') {
            const title = document.getElementById('buttonTitle')?.value;
            if (!title) {
                alert('Judul tombol wajib diisi');
                return;
            }
            cardData = { title, action: 'toggle' };
        }
        
        const response = await fetch('?route=api/config/add', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ card_type: type, card_data: cardData })
        });
        const result = await response.json();
        if (result.success) {
            modal.classList.add('hidden');
            loadConfig(); // reload dashboard
        } else {
            alert('Gagal menambah card');
        }
    });

    // Menutup modal jika klik di luar (overlay)
    document.querySelector('#cardModal .fixed.inset-0.bg-gray-500')?.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // Hanya jika bukan view-only
    if (!isViewOnly) {
        document.getElementById('navbarEditMode')?.addEventListener('click', () => {
            editMode = !editMode;
            const btn = document.getElementById('navbarEditMode');
            btn.textContent = editMode ? 'Mode View' : 'Mode Edit';
            document.getElementById('addCardNavBtn');
            if (editMode) {
                addCardNavBtn.classList.remove('hidden');
            } else {
                addCardNavBtn.classList.add('hidden');
            }
            renderDashboard();
        });

        // Event listener tombol Tambah Card (buka modal)
        document.getElementById('addCardNavBtn')?.addEventListener('click', () => {
            renderDynamicFields(); // set field sesuai jenis default (sensor)
            modal.classList.remove('hidden');
        });

        // Tombol Share
        document.getElementById('shareBtn')?.addEventListener('click', () => {
            const shareUrl = window.location.href.split('?')[0] + '?viewonly=1';
            navigator.clipboard.writeText(shareUrl).then(() => {
                // alert('Link view-only telah disalin ke clipboard!\n' + shareUrl);
                Swal.fire({
                    text: "Link web panel telah disalin ke clipboard!\n" + shareUrl,
                    width: '28rem',          // Sesuaikan ukuran lebar
                    padding: '1rem',         // Sesuaikan ruang di dalam popup
                    confirmButtonText: 'OK'
                });
            }).catch(() => {
                prompt('Salin link ini secara manual:', shareUrl);
            });
        });
    }

    // Mulai dashboard
    loadConfig();
    setInterval(refreshSensorData, 5000);
    setInterval(async () => {
        if (!isViewOnly) {
            await fetch('?route=api/simulate');
        }
        refreshSensorData();
    }, 10000);
</script>
</body>
</html>