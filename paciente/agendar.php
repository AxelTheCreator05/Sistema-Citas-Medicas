<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'paciente') {
    header('Location: ../auth/login.php');
    exit;
}

$id_paciente = $_SESSION['usuario_id'];
$error  = '';
$exito  = '';

//Obtener especialidades
$especialidades = $conexion->query('SELECT id, nombre FROM especialidades ORDER BY nombre ASC');

// Si eligió especialidad, mostrar médicos
$medicos = [];
$id_especialidad = intval($_GET['especialidad'] ?? 0);
if ($id_especialidad > 0) {
    $stmt = $conexion->prepare(
        'SELECT id_medico, nombre_completo, consultorio FROM v_medicos
         WHERE activo = 1 AND especialidad = (SELECT nombre FROM especialidades WHERE id = ?)
         ORDER BY nombre_completo'
    );
    $stmt->bind_param('i', $id_especialidad);
    $stmt->execute();
    $medicos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

//Si eligió médico, mostrar horarios disponibles
$horarios_disponibles = [];
$id_medico = intval($_GET['id_medico'] ?? 0);
$fecha_sel = $_GET['fecha'] ?? '';

if ($id_medico > 0 && !empty($fecha_sel)) {
    $dia_semana = strtolower(date('l', strtotime($fecha_sel)));
    $dias_es = [
        'monday'=>'lunes','tuesday'=>'martes','wednesday'=>'miercoles',
        'thursday'=>'jueves','friday'=>'viernes','saturday'=>'sabado'
    ];
    $dia_es = $dias_es[$dia_semana] ?? '';

    if (!empty($dia_es)) {
        // Obtener horarios del médico ese día
        $stmt = $conexion->prepare(
            'SELECT * FROM horarios WHERE id_medico = ? AND dia_semana = ? AND activo = 1'
        );
        $stmt->bind_param('is', $id_medico, $dia_es);
        $stmt->execute();
        $horario = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($horario) {
            // Generar slots de tiempo disponibles
            $inicio   = strtotime($horario['hora_inicio']);
            $fin      = strtotime($horario['hora_fin']);
            $duracion = $horario['duracion_cita_min'] * 60;

            for ($t = $inicio; $t < $fin; $t += $duracion) {
                $hora_slot = date('H:i:s', $t);
                // Verificar si ya está ocupado
                $stmt = $conexion->prepare(
                    "SELECT id FROM citas
                     WHERE id_medico = ? AND fecha = ? AND hora = ?
                     AND estado != 'cancelada'"
                );
                $stmt->bind_param('iss', $id_medico, $fecha_sel, $hora_slot);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows === 0) {
                    $horarios_disponibles[] = $hora_slot;
                }
                $stmt->close();
            }
        }
    }
}

// GUARDAR CITA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_medico_post = intval($_POST['id_medico'] ?? 0);
    $fecha_post     = $_POST['fecha']   ?? '';
    $hora_post      = $_POST['hora']    ?? '';
    $motivo_post    = trim($_POST['motivo'] ?? '');

    if ($id_medico_post === 0 || empty($fecha_post) || empty($hora_post)) {
        $error = 'Por favor completa todos los campos.';
    } elseif ($fecha_post < date('Y-m-d')) {
        $error = 'No puedes agendar una cita en una fecha pasada.';
    } else {
        // Verificar disponibilidad
        $stmt = $conexion->prepare(
            "SELECT id FROM citas
             WHERE id_medico = ? AND fecha = ? AND hora = ?
             AND estado != 'cancelada'"
        );
        $stmt->bind_param('iss', $id_medico_post, $fecha_post, $hora_post);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Ese horario ya no está disponible. Por favor elige otro.';
        } else {
            $stmt->close();
            // Insertar cita
            $stmt = $conexion->prepare(
                'INSERT INTO citas (id_paciente, id_medico, fecha, hora, motivo, estado)
                 VALUES (?, ?, ?, ?, ?, "pendiente")'
            );
            $stmt->bind_param('iisss', $id_paciente, $id_medico_post, $fecha_post, $hora_post, $motivo_post);
            $stmt->execute();
            $id_cita = $conexion->insert_id;
            $stmt->close();

            // Registrar confirmación
            $mensaje = "Tu cita ha sido agendada para el " .
                       date('d/m/Y', strtotime($fecha_post)) . " a las " .
                       date('h:i A', strtotime($hora_post)) . ".";
            $stmt = $conexion->prepare(
                'INSERT INTO confirmaciones (id_cita, mensaje) VALUES (?, ?)'
            );
            $stmt->bind_param('is', $id_cita, $mensaje);
            $stmt->execute();
            $stmt->close();

            $exito = '¡Cita agendada correctamente! ' . $mensaje;
        }
    }
}

