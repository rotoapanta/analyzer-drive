<?php
/**
 * @var CView $this
 * @var array $data
 */

$session = CWebUser::$data['sessionid'] ?? '';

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
                            'vehiculo-01' => 'vehiculo-01',
                            'vehiculo-02' => 'vehiculo-02',
                        ]))
                        ->setAttribute('onchange', 'changeVehicle(this.value)')
                ])
        ))->setAttribute('aria-label', _('Content controls'))
    );

$tabs = (new CTabView())
    ->addTab('tabHome',  _('Home'),  (new CDiv())->setId('analyzer-home'))
    ->addTab('tabTrips', _('Trips'), (new CDiv())->setId('analyzer-trips'))
    ->addTab('tabMap',   _('Fleet Map'), (new CDiv())->setId('analyzer-map'));

$html_page
    ->addItem($tabs)
    ->show();
?>

<style>
.ad-tags { display:flex; gap:8px; justify-content:center; margin-bottom:10px; }
.tag { padding:4px 14px; border-radius:3px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:5px; }
.tag.locked { background:#e8f5e9; color:#2e7d32; }
.tag.engine { background:#fff3e0; color:#e65100; }
.tag.gps    { background:#e3f2fd; color:#1565c0; }
.tag .dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
.tag.locked .dot { background:#2e7d32; }
.tag.engine .dot { background:#e65100; }
.tag.gps .dot    { background:#1565c0; }

/* Alert banner */
.ad-alert { display:none; background:#ffeaea; border:1px solid #e53935; border-radius:4px; padding:10px 16px; margin-bottom:16px; color:#c62828; font-weight:600; font-size:13px; align-items:center; gap:10px; }
.ad-alert.show { display:flex; }
.ad-alert-icon { font-size:18px; }

.ad-main { display:flex; gap:16px; flex-wrap:wrap; margin-top:16px; }
.ad-left   { flex:0 0 280px; display:flex; flex-direction:column; gap:16px; }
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
.progress-bar .fill.red   { background:#e53935; }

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

.ad-vehicle { max-width:380px; width:100%; filter:drop-shadow(0 6px 20px rgba(25,118,210,0.12)); }

/* Gauges */
.gauges-row { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-bottom:8px; }
.gauge-wrap { text-align:center; }
.gauge-wrap canvas { display:block; margin:0 auto; }
.gauge-label { font-size:11px; color:#999; text-transform:uppercase; margin-top:4px; letter-spacing:0.5px; }
.gauge-value { font-size:18px; font-weight:700; color:#1976d2; }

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
.trips-title { font-size:15px; font-weight:500; color:#333; margin:0 0 16px 0; }
.trips-title span { color:#1976d2; }

/* Engine stats row */
.engine-row { display:flex; gap:8px; justify-content:center; flex-wrap:wrap; margin-bottom:8px; }
.engine-stat { background:#f9f9f9; border:1px solid #e8e8e8; border-radius:4px; padding:8px 14px; text-align:center; min-width:80px; }
.engine-stat .ev { font-size:18px; font-weight:700; color:#1976d2; }
.engine-stat .el { font-size:10px; color:#999; text-transform:uppercase; margin-top:2px; }
.engine-stat.warn .ev { color:#e53935; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // HOME
    document.getElementById('analyzer-home').innerHTML = `
        <div id="ad-alert" class="ad-alert">
            <span class="ad-alert-icon">⚠</span>
            <span id="ad-alert-msg">Alerta</span>
        </div>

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
                    <h4>Engine</h4>
                    <div class="engine-row">
                        <div class="engine-stat" id="speed-card">
                            <div class="ev" id="ad-speed">--</div>
                            <div class="el">km/h</div>
                        </div>
                        <div class="engine-stat" id="rpm-card">
                            <div class="ev" id="ad-rpm">--</div>
                            <div class="el">RPM</div>
                        </div>
                        <div class="engine-stat" id="temp-card">
                            <div class="ev" id="ad-temp">--</div>
                            <div class="el">°C Temp</div>
                        </div>
                    </div>
                    <canvas id="speedGauge" width="200" height="110" style="display:block;margin:8px auto 0;"></canvas>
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
                    <div id="ad-map" style="height:180px; border-radius:3px; border:1px solid #d4d4d4; z-index:1;"></div>
                    <div style="font-size:11px; color:#888; margin-top:6px; text-align:center;"><span id="ad-coords">cargando...</span></div>
                </div>
                <div class="ad-panel">
                    <h4>Status</h4>
                    <div class="status-row"><span>Engine</span><span class="status-off" id="st-engine">Off</span></div>
                    <div class="status-row"><span>Climate</span><span class="status-off">OFF</span></div>
                    <div class="status-row"><span>Defrost</span><span class="status-off">OFF</span></div>
                </div>
            </div>
        </div>
        <div class="ad-footer">Last update: <span id="ad-time">cargando...</span></div>
    `;

    // TRIPS
    document.getElementById('analyzer-trips').innerHTML = `
        <div style="padding:16px 0;">
            <p class="trips-title">Trip History — <span id="trips-vehicle">vehiculo-01</span></p>
            <div class="ad-stats" style="margin-bottom:16px; justify-content:flex-start;">
                <div class="ad-stat"><div class="sv" id="tr-total">--</div><div class="sl">Total KM</div></div>
                <div class="ad-stat"><div class="sv" id="tr-avg">--</div><div class="sl">Avg KM/día</div></div>
                <div class="ad-stat"><div class="sv" id="tr-fuel">--</div><div class="sl">Fuel %</div></div>
                <div class="ad-stat"><div class="sv" id="tr-speed">--</div><div class="sl">Speed km/h</div></div>
            </div>
            <div class="ad-panel" style="margin-bottom:16px;">
                <h4>Velocidad (últimas 24h)</h4>
                <canvas id="speed-chart" height="80"></canvas>
            </div>
            <div class="ad-panel" style="margin-bottom:16px;">
                <h4>RPM (últimas 24h)</h4>
                <canvas id="rpm-chart" height="80"></canvas>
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

    // FLEET MAP
    document.getElementById('analyzer-map').innerHTML = `
        <div style="padding:16px 0;">
            <p class="trips-title">Fleet Map — Todos los vehículos</p>
            <div id="fleet-map" style="height:500px; border-radius:4px; border:1px solid #d4d4d4; z-index:1;"></div>
            <div style="display:flex; gap:16px; margin-top:12px; flex-wrap:wrap;" id="fleet-legend"></div>
        </div>
    `;

    initLibraries();

    document.addEventListener('click', function(e) {
        setTimeout(() => {
            const trips = document.getElementById('analyzer-trips');
            const map   = document.getElementById('analyzer-map');
            if (trips && trips.offsetParent !== null) loadTrips(currentVehicle);
            if (map   && map.offsetParent   !== null) initFleetMap();
        }, 300);
    });
});

const ZABBIX_AUTH = '<?= $session ?>';
let zbxMap = null;
let zbxMarker = null;
let fleetMap = null;
let fleetMarkers = {};
let routePolyline = null;
let routePoints = [];
let currentVehicle = 'vehiculo-01';
let tripsChart = null;
let fuelChart  = null;
let speedChart = null;
let rpmChart   = null;
const VEHICLES = ['vehiculo-01', 'vehiculo-02'];
const VEHICLE_COLORS = { 'vehiculo-01': '#1976d2', 'vehiculo-02': '#e65100' };

function changeVehicle(host) {
    currentVehicle = host;
    routePoints = [];
    ['ad-fuel-pct','ad-fuel-n','ad-batt-pct','ad-batt-n','ad-km-n','ad-speed','ad-rpm','ad-temp'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = '--';
    });
    const r  = document.getElementById('ad-range');
    const rn = document.getElementById('ad-range-n');
    const c  = document.getElementById('ad-coords');
    const tv = document.getElementById('trips-vehicle');
    if (r)  r.textContent  = '-- km';
    if (rn) rn.textContent = '--';
    if (c)  c.textContent  = 'cargando...';
    if (tv) tv.textContent = host;
    if (zbxMap) { zbxMap.remove(); zbxMap = null; zbxMarker = null; }
    loadRealData();
}

// Velocímetro gauge
function drawSpeedGauge(speed, maxSpeed = 200) {
    const canvas = document.getElementById('speedGauge');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const w = canvas.width, h = canvas.height;
    ctx.clearRect(0, 0, w, h);

    const cx = w / 2, cy = h - 10, r = h - 20;
    const startAngle = Math.PI;
    const endAngle   = 2 * Math.PI;
    const speedAngle = startAngle + (speed / maxSpeed) * Math.PI;

    // Fondo arco
    ctx.beginPath();
    ctx.arc(cx, cy, r, startAngle, endAngle);
    ctx.lineWidth = 14;
    ctx.strokeStyle = '#e0e0e0';
    ctx.stroke();

    // Color según velocidad
    let color = '#43a047';
    if (speed > 100) color = '#e65100';
    if (speed > 150) color = '#e53935';

    // Arco velocidad
    ctx.beginPath();
    ctx.arc(cx, cy, r, startAngle, speedAngle);
    ctx.lineWidth = 14;
    ctx.strokeStyle = color;
    ctx.stroke();

    // Texto velocidad
    ctx.fillStyle = '#1976d2';
    ctx.font = 'bold 22px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(Math.round(speed), cx, cy - 8);

    ctx.fillStyle = '#999';
    ctx.font = '11px sans-serif';
    ctx.fillText('km/h', cx, cy + 8);
}

function initMap(lat, lng) {
    if (zbxMap) {
        zbxMarker.setLatLng([lat, lng]);
        zbxMap.setView([lat, lng], 15);
        // Actualizar ruta
        routePoints.push([lat, lng]);
        if (routePoints.length > 1) {
            if (routePolyline) zbxMap.removeLayer(routePolyline);
            routePolyline = L.polyline(routePoints, { color: VEHICLE_COLORS[currentVehicle], weight: 3, opacity: 0.7 }).addTo(zbxMap);
        }
        return;
    }
    zbxMap = L.map('ad-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(zbxMap);
    zbxMarker = L.marker([lat, lng]).addTo(zbxMap)
        .bindPopup(currentVehicle).openPopup();
    routePoints = [[lat, lng]];
}

function initFleetMap() {
    if (fleetMap) return;
    const mapDiv = document.getElementById('fleet-map');
    if (!mapDiv) return;
    fleetMap = L.map('fleet-map').setView([-22.5435, -44.0647], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(fleetMap);
    loadFleetData();
    setInterval(loadFleetData, 15000);
}

function loadFleetData() {
    if (!fleetMap) return;
    const legend = document.getElementById('fleet-legend');
    if (legend) legend.innerHTML = '';

    VEHICLES.forEach(host => {
        fetch('/zabbix/api_jsonrpc.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                jsonrpc: '2.0', method: 'item.get',
                params: { output: ['key_', 'lastvalue'], host: host, search: { key_: 'vehicle.' } },
                auth: ZABBIX_AUTH, id: 1
            })
        })
        .then(r => r.json())
        .then(data => {
            let lat = null, lng = null, fuel = '--', speed = '--';
            (data.result || []).forEach(item => {
                if (item.key_ === 'vehicle.lat')   lat   = parseFloat(item.lastvalue);
                if (item.key_ === 'vehicle.lng')   lng   = parseFloat(item.lastvalue);
                if (item.key_ === 'vehicle.fuel')  fuel  = Math.round(parseFloat(item.lastvalue)) + '%';
                if (item.key_ === 'vehicle.speed') speed = Math.round(parseFloat(item.lastvalue)) + ' km/h';
            });

            if (lat && lng) {
                const color = VEHICLE_COLORS[host] || '#1976d2';
                const icon = L.divIcon({
                    html: `<div style="background:${color}; color:#fff; padding:4px 8px; border-radius:4px; font-size:11px; font-weight:600; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3);">${host}</div>`,
                    className: '',
                    iconAnchor: [40, 10]
                });

                if (fleetMarkers[host]) {
                    fleetMarkers[host].setLatLng([lat, lng]);
                    fleetMarkers[host].setPopupContent(`<b>${host}</b><br>Fuel: ${fuel}<br>Speed: ${speed}`);
                } else {
                    fleetMarkers[host] = L.marker([lat, lng], { icon })
                        .addTo(fleetMap)
                        .bindPopup(`<b>${host}</b><br>Fuel: ${fuel}<br>Speed: ${speed}`);
                }

                // Leyenda
                if (legend) {
                    legend.innerHTML += `
                        <div style="display:flex; align-items:center; gap:8px; background:#fff; border:1px solid #d4d4d4; border-radius:4px; padding:8px 14px;">
                            <div style="width:12px; height:12px; border-radius:50%; background:${color};"></div>
                            <span style="font-size:13px; font-weight:500;">${host}</span>
                            <span style="font-size:12px; color:#888;">Fuel: ${fuel} | Speed: ${speed}</span>
                        </div>
                    `;
                }
            }
        });
    });
}

function showAlerts(fuel, temp, speed) {
    const alert = document.getElementById('ad-alert');
    const msg   = document.getElementById('ad-alert-msg');
    if (!alert || !msg) return;

    const alerts = [];
    if (fuel < 20)  alerts.push(`⛽ Combustible crítico: ${Math.round(fuel)}%`);
    if (temp > 100) alerts.push(`🌡 Temperatura motor alta: ${Math.round(temp)}°C`);
    if (speed > 150) alerts.push(`🚨 Velocidad excesiva: ${Math.round(speed)} km/h`);

    if (alerts.length > 0) {
        msg.textContent = alerts.join(' | ');
        alert.classList.add('show');
    } else {
        alert.classList.remove('show');
    }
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
        let fuelVal = 0, tempVal = 0, speedVal = 0;

        (data.result || []).forEach(item => {
            const v = parseFloat(item.lastvalue);
            if (item.key_ === 'vehicle.fuel') {
                fuelVal = v;
                const el = document.getElementById('ad-fuel-pct');
                if (el) { el.textContent = Math.round(v) + '%'; el.className = v < 20 ? 'val fuel-warning' : 'val'; }
                const fn = document.getElementById('ad-fuel-n');
                if (fn) fn.textContent = Math.round(v);
                const fb = document.getElementById('ad-fuel-bar');
                if (fb) { fb.style.width = v + '%'; fb.style.background = v < 20 ? '#e53935' : '#1976d2'; }
            }
            if (item.key_ === 'vehicle.range') {
                const r  = document.getElementById('ad-range');
                const rn = document.getElementById('ad-range-n');
                if (r)  r.textContent  = Math.round(v) + ' km';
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
            if (item.key_ === 'vehicle.km_today') {
                const k = document.getElementById('ad-km-n');
                if (k) k.textContent = Math.round(v);
            }
            if (item.key_ === 'vehicle.speed') {
                speedVal = v;
                const s = document.getElementById('ad-speed');
                if (s) s.textContent = Math.round(v);
                drawSpeedGauge(v);
                const sc = document.getElementById('speed-card');
                if (sc) sc.className = v > 150 ? 'engine-stat warn' : 'engine-stat';
            }
            if (item.key_ === 'vehicle.rpm') {
                const rp = document.getElementById('ad-rpm');
                if (rp) rp.textContent = Math.round(v);
            }
            if (item.key_ === 'vehicle.temp') {
                tempVal = v;
                const tp = document.getElementById('ad-temp');
                if (tp) tp.textContent = Math.round(v);
                const tc = document.getElementById('temp-card');
                if (tc) tc.className = v > 100 ? 'engine-stat warn' : 'engine-stat';
            }
            if (item.key_ === 'vehicle.lat') lat = v;
            if (item.key_ === 'vehicle.lng') lng = v;
        });

        if (lat && lng && typeof L !== 'undefined' && document.getElementById('ad-map')) {
            initMap(lat, lng);
            if (zbxMarker) zbxMarker.setPopupContent(`${currentVehicle}<br>${Math.round(speedVal)} km/h`);
            const c = document.getElementById('ad-coords');
            if (c) c.textContent = lat.toFixed(4) + ', ' + lng.toFixed(4);
        }

        showAlerts(fuelVal, tempVal, speedVal);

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
        let kmItemId = null, fuelItemId = null, speedItemId = null, rpmItemId = null;
        let fuelVal = 0, kmVal = 0, speedVal = 0;
        (data.result || []).forEach(item => {
            if (item.key_ === 'vehicle.km_today') { kmItemId    = item.itemid; kmVal    = parseFloat(item.lastvalue); }
            if (item.key_ === 'vehicle.fuel')     { fuelItemId  = item.itemid; fuelVal  = parseFloat(item.lastvalue); }
            if (item.key_ === 'vehicle.speed')    { speedItemId = item.itemid; speedVal = parseFloat(item.lastvalue); }
            if (item.key_ === 'vehicle.rpm')      { rpmItemId   = item.itemid; }
        });
        const tf = document.getElementById('tr-fuel');
        const tt = document.getElementById('tr-total');
        const ta = document.getElementById('tr-avg');
        const ts = document.getElementById('tr-speed');
        if (tf) tf.textContent = Math.round(fuelVal);
        if (tt) tt.textContent = Math.round(kmVal);
        if (ta) ta.textContent = Math.round(kmVal);
        if (ts) ts.textContent = Math.round(speedVal);
        if (speedItemId) loadHistory(speedItemId, 'speed-chart', 'Speed km/h', '#1976d2', day, now, 'speed');
        if (rpmItemId)   loadHistory(rpmItemId,   'rpm-chart',   'RPM',        '#e65100', day, now, 'rpm');
        if (kmItemId)    loadHistory(kmItemId,     'trips-chart', 'KM Today',   '#43a047', day, now, 'trips');
        if (fuelItemId)  loadHistory(fuelItemId,   'fuel-chart',  'Fuel %',     '#9c27b0', day, now, 'fuel');
    });
}

let chartInstances = {};
function loadHistory(itemid, canvasId, label, color, from, to, key) {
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
        const labels  = history.map(h => {
            const d = new Date(h.clock * 1000);
            return d.getHours() + ':' + String(d.getMinutes()).padStart(2,'0');
        });
        const values = history.map(h => parseFloat(h.value).toFixed(1));
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (chartInstances[key]) { chartInstances[key].destroy(); delete chartInstances[key]; }
        chartInstances[key] = new Chart(ctx, {
            type: 'line',
            data: { labels, datasets: [{ label, data: values, borderColor: color, backgroundColor: color + '22', borderWidth: 2, pointRadius: 2, fill: true, tension: 0.4 }] },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { x: { ticks: { maxTicksLimit: 10, font: { size: 11 } } }, y: { ticks: { font: { size: 11 } } } } }
        });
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
        setInterval(loadRealData, 10000);
    };
    document.head.appendChild(leafletJS);

    const chartJS = document.createElement('script');
    chartJS.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
    document.head.appendChild(chartJS);
}
</script>