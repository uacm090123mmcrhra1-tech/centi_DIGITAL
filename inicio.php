
<?php
require_once 'lib.php';

requiereSesion();

if (esAdmin()) {
    header('Location: admin.php');
    exit;
}

$tituloPagina = 'Centinela Digital — Bienvenida';

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="CSS/app.css">

  <style>
/* TARJETAS DE TIPOS DE VIOLENCIA */
.centros-lista {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-top: 8px;
}

/* DISEÑO IGUAL AL DE REPORTE */
.centros-lista .boton-violencia {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 6px;

    width: 100%;
    min-height: 125px;
    padding: 14px 10px;

    border: 1.5px solid var(--line);
    border-radius: 12px;
    background: var(--soft);

    color: var(--ink);
    font-family: inherit;
    font-size: 0.86rem;
    font-weight: 600;

    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
}

/* ICONOS */
.centros-lista .icono-violencia {
    font-size: 1.55rem;
    line-height: 1.1;
}

/* EFECTO AL PASAR EL CURSOR */
.centros-lista .boton-violencia:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
}

/* EFECTO AL PRESIONAR */
.centros-lista .boton-violencia:active {
    transform: scale(0.97);
}

/* ADAPTACIÓN A CELULARES */
@media (max-width: 680px) {
    .centros-lista {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

.encabezado-inicio {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.logo-inicio {
    width: 65px !important;
    height: 65px !important;
    object-fit: contain;
    flex-shrink: 0;
}

.encabezado-inicio h1 {
    margin: 0;
}

</style>
</head>
<body>
  <!-- Encabezado sin menú de navegación, tal como solicitaste -->
  <header id="encabezado">

    <a href="inicio.php" id="logo">
        🛡 Centinela Digital
    </a>

    <nav class="menu-recursos">
        <a href="recursos.php">Recursos</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>

    <hr>

  </header>

  <main>
    <section class="ventana" id="bienvenida">
      <table width="100%">
        <tr>
          <td>
            <div class="titulo-con-logo">
            <img src="img/digital.jpeg" class="logo-inicio" alt="Logo Centinela Digital">
            <h1>Bienvenida a Centinela Digital</h1>
            </div>
            <h3>Tu voz también cuenta</h3>
            <p>Somos una plataforma segura y confidencial para que puedas reportar cualquier tipo de violencia. Aquí encontrarás información, apoyo y los recursos necesarios para recibir ayuda.</p>
            <p>
              <a href="reporte.php" class="boton">Reportar</a>
            </p>
          </td>
          <td align="center">
            <svg class="ilustracion" viewBox="0 0 120 140" role="img" aria-label="Escudo con corazón">
              <defs>
                <linearGradient id="g2" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#7c5cff"/>
                  <stop offset="1" stop-color="#d946ef"/>
                </linearGradient>
              </defs>
              <path d="M60 6 L108 24 V68 C108 100 86 124 60 134 C34 124 12 100 12 68 V24 Z" fill="url(#g2)"/>
              <path d="M60 98 C30 76 34 48 50 48 C56 48 60 52 60 57 C60 52 64 48 70 48 C86 48 90 76 60 98 Z" fill="#fff"/>
            </svg>
          </td>
        </tr>
      </table>

      <aside class="aviso">
        <h3>Tu seguridad es lo más importante</h3>
        <p>Si estás en peligro inmediato, llama a los números de emergencia de la sección de Recursos o utiliza el botón <strong>Reportar</strong>.</p>
      </aside>

 <div class="centros-lista">

  <button type="button" class="btn-centro boton-violencia" data-tipo="fisica">
    <span class="icono-violencia">🥊</span>
    Violencia física
  </button>

  <button type="button" class="btn-centro boton-violencia" data-tipo="psicologica">
    <span class="icono-violencia">🧠</span>
    Violencia psicológica
  </button>

  <button type="button" class="btn-centro boton-violencia" data-tipo="sexual">
    <span class="icono-violencia">⚠️</span>
    Violencia sexual
  </button>

  <button type="button" class="btn-centro boton-violencia" data-tipo="economica">
    <span class="icono-violencia">💰</span>
    Violencia económica
  </button>

  <button type="button" class="btn-centro boton-violencia" data-tipo="digital">
    <span class="icono-violencia">📵</span>
    Violencia digital
  </button>

  <button type="button" class="btn-centro boton-violencia" data-tipo="familiar">
    <span class="icono-violencia">🏡</span>
    Violencia familiar
  </button>

</div>
    </section>

  </main>

  <footer id="pie">
    <hr>
    <p>Centinela Digital | Juntos por un entorno más seguro</p>
  </footer>

  <div id="modal-violencia" role="dialog" aria-modal="true" aria-labelledby="modal-titulo" hidden style="position:fixed;inset:0;background:rgba(20,15,40,.65);z-index:1000;display:none;align-items:center;justify-content:center;padding:18px;">
    <div class="card" style="width:min(560px,100%);max-height:85vh;overflow:auto;position:relative;margin:0;">
      <button type="button" id="cerrar-modal" aria-label="Cerrar" style="float:right;padding:6px 12px;">✕</button>
      <h2 id="modal-titulo"></h2><p id="modal-que-es"></p><h3>¿Cómo identificarla?</h3><p id="modal-identificar"></p><h3>Ejemplos</h3><p id="modal-ejemplos"></p>
      
    </div>
  </div>
  <script>
  (function () {
    const info = {
      fisica: ['Violencia física','Es cualquier acción que usa la fuerza para causar daño o dolor en el cuerpo.','Golpes, empujones, patadas, quemaduras, sujetar con fuerza o impedir físicamente que alguien se vaya.','Una persona te golpea, te avienta objetos o te lastima aunque después diga que fue una broma.'],
      psicologica: ['Violencia psicológica','Son conductas que dañan la autoestima, tranquilidad o estabilidad emocional de una persona.','Insultos, humillaciones, amenazas, chantaje, aislamiento, intimidación, control o hacerte sentir culpable constantemente.','Te dice que no vales nada, te amenaza o intenta alejarte de tus amistades y familiares.'],
      sexual: ['Violencia sexual','Es cualquier acto o contacto de carácter sexual sin consentimiento libre.','Presión, amenazas, tocamientos no consentidos, obligar a realizar actos sexuales o compartir imágenes íntimas sin permiso.','La persona insiste o te obliga a tener contacto sexual aunque hayas dicho que no.'],
      economica: ['Violencia económica','Consiste en controlar, limitar o quitar los recursos económicos de otra persona para generar dependencia.','Impedir trabajar o estudiar, quitar el salario, controlar todo el dinero o negar recursos básicos como castigo.','La persona agresora se queda con tu dinero o no te permite decidir sobre tus propios recursos.'],
      digital: ['Violencia digital','Es el daño, acoso, control o amenaza realizado mediante internet, redes sociales o dispositivos digitales.','Revisar tus cuentas sin permiso, exigir contraseñas, acosar, amenazar o difundir imágenes e información privada.','Te vigila por el celular, suplanta tu identidad o publica contenido tuyo sin autorización.'],
      familiar: ['Violencia familiar','Es el abuso de poder o agresión entre personas que tienen o tuvieron una relación familiar o de convivencia.','Puede ser física, psicológica, sexual, económica o patrimonial; ocurre dentro de la familia o el hogar.','Un familiar te amenaza, controla, humilla, golpea o limita tus recursos.']
    };
    const modal = document.getElementById('modal-violencia');
    function cerrar(){ modal.hidden=true; modal.style.display='none'; }
    document.querySelectorAll('.boton-violencia').forEach(b=>b.addEventListener('click',()=>{
      const d=info[b.dataset.tipo]; if(!d) return;
      document.getElementById('modal-titulo').textContent=d[0];
      document.getElementById('modal-que-es').textContent=d[1];
      document.getElementById('modal-identificar').textContent=d[2];
      document.getElementById('modal-ejemplos').textContent=d[3];
      modal.hidden=false; modal.style.display='flex';
    }));
    document.getElementById('cerrar-modal').addEventListener('click',cerrar);
    document.getElementById('cerrar-modal-abajo').addEventListener('click',cerrar);
    modal.addEventListener('click',e=>{if(e.target===modal) cerrar();});
    document.addEventListener('keydown',e=>{if(e.key==='Escape') cerrar();});
  })();
  </script>
</body>
</html>