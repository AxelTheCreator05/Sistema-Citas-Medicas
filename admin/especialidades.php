<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'agregar') {
    $nombre      = trim($_POST['nombre']      ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (empty($nombre)) {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $conexion->prepare('INSERT INTO especialidades (nombre, descripcion) VALUES (?, ?)');
        $stmt->bind_param('ss', $nombre, $descripcion);
        $stmt->execute() ? $exito = 'Especialidad agregada.' : $error = 'Error al agregar.';
        $stmt->close();
    }
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conexion->prepare('SELECT COUNT(*) AS total FROM medicos WHERE id_especialidad = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    if ($total > 0) {
        $error = 'No se puede eliminar: hay médicos asignados a esta especialidad.';
    } else {
        $stmt = $conexion->prepare('DELETE FROM especialidades WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute() ? $exito = 'Especialidad eliminada.' : $error = 'Error al eliminar.';
        $stmt->close();
    }
}

$especialidades = $conexion->query(
    'SELECT e.*, COUNT(m.id) AS total_medicos
     FROM especialidades e
     LEFT JOIN medicos m ON m.id_especialidad = e.id
     GROUP BY e.id ORDER BY e.nombre ASC'
);

$titulo   = 'Especialidades';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-tags text-success"></i> Especialidades</h4>
        <small class="text-muted">Administra las especialidades médicas del sistema</small>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregar">
        <i class="bi bi-plus-lg"></i> Agregar especialidad
    </button>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($exito) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-success text-white">
        <i class="bi bi-table"></i> Lista de especialidades
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Médicos asignados</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($especialidades->num_rows > 0): ?>
                        <?php $i = 1; while ($e = $especialidades->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($e['nombre']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($e['descripcion'] ?? '—') ?></td>
                            <td><span class="badge bg-primary"><?= $e['total_medicos'] ?> médico(s)</span></td>
                            <td>
                                <?php if ($e['total_medicos'] == 0): ?>
                                <a href="?eliminar=<?= $e['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar esta especialidad?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php else: ?>
                                <button class="btn btn-sm btn-secondary" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No hay especialidades registradas</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAgregar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Nueva especialidad</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="accion" value="agregar">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Neurología" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción breve"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Agregar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>