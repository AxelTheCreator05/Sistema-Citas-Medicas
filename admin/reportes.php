<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Filtros
$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin    = $_GET['fecha_fin']    ?? date('Y-m-d');
$estado       = $_GET['estado']       ?? '';
$id_medico    = intval($_GET['id_medico'] ?? 0);

$where = "WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
if (!empty($estado)) $where .= " AND estado = '$estado'";
if ($id_medico > 0)  $where .= " AND id_medico = $id_medico";

$citas = $conexion->query("SELECT * FROM v_citas $where ORDER BY fecha DESC, hora DESC");

// Totales por estados
$totales = $conexion->query(
    "SELECT estado, COUNT(*) AS total FROM citas
     WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'
     GROUP BY estado"
)->fetch_all(MYSQLI_ASSOC);

$resumen = ['pendiente'=>0,'confirmada'=>0,'cancelada'=>0,'completada'=>0];
foreach ($totales as $t) $resumen[$t['estado']] = $t['total'];
$total_general = array_sum($resumen);

$medicos = $conexion->query('SELECT id_medico, nombre_completo FROM v_medicos WHERE activo = 1 ORDER BY nombre_completo');

$titulo   = 'Reportes';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-bar-chart text-danger"></i> Reportes de Citas</h4>
        <small class="text-muted">Consulta y filtra el historial de citas del sistema</small>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header bg-danger text-white">
        <i class="bi bi-funnel"></i> Filtros de búsqueda
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Fecha inicio</label>
                <input type="date" name="fecha_inicio" class="form-control"
                    value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Fecha fin</label>
                <input type="date" name="fecha_fin" class="form-control"
                    value="<?= htmlspecialchars($fecha_fin) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="pendiente"  <?= $estado === 'pendiente'  ? 'selected' : '' ?>>Pendiente</option>
                    <option value="confirmada" <?= $estado === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                    <option value="cancelada"  <?= $estado === 'cancelada'  ? 'selected' : '' ?>>Cancelada</option>
                    <option value="completada" <?= $estado === 'completada' ? 'selected' : '' ?>>Completada</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Médico</label>
                <select name="id_medico" class="form-select">
                    <option value="0">Todos los médicos</option>
                    <?php while ($m = $medicos->fetch_assoc()): ?>
                        <option value="<?= $m['id_medico'] ?>"
                            <?= $id_medico === $m['id_medico'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nombre_completo']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="reportes.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar filtros
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tarjetas resumen -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-estadistica text-center p-3">
            <div class="fs-2 fw-bold text-dark"><?= $total_general ?></div>
            <div class="text-muted small">Total citas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-estadistica text-center p-3">
            <div class="fs-2 fw-bold text-warning"><?= $resumen['pendiente'] ?></div>
            <div class="text-muted small">Pendientes</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-estadistica text-center p-3">
            <div class="fs-2 fw-bold text-success"><?= $resumen['confirmada'] ?></div>
            <div class="text-muted small">Confirmadas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-estadistica text-center p-3">
            <div class="fs-2 fw-bold text-danger"><?= $resumen['cancelada'] ?></div>
            <div class="text-muted small">Canceladas</div>
        </div>
    </div>
</div>

<!-- Tabla de resultados -->
<div class="card">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table"></i> Resultados (<?= $citas->num_rows ?> citas)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Teléfono</th>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($citas->num_rows > 0): ?>
                        <?php while ($c = $citas->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($c['paciente']) ?></td>
                            <td><?= htmlspecialchars($c['telefono_paciente'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['medico']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($c['especialidad']) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                            <td><?= date('h:i A', strtotime($c['hora'])) ?></td>
                            <td><?= htmlspecialchars($c['motivo'] ?? '—') ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm badge badge-<?= $c['estado'] ?> dropdown-toggle border-0"
                                            data-bs-toggle="dropdown">
                                        <?= ucfirst($c['estado']) ?>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:10px">
                                        <li>
                                            <a class="dropdown-item" href="cambiar-estado.php?id=<?= $c['id_cita'] ?>&estado=pendiente">
                                                <span class="badge badge-pendiente me-2">●</span> Pendiente
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="cambiar-estado.php?id=<?= $c['id_cita'] ?>&estado=confirmada">
                                                <span class="badge badge-confirmada me-2">●</span> Confirmada
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="cambiar-estado.php?id=<?= $c['id_cita'] ?>&estado=completada">
                                                <span class="badge badge-completada me-2">●</span> Completada
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="cambiar-estado.php?id=<?= $c['id_cita'] ?>&estado=cancelada">
                                                <span class="badge badge-cancelada me-2">●</span> Cancelada
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-search fs-4 d-block mb-2"></i>
                                No se encontraron citas con los filtros seleccionados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>