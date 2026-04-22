<?php
session_start();
include "includes/conexion.php";
$logueado = isset($_SESSION["usuario_id"]);
$nombre   = $logueado ? $_SESSION["usuario_nombre"] : "";
$rutas    = $conn->query("SELECT * FROM rutas WHERE activa=1 ORDER BY CAST(numero AS UNSIGNED)");
$tarifas  = $conn->query("SELECT * FROM tarifas");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>MicroVic — Rutas de Ciudad Victoria</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --verde:       #1D9E75;
      --verde-dark:  #178a64;
      --verde-light: #e8f5ef;
      --verde-mid:   #0F6E56;
      --rojo:        #c0392b;
      --rojo-light:  #fff0f0;
      --gris-bg:     #f4f6f5;
      --gris-borde:  #e0e6e3;
      --texto:       #1a2e25;
      --texto-suave: #6b8278;
      --blanco:      #ffffff;
      --shadow-s:    0 1px 4px rgba(0,0,0,.08);
      --shadow-m:    0 4px 16px rgba(0,0,0,.12);
      --shadow-l:    0 8px 32px rgba(0,0,0,.18);
      --radio:       12px;
      --sidebar-w:   300px;
      --header-h:    56px;
      --panel-h:     56px; /* altura del handle en móvil */
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--gris-bg);
      color: var(--texto);
      height: 100dvh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    /* ── HEADER ─────────────────────────────────────────────────── */
    header {
      height: var(--header-h);
      background: var(--verde);
      color: var(--blanco);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 18px;
      flex-shrink: 0;
      box-shadow: var(--shadow-m);
      z-index: 1000;
    }

    .header-brand {
      display: flex;
      align-items: center;
      gap: 9px;
    }
    .header-brand .bus-icon {
      font-size: 22px;
      line-height: 1;
    }
    .header-brand h1 {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: -.3px;
    }
    .header-brand p {
      font-size: 10px;
      opacity: .75;
      letter-spacing: .02em;
    }

    .user-bar {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
    }
    .user-bar span { opacity: .85; display: none; }
    .user-bar a {
      color: var(--blanco);
      text-decoration: none;
      background: rgba(255,255,255,.18);
      padding: 5px 11px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      transition: background .2s;
    }
    .user-bar a:hover { background: rgba(255,255,255,.32); }

    /* ── LAYOUT PRINCIPAL ───────────────────────────────────────── */
    .main {
      display: flex;
      flex: 1;
      overflow: hidden;
      position: relative;
    }

    /* ── MAPA ───────────────────────────────────────────────────── */
    #map {
      flex: 1;
      z-index: 1;
      position: relative;
    }

    /* ── SIDEBAR ESCRITORIO ─────────────────────────────────────── */
    #sidebar {
      width: var(--sidebar-w);
      background: var(--blanco);
      border-right: 1px solid var(--gris-borde);
      overflow-y: auto;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      gap: 0;
      z-index: 10;
    }

    #sidebar::-webkit-scrollbar { width: 4px; }
    #sidebar::-webkit-scrollbar-thumb { background: var(--gris-borde); border-radius: 4px; }

    .sidebar-inner { padding: 14px 14px 80px; }

    /* ── SECCIONES ──────────────────────────────────────────────── */
    .sec {
      font-size: 10px;
      font-weight: 600;
      color: var(--texto-suave);
      text-transform: uppercase;
      letter-spacing: .08em;
      margin: 18px 0 8px;
    }
    .sec:first-child { margin-top: 4px; }

    /* ── INPUTS ─────────────────────────────────────────────────── */
    .input-group { position: relative; margin-bottom: 7px; }
    .input-group .input-icon {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 14px;
      pointer-events: none;
    }
    input[type=text], input[type=email], select, textarea {
      width: 100%;
      padding: 9px 10px 9px 32px;
      border: 1.5px solid var(--gris-borde);
      border-radius: 8px;
      font-size: 13px;
      font-family: inherit;
      color: var(--texto);
      background: var(--blanco);
      transition: border-color .2s;
      -webkit-appearance: none;
    }
    input[type=text]:focus, input[type=email]:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--verde);
    }
    select { padding-left: 10px; }
    textarea { padding: 9px 10px; resize: vertical; min-height: 72px; }

    /* ── BOTONES ─────────────────────────────────────────────────── */
    .btn-green {
      width: 100%;
      padding: 10px;
      background: var(--verde);
      color: var(--blanco);
      border: none;
      border-radius: 8px;
      font-size: 13px;
      font-family: inherit;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, transform .1s;
      margin-top: 2px;
    }
    .btn-green:hover  { background: var(--verde-dark); }
    .btn-green:active { transform: scale(.98); }

    .btn-row { display: flex; gap: 6px; margin-bottom: 10px; }
    .btn-sm {
      flex: 1;
      padding: 7px 6px;
      font-size: 12px;
      font-family: inherit;
      border: 1.5px solid var(--gris-borde);
      border-radius: 8px;
      cursor: pointer;
      background: var(--blanco);
      color: var(--texto);
      font-weight: 500;
      transition: background .15s, border-color .15s;
    }
    .btn-sm:hover { background: var(--gris-bg); border-color: var(--verde); }

    /* ── LISTA RUTAS ────────────────────────────────────────────── */
    .route-item {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 9px 10px;
      border-radius: 9px;
      cursor: pointer;
      margin-bottom: 3px;
      font-size: 13px;
      font-weight: 500;
      transition: background .15s;
      user-select: none;
    }
    .route-item:hover  { background: var(--gris-bg); }
    .route-item.active { background: var(--verde-light); }

    .dot {
      width: 13px;
      height: 13px;
      border-radius: 50%;
      flex-shrink: 0;
      box-shadow: 0 0 0 2px rgba(0,0,0,.08);
    }

    .fav-btn {
      margin-left: auto;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 16px;
      padding: 0 2px;
      line-height: 1;
      flex-shrink: 0;
    }

    /* ── TARIFAS ────────────────────────────────────────────────── */
    .tarifa-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      padding: 7px 0;
      border-bottom: 1px solid var(--gris-borde);
    }
    .tarifa-row:last-child { border-bottom: none; }
    .badge-g {
      font-size: 12px;
      background: var(--verde-light);
      color: var(--verde-mid);
      padding: 3px 9px;
      border-radius: 20px;
      font-weight: 600;
    }
    .badge-normal {
      font-size: 13px;
      font-weight: 700;
      color: var(--texto);
    }

    /* ── WALK INFO ──────────────────────────────────────────────── */
    .walk-info {
      background: var(--verde-light);
      border-radius: 8px;
      padding: 9px 12px;
      font-size: 13px;
      color: var(--verde-mid);
      display: none;
      margin: 6px 0;
      font-weight: 500;
    }

    /* ── REPORTE ────────────────────────────────────────────────── */
    .btn-report {
      width: 100%;
      padding: 9px;
      background: var(--rojo-light);
      color: var(--rojo);
      border: 1.5px solid #f5c6c6;
      border-radius: 8px;
      cursor: pointer;
      font-size: 13px;
      font-family: inherit;
      font-weight: 500;
      transition: background .15s;
    }
    .btn-report:hover { background: #ffe0e0; }

    #reportForm { display: none; margin-top: 8px; }
    #reportForm button {
      width: 100%;
      padding: 9px;
      background: var(--rojo);
      color: var(--blanco);
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 13px;
      font-family: inherit;
      font-weight: 600;
      margin-top: 6px;
      transition: background .2s;
    }
    #reportForm button:hover { background: #a93226; }

    .favs-section { display: none; }

    /* ════════════════════════════════════════════════════════════
       MÓVIL — Panel deslizable desde abajo
    ════════════════════════════════════════════════════════════ */
    @media (max-width: 700px) {

      .user-bar a { font-size: 11px; padding: 4px 9px; }

      .main { flex-direction: column; }

      /* Mapa ocupa toda la pantalla */
      #map {
        position: absolute;
        inset: 0;
        z-index: 1;
      }

      /* Sidebar = panel flotante desde abajo */
      #sidebar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        height: auto;
        max-height: 80dvh;
        border-right: none;
        border-top: 1px solid var(--gris-borde);
        border-radius: 20px 20px 0 0;
        box-shadow: var(--shadow-l);
        z-index: 100;
        overflow-y: auto;
        /* Por defecto: solo asoma el handle */
        transform: translateY(calc(100% - var(--panel-h)));
        transition: transform .35s cubic-bezier(.4,0,.2,1);
      }

      #sidebar.abierto {
        transform: translateY(0);
      }

      /* Handle de arrastre */
      .panel-handle {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: var(--panel-h);
        cursor: pointer;
        flex-shrink: 0;
        position: sticky;
        top: 0;
        background: var(--blanco);
        border-radius: 20px 20px 0 0;
        z-index: 2;
        padding-top: 10px;
      }
      .handle-bar {
        width: 38px;
        height: 4px;
        background: var(--gris-borde);
        border-radius: 4px;
      }
      .handle-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--texto-suave);
        letter-spacing: .04em;
      }

      .sidebar-inner { padding: 4px 14px 40px; }
    }

    /* En escritorio ocultar handle */
    @media (min-width: 701px) {
      .panel-handle { display: none; }
    }

    /* ── Botón flotante de rutas en móvil ───────────────────────── */
    .fab-rutas {
      display: none;
    }
    @media (max-width: 700px) {
      .fab-rutas {
        display: flex;
        align-items: center;
        gap: 7px;
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 50;
        background: var(--blanco);
        border: none;
        border-radius: 24px;
        padding: 8px 14px 8px 10px;
        box-shadow: var(--shadow-m);
        font-size: 13px;
        font-family: inherit;
        font-weight: 600;
        color: var(--texto);
        cursor: pointer;
      }
      .fab-rutas .bus { font-size: 16px; }
    }

    /* ── ANUNCIOS ───────────────────────────────────────────────── */
    .anuncios-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
      user-select: none;
      padding: 2px 0;
    }
    .anuncios-header:hover .anuncios-toggle { color: var(--verde); }
    .anuncios-toggle {
      font-size: 11px;
      color: var(--texto-suave);
      font-weight: 600;
      transition: color .2s;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .anuncios-toggle .chevron {
      display: inline-block;
      transition: transform .25s ease;
      font-style: normal;
    }
    .anuncios-toggle .chevron.abierto { transform: rotate(180deg); }

    .anuncios-body {
      overflow: hidden;
      max-height: 600px;
      transition: max-height .35s cubic-bezier(.4,0,.2,1), opacity .25s ease;
      opacity: 1;
    }
    .anuncios-body.oculto {
      max-height: 0;
      opacity: 0;
    }

    .anuncio-item {
      background: #fffbf0;
      border: 1.5px solid #f0d98a;
      border-radius: 9px;
      padding: 10px 12px;
      margin-bottom: 7px;
      font-size: 12.5px;
      color: var(--texto);
    }
    .anuncio-item .anuncio-header {
      display: flex;
      align-items: center;
      gap: 7px;
      margin-bottom: 4px;
    }
    .anuncio-item .anuncio-ruta {
      font-size: 11px;
      font-weight: 600;
      background: #f5c842;
      color: #5a3e00;
      padding: 2px 8px;
      border-radius: 12px;
    }
    .anuncio-item .anuncio-fecha {
      font-size: 10.5px;
      color: var(--texto-suave);
      margin-left: auto;
    }
    .anuncio-item .anuncio-desc {
      font-size: 12.5px;
      line-height: 1.45;
      color: var(--texto);
    }
    .anuncios-vacio {
      font-size: 13px;
      color: var(--texto-suave);
      text-align: center;
      padding: 12px 0;
    }

    /* ── SUGERENCIAS RUTA ───────────────────────────────────────── */
    #resultadoRuta {
      display: none;
      margin-top: 8px;
      background: var(--verde-light);
      border: 1.5px solid #a8d8c5;
      border-radius: 9px;
      padding: 10px 12px;
      font-size: 13px;
      color: var(--verde-mid);
    }
    #resultadoRuta .sugerencia-titulo {
      font-weight: 700;
      font-size: 13.5px;
      margin-bottom: 6px;
      color: var(--verde-dark);
    }
    #resultadoRuta .sugerencia-ruta {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 0;
      border-bottom: 1px solid #c5e8d8;
      font-size: 13px;
    }
    #resultadoRuta .sugerencia-ruta:last-child { border-bottom: none; }
    #resultadoRuta .no-ruta {
      color: var(--rojo);
      font-size: 13px;
      font-weight: 500;
    }

    /* ── Leaflet overrides ──────────────────────────────────────── */
    .leaflet-control-attribution { font-size: 9px !important; }
  </style>
