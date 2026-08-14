<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'paciente') {
    header('Location: ../auth/login.php');
    exit;
}

$id_paciente = $_SESSION['usuario_id'];
$id_cita     = intval($_GET['id'] ?? 0);

if ($id_cita === 0) {
    header('Location: mis-citas.php');
    exit;
}

$stmt = $conexion->prepare(
    "SELECT id FROM citas
     WHERE id = ? AND id_paciente = ? AND estado = 'pendiente'"
);
$stmt->bind_param('ii', $id_cita, $id_paciente);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: mis-citas.php');
    exit;
}
$stmt->close();

$stmt = $conexion->prepare(
    "UPDATE citas SET estado = 'cancelada' WHERE id = ? AND id_paciente = ?"
);
$stmt->bind_param('ii', $id_cita, $id_paciente);
$stmt->execute();
$stmt->close();

$titulo   = 'Cita cancelada';
$base_url = '../';
include '../includes/header.php';
?>

<div class="text-center py-5">
    <div class="mb-4">
        <i class="bi bi-x-circle-fill text-danger" style="font-size:5rem"></i>
    </div>
    <h3 class="fw-bold mb-2">Cita cancelada</h3>
    <p class="text-muted mb-4">
        Tu cita ha sido cancelada correctamente.<br>
        Si deseas puedes agendar una nueva cita cuando gustes.
    </p>
    <div class="d-flex justify-content-center gap-3">
        <a href="mis-citas.php" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-calendar2-check"></i> Ver mis citas
        </a>
        <a href="agendar.php" class="btn btn-primary btn-lg">
            <i class="bi bi-calendar-plus"></i> Agendar nueva cita
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>