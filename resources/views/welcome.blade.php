@verbatim
<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Pengering IoT Monitoring</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0e1020; --panel:#171a30; --panel2:#1e2240; --line:#2b3058;
  --text:#eceef8; --muted:#9298c0;
  --ember:#ff6a3d; --amber:#ffb347; --air:#38d6f5; --ok:#46e3a0; --bad:#ff4d6d;
  --display:'Chakra Petch',sans-serif; --body:'DM Sans',system-ui,sans-serif;
}
*{box-sizing:border-box;margin:0}
html{scroll-behavior:smooth}
body{font-family:var(--body);background:var(--bg);color:var(--text);
  background-image:radial-gradient(900px 500px at 85% -10%,rgba(255,106,61,.16),transparent 60%),radial-gradient(700px 500px at 0% 100%,rgba(56,214,245,.10),transparent 60%);
  background-attachment:fixed;min-height:100vh}
h1,h2,h3,.num{font-family:var(--display)}
.num{font-variant-numeric:tabular-nums}

/* sidebar */
aside{position:fixed;inset:0 auto 0 0;width:260px;padding:28px 18px;background:rgba(14,16,32,.85);backdrop-filter:blur(10px);border-right:1px solid var(--line);display:flex;flex-direction:column;gap:28px;z-index:20}
.brand{display:flex;align-items:center;gap:12px;font-family:var(--display);font-weight:700;font-size:1.25rem;line-height:1.1}
.brand i{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--ember),var(--amber));box-shadow:0 0 22px rgba(255,106,61,.5)}
nav{display:flex;flex-direction:column;gap:4px}
nav a{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;color:var(--muted);text-decoration:none;font-weight:500;transition:.2s}
nav a svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
nav a:hover{color:var(--text);background:var(--panel)}
nav a.active{color:#fff;background:var(--panel2);box-shadow:inset 3px 0 0 var(--ember)}
.conn{margin-top:auto;font-size:.85rem;color:var(--muted);display:flex;align-items:center;gap:8px;padding:12px 14px;border:1px solid var(--line);border-radius:10px}
.dot{width:9px;height:9px;border-radius:50%;background:var(--ok);box-shadow:0 0 10px var(--ok)}

/* layout */
main{margin-left:260px;padding:0 44px 60px}
.top{display:flex;justify-content:space-between;align-items:center;padding:26px 0 6px}
.top h1{font-size:1.7rem;font-weight:600}
.clock{color:var(--muted);font-size:.95rem}
section{padding-top:44px;scroll-margin-top:10px}
.sh{margin-bottom:20px}
.sh h2{font-size:1.5rem;font-weight:600}
.sh p{color:var(--muted);margin-top:4px}
.card{background:var(--panel);border:1px solid var(--line);border-radius:18px;padding:22px}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}

