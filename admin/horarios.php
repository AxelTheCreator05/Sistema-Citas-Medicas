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
    $id_medico   = intval($_POST['id_medico']        ?? 0);
    $dia_semana  = $_POST['dia_semana']               ?? '';
    $hora_inicio = $_POST['hora_inicio']              ?? '';
    $hora_fin    = $_POST['hora_fin']                 ?? '';
    $duracion    = intval($_POST['duracion_cita_min'] ?? 30);

    $dias_validos = ['lunes','martes','miercoles','jueves','viernes','sabado'];

    if ($id_medico === 0 || empty($dia_semana) || empty($hora_inicio) || empty($hora_fin)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (!in_array($dia_semana, $dias_validos)) {
        $error = 'Día no válido.';
    } elseif ($hora_inicio >= $hora_fin) {
        $error = 'La hora de inicio debe ser menor a la hora de fin.';
    } else {
        $stmt = $conexion->prepare(
            'INSERT INTO horarios (id_medico, dia_semana, hora_inicio, hora_fin, duracion_cita_min)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('isssi', $id_medico, $dia_semana, $hora_inicio, $hora_fin, $duracion);
        if ($stmt->execute()) {
            $exito = 'Horario registrado correctamente.';
        } else {
            $error = 'Ya existe un horario para ese médico en ese día y hora.';
        }
        $stmt->close();
    }
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conexion->prepare('DELETE FROM horarios WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute() ? $exito = 'Horario eliminado.' : $error = 'Error al eliminar.';
    $stmt->close();
}

$medicos  = $conexion->query('SELECT id_medico, nombre_completo, especialidad FROM v_medicos WHERE activo = 1 ORDER BY nombre_completo');
$horarios = $conexion->query(
    'SELECT h.*, vm.nombre_completo, vm.especialidad
     FROM horarios h
     JOIN v_medicos vm ON h.id_medico = vm.id_medico
     ORDER BY vm.nombre_completo,
     FIELD(h.dia_semana,"lunes","martes","miercoles","jueves","viernes","sabado"),
     h.hora_inicio'
);

$dias = ['lunes'=>'Lunes','martes'=>'Martes','miercoles'=>'Miércoles',
         'jueves'=>'Jueves','viernes'=>'Viernes','sabado'=>'Sábado'];

$titulo   = 'Horarios de Atención';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-clock text-warning"></i> Horarios de Atención</h4>
        <small class="text-muted">Configura los horarios disponibles de cada médico</small>
    </div>
    <button class="btn btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalAgregar">
        <i class="bi bi-plus-lg"></i> Agregar horario
    </button>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($exito) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-warning text-white">
        <i class="bi bi-table"></i> Horarios registrados
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Día</th>
                        <th>Hora inicio</th>
                        <th>Hora fin</th>
                        <th>Duración por cita</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($horarios->num_rows > 0): ?>
                        <?php while ($h = $horarios->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($h['nombre_completo']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($h['especialidad']) ?></span></td>
                            <td><?= $dias[$h['dia_semana']] ?? $h['dia_semana'] ?></td>
                            <td><?= date('h:i A', strtotime($h['hora_inicio'])) ?></td>
                            <td><?= date('h:i A', strtotime($h['hora_fin'])) ?></td>
                            <td><?= $h['duracion_cita_min'] ?> min</td>
                            <td>
                                <a href="?eliminar=<?= $h['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar este horario?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-clock-history fs-4 d-block mb-2"></i>
                                No hay horarios registrados aún
                            </td>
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
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title"><i class="bi bi-clock-history"></i> Nuevo horario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="accion" value="agregar">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Médico <span class="text-danger">*</span></label>
                            <select name="id_medico" class="form-select" required>
                                <option value="">Selecciona un médico</option>
                                <?php while ($m = $medicos->fetch_assoc()): ?>
                                    <option value="<?= $m['id_medico'] ?>">
                                        <?= htmlspecialchars($m['nombre_completo']) ?> — <?= htmlspecialchars($m['especialidad']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Día <span class="text-danger">*</span></label>
                            <select name="dia_semana" class="form-select" required>
                                <option value="">Selecciona un día</option>
                                <?php foreach ($dias as $valor => $etiqueta): ?>
                                    <option value="<?= $valor ?>"><?= $etiqueta ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Hora inicio <span class="text-danger">*</span></label>
                            <input type="time" name="hora_inicio" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Hora fin <span class="text-danger">*</span></label>
                            <input type="time" name="hora_fin" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Duración por cita</label>
                            <select name="duracion_cita_min" class="form-select">
                                <option value="15">15 minutos</option>
                                <option value="20">20 minutos</option>
                                <option value="30" selected>30 minutos</option>
                                <option value="45">45 minutos</option>
                                <option value="60">1 hora</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-check-lg"></i> Guardar horario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>