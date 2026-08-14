<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'paciente') {
    header('Location: ../auth/login.php');
    exit;
}

$id_paciente = $_SESSION['usuario_id'];

// Proximas citas
$proximas = $conexion->query(
    "SELECT * FROM v_citas
     WHERE id_cita IN (SELECT id FROM citas WHERE id_paciente = $id_paciente)
     AND fecha >= CURDATE() AND estado != 'cancelada'
     ORDER BY fecha ASC, hora ASC LIMIT 3"
);

// Total citas del paciente
$r = $conexion->query("SELECT COUNT(*) AS total FROM citas WHERE id_paciente = $id_paciente");
$total_citas = $r->fetch_assoc()['total'];

// Citas pendientes
$r = $conexion->query("SELECT COUNT(*) AS total FROM citas WHERE id_paciente = $id_paciente AND estado = 'pendiente'");
$pendientes = $r->fetch_assoc()['total'];

// Citas canceladas
$r = $conexion->query("SELECT COUNT(*) AS total FROM citas WHERE id_paciente = $id_paciente AND estado = 'cancelada'");
$canceladas = $r->fetch_assoc()['total'];

$titulo   = 'Mi Panel';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-house text-primary"></i>
            Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?>
        </h4>
        <small class="text-muted"><?= date('d/m/Y') ?></small>
    </div>
    <a href="agendar.php" class="btn btn-primary">
        <i class="bi bi-calendar-plus"></i> Agendar cita
    </a>
</div>

<!-- Estadisticas -->
<div class="row g-4 mb-4">
    <div class="col-4">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-primary"><i class="bi bi-calendar2-check"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-primary"><?= $total_citas ?></div>
                    <div class="text-muted small">Total citas</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-warning"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-warning"><?= $pendientes ?></div>
                    <div class="text-muted small">Pendientes</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-danger"><i class="bi bi-x-circle"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-danger"><?= $canceladas ?></div>
                    <div class="text-muted small">Canceladas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Proximas citas -->
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-week"></i> Próximas citas</span>
        <a href="mis-citas.php" class="btn btn-sm btn-light">Ver todas</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Consultorio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($proximas->num_rows > 0): ?>
                        <?php while ($c = $proximas->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($c['medico']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($c['especialidad']) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                            <td><?= date('h:i A', strtotime($c['hora'])) ?></td>
                            <td><?= htmlspecialchars($c['consultorio'] ?? '—') ?></td>
                            <td>
                                <span class="badge badge-<?= $c['estado'] ?>">
                                    <?= ucfirst($c['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="cancelar.php?id=<?= $c['id_cita'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Cancelar esta cita?')">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                No tienes citas próximas
                                <br>
                                <a href="agendar.php" class="btn btn-primary btn-sm mt-2">
                                    <i class="bi bi-calendar-plus"></i> Agendar una cita
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>