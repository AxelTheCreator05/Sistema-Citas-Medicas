<?php
//  Panel del Administrador
session_start();
require_once '../config/db.php';

// Verificar que sea admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Total citas hoy
$hoy = date('Y-m-d');
$r = $conexion->query("SELECT COUNT(*) AS total FROM citas WHERE fecha = '$hoy'");
$citas_hoy = $r->fetch_assoc()['total'];

// Total citas pendientes
$r = $conexion->query("SELECT COUNT(*) AS total FROM citas WHERE estado = 'pendiente'");
$citas_pendientes = $r->fetch_assoc()['total'];

// Total médicos activos
$r = $conexion->query("SELECT COUNT(*) AS total FROM medicos WHERE activo = 1");
$total_medicos = $r->fetch_assoc()['total'];

// Total pacientes registrados
$r = $conexion->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo = 'paciente'");
$total_pacientes = $r->fetch_assoc()['total'];

//Ultimas 5 citas
$ultimas_citas = $conexion->query(
    "SELECT * FROM v_citas ORDER BY fecha DESC, hora DESC LIMIT 5"
);

$titulo   = 'Panel de Administración';
$base_url = '../';
include '../includes/header.php';
?>

<!-- Título -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-speedometer2 text-primary"></i>
            Panel de Administración
        </h4>
        <small class="text-muted">Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> — <?= date('d/m/Y') ?></small>
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row g-4 mb-4">

    <!-- Citas hoy -->
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-primary">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-primary"><?= $citas_hoy ?></div>
                    <div class="text-muted small">Citas hoy</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Citas pendientes -->
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-warning"><?= $citas_pendientes ?></div>
                    <div class="text-muted small">Pendientes</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Medicos -->
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-success">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-success"><?= $total_medicos ?></div>
                    <div class="text-muted small">Médicos</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pacientes -->
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-info">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-info"><?= $total_pacientes ?></div>
                    <div class="text-muted small">Pacientes</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Accesos rapidos -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:0.75rem;letter-spacing:1px">
            Accesos rápidos
        </h6>
    </div>
    <div class="col-6 col-md-3">
        <a href="medicos.php" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-person-badge fs-2 text-primary mb-2"></i>
            <div class="fw-semibold">Médicos</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="especialidades.php" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-tags fs-2 text-success mb-2"></i>
            <div class="fw-semibold">Especialidades</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="horarios.php" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-clock fs-2 text-warning mb-2"></i>
            <div class="fw-semibold">Horarios</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="reportes.php" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-bar-chart fs-2 text-danger mb-2"></i>
            <div class="fw-semibold">Reportes</div>
        </a>
    </div>
</div>

<!-- Ultimas citas -->
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history"></i> Últimas citas registradas</span>
        <a href="reportes.php" class="btn btn-sm btn-light">Ver todas</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ultimas_citas->num_rows > 0): ?>
                        <?php while ($cita = $ultimas_citas->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($cita['paciente']) ?></td>
                            <td><?= htmlspecialchars($cita['medico']) ?></td>
                            <td><?= htmlspecialchars($cita['especialidad']) ?></td>
                            <td><?= date('d/m/Y', strtotime($cita['fecha'])) ?></td>
                            <td><?= date('h:i A', strtotime($cita['hora'])) ?></td>
                            <td>
                                <span class="badge badge-<?= $cita['estado'] ?>">
                                    <?= ucfirst($cita['estado']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                No hay citas registradas aún
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
