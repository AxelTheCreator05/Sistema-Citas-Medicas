<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'paciente') {
    header('Location: ../auth/login.php');
    exit;
}

$id_paciente = $_SESSION['usuario_id'];
$filtro = $_GET['filtro'] ?? 'todas';

$where = "WHERE id_cita IN (SELECT id FROM citas WHERE id_paciente = $id_paciente)";
if ($filtro !== 'todas') $where .= " AND estado = '$filtro'";

$citas = $conexion->query(
    "SELECT * FROM v_citas $where ORDER BY fecha DESC, hora DESC"
);

$titulo   = 'Mis Citas';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-calendar2-check text-primary"></i> Mis Citas</h4>
        <small class="text-muted">Historial completo de tus citas médicas</small>
    </div>
    <a href="agendar.php" class="btn btn-primary">
        <i class="bi bi-calendar-plus"></i> Agendar cita
    </a>
</div>

<!-- Filtros por estado -->
<div class="mb-4 d-flex gap-2 flex-wrap">
    <a href="?filtro=todas"
       class="btn btn-sm <?= $filtro === 'todas' ? 'btn-primary' : 'btn-outline-primary' ?>">
        Todas
    </a>
    <a href="?filtro=pendiente"
       class="btn btn-sm <?= $filtro === 'pendiente' ? 'btn-warning' : 'btn-outline-warning' ?>">
        Pendientes
    </a>
    <a href="?filtro=confirmada"
       class="btn btn-sm <?= $filtro === 'confirmada' ? 'btn-success' : 'btn-outline-success' ?>">
        Confirmadas
    </a>
    <a href="?filtro=cancelada"
       class="btn btn-sm <?= $filtro === 'cancelada' ? 'btn-danger' : 'btn-outline-danger' ?>">
        Canceladas
    </a>
    <a href="?filtro=completada"
       class="btn btn-sm <?= $filtro === 'completada' ? 'btn-secondary' : 'btn-outline-secondary' ?>">
        Completadas
    </a>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-table"></i> <?= $citas->num_rows ?> cita(s) encontrada(s)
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
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($citas->num_rows > 0): ?>
                        <?php while ($c = $citas->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($c['medico']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($c['especialidad']) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                            <td><?= date('h:i A', strtotime($c['hora'])) ?></td>
                            <td><?= htmlspecialchars($c['consultorio'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['motivo'] ?? '—') ?></td>
                            <td>
                                <span class="badge badge-<?= $c['estado'] ?>">
                                    <?= ucfirst($c['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($c['estado'] === 'pendiente' && $c['fecha'] >= date('Y-m-d')): ?>
                                <a href="cancelar.php?id=<?= $c['id_cita'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Cancelar esta cita?')">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                No tienes citas en esta categoría
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>