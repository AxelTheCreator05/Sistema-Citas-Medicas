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
    $nombre       = trim($_POST['nombre']       ?? '');
    $apellidos    = trim($_POST['apellidos']    ?? '');
    $correo       = trim($_POST['correo']       ?? '');
    $telefono     = trim($_POST['telefono']     ?? '');
    $especialidad = intval($_POST['especialidad'] ?? 0);
    $cedula       = trim($_POST['cedula']       ?? '');
    $consultorio  = trim($_POST['consultorio']  ?? '');

    if (empty($nombre) || empty($apellidos) || empty($correo) || $especialidad === 0) {
        $error = 'Por favor completa todos los campos obligatorios.';
    } else {
        $stmt = $conexion->prepare('SELECT id FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Ya existe un usuario con ese correo.';
        } else {
            $stmt->close();
            $contrasena_temp = password_hash('Medico2026!', PASSWORD_DEFAULT);
            $stmt = $conexion->prepare(
                'INSERT INTO usuarios (nombre, apellidos, correo, contrasena, telefono, tipo)
                 VALUES (?, ?, ?, ?, ?, "medico")'
            );
            $stmt->bind_param('sssss', $nombre, $apellidos, $correo, $contrasena_temp, $telefono);
            $stmt->execute();
            $id_usuario = $conexion->insert_id;
            $stmt->close();

            $stmt = $conexion->prepare(
                'INSERT INTO medicos (id_usuario, id_especialidad, cedula, consultorio)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param('iiss', $id_usuario, $especialidad, $cedula, $consultorio);
            $stmt->execute();
            $stmt->close();
            $exito = 'Médico registrado. Contraseña temporal: Medico2026!';
        }
    }
}

if (isset($_GET['eliminar'])) {
    $id_medico = intval($_GET['eliminar']);
    $stmt = $conexion->prepare('SELECT id_usuario FROM medicos WHERE id = ?');
    $stmt->bind_param('i', $id_medico);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($res) {
        $stmt = $conexion->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->bind_param('i', $res['id_usuario']);
        $stmt->execute();
        $stmt->close();
        $exito = 'Médico eliminado correctamente.';
    }
}

$medicos        = $conexion->query('SELECT * FROM v_medicos ORDER BY nombre_completo ASC');
$especialidades = $conexion->query('SELECT id, nombre FROM especialidades ORDER BY nombre ASC');

$titulo   = 'Gestión de Médicos';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-person-badge text-primary"></i> Gestión de Médicos</h4>
        <small class="text-muted">Administra el personal médico del sistema</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
        <i class="bi bi-plus-lg"></i> Agregar médico
    </button>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($exito) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-table"></i> Lista de médicos registrados
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre completo</th>
                        <th>Especialidad</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Consultorio</th>
                        <th>Cédula</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($medicos->num_rows > 0): ?>
                        <?php $i = 1; while ($m = $medicos->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($m['nombre_completo']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($m['especialidad']) ?></span></td>
                            <td><?= htmlspecialchars($m['correo']) ?></td>
                            <td><?= htmlspecialchars($m['telefono'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($m['consultorio'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($m['cedula'] ?? '—') ?></td>
                            <td>
                                <?php if ($m['activo']): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?eliminar=<?= $m['id_medico'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar este médico?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-person-x fs-4 d-block mb-2"></i>
                                No hay médicos registrados aún
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAgregar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Registrar nuevo médico</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="accion" value="agregar">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" placeholder="Juan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="apellidos" class="form-control" placeholder="Pérez López" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Correo <span class="text-danger">*</span></label>
                            <input type="email" name="correo" class="form-control" placeholder="medico@ejemplo.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Teléfono</label>
                            <input type="tel" name="telefono" class="form-control" placeholder="461 123 4567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Especialidad <span class="text-danger">*</span></label>
                            <select name="especialidad" class="form-select" required>
                                <option value="">Selecciona una especialidad</option>
                                <?php while ($esp = $especialidades->fetch_assoc()): ?>
                                    <option value="<?= $esp['id'] ?>"><?= htmlspecialchars($esp['nombre']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cédula profesional</label>
                            <input type="text" name="cedula" class="form-control" placeholder="12345678">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Consultorio</label>
                            <input type="text" name="consultorio" class="form-control" placeholder="Consultorio 3 — Planta baja">
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i>
                                La contraseña temporal del médico será: <strong>Medico2026!</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Registrar médico</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>