$titulo   = 'Agendar Cita';
$base_url = '../';
include '../includes/header.php';
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar-plus text-primary"></i> Agendar Cita</h4>
    <small class="text-muted">Selecciona especialidad, médico, fecha y horario disponible</small>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($exito) ?>
        <div class="mt-2">
            <a href="mis-citas.php" class="btn btn-success btn-sm">Ver mis citas</a>
            <a href="agendar.php" class="btn btn-outline-success btn-sm">Agendar otra</a>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-calendar2-plus"></i> Nueva cita médica
    </div>
    <div class="card-body">

        <!--Elegir especialidad -->
        <h6 class="fw-bold text-primary mb-3">
            <span class="badge bg-primary me-2">1</span> Selecciona una especialidad
        </h6>
        <form method="GET" class="mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <select name="especialidad" class="form-select" onchange="this.form.submit()">
                        <option value="">— Elige una especialidad —</option>
                        <?php while ($esp = $especialidades->fetch_assoc()): ?>
                            <option value="<?= $esp['id'] ?>"
                                <?= $id_especialidad === $esp['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($esp['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </form>

        <?php if ($id_especialidad > 0 && count($medicos) > 0): ?>
        <hr>
        <!--Elegir médico y fecha -->
        <h6 class="fw-bold text-primary mb-3">
            <span class="badge bg-primary me-2">2</span> Selecciona médico y fecha
        </h6>
        <form method="GET" class="mb-4">
            <input type="hidden" name="especialidad" value="<?= $id_especialidad ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Médico</label>
                    <select name="id_medico" class="form-select" required>
                        <option value="">— Elige un médico —</option>
                        <?php foreach ($medicos as $m): ?>
                            <option value="<?= $m['id_medico'] ?>"
                                <?= $id_medico === $m['id_medico'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nombre_completo']) ?>
                                <?= $m['consultorio'] ? '— ' . $m['consultorio'] : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Fecha</label>
                    <input type="date" name="fecha" class="form-control"
                           min="<?= date('Y-m-d') ?>"
                           value="<?= htmlspecialchars($fecha_sel) ?>" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Ver disponibilidad
                    </button>
                </div>
            </div>
        </form>
        <?php elseif ($id_especialidad > 0 && count($medicos) === 0): ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                No hay médicos disponibles para esta especialidad.
            </div>
        <?php endif; ?>

        <?php if ($id_medico > 0 && !empty($fecha_sel)): ?>
        <hr>
        <!--Elegir horario y confirmar -->
        <h6 class="fw-bold text-primary mb-3">
            <span class="badge bg-primary me-2">3</span> Elige un horario y confirma tu cita
        </h6>

        <?php if (count($horarios_disponibles) > 0): ?>
        <form method="POST">
            <input type="hidden" name="id_medico" value="<?= $id_medico ?>">
            <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha_sel) ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Horarios disponibles</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($horarios_disponibles as $slot): ?>
                            <div class="slot-horario">
                                <input type="radio" name="hora"
                                    value="<?= $slot ?>"
                                    id="slot_<?= str_replace(':', '', $slot) ?>" required>
                                <label for="slot_<?= str_replace(':', '', $slot) ?>">
                                    <?= date('h:i A', strtotime($slot)) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Motivo de la consulta (opcional)</label>
                    <textarea name="motivo" class="form-control" rows="3"
                              placeholder="Describe brevemente el motivo de tu visita"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle"></i> Confirmar cita
                    </button>
                </div>
            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="bi bi-clock-history"></i>
                No hay horarios disponibles para esa fecha. Intenta con otra fecha o médico.
            </div>
        <?php endif; ?>
        <?php endif; ?>

    </div>
</div>

<?php include '../includes/footer.php'; ?>