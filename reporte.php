
<?php
require_once __DIR__ . '/lib.php';
requiereSesion();

$idusuario = (int)($_SESSION['id_usuario'] ?? $_SESSION['usuario_id'] ?? 0);

$nombresPrecarga = (string)($infoPersona['nombre'] ?? '');
$apellidosPrecarga = (string)($infoPersona['apellido'] ?? '');
$telefonoPrecarga = (string)($infoPersona['telefono'] ?? '');
$correoPrecarga = (string)($infoPersona['correo'] ?? ($_SESSION['correo'] ?? ''));

if ($nombresPrecarga === '' && $apellidosPrecarga === '' && !empty($_SESSION['nombre'])) {
    $partesNombre = preg_split('/\s+/', trim((string)$_SESSION['nombre']), 2);
    $nombresPrecarga = $partesNombre[0] ?? '';
    $apellidosPrecarga = $partesNombre[1] ?? '';
}

$csrfToken = tokenCSRF();
$tipoGet = trim((string)($_GET['tipo'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reporte Seguro — Centinela Digital</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
  <link rel="stylesheet" href="CSS/app.css">
</head>
<body>

  <header class="topbar">
    <div class="topbar-inner">
      <a href="inicio.php" class="brand">
        <span class="brand-badge">🛡</span>
        <span>Centinela Digital</span>
      </a>
    </div>
  </header>

  <main class="container">

    <form id="form-reporte-unido" action="guardar_reportes.php" method="post" novalidate>
      <input type="hidden" name="csrf_token" id="csrf_token" value="<?= h($csrfToken) ?>">
      <input type="hidden" name="id_usuario" value="<?= $idusuario ?>">

      <!-- ========== SECCIÓN 1: REPORTE SEGURO ========== -->
      <section class="card" id="bloque-formulario">
        <h1>Reporte Seguro</h1>
        <p class="lead">
          Tu información está resguardada bajo estricta confidencialidad.
        </p>

        <div class="anon-box">
          <div>
            <strong>Opción de Reporte Anónimo</strong>
            <small>Actívala si deseas enviar el reporte sin compartir tu nombre ni datos de contacto.</small>
          </div>
          <label class="switch" aria-label="Activar reporte anónimo">
            <input type="checkbox" id="anonimo" name="anonimo" value="1">
            <span class="slider"></span>
          </label>
        </div>

        <div class="section-block">
          <div class="section-header">
            <h2>1. Datos de la Persona (o Informante)</h2>
          </div>

          <div class="grid-2">
            <div class="field identity">
              <label for="nombres">Nombres <span class="req">*</span></label>
              <input type="text" id="nombres" name="nombres" autocomplete="given-name" placeholder="Ej. María Elena" value="<?= h($nombresPrecarga) ?>" required>
            </div>
            <div class="field identity">
              <label for="apellidos">Apellidos <span class="req">*</span></label>
              <input type="text" id="apellidos" name="apellidos" autocomplete="family-name" placeholder="Ej. González Pérez" value="<?= h($apellidosPrecarga) ?>" required>
            </div>
          </div>

          <div class="grid-2">
            <div class="field identity">
              <label for="contacto">Teléfono de Contacto <span class="opt">(Opcional)</span></label>
              <input type="tel" id="contacto" name="contacto" autocomplete="tel" placeholder="Ej. 5512345678" value="<?= h($telefonoPrecarga) ?>">
              <label class="inline-check">
                <input type="checkbox" id="fs-sms" name="sms" value="1">
                <span>Es seguro recibir llamadas y mensajes SMS aquí</span>
              </label>
            </div>
            <div class="field identity">
              <label for="correo">Correo Electrónico <span class="opt">(Opcional)</span></label>
              <input type="email" id="correo" name="correo" autocomplete="email" placeholder="ejemplo@correo.com" value="<?= h($correoPrecarga) ?>">
              <span class="hint">Se usará únicamente para seguimiento si lo solicitas.</span>
            </div>
          </div>
        </div>

        <div class="section-block">
          <div class="section-header">
            <h2>2. Detalles del Suceso</h2>
          </div>

          <div class="field">
            <label>Tipo de Violencia <span class="req">*</span></label>
            <span class="hint">Selecciona una o más categorías:</span>

            <div class="violence-grid" id="grid-tipos-violencia">
              <label class="violence-card" data-tipo="Violencia física">
                <input type="checkbox" name="tipo[]" value="Violencia física">
                <span class="v-logo">♀</span>
                <span class="v-name">Violencia física</span>
              </label>

              <label class="violence-card" data-tipo="Violencia psicológica">
                <input type="checkbox" name="tipo[]" value="Violencia psicológica">
                <span class="v-logo">🧠</span>
                <span class="v-name">Violencia psicológica</span>
              </label>

              <label class="violence-card" data-tipo="Violencia sexual">
                <input type="checkbox" name="tipo[]" value="Violencia sexual">
                <span class="v-logo">⚥</span>
                <span class="v-name">Violencia sexual</span>
              </label>

              <label class="violence-card" data-tipo="Violencia económica">
                <input type="checkbox" name="tipo[]" value="Violencia económica">
                <span class="v-logo">🗄</span>
                <span class="v-name">Violencia económica</span>
              </label>

              <label class="violence-card" data-tipo="Violencia digital">
                <input type="checkbox" name="tipo[]" value="Violencia digital">
                <span class="v-logo">📱</span>
                <span class="v-name">Violencia digital</span>
              </label>

              <label class="violence-card" data-tipo="Violencia familiar">
                <input type="checkbox" name="tipo[]" value="Violencia familiar">
                <span class="v-logo">🏠</span>
                <span class="v-name">Violencia familiar</span>
              </label>
            </div>
          </div>

          <div class="grid-2" style="margin-top: 14px;">
            <div class="field">
              <label for="fecha_incidente">Fecha del Incidente <span class="req">*</span></label>
              <input type="date" id="fecha_incidente" name="fecha_incidente" max="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="field">
              <label for="hora_incidente">Hora Aproximada <span class="opt">(Opcional)</span></label>
              <input type="time" id="hora_incidente" name="hora_incidente">
            </div>
          </div>

          <div class="field">
            <label for="descripcion">Descripción Detallada del Reporte <span class="req">*</span></label>
            <span class="hint">Describe lo sucedido con el mayor detalle que te sientas cómodo compartiendo.</span>
            <textarea id="descripcion" name="descripcion" maxlength="2500" placeholder="Describe qué pasó, cuándo ocurrió o cualquier detalle importante..." required></textarea>
            <div class="char-count"><span id="contador-desc">0</span> / 2500</div>
          </div>

          <div class="commitments-box">
            <h3>Compromisos de Asistencia y Protección</h3>
            <label class="inline-check">
              <input type="checkbox" id="fs-confirmacion" name="confirmacion" value="1" required>
              <span>Confirmo que deseo registrar este reporte en la red de protección Centinela bajo los protocolos vigentes de confidencialidad.</span>
            </label>
            <label class="inline-check">
              <input type="checkbox" id="fs-acompanamiento" name="acompanamiento" value="1" checked>
              <span>Deseo recibir acompañamiento psicológico y asesoría jurídica gratuita por parte del equipo especializado de respuesta rápida.</span>
            </label>
          </div>
        </div>
      </section>

      <!-- ========== SECCIÓN 2: UBICACIÓN Y MAPA DEL REPORTE ========== -->
      <section class="card" id="bloque-ubicacion">
        <h2>Ubicación donde sucedió</h2>
        <p class="lead">
          Completa la dirección, busca el lugar en el mapa, usa tu ubicación GPS o toca directamente el mapa para colocar el marcador.
        </p>

        <div class="grid-2">
          <div class="field">
            <label for="estado">Estado o Entidad</label>
            <input type="text" id="estado" name="estado" placeholder="Ej. Estado de México">
          </div>
          <div class="field">
            <label for="municipio">Municipio o Alcaldía</label>
            <input type="text" id="municipio" name="municipio" placeholder="Ej. Chimalhuacán">
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label for="colonia">Colonia o Barrio</label>
            <input type="text" id="colonia" name="colonia" placeholder="Ej. Centro">
          </div>
          <div class="field">
            <label for="calle">Calle o Referencia</label>
            <input type="text" id="calle" name="calle" placeholder="Calle, número o referencia cercana">
          </div>
        </div>

        <p id="tipo-elegido" class="hint">Tipo de reporte: No especificado</p>

        <div class="map-toolbar">
          <button type="button" class="btn-secondary" id="btn-buscar">Buscar dirección en el mapa</button>
          <button type="button" class="btn-secondary" id="btn-gps">Usar mi ubicación</button>
        </div>

        <p class="hint">También puedes tocar o arrastrar el marcador en el mapa para afinar el punto exacto.</p>
        <div id="mapa-ubicacion"></div>

        <p id="msg-reporte" class="status-msg" role="alert"></p>

        <div class="actions">
          <button type="button" class="btn-secondary" id="btn-borrador">Guardar borrador</button>
          <button type="reset" class="btn-secondary" id="btn-limpiar">Limpiar</button>
          <button type="submit" class="btn-primary" id="btn-enviar">Enviar reporte</button>
        </div>
      </section>

    </form>

  </main>

  <footer>
    <p>Centinela Digital | Juntos por un entorno más seguro</p>
  </footer>

  <script>
    const TIPO_DEFECTO = "No especificado";
    const $ = (id) => document.getElementById(id);

    const estadoReporte = {
      tipo: TIPO_DEFECTO,
      punto: null,
      folio: null
    };

    let mapaU = null;
    let marcaU = null;
    let tokenDireccion = 0;

    function leer(clave, valorDefecto) {
      try {
        const raw = localStorage.getItem(clave);
        return raw ? JSON.parse(raw) : valorDefecto;
      } catch (err) {
        return valorDefecto;
      }
    }

    function guardar(clave, valor) {
      try {
        localStorage.setItem(clave, JSON.stringify(valor));
      } catch (err) {}
    }

    function obtenerSesion() {
      return leer("cen_sesion", null);
    }

    function dosDig(n) {
      return String(n).padStart(2, "0");
    }

    function fechaHoyISO() {
      const d = new Date();
      return `${d.getFullYear()}-${dosDig(d.getMonth() + 1)}-${dosDig(d.getDate())}`;
    }

    function horaAhoraHHMM() {
      const d = new Date();
      return `${dosDig(d.getHours())}:${dosDig(d.getMinutes())}`;
    }

    function setMensaje(texto, tipo = "") {
      const el = $("msg-reporte");
      el.textContent = texto;
      el.className = "status-msg" + (tipo ? " " + tipo : "");
    }

    function validarFechaHora(fecha, hora) {
      if (!fecha && hora) return "Si indicas la hora, selecciona también la fecha del incidente.";
      if (!fecha) return "Selecciona la fecha del incidente.";
      if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha) || isNaN(new Date(fecha + "T00:00:00"))) {
        return "La fecha del incidente no es válida.";
      }
      const hoy = fechaHoyISO();
      if (fecha > hoy) return "La fecha del incidente no puede ser futura.";
      if (hora && fecha === hoy && hora > horaAhoraHHMM()) {
        return "La hora del incidente no puede ser posterior a la hora actual.";
      }
      return "";
    }

    function configurarFechaHora() {
      const fechaEl = $("fecha_incidente");
      const horaEl = $("hora_incidente");

      function revisar() {
        const hoy = fechaHoyISO();
        fechaEl.max = hoy;
        if (fechaEl.value === hoy) {
          horaEl.max = horaAhoraHHMM();
        } else {
          horaEl.removeAttribute("max");
        }

        if (fechaEl.value && (fechaEl.value > hoy || !/^\d{4}-\d{2}-\d{2}$/.test(fechaEl.value))) {
          fechaEl.value = "";
          setMensaje("La fecha del incidente no puede ser futura.", "error");
        } else if (fechaEl.value === hoy && horaEl.value && horaEl.value > horaAhoraHHMM()) {
          horaEl.value = "";
          setMensaje("La hora del incidente no puede ser posterior a la hora actual.", "error");
        }
      }

      ["input", "change", "focus"].forEach((ev) => {
        fechaEl.addEventListener(ev, revisar);
        horaEl.addEventListener(ev, revisar);
      });
      revisar();
    }

    /* ---------- Tarjetas de Tipos de Violencia con Logos ---------- */
    function sincronizarTarjetasTipos() {
      const seleccionados = [];
      document.querySelectorAll("#grid-tipos-violencia .violence-card").forEach((card) => {
        const chk = card.querySelector('input[type="checkbox"]');
        const activo = Boolean(chk && chk.checked);
        card.classList.toggle("selected", activo);
        if (activo && chk.value) seleccionados.push(chk.value);
      });

      estadoReporte.tipo = seleccionados.length ? seleccionados.join(", ") : TIPO_DEFECTO;
      $("tipo-elegido").textContent = "Tipo de reporte: " + estadoReporte.tipo;
    }

    document.querySelectorAll('#grid-tipos-violencia input[type="checkbox"]').forEach((chk) => {
      chk.addEventListener("change", sincronizarTarjetasTipos);
    });

    function preseleccionarDesdeParametros() {
      const params = new URLSearchParams(window.location.search);
      const tipoParam = params.get("tipo");
      if (tipoParam) {
        document.querySelectorAll('#grid-tipos-violencia input[type="checkbox"]').forEach((chk) => {
          if (chk.value.toLowerCase() === tipoParam.toLowerCase()) {
            chk.checked = true;
          }
        });
      }
      sincronizarTarjetasTipos();
    }

    /* ---------- Modo Anónimo ---------- */
    function actualizarModoAnonimo() {
      const esAnonimo = $("anonimo").checked;
      document.querySelectorAll(".identity input").forEach((el) => {
        if (el.type === "checkbox") {
          el.disabled = esAnonimo;
          if (esAnonimo) el.checked = false;
        } else {
          el.disabled = esAnonimo;
          el.required = !esAnonimo && (el.id === "nombres" || el.id === "apellidos");
          if (esAnonimo) el.value = "";
          if (!el.dataset.ph) el.dataset.ph = el.placeholder || "";
          el.placeholder = esAnonimo ? "No se solicita en un reporte anónimo" : el.dataset.ph;
        }
      });

      document.querySelectorAll(".identity").forEach((bloque) => {
        bloque.style.opacity = esAnonimo ? "0.55" : "1";
      });
    }

    $("anonimo").addEventListener("change", actualizarModoAnonimo);

    /* ---------- Contador de descripción ---------- */
    $("descripcion").addEventListener("input", () => {
      $("contador-desc").textContent = String($("descripcion").value.length);
    });

    /* ---------- Mapa Leaflet + Nominatim ---------- */
    function agregarCapaOSM(mapa) {
      const osm = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "© OpenStreetMap contributors",
        maxZoom: 19
      });
      const carto = L.tileLayer("https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png", {
        attribution: "© OpenStreetMap © CARTO",
        maxZoom: 19
      });

      let erroresTile = 0;
      osm.on("tileerror", () => {
        erroresTile++;
        if (erroresTile >= 4 && !mapa.hasLayer(carto)) {
          mapa.removeLayer(osm);
          carto.addTo(mapa);
        }
      });

      osm.addTo(mapa);
    }

    async function rellenarDireccion(lat, lng) {
      const form = $("form-reporte-unido");
      const token = ++tokenDireccion;
      const coords = `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;

      try {
        const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&zoom=18&accept-language=es&lat=${lat}&lon=${lng}`;
        const respuesta = await fetch(url);
        if (!respuesta.ok) throw new Error("Error de red");
        const datos = await respuesta.json();
        if (token !== tokenDireccion) return;

        const a = datos.address || {};
        form.estado.value = a.state || "";
        form.municipio.value = a.municipality || a.city_district || a.county || a.city || a.town || a.village || "";
        form.colonia.value = a.suburb || a.neighbourhood || a.quarter || a.hamlet || a.residential || "";
        const via = a.road || a.pedestrian || a.footway || a.path || "";
        form.calle.value = [via, a.house_number].filter(Boolean).join(" ");

        if (a.country_code && a.country_code !== "mx") {
          setMensaje(`Ubicación seleccionada: ${coords}. El punto está fuera de México; revisa el mapa.`, "error");
        } else {
          setMensaje(`Ubicación seleccionada: ${coords}. Dirección completada automáticamente.`, "ok");
        }
      } catch (err) {
        if (token !== tokenDireccion) return;
        setMensaje(`Ubicación seleccionada: ${coords}. No se pudo autocompletar la dirección; escríbela si lo deseas.`);
      }
    }

    function ponerPunto(lat, lng, zoom, completarDireccion) {
      estadoReporte.punto = { lat: Number(lat), lng: Number(lng) };

      if (mapaU) {
        if (marcaU) {
          marcaU.setLatLng([estadoReporte.punto.lat, estadoReporte.punto.lng]);
        } else {
          marcaU = L.marker([estadoReporte.punto.lat, estadoReporte.punto.lng], { draggable: true }).addTo(mapaU);
          marcaU.on("dragend", (ev) => {
            const pos = ev.target.getLatLng();
            ponerPunto(pos.lat, pos.lng, null, true);
          });
        }
        if (zoom) mapaU.setView([estadoReporte.punto.lat, estadoReporte.punto.lng], zoom);
        mapaU.invalidateSize();
      }

      setMensaje(`Ubicación seleccionada: ${estadoReporte.punto.lat.toFixed(5)}, ${estadoReporte.punto.lng.toFixed(5)}`, "ok");
      if (completarDireccion) {
        rellenarDireccion(estadoReporte.punto.lat, estadoReporte.punto.lng);
      }
    }

    function iniciarMapa() {
      const latInicial = 19.4106;
      const lonInicial = -99.0315;

      if (typeof L === "undefined") {
        setMensaje("No cargó la librería de mapas Leaflet. Revisa tu conexión a internet.", "error");
        return;
      }

      if (!mapaU) {
        mapaU = L.map("mapa-ubicacion", {
          center: [latInicial, lonInicial],
          zoom: 12
        });
        agregarCapaOSM(mapaU);
        mapaU.on("click", (e) => {
          ponerPunto(e.latlng.lat, e.latlng.lng, null, true);
        });
      }

      const refrescar = () => {
        if (mapaU) mapaU.invalidateSize();
      };

      refrescar();
      setTimeout(refrescar, 150);
      setTimeout(refrescar, 500);
      window.addEventListener("load", refrescar);
      window.addEventListener("resize", refrescar);
    }

    async function buscarEnNominatim(texto) {
      const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=mx&accept-language=es&q=${encodeURIComponent(texto)}`;
      const respuesta = await fetch(url);
      if (!respuesta.ok) throw new Error("Error de red");
      return await respuesta.json();
    }

    $("btn-buscar").addEventListener("click", async () => {
      const form = $("form-reporte-unido");
      const calle = form.calle.value.trim();
      const colonia = form.colonia.value.trim();
      const municipio = form.municipio.value.trim();
      const edo = form.estado.value.trim();

      if (!calle && !colonia && !municipio && !edo) {
        setMensaje("Escribe al menos un dato de la dirección para buscar en el mapa.", "error");
        return;
      }

      const intentos = [
        { texto: [calle, colonia, municipio, edo], zoom: 17 },
        { texto: [colonia, municipio, edo], zoom: 15 },
        { texto: [municipio, edo], zoom: 13 },
        { texto: [edo], zoom: 8 }
      ]
        .map((i) => ({ texto: i.texto.filter(Boolean).join(", "), zoom: i.zoom }))
        .filter((i, idx, arr) => i.texto && arr.findIndex((o) => o.texto === i.texto) === idx);

      setMensaje("Buscando dirección en el mapa...");
      try {
        for (const intento of intentos) {
          const resultados = await buscarEnNominatim(intento.texto);
          if (resultados.length) {
            ponerPunto(parseFloat(resultados[0].lat), parseFloat(resultados[0].lon), intento.zoom, false);
            if (intento.texto !== intentos[0].texto) {
              setMensaje(
                $("msg-reporte").textContent + ". Se marcó la zona más cercana; toca el mapa para afinar.",
                "ok"
              );
            }
            return;
          }
        }
        setMensaje("No se encontró esa dirección. Toca el mapa para marcar el lugar exacto.", "error");
      } catch (err) {
        setMensaje("No se pudo buscar la dirección. Toca el mapa para marcar el lugar.", "error");
      }
    });

    $("btn-gps").addEventListener("click", () => {
      if (!navigator.geolocation) {
        setMensaje("Tu navegador no permite obtener la ubicación GPS.", "error");
        return;
      }
      setMensaje("Obteniendo ubicación actual...");
      navigator.geolocation.getCurrentPosition(
        (pos) => ponerPunto(pos.coords.latitude, pos.coords.longitude, 17, true),
        (err) => {
          if (err.code === 1) {
            setMensaje("Permiso de ubicación denegado. Actívalo en el navegador o toca el mapa.", "error");
          } else if (err.code === 3) {
            setMensaje("Se agotó el tiempo para obtener tu ubicación. Intenta de nuevo o toca el mapa.", "error");
          } else {
            setMensaje("No se pudo obtener tu ubicación. Toca el mapa para marcarla.", "error");
          }
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
      );
    });

    /* ---------- Borrador, Limpiar y Envío ---------- */
    $("btn-borrador").addEventListener("click", () => {
      const form = $("form-reporte-unido");
      const tipos = Array.from(form.querySelectorAll('input[name="tipo[]"]:checked')).map((c) => c.value);
      const borrador = {
        anonimo: $("anonimo").checked,
        nombres: $("nombres").value,
        apellidos: $("apellidos").value,
        contacto: $("contacto").value,
        sms: $("fs-sms").checked,
        correo: $("correo").value,
        tipos,
        fecha_incidente: $("fecha_incidente").value,
        hora_incidente: $("hora_incidente").value,
        descripcion: $("descripcion").value,
        acompanamiento: $("fs-acompanamiento").checked,
        estado: $("estado").value,
        municipio: $("municipio").value,
        colonia: $("colonia").value,
        calle: $("calle").value,
        punto: estadoReporte.punto
      };
      guardar("cen_borrador_reporte", borrador);
      setMensaje("Borrador guardado en este navegador.", "ok");
    });

    $("btn-limpiar").addEventListener("click", () => {
      localStorage.removeItem("cen_borrador_reporte");
      estadoReporte.punto = null;
      if (marcaU && mapaU) {
        mapaU.removeLayer(marcaU);
        marcaU = null;
      }
      setTimeout(() => {
        $("anonimo").checked = false;
        actualizarModoAnonimo();
        sincronizarTarjetasTipos();
        $("contador-desc").textContent = "0";
        setMensaje("");
      }, 0);
    });

    $("form-reporte-unido").addEventListener("submit", async (e) => {
      e.preventDefault();
      const form = e.target;
      const btnSubmit = $("btn-enviar");

      const tipos = Array.from(form.querySelectorAll('input[name="tipo[]"]:checked')).map((c) => c.value);
      if (!tipos.length) {
        setMensaje("Selecciona al menos un tipo de violencia.", "error");
        return;
      }

      if (!$("anonimo").checked && (!$("nombres").value.trim() || !$("apellidos").value.trim())) {
        setMensaje("Completa nombres y apellidos o activa el modo anónimo.", "error");
        return;
      }

      const errorFecha = validarFechaHora($("fecha_incidente").value, $("hora_incidente").value);
      if (errorFecha) {
        setMensaje(errorFecha, "error");
        return;
      }

      const textoDescripcion = $("descripcion").value.trim();
      if (!textoDescripcion) {
        setMensaje("Escribe la descripción detallada del reporte.", "error");
        $("descripcion").focus();
        return;
      }

      if (!$("fs-confirmacion").checked) {
        setMensaje("Debes confirmar que deseas registrar el reporte bajo protocolos de confidencialidad.", "error");
        return;
      }

      if (!estadoReporte.punto) {
        setMensaje("Falta la ubicación en el mapa: toca el mapa, busca la dirección o usa 'Usar mi ubicación'.", "error");
        return;
      }

      const datos = new FormData();
      datos.append("csrf_token", $("csrf_token").value);
      tipos.forEach((t) => datos.append("tipo[]", t));
      datos.append("tipo", tipos.join(", "));
      datos.append("descripcion", textoDescripcion);
      datos.append("fecha_incidente", $("fecha_incidente").value);
      datos.append("hora_incidente", $("hora_incidente").value);
      datos.append("estado", $("estado").value.trim());
      datos.append("municipio", $("municipio").value.trim());
      datos.append("colonia", $("colonia").value.trim());
      datos.append("calle", $("calle").value.trim());
      datos.append("lat", String(estadoReporte.punto.lat));
      datos.append("lon", String(estadoReporte.punto.lng));
      datos.append("anonimo", $("anonimo").checked ? "1" : "0");
      datos.append("sms", $("fs-sms").checked ? "1" : "0");
      datos.append("acompanamiento", $("fs-acompanamiento").checked ? "1" : "0");
      datos.append("confirmacion", $("fs-confirmacion").checked ? "1" : "0");

      if (!$("anonimo").checked) {
        datos.append("nombres", $("nombres").value.trim());
        datos.append("apellidos", $("apellidos").value.trim());
        datos.append("contacto", $("contacto").value.trim());
        datos.append("correo", $("correo").value.trim());
      }

      btnSubmit.disabled = true;
      setMensaje("Guardando reporte...");

      try {
        const respuesta = await fetch("guardar_reportes.php", {
          method: "POST",
          body: datos
        });
        const textoRespuesta = await respuesta.text();
        let resultado = null;
        try {
          resultado = JSON.parse(textoRespuesta);
        } catch (_) {
          resultado = null;
        }

        if (respuesta.ok && resultado && resultado.ok) {
          const sesionActual = obtenerSesion();
          const reportes = leer("cen_reportes", []);
          reportes.push({
            folio: resultado.folio,
            tipo: tipos.join(", "),
            categorias: tipos,
            descripcion: textoDescripcion,
            fecha_incidente: $("fecha_incidente").value,
            hora_incidente: $("hora_incidente").value,
            fecha: new Date().toISOString(),
            punto: estadoReporte.punto,
            lugar: {
              estado: $("estado").value.trim(),
              municipio: $("municipio").value.trim(),
              colonia: $("colonia").value.trim(),
              calle: $("calle").value.trim()
            },
            usuario: sesionActual ? sesionActual.correo : null
          });
          guardar("cen_reportes", reportes);
          localStorage.removeItem("cen_borrador_reporte");

          form.reset();
          $("anonimo").checked = false;
          actualizarModoAnonimo();
          sincronizarTarjetasTipos();
          $("contador-desc").textContent = "0";
          setMensaje(`Reporte guardado con éxito. folio: ${resultado.folio}`, "ok");

        } else {
          setMensaje((resultado && resultado.mensaje) || "No se pudo guardar en el servidor.", "error");
        }
      } catch (err) {
        const folioLocal = "CEN-" + Date.now().toString().slice(-6);
        const sesionActual = obtenerSesion();
        const reportes = leer("cen_reportes", []);
        reportes.push({
          folio: folioLocal,
          tipo: tipos.join(", "),
          categorias: tipos,
          descripcion: textoDescripcion,
          fecha_incidente: $("fecha_incidente").value,
          hora_incidente: $("hora_incidente").value,
          fecha: new Date().toISOString(),
          punto: estadoReporte.punto,
          lugar: {
            estado: $("estado").value.trim(),
            municipio: $("municipio").value.trim(),
            colonia: $("colonia").value.trim(),
            calle: $("calle").value.trim()
          },
          usuario: sesionActual ? sesionActual.correo : null
        });
        guardar("cen_reportes", reportes);
        localStorage.removeItem("cen_borrador_reporte");

        form.reset();
        $("anonimo").checked = false;
        actualizarModoAnonimo();
        sincronizarTarjetasTipos();
        $("contador-desc").textContent = "0";
        setMensaje(`Servidor PHP no detectado; reporte guardado localmente con folio: ${folioLocal}`, "ok");
      } finally {
        btnSubmit.disabled = false;
      }
    });

    window.addEventListener("DOMContentLoaded", () => {
      $("anonimo").checked = false;
      configurarFechaHora();
      actualizarModoAnonimo();
      preseleccionarDesdeParametros();
      $("contador-desc").textContent = String($("descripcion").value.length);
      iniciarMapa();
    });
  </script>
</body>
</html>