</head>
<body>

<header>
  <div class="header-brand">
    <span class="bus-icon">🚌</span>
    <div>
      <h1>MicroVic</h1>
      <p>Ciudad Victoria, Tamaulipas</p>
    </div>
  </div>
  <div class="user-bar">
    <?php if($logueado): ?>
      <span>Hola, <?= htmlspecialchars($nombre) ?></span>
      <a href="logout.php">Salir</a>
    <?php else: ?>
      <a href="login.php">Entrar</a>
      <a href="registro.php">Registro</a>
    <?php endif; ?>
  </div>
</header>

<div class="main">

  <!-- Botón flotante en móvil para abrir el panel -->
  <button class="fab-rutas" onclick="togglePanel()">
    <span class="bus">🚌</span> Ver rutas
  </button>

  <!-- ── SIDEBAR ────────────────────────────────────────────── -->
  <div id="sidebar">

    <!-- Handle solo visible en móvil -->
    <div class="panel-handle" onclick="togglePanel()">
      <div class="handle-bar"></div>
      <span class="handle-label">RUTAS Y OPCIONES</span>
    </div>

    <div class="sidebar-inner">

      <div class="sec">Buscar ruta</div>
      <div class="input-group">
        <span class="input-icon">📍</span>
        <input type="text" id="inputOrigen" placeholder="Origen (ej. UAT, Centro, IMSS...)">
      </div>
      <div class="input-group">
        <span class="input-icon">🏁</span>
        <input type="text" id="inputDestino" placeholder="Destino (ej. Hospital, Plaza...)">
      </div>
      <button class="btn-green" onclick="buscarRuta()">🔍 Buscar ruta</button>
      <div id="resultadoRuta"></div>
      <div class="walk-info" id="walkInfo">🚶 Caminata estimada: <strong id="walkTime">--</strong></div>

      <div class="sec anuncios-header" onclick="toggleAnuncios()">
        <span>📢 Anuncios e incidentes</span>
        <span class="anuncios-toggle">
          <span id="anunciosBadge"></span>
          <i class="chevron abierto" id="anunciosChevron">▼</i>
        </span>
      </div>
      <div class="anuncios-body" id="anunciosBody">
        <div id="listaAnuncios"><p class="anuncios-vacio">Cargando anuncios...</p></div>
      </div>

      <?php if($logueado): ?>
      <div class="sec">⭐ Mis favoritos</div>
      <div id="listaFavs" class="favs-section"></div>
      <?php endif; ?>

      <div class="sec">Rutas activas</div>
      <div class="btn-row">
        <button class="btn-sm" onclick="mostrarTodas()">Mostrar todas</button>
        <button class="btn-sm" onclick="ocultarTodas()">Ocultar todas</button>
      </div>

      <div id="listaRutas">
        <?php $rutas->data_seek(0); while($r = $rutas->fetch_assoc()): ?>
        <div class="route-item" id="item-<?= $r['id'] ?>" onclick="toggleRuta(<?= $r['id'] ?>,'<?= $r['color'] ?>')">
          <div class="dot" style="background:<?= $r['color'] ?>"></div>
          <span>R<?= htmlspecialchars($r['numero']) ?> — <?= htmlspecialchars($r['nombre']) ?></span>
          <?php if($logueado): ?>
          <button class="fav-btn" id="fav-<?= $r['id'] ?>" onclick="event.stopPropagation();toggleFav(<?= $r['id'] ?>)" title="Favorito">☆</button>
          <?php endif; ?>
        </div>
        <?php endwhile; ?>
      </div>

      <div class="sec">Tarifas vigentes</div>
      <?php while($t = $tarifas->fetch_assoc()): ?>
      <div class="tarifa-row">
        <span><?= $t['tipo_usuario'] ?></span>
        <?php if($t['precio'] < 10): ?>
          <span class="badge-g">$<?= number_format($t['precio'],2) ?></span>
        <?php else: ?>
          <span class="badge-normal">$<?= number_format($t['precio'],2) ?></span>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>

      <div class="sec">Reportar incidente</div>
      <button class="btn-report" onclick="document.getElementById('reportForm').style.display='block'">+ Calle cerrada o desvío</button>
      <div id="reportForm">
        <select id="rutaReporte" style="padding-left:10px;margin-top:6px;">
          <option value="">-- Ruta afectada --</option>
          <?php $rutas->data_seek(0); while($r = $rutas->fetch_assoc()): ?>
          <option value="<?= $r['id'] ?>">R<?= $r['numero'] ?> — <?= $r['nombre'] ?></option>
          <?php endwhile; ?>
        </select>
        <textarea id="descReporte" placeholder="Describe el problema..."></textarea>
        <button onclick="enviarReporte()">Enviar reporte anónimo</button>
      </div>

    </div><!-- /sidebar-inner -->
  </div><!-- /sidebar -->

  <div id="map"></div>

