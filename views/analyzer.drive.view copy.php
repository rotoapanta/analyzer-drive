<?php
/**
 * @var CView $this
 * @var array $data
 */

$session = CWebUser::$data['sessionid'] ?? '';

// Controls — selector de vehículo en el header
$html_page = (new CHtmlPage())
    ->setTitle(_('Analyzer Drive'))
    ->setControls(
        (new CTag('nav', true,
            (new CList())
                ->addItem([
                    new CLabel(_('Vehículo:'), 'vehicle-select'),
                    (new CDiv())->addClass(ZBX_STYLE_FORM_INPUT_MARGIN),
                    (new CSelect('vehicle_host'))
                        ->setId('vehicle-select')
                        ->addOptions(CSelect::createOptionsFromArray([
                            'vehiculo-01' => '🚗 vehiculo-01',
                            'vehiculo-02' => '🚗 vehiculo-02',
                        ]))
                        ->setAttribute('onchange', 'changeVehicle(this.value)')
                ])
        ))->setAttribute('aria-label', _('Content controls'))
    );

// Contenido Home tab
$home_content = (new CDiv())
    ->setId('analyzer-home')
    ->addItem((new CTag('p', true, ''))->setAttribute('id', 'analyzer-app'));

// Tabs nativos Zabbix
$tabs = (new CTabView())
    ->addTab('tabHome',  _('Home'),  $home_content)
    ->addTab('tabTrips', _('Trips'), (new CDiv())->setId('analyzer-trips'));

$html_page
    ->addItem($tabs)
    ->show();
?>

<style>
/* Solo estilos del contenido, sin fondo ni wrapper */
#analyzer-home { padding: 16px 0; }

