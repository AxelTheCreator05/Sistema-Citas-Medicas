<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'medico') {
    header('Location: ../auth/login.php');
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$stmt = $conexion->prepare('SELECT id FROM medicos WHERE id_usuario = ? LIMIT 1');
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$medico = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$medico) { header('Location: ../auth/logout.php'); exit; }
$id_medico = $medico['id'];

// Filtro de fecha
$fecha = $_GET['fecha'] ?? date('Y-m-d');

$stmt = $conexion->prepare(
    "SELECT * FROM v_citas
     WHERE id_cita IN (SELECT id FROM citas WHERE id_medico = ? AND fecha = ?)
     ORDER BY hora ASC"
);
$stmt->bind_param('is', $id_medico, $fecha);
$stmt->execute();
$citas = $stmt->get_result();
$stmt->close();

$titulo   = 'Mi Agenda';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-calendar-week text-primary"></i> Mi Agenda</h4>
        <small class="text-muted">Consulta tus citas por fecha</small>
    </div>
</div>

<!-- Selector de fecha -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Selecciona una fecha</label>
                <input type="date" name="fecha" class="form-control"
                       value="<?= htmlspecialchars($fecha) ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Ver citas
                </button>
            </div>
            <div class="col-md-3">
                <a href="?fecha=<?= date('Y-m-d') ?>" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-calendar-day"></i> Hoy
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Navegación de días -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    <?php
    $hoy = date('Y-m-d');
    $dias_nav = [
        date('Y-m-d', strtotime('-2 days')) => 'Hace 2 días',
        date('Y-m-d', strtotime('-1 day'))  => 'Ayer',
        $hoy                                => 'Hoy',
        date('Y-m-d', strtotime('+1 day'))  => 'Mañana',
        date('Y-m-d', strtotime('+2 days')) => date('d/m', strtotime('+2 days')),
        date('Y-m-d', strtotime('+3 days')) => date('d/m', strtotime('+3 days')),
        date('Y-m-d', strtotime('+4 days')) => date('d/m', strtotime('+4 days')),
    ];

    foreach ($dias_nav as $d => $etiqueta) {
        $activo = ($d === $fecha) ? 'btn-primary' : 'btn-outline-primary';
        echo "<a href='?fecha=$d' class='btn btn-sm $activo'>$etiqueta</a>";
    }
    ?>
</div>

<!-- Tabla de citas -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-table"></i>
        Citas del <?= date('d/m/Y', strtotime($fecha)) ?>
        — <?= $citas->num_rows ?> cita(s)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Paciente</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($citas->num_rows > 0): ?>
                        <?php while ($c = $citas->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= date('h:i A', strtotime($c['hora'])) ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($c['paciente']) ?></td>
                            <td><?= htmlspecialchars($c['telefono_paciente'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['correo_paciente']) ?></td>
                            <td><?= htmlspecialchars($c['motivo'] ?? '—') ?></td>
                            <td>
                                <span class="badge badge-<?= $c['estado'] ?>">
                                    <?= ucfirst($c['estado']) ?>
                                </span>
                            </td>
                            <td class="d-flex gap-1">
                                <?php if (in_array($c['estado'], ['pendiente','confirmada'])): ?>
                                <a href="actualizar-estado.php?id=<?= $c['id_cita'] ?>&estado=completada&fecha=<?= $fecha ?>"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('¿Marcar como completada?')">
                                    <i class="bi bi-check-lg"></i>
                                </a>
                                <a href="actualizar-estado.php?id=<?= $c['id_cita'] ?>&estado=cancelada&fecha=<?= $fecha ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Cancelar esta cita?')">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                No hay citas para esta fecha
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>