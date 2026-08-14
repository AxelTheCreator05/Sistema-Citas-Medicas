<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' — ' : '' ?>Citas Médicas</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Estilos -->
  <link href="<?= $base_url ?? '../' ?>assets/css/estilos.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    <!-- Logo / Nombre -->
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $base_url ?? '../' ?>index.php">
      <img src="<?= $base_url ?? '../' ?>assets/img/logo.png"
          alt="MediCitas"
          style="height:52px;width:52px;object-fit:contain;filter:drop-shadow(0px 0px 4px white);">
      MediCitas
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Links del menú -->
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

        <?php if (isset($_SESSION['usuario_id'])): ?>

          <?php if ($_SESSION['tipo'] === 'admin'): ?>
            <!-- Menú administrador -->
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>admin/inicio.php">
                <i class="bi bi-speedometer2"></i> Panel
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>admin/medicos.php">
                <i class="bi bi-person-badge"></i> Médicos
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>admin/especialidades.php">
                <i class="bi bi-tags"></i> Especialidades
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>admin/horarios.php">
                <i class="bi bi-clock"></i> Horarios
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>admin/reportes.php">
                <i class="bi bi-bar-chart"></i> Reportes
              </a>
            </li>

          <?php elseif ($_SESSION['tipo'] === 'paciente'): ?>
            <!-- Menú paciente -->
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>paciente/inicio.php">
                <i class="bi bi-house"></i> Inicio
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>paciente/agendar.php">
                <i class="bi bi-calendar-plus"></i> Agendar cita
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= $base_url ?? '../' ?>paciente/mis-citas.php">
                <i class="bi bi-calendar2-check"></i> Mis citas
              </a>
            </li>

          <?php elseif ($_SESSION['tipo'] === 'medico'): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= $base_url ?? '../' ?>medico/inicio.php">
                    <i class="bi bi-house"></i> Inicio
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= $base_url ?? '../' ?>medico/agenda.php">
                    <i class="bi bi-calendar-week"></i> Mi agenda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= $base_url ?? '../' ?>medico/mis-pacientes.php">
                    <i class="bi bi-people"></i> Mis pacientes
                </a>
            </li>
          <?php endif; ?>

          <!-- Usuario activo y cerrar sesión -->
          <li class="nav-item dropdown ms-2">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['nombre']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <span class="dropdown-item-text text-muted small">
                  <?= htmlspecialchars($_SESSION['correo']) ?>
                </span>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="<?= $base_url ?? '../' ?>auth/logout.php">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                </a>
              </li>
            </ul>
          </li>

        <?php else: ?>
          <!-- Sin sesión -->
          <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?? '../' ?>auth/login.php">
              <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
            </a>
          </li>
          <li class="nav-item">
            <a class="btn btn-light btn-sm ms-1" href="<?= $base_url ?? '../' ?>auth/registro.php">
              <i class="bi bi-person-plus"></i> Registrarse
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- Contenedor principal -->
<main class="container py-4">