.ad-tags { display:flex; gap:8px; justify-content:center; margin-bottom:10px; }
.tag { padding:4px 14px; border-radius:3px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:5px; }
.tag.locked { background:#e8f5e9; color:#2e7d32; }
.tag.engine { background:#fff3e0; color:#e65100; }
.tag.gps    { background:#e3f2fd; color:#1565c0; }
.tag .dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
.tag.locked .dot { background:#2e7d32; }
.tag.engine .dot { background:#e65100; }
.tag.gps .dot    { background:#1565c0; }

.ad-main { display:flex; gap:16px; flex-wrap:wrap; }
.ad-left   { flex:0 0 260px; display:flex; flex-direction:column; gap:16px; }
.ad-center { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; min-width:300px; }
.ad-right  { flex:0 0 240px; display:flex; flex-direction:column; gap:16px; }

.ad-panel { background:#fff; border-radius:4px; border:1px solid #d4d4d4; padding:14px; }
.ad-panel h4 { margin:0 0 10px; font-size:11px; letter-spacing:1px; color:#999; text-transform:uppercase; font-weight:600; border-bottom:1px solid #f0f0f0; padding-bottom:8px; }

.tele-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; font-size:13px; }
.tele-row .lbl { color:#555; }
.tele-row .val { font-weight:600; color:#1976d2; }
.progress-bar { height:5px; background:#e0e0e0; border-radius:2px; margin-bottom:10px; }
.progress-bar .fill { height:100%; border-radius:2px; background:#1976d2; transition:width 0.5s; }
.progress-bar .fill.green { background:#43a047; }

.tire-grid { display:grid; grid-template-columns:1fr 1fr; gap:6px; margin-top:8px; }
.tire { background:#f9f9f9; border:1px solid #e8e8e8; border-radius:3px; padding:7px 10px; }
.tire .tname { color:#999; font-size:10px; text-transform:uppercase; }
.tire .tval  { font-weight:600; color:#2e7d32; font-size:13px; }

.chassis-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
.chassis-header h4 { margin:0; padding:0; border:none; font-size:11px; letter-spacing:1px; color:#999; text-transform:uppercase; }
.badge-locked { font-size:11px; font-weight:600; color:#2e7d32; background:#e8f5e9; padding:2px 8px; border-radius:3px; }
.chassis-grid { display:grid; grid-template-columns:1fr 1fr; gap:5px; margin-bottom:8px; }
.ch-btn { background:#f5f7ff; border:1px solid #c5cfe8; border-radius:3px; padding:5px; text-align:center; font-size:12px; font-weight:600; color:#3a4a7a; cursor:pointer; }
.ch-btn:hover { background:#dce6ff; }
.ch-status { display:flex; justify-content:space-between; font-size:12px; padding:3px 0; border-bottom:1px solid #f5f5f5; }
.ch-status:last-child { border:none; }
.ch-status .cs-val { color:#2e7d32; font-weight:600; }

.ad-vehicle { max-width:400px; width:100%; filter:drop-shadow(0 6px 20px rgba(25,118,210,0.12)); }

.ad-stats { display:flex; gap:8px; justify-content:center; flex-wrap:wrap; }
.ad-stat { background:#fff; border:1px solid #d4d4d4; border-radius:4px; padding:12px 20px; text-align:center; min-width:80px; }
.ad-stat .sv { font-size:26px; font-weight:700; color:#1976d2; }
.ad-stat .sl { font-size:11px; color:#999; margin-top:2px; text-transform:uppercase; letter-spacing:0.5px; }

.ad-btns { display:flex; gap:6px; flex-wrap:wrap; justify-content:center; margin-top:4px; }
.ad-btn { padding:8px 16px; border-radius:3px; border:1px solid #ccc; background:#fff; cursor:pointer; font-size:13px; display:flex; align-items:center; gap:7px; transition:background .15s; color:#444; min-width:95px; justify-content:center; }
.ad-btn:hover { background:#f0f4ff; border-color:#9ab0e0; color:#1976d2; }
.ad-btn svg { width:14px; height:14px; flex-shrink:0; }
.ad-btn.danger:hover { background:#ffeaea; border-color:#e0a0a0; color:#c62828; }
.ad-btn.success:hover { background:#e8f5e9; border-color:#90c090; color:#2e7d32; }

.status-row { display:flex; justify-content:space-between; align-items:center; padding:6px 0; border-bottom:1px solid #f0f0f0; font-size:13px; }
.status-row:last-child { border:none; }
.status-off { font-size:11px; font-weight:600; color:#e53935; background:#ffeaea; padding:2px 8px; border-radius:3px; }
.status-on  { font-size:11px; font-weight:600; color:#2e7d32; background:#e8f5e9; padding:2px 8px; border-radius:3px; }

.ad-footer { margin-top:16px; font-size:12px; color:#bbb; text-align:center; }
.ad-footer span { color:#1976d2; }
.fuel-warning { color:#e53935 !important; }

.trips-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
.trips-header h3 { margin:0; font-size:16px; font-weight:500; color:#333; }
</style>

<script>
// Inyectar el HTML en los tabs nativos de Zabbix
document.addEventListener('DOMContentLoaded', function() {
    // HOME tab content
    document.getElementById('analyzer-home').innerHTML = `
        <div class="ad-main">
            <div class="ad-left">
                <div class="ad-panel">
                    <h4>Telemetry</h4>
                    <div class="tele-row"><span class="lbl">Fuel Level</span><span class="val" id="ad-fuel-pct">--</span></div>
                    <div class="progress-bar"><div class="fill" id="ad-fuel-bar" style="width:0%"></div></div>
                    <div class="tele-row"><span class="lbl">Range</span><span class="val" id="ad-range">-- km</span></div>
                    <div class="tele-row"><span class="lbl">12V Battery</span><span class="val" id="ad-batt-pct">--</span></div>
                    <div class="progress-bar"><div class="fill green" id="ad-batt-bar" style="width:0%"></div></div>
                    <div class="tire-grid">
                        <div class="tire"><div class="tname">Front Left</div><div class="tval">OK</div></div>
                        <div class="tire"><div class="tname">Front Right</div><div class="tval">OK</div></div>
                        <div class="tire"><div class="tname">Rear Left</div><div class="tval">OK</div></div>
                        <div class="tire"><div class="tname">Rear Right</div><div class="tval">OK</div></div>
                    </div>
                </div>
                <div class="ad-panel">
                    <div class="chassis-header">
                        <h4>Chassis</h4>
                        <span class="badge-locked">Locked</span>
                    </div>
                    <div class="chassis-grid">
                        <div class="ch-btn">DE</div><div class="ch-btn">DD</div>
                        <div class="ch-btn">TE</div><div class="ch-btn">TD</div>
                    </div>
                    <div class="ch-status"><span>Hood</span><span class="cs-val">Closed</span></div>
                    <div class="ch-status"><span>Trunk</span><span class="cs-val">Closed</span></div>
                </div>
            </div>

            <div class="ad-center">
                <div class="ad-tags">
                    <span class="tag locked"><span class="dot"></span> LOCKED</span>
                    <span class="tag engine"><span class="dot"></span> ENGINE OFF</span>
                    <span class="tag gps"><span class="dot"></span> GPS</span>
                </div>
                <img class="ad-vehicle"
                    src="https://www.hyundai.com/content/dam/hyundai/in/en/data/find-a-car/Creta/Visual/pc/hyundai-creta-star-dust.png"
                    onerror="this.src='https://imgd.aeplcdn.com/664x374/n/cw/ec/106815/creta-exterior-right-front-three-quarter-2.jpeg?isig=0&q=80'"
                    alt="Vehicle">
                <div class="ad-stats">
                    <div class="ad-stat"><div class="sv" id="ad-fuel-n">--</div><div class="sl">% Fuel</div></div>
                    <div class="ad-stat"><div class="sv" id="ad-range-n">--</div><div class="sl">KM Range</div></div>
                    <div class="ad-stat"><div class="sv" id="ad-batt-n">--</div><div class="sl">% 12V</div></div>
                    <div class="ad-stat"><div class="sv" id="ad-km-n">--</div><div class="sl">KM Today</div></div>
                </div>
                <div class="ad-btns">
                    <button class="ad-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>LOCK</button>
                    <button class="ad-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>UNLOCK</button>
                    <button class="ad-btn success"><svg viewBox="0 0 24 24" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>START</button>
                    <button class="ad-btn danger"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>STOP</button>
                    <button class="ad-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"/></svg>AC ON</button>
                    <button class="ad-btn danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="2" y1="2" x2="22" y2="22"/><path d="M12 2v8M2 12h8M19.07 4.93l-3.54 3.54M12 14v8M14 12h8"/></svg>AC OFF</button>
                </div>
            </div>

            <div class="ad-right">
                <div class="ad-panel">
                    <h4>Location</h4>
                    <div id="ad-map" style="height:160px; border-radius:3px; border:1px solid #d4d4d4; z-index:1;"></div>
                    <div style="font-size:11px; color:#888; margin-top:6px; text-align:center;"><span id="ad-coords">cargando...</span></div>
                </div>
                <div class="ad-panel">
                    <h4>Status</h4>
                    <div class="status-row"><span>Engine</span><span class="status-off">Off</span></div>
                    <div class="status-row"><span>Climate</span><span class="status-off">OFF</span></div>
                    <div class="status-row"><span>Defrost</span><span class="status-off">OFF</span></div>
                </div>
            </div>
        </div>
        <div class="ad-footer">Last update: <span id="ad-time">cargando...</span></div>
    `;

    // TRIPS tab content
    document.getElementById('analyzer-trips').innerHTML = `
        <div style="padding:16px 0;">
            <div class="trips-header">
                <h3>Trip History — <span style="color:#1976d2;" id="trips-vehicle">vehiculo-01</span></h3>
                <select onchange="loadTrips(this.value)" style="padding:5px 10px; border-radius:3px; border:1px solid #ccc; font-size:13px; background:#fff;">
                    <option value="vehiculo-01">🚗 vehiculo-01</option>
                    <option value="vehiculo-02">🚗 vehiculo-02</option>
                </select>
            </div>
            <div class="ad-stats" style="margin-bottom:16px; justify-content:flex-start;">
                <div class="ad-stat"><div class="sv" id="tr-total">--</div><div class="sl">Total KM</div></div>
                <div class="ad-stat"><div class="sv" id="tr-avg">--</div><div class="sl">Avg KM/día</div></div>
                <div class="ad-stat"><div class="sv" id="tr-fuel">--</div><div class="sl">Fuel %</div></div>
                <div class="ad-stat"><div class="sv" id="tr-days">1</div><div class="sl">Días activo</div></div>
            </div>
            <div class="ad-panel" style="margin-bottom:16px;">
                <h4>KM recorridos (últimas 24h)</h4>
                <canvas id="trips-chart" height="80"></canvas>
            </div>
            <div class="ad-panel">
                <h4>Nivel de combustible (últimas 24h)</h4>
                <canvas id="fuel-chart" height="80"></canvas>
            </div>
        </div>
    `;

    // Inicializar
    initLibraries();
});

const ZABBIX_AUTH = '<?= $session ?>';
let zbxMap = null;
let zbxMarker = null;
let currentVehicle = 'vehiculo-01';
let tripsChart = null;
let fuelChart  = null;

function changeVehicle(host) {
    currentVehicle = host;
    ['ad-fuel-pct','ad-fuel-n','ad-batt-pct','ad-batt-n','ad-km-n'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = '--';
    });
    const r = document.getElementById('ad-range');
    const rn = document.getElementById('ad-range-n');
    if (r) r.textContent = '-- km';
    if (rn) rn.textContent = '--';
    const c = document.getElementById('ad-coords');
    if (c) c.textContent = 'cargando...';
    loadRealData();
}

function initMap(lat, lng) {
    if (zbxMap) {
        zbxMarker.setLatLng([lat, lng]);
        zbxMap.setView([lat, lng], 15);
        return;
    }
    zbxMap = L.map('ad-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(zbxMap);
    zbxMarker = L.marker([lat, lng]).addTo(zbxMap)
        .bindPopup(currentVehicle).openPopup();
}

function loadRealData() {
    fetch('/zabbix/api_jsonrpc.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            jsonrpc: '2.0', method: 'item.get',
            params: { output: ['key_', 'lastvalue'], host: currentVehicle, search: { key_: 'vehicle.' } },
            auth: ZABBIX_AUTH, id: 1
        })
    })
    .then(r => r.json())
    .then(data => {
        let lat = null, lng = null;
        (data.result || []).forEach(item => {
            const v = parseFloat(item.lastvalue);
            if (item.key_ === 'vehicle.fuel') {
                const el = document.getElementById('ad-fuel-pct');
                if (el) { el.textContent = Math.round(v) + '%'; el.className = v < 20 ? 'val fuel-warning' : 'val'; }
                const fn = document.getElementById('ad-fuel-n');
                if (fn) fn.textContent = Math.round(v);
                const fb = document.getElementById('ad-fuel-bar');
                if (fb) { fb.style.width = v + '%'; fb.style.background = v < 20 ? '#e53935' : '#1976d2'; }
            }
            if (item.key_ === 'vehicle.range') {
                const r = document.getElementById('ad-range');
                const rn = document.getElementById('ad-range-n');
                if (r) r.textContent = Math.round(v) + ' km';
                if (rn) rn.textContent = Math.round(v);
            }
            if (item.key_ === 'vehicle.battery') {
                const bp = document.getElementById('ad-batt-pct');
                const bn = document.getElementById('ad-batt-n');
                const bb = document.getElementById('ad-batt-bar');
                if (bp) bp.textContent = Math.round(v) + '%';
                if (bn) bn.textContent = Math.round(v);
                if (bb) { bb.style.width = v + '%'; bb.style.background = v < 30 ? '#e53935' : '#43a047'; }
            }
            if (item.key_ === 'vehicle.km_today') { const k = document.getElementById('ad-km-n'); if (k) k.textContent = Math.round(v); }
            if (item.key_ === 'vehicle.lat') lat = v;
            if (item.key_ === 'vehicle.lng') lng = v;
        });
        if (lat && lng && typeof L !== 'undefined' && document.getElementById('ad-map')) {
            initMap(lat, lng);
            if (zbxMarker) zbxMarker.setPopupContent(currentVehicle);
            const c = document.getElementById('ad-coords');
            if (c) c.textContent = lat.toFixed(4) + ', ' + lng.toFixed(4);
        }
        const t = document.getElementById('ad-time');
        if (t) t.textContent = new Date().toLocaleString();
    })
    .catch(err => console.error('API Error:', err));
}

function loadTrips(host) {
    currentVehicle = host;
    const tv = document.getElementById('trips-vehicle');
    if (tv) tv.textContent = host;
    const now = Math.floor(Date.now() / 1000);
    const day = now - 86400;
    fetch('/zabbix/api_jsonrpc.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            jsonrpc: '2.0', method: 'item.get',
            params: { output: ['itemid', 'key_', 'lastvalue'], host: host, search: { key_: 'vehicle.' } },
            auth: ZABBIX_AUTH, id: 2
        })
    })
    .then(r => r.json())
    .then(data => {
        let kmItemId = null, fuelItemId = null, fuelVal = 0, kmVal = 0;
        (data.result || []).forEach(item => {
            if (item.key_ === 'vehicle.km_today') { kmItemId = item.itemid; kmVal = parseFloat(item.lastvalue); }
            if (item.key_ === 'vehicle.fuel')     { fuelItemId = item.itemid; fuelVal = parseFloat(item.lastvalue); }
        });
        const tf = document.getElementById('tr-fuel');
        const tt = document.getElementById('tr-total');
        const ta = document.getElementById('tr-avg');
        if (tf) tf.textContent = Math.round(fuelVal);
        if (tt) tt.textContent = Math.round(kmVal);
        if (ta) ta.textContent = Math.round(kmVal);
        if (kmItemId)   loadHistory(kmItemId,   'trips-chart', 'KM Today', '#1976d2', day, now);
        if (fuelItemId) loadHistory(fuelItemId, 'fuel-chart',  'Fuel %',   '#43a047', day, now);
    });
}

function loadHistory(itemid, canvasId, label, color, from, to) {
    fetch('/zabbix/api_jsonrpc.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            jsonrpc: '2.0', method: 'history.get',
            params: { output: 'extend', history: 0, itemids: itemid, time_from: from, time_till: to, sortfield: 'clock', sortorder: 'ASC', limit: 100 },
            auth: ZABBIX_AUTH, id: 3
        })
    })
    .then(r => r.json())
    .then(data => {
        const history = data.result || [];
        const labels  = history.map(h => { const d = new Date(h.clock * 1000); return d.getHours() + ':' + String(d.getMinutes()).padStart(2,'0'); });
        const values  = history.map(h => parseFloat(h.value).toFixed(1));
        const canvas  = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (canvasId === 'trips-chart' && tripsChart) { tripsChart.destroy(); tripsChart = null; }
        if (canvasId === 'fuel-chart'  && fuelChart)  { fuelChart.destroy();  fuelChart  = null; }
        const chart = new Chart(ctx, {
            type: 'line',
            data: { labels, datasets: [{ label, data: values, borderColor: color, backgroundColor: color + '22', borderWidth: 2, pointRadius: 2, fill: true, tension: 0.4 }] },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { x: { ticks: { maxTicksLimit: 10, font: { size: 11 } } }, y: { ticks: { font: { size: 11 } } } } }
        });
        if (canvasId === 'trips-chart') tripsChart = chart;
        if (canvasId === 'fuel-chart')  fuelChart  = chart;
    });
}

function initLibraries() {
    const leafletCSS = document.createElement('link');
    leafletCSS.rel = 'stylesheet';
    leafletCSS.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    document.head.appendChild(leafletCSS);

    const leafletJS = document.createElement('script');
    leafletJS.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    leafletJS.onload = function() {
        loadRealData();
        setInterval(loadRealData, 30000);
    };
    document.head.appendChild(leafletJS);

    const chartJS = document.createElement('script');
    chartJS.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
    document.head.appendChild(chartJS);

    // Detectar cambio de tab para cargar trips
    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('[data-tab="tabTrips"]')) {
            setTimeout(() => loadTrips(currentVehicle), 200);
        }
    });
}
</script>