</div><!-- /main -->

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const logueado = <?= $logueado ? 'true' : 'false' ?>;
const mapa = L.map('map').setView([23.7387885,-99.1466166],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(mapa);

const capas = {}, activas = {};
let favoritos = new Set();

// ── Panel móvil ────────────────────────────────────────────────────────────
function togglePanel(){
  const sb = document.getElementById('sidebar');
  sb.classList.toggle('abierto');
  // Invalidar tamaño del mapa por si cambió
  setTimeout(()=> mapa.invalidateSize(), 360);
}

// ── Rutas ──────────────────────────────────────────────────────────────────
async function toggleRuta(id, color){
  const item = document.getElementById('item-'+id);
  if(activas[id]){
    mapa.removeLayer(capas[id]); delete capas[id]; activas[id]=false;
    item.classList.remove('active');
  } else {
    const res = await fetch('api/puntos.php?id_ruta='+id);
    const pts  = await res.json();
    if(pts.length > 1){
      capas[id] = L.polyline(pts,{color,weight:5,opacity:.85}).addTo(mapa);
      activas[id] = true; item.classList.add('active');
      mapa.fitBounds(capas[id].getBounds(),{padding:[30,30]});
    }
  }
}

function mostrarTodas(){
  document.querySelectorAll('.route-item').forEach(el=>{
    const id=el.id.replace('item-','');
    const color=el.querySelector('.dot').style.background;
    if(!activas[id]) toggleRuta(id,color);
  });
}
function ocultarTodas(){
  Object.keys(capas).forEach(id=>{
    mapa.removeLayer(capas[id]); delete capas[id]; activas[id]=false;
    document.getElementById('item-'+id)?.classList.remove('active');
  });
}

function buscarRuta(){
  const o = document.getElementById('inputOrigen').value.trim().toLowerCase();
  const d = document.getElementById('inputDestino').value.trim().toLowerCase();
  const div = document.getElementById('resultadoRuta');
  if(!o||!d){ alert('Ingresa origen y destino'); return; }

  // Buscar rutas que coincidan con origen y destino en su nombre
  const items = document.querySelectorAll('.route-item');
  const matches = [];
  items.forEach(el=>{
    const nombre = el.querySelector('span').textContent.toLowerCase();
    // Coincidencia simple: si el nombre de la ruta contiene palabras del origen o destino
    const palabrasO = o.split(/\s+/);
    const palabrasD = d.split(/\s+/);
    const coinc = palabrasO.some(p=>p.length>2&&nombre.includes(p)) || palabrasD.some(p=>p.length>2&&nombre.includes(p));
    if(coinc){
      const color = el.querySelector('.dot').style.background;
      const id = el.id.replace('item-','');
      matches.push({id, nombre: el.querySelector('span').textContent, color});
    }
  });

  div.style.display = 'block';
  if(matches.length > 0){
    const min = Math.floor(Math.random()*8)+3;
    document.getElementById('walkTime').textContent = min+' min caminando a la parada';
    document.getElementById('walkInfo').style.display='block';
    div.innerHTML = `<div class="sugerencia-titulo">🚌 Rutas sugeridas</div>` +
      matches.map(r=>`<div class="sugerencia-ruta" onclick="toggleRuta(${r.id},'${r.color}');this.style.fontWeight='700'">
        <div class="dot" style="background:${r.color};width:12px;height:12px;border-radius:50%;flex-shrink:0"></div>
        <span>${r.nombre}</span>
      </div>`).join('');
  } else {
    document.getElementById('walkInfo').style.display='none';
    div.innerHTML = `<p class="no-ruta">⚠️ No se encontró una ruta directa entre "<strong>${o}</strong>" y "<strong>${d}</strong>". Intenta con otras palabras clave o consulta todas las rutas activas.</p>`;
  }
}

// ── Anuncios colapsables ───────────────────────────────────────────────────
function toggleAnuncios(){
  const body = document.getElementById('anunciosBody');
  const chevron = document.getElementById('anunciosChevron');
  body.classList.toggle('oculto');
  chevron.classList.toggle('abierto');
}

// ── Anuncios ───────────────────────────────────────────────────────────────
async function cargarAnuncios(){
  try {
    const res = await fetch('api/anuncios.php');
    const data = await res.json();
    const lista = document.getElementById('listaAnuncios');
    if(!lista) return;
    if(data.error || data.length === 0){
      lista.innerHTML = '<p class="anuncios-vacio">✅ Sin incidentes reportados por el momento.</p>';
      document.getElementById('anunciosBadge').textContent = '';
      return;
    }
    document.getElementById('anunciosBadge').textContent = data.length;
    lista.innerHTML = data.map(a=>{
      const fecha = new Date(a.fecha_hora);
      const fechaStr = fecha.toLocaleString('es-MX',{day:'2-digit',month:'short',hour:'2-digit',minute:'2-digit'});
      const rutaTag = a.ruta_numero ? `<span class="anuncio-ruta">R${a.ruta_numero} ${a.ruta_nombre}</span>` : '<span class="anuncio-ruta">General</span>';
      return `<div class="anuncio-item">
        <div class="anuncio-header">
          <span>⚠️</span>${rutaTag}<span class="anuncio-fecha">${fechaStr}</span>
        </div>
        <div class="anuncio-desc">${a.descripcion}</div>
      </div>`;
    }).join('');
  } catch(e){
    document.getElementById('listaAnuncios').innerHTML = '<p class="anuncios-vacio">No se pudieron cargar los anuncios.</p>';
  }
}

cargarAnuncios();

async function enviarReporte(){
  const id_ruta = document.getElementById('rutaReporte').value;
  const desc    = document.getElementById('descReporte').value;
  if(!desc){ alert('Describe el incidente'); return; }
  const res = await fetch('api/reportar.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id_ruta,descripcion:desc})});
  const data = await res.json();
  if(data.ok){ alert('¡Reporte enviado!'); document.getElementById('reportForm').style.display='none'; document.getElementById('descReporte').value=''; }
}

// ── Favoritos ──────────────────────────────────────────────────────────────
async function cargarFavs(){
  if(!logueado) return;
  const res  = await fetch('api/favoritos.php');
  const data = await res.json();
  favoritos  = new Set(data.map(r=>String(r.id)));
  const lista = document.getElementById('listaFavs');
  if(!lista) return;
  lista.style.display = 'block';
  if(data.length === 0){ lista.innerHTML='<p style="font-size:13px;color:#aaa;margin-bottom:8px">Sin favoritos aún.</p>'; }
  else {
    lista.innerHTML = data.map(r=>`
      <div class="route-item" onclick="toggleRuta(${r.id},'${r.color}')">
        <div class="dot" style="background:${r.color}"></div>
        <span>R${r.numero} — ${r.nombre}</span>
      </div>`).join('');
  }
  document.querySelectorAll('.fav-btn').forEach(btn=>{
    const id = btn.id.replace('fav-','');
    btn.textContent = favoritos.has(id) ? '★' : '☆';
  });
}

async function toggleFav(id){
  const res  = await fetch('api/favoritos.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id_ruta:id})});
  const data = await res.json();
  if(data.accion==='agregado') favoritos.add(String(id));
  else favoritos.delete(String(id));
  const btn = document.getElementById('fav-'+id);
  if(btn) btn.textContent = favoritos.has(String(id)) ? '★' : '☆';
  cargarFavs();
}

if(logueado) cargarFavs();
</script>
</body>
</html> 