/* hero */
.hero{display:grid;grid-template-columns:340px 1fr;gap:18px}
.gauge{position:relative;display:grid;place-items:center;padding:26px 10px 20px}
.gauge svg{width:270px;height:270px}
.gauge .read{position:absolute;text-align:center;top:50%;left:50%;transform:translate(-50%,-46%)}
.gauge .read b{font-family:var(--display);font-size:3.4rem;font-weight:700;display:block;line-height:1}
.gauge .read span{color:var(--muted);font-size:.95rem}
.chip{display:inline-block;margin-top:10px;padding:5px 12px;border-radius:99px;font-size:.82rem;font-weight:700}
.chip.ok{background:rgba(70,227,160,.14);color:var(--ok)}
.chip.hot{background:rgba(255,106,61,.16);color:var(--ember)}
.chip.cold{background:rgba(56,214,245,.14);color:var(--air)}
.chart{display:flex;flex-direction:column}
.chart header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.chart h3{font-weight:600}
.legend{display:flex;gap:16px;font-size:.85rem;color:var(--muted)}
.legend i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px}
.chart svg{width:100%;height:230px}
.stat{display:flex;align-items:center;gap:16px}
.stat .ic{width:52px;height:52px;border-radius:14px;display:grid;place-items:center}
.stat .ic svg{width:26px;height:26px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.stat small{color:var(--muted);display:block}
.stat b{font-family:var(--display);font-size:1.7rem}

/* devices */
.dev{position:relative;overflow:hidden;transition:.3s}
.dev::after{content:"";position:absolute;inset:auto -30% -60% -30%;height:70%;background:radial-gradient(closest-side,var(--glow),transparent);opacity:0;transition:.4s;pointer-events:none}
.dev.on{border-color:var(--glow-solid)}
.dev.on::after{opacity:.35}
.dev .row{display:flex;justify-content:space-between;align-items:flex-start}
.dev .ico{width:60px;height:60px;color:var(--muted);transition:.3s}
.dev.on .ico{color:var(--glow-solid)}
.dev.on .spin{animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.dev h3{font-size:1.35rem;margin:14px 0 4px}
.dev .meta{color:var(--muted);font-size:.9rem;display:flex;gap:14px}
.heat{--glow:rgba(255,106,61,1);--glow-solid:var(--ember)}
.air{--glow:rgba(56,214,245,1);--glow-solid:var(--air)}
.state{font-weight:700;font-size:.8rem;padding:4px 11px;border-radius:99px;background:rgba(255,77,109,.14);color:var(--bad)}
.dev.on .state{background:rgba(70,227,160,.14);color:var(--ok)}
.sw{position:relative;width:54px;height:30px;flex:none}
.sw input{position:absolute;inset:0;opacity:0;cursor:pointer;z-index:2;width:100%;height:100%;margin:0}
.sw span{position:absolute;inset:0;border-radius:99px;background:var(--panel2);border:1px solid var(--line);transition:.25s}
.sw span::before{content:"";position:absolute;width:22px;height:22px;left:3px;top:3px;border-radius:50%;background:var(--muted);transition:.25s}
.sw input:checked+span{background:rgba(70,227,160,.2);border-color:var(--ok)}
.sw input:checked+span::before{transform:translateX(24px);background:var(--ok)}
.sw input:focus-visible+span{outline:2px solid var(--air);outline-offset:2px}
.sw input:disabled{cursor:not-allowed}.sw input:disabled+span{opacity:.4}
.bottom{display:flex;justify-content:space-between;align-items:center;margin-top:18px}
.note{margin-top:14px;color:var(--amber);font-size:.9rem;display:none}

/* adaptive */
.ad{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:18px}
.kv{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
.kv small{color:var(--muted);display:block;margin-bottom:4px}
.kv b{font-family:var(--display);font-size:1.4rem}
.band{position:relative;height:16px;border-radius:99px;background:linear-gradient(90deg,var(--air),var(--ok) 45%,var(--amber) 70%,var(--ember));margin:34px 0 8px;opacity:.9}
.band .zone{position:absolute;top:-6px;bottom:-6px;border:2px solid #fff;border-radius:8px;background:rgba(255,255,255,.12)}
.band .pin{position:absolute;top:-30px;transform:translateX(-50%);font-family:var(--display);font-size:.85rem;font-weight:700;color:var(--text);transition:left .6s}
.band .pin::after{content:"";position:absolute;left:50%;top:20px;width:2px;height:28px;background:#fff;transform:translateX(-50%)}
.scale{display:flex;justify-content:space-between;color:var(--muted);font-size:.8rem}

/* table + form */
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:13px 14px;border-bottom:1px solid var(--line)}
th{color:var(--muted);font-weight:500;font-size:.9rem}
tbody tr:last-child td{border-bottom:0}
.b{display:inline-block;width:9px;height:9px;border-radius:50%;margin-right:7px;background:var(--bad)}
.b.on{background:var(--ok)}
.form{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
label{display:block;color:var(--muted);font-size:.9rem;margin-bottom:6px}
input[type=number]{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:var(--panel2);color:var(--text);font:inherit}
input[type=number]:focus{outline:2px solid var(--ember);border-color:transparent}
.btn{padding:12px 22px;border:0;border-radius:10px;font:700 1rem var(--body);color:#1a0d08;background:linear-gradient(135deg,var(--ember),var(--amber));cursor:pointer;margin-top:18px;box-shadow:0 6px 22px rgba(255,106,61,.35)}
.btn:hover{filter:brightness(1.08)}

@media(max-width:1100px){.hero{grid-template-columns:1fr}.grid3,.ad,.form{grid-template-columns:1fr 1fr}}
@media(max-width:820px){
  aside{position:sticky;top:0;width:100%;inset:auto;flex-direction:row;padding:10px;gap:8px;overflow-x:auto;border-right:0;border-bottom:1px solid var(--line)}
  .brand span,.conn{display:none}nav{flex-direction:row}nav a{padding:10px 12px;white-space:nowrap}
  main{margin-left:0;padding:0 16px 40px}.grid3,.ad,.form{grid-template-columns:1fr}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}

/* ===== tampilan ekstra: grid, glow, live ===== */
body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
  background-image:linear-gradient(rgba(56,214,245,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(56,214,245,.055) 1px,transparent 1px);
  background-size:44px 44px;-webkit-mask-image:radial-gradient(ellipse at 55% 0%,#000 25%,transparent 75%);mask-image:radial-gradient(ellipse at 55% 0%,#000 25%,transparent 75%)}
main{position:relative;z-index:1}
.top h1{background:linear-gradient(90deg,#fff 30%,var(--amber) 70%,var(--ember));-webkit-background-clip:text;background-clip:text;color:transparent}
.card{background:linear-gradient(180deg,rgba(32,36,68,.78),rgba(23,26,48,.88));backdrop-filter:blur(6px);box-shadow:0 12px 32px rgba(0,0,0,.35),inset 0 1px 0 rgba(255,255,255,.05);transition:border-color .25s,transform .25s}
.card:hover{border-color:#414a8f}
.sh h2{display:flex;align-items:center;gap:12px}
.sh h2::before{content:"";width:5px;height:26px;border-radius:3px;background:linear-gradient(var(--ember),var(--amber));box-shadow:0 0 14px rgba(255,106,61,.6)}
#arc{filter:drop-shadow(0 0 9px rgba(255,106,61,.65));transition:stroke-dasharray .6s ease}
.gauge .read b{text-shadow:0 0 28px rgba(255,179,71,.35)}
.stat b{text-shadow:0 0 18px rgba(255,255,255,.12)}
.dot{animation:beat 2s ease-in-out infinite}
@keyframes beat{50%{box-shadow:0 0 2px var(--ok);opacity:.6}}
.right{display:flex;align-items:center;gap:18px}
.live{display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:99px;border:1px solid rgba(70,227,160,.35);background:rgba(70,227,160,.08);color:var(--ok);font-weight:700;font-size:.85rem}
.live i{width:8px;height:8px;border-radius:50%;background:var(--ok);animation:beat 1.4s ease-in-out infinite}
.dev.on{box-shadow:0 0 32px -6px var(--glow-solid),0 12px 32px rgba(0,0,0,.35)}
@media(max-width:820px){.right{gap:10px}.clock{display:none}}
</style>
</head>
<body>
<aside>
  <div class="brand"><i>
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a0d08" stroke-width="2" stroke-linecap="round"><path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/></svg></i><span>Sistem<br>Pengering</span></div>
  <nav id="nav">
    <a class="active" href="#dashboard"><svg viewBox="0 0 24 24"><path d="M3 20h18M5 16l4-5 4 3 6-8"/></svg>Dashboard</a>
    <a href="#manual"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="10" rx="5"/><circle cx="16" cy="12" r="2.5"/></svg>Manual Control</a>
    <a href="#adaptive"><svg viewBox="0 0 24 24"><path d="M14 14.8V5a2 2 0 0 0-4 0v9.8a4 4 0 1 0 4 0z"/></svg>Adaptive Control</a>
    <a href="#history"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 2"/></svg>History</a>
    <a href="#setting"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7 7 0 0 0-2-1.2L14 3h-4l-.5 2.6a7 7 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6a7 7 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-1a7 7 0 0 0 2 1.2L10 21h4l.5-2.6a7 7 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2z"/></svg>Setting</a>
  </nav>
  <div class="conn"><span class="dot"></span>Perangkat terhubung</div>
</aside>

<main>
  <div class="top"><h1>Sistem Pengering IoT Monitoring</h1><div class="right"><span class="live"><i></i>Live</span><div class="clock num" id="clock"></div></div></div>

  <section id="dashboard">
    <div class="sh"><h2>Dashboard</h2><p>Suhu dan kelembapan ruang pengering secara real-time</p></div>
    <div class="hero">
      <div class="card gauge">
        <svg viewBox="0 0 270 270">
          <defs><linearGradient id="gg" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#38d6f5"/><stop offset=".5" stop-color="#ffb347"/><stop offset="1" stop-color="#ff6a3d"/></linearGradient></defs>
          <circle cx="135" cy="135" r="105" fill="none" stroke="#252a50" stroke-width="16" stroke-linecap="round" stroke-dasharray="494.8 659.7" transform="rotate(135 135 135)"/>
          <circle id="arc" cx="135" cy="135" r="105" fill="none" stroke="url(#gg)" stroke-width="16" stroke-linecap="round" stroke-dasharray="0 659.7" transform="rotate(135 135 135)"/>
        </svg>
        <div class="read"><b id="gTemp">--</b><span>°C · target <span id="gTarget">60</span></span><br><span class="chip ok" id="gChip">Stabil</span></div>
      </div>
      <div class="card chart">
        <header><h3>Tren suhu</h3><div class="legend"><span><i style="background:var(--ember)"></i>Suhu</span><span><i style="background:rgba(70,227,160,.45)"></i>Rentang target</span></div></header>
        <svg id="chart" viewBox="0 0 640 230" preserveAspectRatio="none"></svg>
      </div>
    </div>
    <div class="grid3" style="margin-top:18px">
      <div class="card stat"><div class="ic" style="background:rgba(56,214,245,.14);color:var(--air)"><svg viewBox="0 0 24 24"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg></div><div><small>Kelembapan</small><b class="num" id="vHum">-- %</b></div></div>
      <div class="card stat"><div class="ic" style="background:rgba(255,179,71,.14);color:var(--amber)"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><div><small>Lama proses</small><b class="num" id="vUp">00:00:00</b></div></div>
      <div class="card stat"><div class="ic" style="background:rgba(255,106,61,.14);color:var(--ember)"><svg viewBox="0 0 24 24"><path d="M14 14.8V5a2 2 0 0 0-4 0v9.8a4 4 0 1 0 4 0z"/></svg></div><div><small>Mode</small><b id="vMode">Manual</b></div></div>
    </div>
  </section>

  <section id="manual">
    <div class="sh"><h2>Manual Control</h2><p>Nyalakan atau matikan perangkat secara langsung</p></div>
    <div class="grid3" id="devices"></div>
    <p class="note" id="lockNote">Adaptive Control sedang aktif, kontrol manual dikunci.</p>
  </section>

  <section id="adaptive">
    <div class="sh"><h2>Adaptive Control</h2><p>Pengaturan dan monitoring adaptive temperature control</p></div>
    <div class="card">
      <div class="bottom" style="margin:0 0 20px">
        <div><h3>Status Adaptive Control</h3><span class="chip hot" id="adChip" style="background:rgba(255,77,109,.14);color:var(--bad)">Nonaktif</span></div>
        <label class="sw" style="margin:0"><input type="checkbox" id="adSwitch" aria-label="Aktifkan adaptive control"><span></span></label>
      </div>
      <div class="kv">
        <div><small>Mode</small><b>Adaptive</b></div><div><small>Target</small><b class="num"><span id="kTarget">60</span> °C</b></div>
        <div><small>Rentang</small><b class="num"><span id="kMin">55</span> - <span id="kMax">65</span> °C</b></div><div><small>Suhu saat ini</small><b class="num" id="kNow">-- °C</b></div>
      </div>
      <div class="band" id="band"><div class="zone" id="zone"></div><div class="pin num" id="pin">--</div></div>
      <div class="scale"><span>30 °C</span><span>90 °C</span></div>
    </div>
    <div class="ad">
      <div class="card"><h3 style="margin-bottom:16px">Parameter adaptif</h3>
        <div class="kv"><div><small>Hysteresis</small><b class="num" id="pH">2 °C</b></div><div><small>Toleransi</small><b class="num">1 °C</b></div><div><small>Sampling time</small><b class="num">1 s</b></div><div><small>Heater delay</small><b class="num">10 s</b></div></div></div>
      <div class="card"><h3 style="margin-bottom:16px">Perangkat saat ini</h3>
        <div class="kv"><div><small>Heater</small><b id="aH">OFF</b></div><div><small>Fan</small><b id="aF">OFF</b></div><div><small>Exhaust</small><b id="aE">OFF</b></div><div><small>Pemicu</small><b id="aT">-</b></div></div></div>
    </div>
  </section>

  <section id="history">
    <div class="sh"><h2>History</h2><p>Riwayat data sensor dan aktivitas perangkat</p></div>
    <div class="card" style="padding:8px 12px;overflow-x:auto">
      <table><thead><tr><th>Waktu</th><th>Suhu</th><th>Kelembapan</th><th>Heater</th><th>Fan</th><th>Exhaust</th></tr></thead><tbody id="hist"></tbody></table>
    </div>
  </section>

  <section id="setting">
    <div class="sh"><h2>Setting</h2><p>Atur target dan parameter kontrol suhu</p></div>
    <div class="card">
      <div class="form">
        <div><label for="sT">Target (°C)</label><input id="sT" type="number" value="60"></div>
        <div><label for="sMin">Rentang minimum (°C)</label><input id="sMin" type="number" value="55"></div>
        <div><label for="sMax">Rentang maksimum (°C)</label><input id="sMax" type="number" value="65"></div>
        <div><label for="sH">Hysteresis (°C)</label><input id="sH" type="number" value="2"></div>
      </div>
      <button class="btn" id="save">Simpan pengaturan</button>
    </div>
  </section>
</main>

<script>
const $ = id => document.getElementById(id);
const cfg = { target:60, min:55, max:65, hyst:2 };
const devs = [
  { key:'heater', name:'Heater', relay:1, gpio:17, cls:'heat', on:false, icon:'<path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/>' },
  { key:'fan', name:'Fan', relay:2, gpio:25, cls:'air', on:false, spin:1, icon:'<circle cx="12" cy="12" r="1.5"/><path d="M12 10.5C12 6 14 3 17 3c2 0 2 3-1 5l-2.5 3M13.5 12c4.500 0 7.500 2 7.500 5 0 2-3 2-5-1l-2-2.500M12 13.500C12 18 10 21 7 21c-2 0-2-3 1-5l2.500-3M10.500 12C6 12 3 10 3 7c0-2 3-2 5 1l2 2.500"/>' },
  { key:'exhaust', name:'Exhaust', relay:3, gpio:26, cls:'air', on:false, spin:1, icon:'<circle cx="12" cy="12" r="1.5"/><path d="M12 10.5C12 6 14 3 17 3c2 0 2 3-1 5l-2.500 3M13.500 12c4.500 0 7.500 2 7.500 5 0 2-3 2-5-1l-2-2.500M12 13.500C12 18 10 21 7 21c-2 0-2-3 1-5l2.500-3M10.500 12C6 12 3 10 3 7c0-2 3-2 5 1l2 2.500"/>' }
];
let temp = 31, hum = 62, adaptive = false, t0 = Date.now(), series = [];

// kartu perangkat
$('devices').innerHTML = devs.map(d => `
  <div class="card dev ${d.cls}" id="d-${d.key}">
    <div class="row">
      <svg class="ico ${d.spin?'spin':''}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">${d.icon}</svg>
      <span class="state" id="s-${d.key}">OFF</span>
    </div>
    <h3>${d.name}</h3>
    <div class="meta"><span>Relay ${d.relay}</span><span>GPIO ${d.gpio}</span></div>
    <div class="bottom"><span style="color:var(--muted);font-size:.9rem">Saklar manual</span>
      <label class="sw"><input type="checkbox" data-k="${d.key}" aria-label="${d.name}"><span></span></label></div>
  </div>`).join('');

document.querySelectorAll('[data-k]').forEach(sw => sw.addEventListener('change', () => {
  const d = devs.find(x => x.key === sw.dataset.k); d.on = sw.checked; render();
  kirimMQTT();

    });

});

function kirimMQTT(){

    fetch('/control',{

        method:'POST',

        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },

        body:JSON.stringify({
            mode: adaptive ? 'adaptive' : 'manual',
            heater:get('heater').on,
            fan:get('fan').on,
            exhaust:get('exhaust').on
        })

    });

}

$('adSwitch').addEventListener('change', e => { adaptive = e.target.checked; render(); });
$('save').addEventListener('click', () => {
  cfg.target = +$('sT').value; cfg.min = +$('sMin').value; cfg.max = +$('sMax').value; cfg.hyst = +$('sH').value;
  $('save').textContent = 'Tersimpan'; setTimeout(() => $('save').textContent = 'Simpan pengaturan', 1400); render();
});

const get = k => devs.find(d => d.key === k);
const pct = v => Math.max(0, Math.min(1, (v - 30) / 60));

function render() {
  devs.forEach(d => {
    $('d-' + d.key).classList.toggle('on', d.on);
    $('s-' + d.key).textContent = d.on ? 'ON' : 'OFF';
    const sw = document.querySelector(`[data-k="${d.key}"]`); sw.checked = d.on; sw.disabled = adaptive;
  });
  $('lockNote').style.display = adaptive ? 'block' : 'none';
  $('vMode').textContent = $('adaptive') && adaptive ? 'Adaptive' : 'Manual';
  const chip = $('adChip');
  chip.textContent = adaptive ? 'Aktif' : 'Nonaktif';
  chip.style.background = adaptive ? 'rgba(70,227,160,.14)' : 'rgba(255,77,109,.14)';
  chip.style.color = adaptive ? 'var(--ok)' : 'var(--bad)';
  ['gTarget','kTarget'].forEach(i => $(i).textContent = cfg.target);
  $('kMin').textContent = cfg.min; $('kMax').textContent = cfg.max; $('pH').textContent = cfg.hyst + ' °C';
  $('aH').textContent = get('heater').on ? 'ON' : 'OFF';
  $('aF').textContent = get('fan').on ? 'ON' : 'OFF';
  $('aE').textContent = get('exhaust').on ? 'ON' : 'OFF';
  const z = $('zone'); z.style.left = pct(cfg.min) * 100 + '%'; z.style.width = (pct(cfg.max) - pct(cfg.min)) * 100 + '%';
}

function drawChart() {
  const W = 640, H = 230, lo = 20, hi = 90, y = v => H - (v - lo) / (hi - lo) * H;
  const pts = series.map((v, i) => `${(i / 59 * W).toFixed(1)},${y(v).toFixed(1)}`).join(' ');
  let grid = '';
  for (let v = 30; v <= 80; v += 10) grid += `<line x1="0" x2="${W}" y1="${y(v)}" y2="${y(v)}" stroke="#2b3058" stroke-width="1" vector-effect="non-scaling-stroke"/>`;
  $('chart').innerHTML = `<defs><linearGradient id="fl" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff6a3d" stop-opacity=".35"/><stop offset="1" stop-color="#ff6a3d" stop-opacity="0"/></linearGradient></defs>${grid}
    <rect x="0" width="${W}" y="${y(cfg.max)}" height="${y(cfg.min) - y(cfg.max)}" fill="rgba(70,227,160,.14)"/>
    <polygon points="0,${H} ${pts} ${(series.length - 1) / 59 * W},${H}" fill="url(#fl)"/>
    <polyline points="${pts}" fill="none" stroke="#ff6a3d" stroke-width="3" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>`;
}

function tick() {
  const h = get('heater'), f = get('fan'), e = get('exhaust');
  if (adaptive) {
    let why = '-';
    if (temp < cfg.target - cfg.hyst) { h.on = true; f.on = false; e.on = false; why = 'Suhu rendah'; }
    else if (temp > cfg.target + cfg.hyst) { h.on = false; f.on = true; e.on = true; why = 'Suhu tinggi'; }
    else why = 'Dalam rentang';
    $('aT').textContent = why;
  } else $('aT').textContent = '-';

  // simulasi fisika sederhana (hapus saat memakai data sensor asli)
  temp += (h.on ? 0.7 : 0) - 0.12 - (f.on ? 0.25 : 0) - (e.on ? 0.3 : 0) + (Math.random() - .5) * .15;
  temp = Math.max(25, Math.min(88, temp));
  hum += (h.on ? -0.35 : 0.1) + (e.on ? -0.3 : 0) + (Math.random() - .5) * .3;
  hum = Math.max(15, Math.min(90, hum));
  updateUI(temp, hum);
}

// panggil fungsi ini dengan data nyata dari API/WebSocket Anda
function updateUI(t, hu) {
  series.push(t); if (series.length > 60) series.shift();
  $('gTemp').textContent = t.toFixed(1);
  $('arc').setAttribute('stroke-dasharray', (pct(t) * 494.8).toFixed(1) + ' 659.7');
  const c = $('gChip');
  if (t < cfg.min) { c.className = 'chip cold'; c.textContent = 'Di bawah rentang'; }
  else if (t > cfg.max) { c.className = 'chip hot'; c.textContent = 'Di atas rentang'; }
  else { c.className = 'chip ok'; c.textContent = 'Stabil'; }
  $('vHum').textContent = hu.toFixed(0) + ' %';
  $('kNow').textContent = t.toFixed(1) + ' °C';
  $('pin').textContent = t.toFixed(1); $('pin').style.left = pct(t) * 100 + '%';
  render(); drawChart();
}

// riwayat tiap 5 detik
function addHistory() {
  const on = d => `<span class="b ${get(d).on ? 'on' : ''}"></span>${get(d).on ? 'ON' : 'OFF'}`;
  const tr = document.createElement('tr');
  tr.innerHTML = `<td class="num">${new Date().toLocaleTimeString('id-ID')}</td><td class="num">${temp.toFixed(1)} °C</td><td class="num">${hum.toFixed(0)} %</td><td>${on('heater')}</td><td>${on('fan')}</td><td>${on('exhaust')}</td>`;
  $('hist').prepend(tr); while ($('hist').children.length > 10) $('hist').lastChild.remove();
}

// jam & durasi
setInterval(() => {
  $('clock').textContent = new Date().toLocaleString('id-ID', { dateStyle:'full', timeStyle:'medium' });
  const s = Math.floor((Date.now() - t0) / 1000), p = n => String(n).padStart(2, '0');
  $('vUp').textContent = `${p(Math.floor(s / 3600))}:${p(Math.floor(s % 3600 / 60))}:${p(s % 60)}`;
}, 1000);

// menu aktif sesuai scroll
const links = document.querySelectorAll('#nav a');
const io = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id));
}), { rootMargin: '-30% 0px -60% 0px' });
links.forEach(l => io.observe(document.querySelector(l.getAttribute('href'))));

for (let i = 0; i < 40; i++) { temp += .2; series.push(temp); }
render(); tick(); addHistory();
setInterval(tick, 1000); setInterval(addHistory, 5000);
</script>
</body>
</html>
@endverbatim