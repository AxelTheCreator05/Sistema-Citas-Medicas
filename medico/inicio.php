<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'medico') {
    header('Location: ../auth/login.php');
    exit;
}

$id_usuario = $_SESSION['usuario_id'];

// Obtener id_medico
$stmt = $conexion->prepare('SELECT id FROM medicos WHERE id_usuario = ? LIMIT 1');
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$medico = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$medico) {
    header('Location: ../auth/logout.php');
    exit;
}

$id_medico = $medico['id'];
$hoy = date('Y-m-d');

// Citas de hoy
$citas_hoy = $conexion->query(
    "SELECT * FROM v_citas
     WHERE id_cita IN (SELECT id FROM citas WHERE id_medico = $id_medico)
     AND fecha = '$hoy' AND estado != 'cancelada'
     ORDER BY hora ASC"
);

// Estadísticas
$r = $conexion->query("SELECT COUNT(*) AS t FROM citas WHERE id_medico = $id_medico AND fecha = '$hoy' AND estado != 'cancelada'");
$total_hoy = $r->fetch_assoc()['t'];

$r = $conexion->query("SELECT COUNT(*) AS t FROM citas WHERE id_medico = $id_medico AND estado = 'pendiente'");
$pendientes = $r->fetch_assoc()['t'];

$r = $conexion->query("SELECT COUNT(DISTINCT id_paciente) AS t FROM citas WHERE id_medico = $id_medico");
$total_pacientes = $r->fetch_assoc()['t'];

$r = $conexion->query("SELECT COUNT(*) AS t FROM citas WHERE id_medico = $id_medico AND estado = 'completada'");
$completadas = $r->fetch_assoc()['t'];

$titulo   = 'Panel del Médico';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-house text-primary"></i>
            Bienvenido, Dr. <?= htmlspecialchars($_SESSION['nombre']) ?>
        </h4>
        <small class="text-muted"><?= date('l d \d\e F \d\e Y') ?> — <?= date('h:i A') ?></small>
    </div>
    <a href="agenda.php" class="btn btn-primary">
        <i class="bi bi-calendar-week"></i> Ver agenda completa
    </a>
</div>

<!-- Estadísticas -->
<div class="row g-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-primary"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-primary"><?= $total_hoy ?></div>
                    <div class="text-muted small">Citas hoy</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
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
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-info"><i class="bi bi-people"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-info"><?= $total_pacientes ?></div>
                    <div class="text-muted small">Pacientes</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-estadistica h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="icono text-success"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="fs-2 fw-bold text-success"><?= $completadas ?></div>
                    <div class="text-muted small">Completadas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Accesos rapidos -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <h6 class="fw-bold text-muted text-uppercase mb-3"
            style="font-size:0.75rem;letter-spacing:1px">
            Accesos rápidos
        </h6>
    </div>

    <!-- Mi agenda -->
    <div class="col-6 col-md-4">
        <a href="agenda.php?fecha=<?= date('Y-m-d') ?>"
           class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-calendar-week fs-2 text-primary mb-2"></i>
            <div class="fw-semibold">Mi agenda</div>
            <small class="text-muted">Ver citas por fecha</small>
        </a>
    </div>

    <!-- Mis pacientes -->
    <div class="col-6 col-md-4">
        <a href="mis-pacientes.php"
           class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-people fs-2 text-info mb-2"></i>
            <div class="fw-semibold">Mis pacientes</div>
            <small class="text-muted">Historial por paciente</small>
        </a>
    </div>

    <!-- Proxima cita -->
    <div class="col-6 col-md-4">
        <a href="agenda.php?fecha=<?= date('Y-m-d', strtotime('+1 day')) ?>"
           class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-calendar-arrow-up fs-2 text-warning mb-2"></i>
            <div class="fw-semibold">Citas de mañana</div>
            <small class="text-muted"><?= date('d/m/Y', strtotime('+1 day')) ?></small>
        </a>
    </div>
</div>

<!-- Citas de hoy -->
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-day"></i> Citas de hoy — <?= date('d/m/Y') ?></span>
        <a href="agenda.php" class="btn btn-sm btn-light">Ver agenda</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Paciente</th>
                        <th>Teléfono</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($citas_hoy->num_rows > 0): ?>
                        <?php while ($c = $citas_hoy->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= date('h:i A', strtotime($c['hora'])) ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($c['paciente']) ?></td>
                            <td><?= htmlspecialchars($c['telefono_paciente'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['motivo'] ?? '—') ?></td>
                            <td>
                                <span class="badge badge-<?= $c['estado'] ?>">
                                    <?= ucfirst($c['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($c['estado'] === 'pendiente'): ?>
                                <a href="actualizar-estado.php?id=<?= $c['id_cita'] ?>&estado=completada"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('¿Marcar como completada?')">
                                    <i class="bi bi-check-lg"></i> Completar
                                </a>
                                <?php elseif ($c['estado'] === 'confirmada'): ?>
                                <a href="actualizar-estado.php?id=<?= $c['id_cita'] ?>&estado=completada"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('¿Marcar como completada?')">
                                    <i class="bi bi-check-lg"></i> Completar
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                No tienes citas programadas para hoy
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>