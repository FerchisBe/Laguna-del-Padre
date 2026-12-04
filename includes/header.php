<?php
if (!isset($pagina_activa)) {
  $pagina_activa = 'inicio';
}
?>
<header class="section page-header">
  <!-- RD Navbar -->
  <div class="rd-navbar-wrap">
    <nav class="rd-navbar rd-navbar-corporate" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="46px" data-xl-stick-up-offset="46px" data-xxl-stick-up-offset="106px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
      <div class="rd-navbar-collapse-toggle rd-navbar-fixed-element-1" data-rd-navbar-toggle=".rd-navbar-collapse"><span></span></div>
      <div class="rd-navbar-aside-outer">
        <div class="rd-navbar-aside">
          <!-- RD Navbar Panel -->
          <div class="rd-navbar-panel">
            <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
            <div class="rd-navbar-brand">
              <a class="brand" href="index.php"><img src="site/images/logo-default.jpg" alt="Logo Laguna" width="225" height="18"/></a>
            </div>
          </div>
          <div class="rd-navbar-aside-right rd-navbar-collapse">
            <ul class="rd-navbar-corporate-contacts">
              <li>
                <div class="unit unit-spacing-xs">
                  <div class="unit-left"><span class="icon fa fa-clock-o"></span></div>
                  <div class="unit-body">
                    <p>09:00<span>am</span> a 05:00<span>pm</span></p>
                  </div>
                </div>
              </li>
              <li>
                <div class="unit unit-spacing-xs">
                  <div class="unit-left"><span class="icon fa fa-phone"></span></div>
                  <div class="unit-body"><a class="link-phone" href="tel:+520000000000">+52 (983) 000-0000</a></div>
                </div>
              </li>
            </ul>
            <a class="button button-md button-default-outline-2 button-ujarak" href="contact-us.php">Cómo llegar</a>
          </div>
        </div>
      </div>
      <div class="rd-navbar-main-outer">
        <div class="rd-navbar-main">
          <div class="rd-navbar-nav-wrap">
            <ul class="list-inline list-inline-md rd-navbar-corporate-list-social">
              <li><a class="icon fa fa-facebook" href="https://www.facebook.com/share/v/18dBGTJVh6/" aria-label="Facebook"></a></li>
              <li><a class="icon fa fa-instagram" href="https://www.facebook.com/share/v/18dBGTJVh6/" aria-label="Instagram"></a></li>
            </ul>
            <!-- MenÃº de navegaciÃ³n -->
            <ul class="rd-navbar-nav">
              <li class="rd-nav-item <?php echo ($pagina_activa === 'inicio') ? 'active' : ''; ?>">
                <a class="rd-nav-link" href="index.php">Inicio</a>
              </li>
              <li class="rd-nav-item <?php echo ($pagina_activa === 'nosotros') ? 'active' : ''; ?>">
                <a class="rd-nav-link" href="about.php">Nosotros</a>
              </li>
              <li class="rd-nav-item <?php echo ($pagina_activa === 'actividades') ? 'active' : ''; ?>">
                <a class="rd-nav-link" href="actividades.php">Actividades</a>
              </li>
              <li class="rd-nav-item <?php if ($pagina_activa == 'reglamento') echo 'active'; ?>">
                <a class="rd-nav-link" href="reglamento.php">Reglamento</a>
              </li>
              <li class="rd-nav-item <?php echo ($pagina_activa === 'contacto') ? 'active' : ''; ?>">
                <a class="rd-nav-link" href="contact-us.php">Contacto</a>
              </li>
              <li class="rd-nav-item <?= ($pagina_activa ?? '') === 'incidencias' ? 'active' : '' ?>">
                <a class="rd-nav-link" href="reporte-incidencias.php">Incidencias</a>
              </li>
              <li class="rd-nav-item <?= ($pagina_activa ?? '') === 'buzon' ? 'active' : '' ?>">
                <a class="rd-nav-link" href="buzon-ideas.php">Buzón de Ideas</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
  </div>
</header>