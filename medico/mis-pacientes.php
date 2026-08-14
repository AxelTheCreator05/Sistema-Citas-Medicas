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

// Obtener pacientes unicos con su ultima cita
$pacientes = $conexion->query(
    "SELECT u.id, u.nombre, u.apellidos, u.correo, u.telefono,
            COUNT(c.id) AS total_citas,
            MAX(c.fecha) AS ultima_cita,
            SUM(CASE WHEN c.estado = 'completada' THEN 1 ELSE 0 END) AS completadas,
            SUM(CASE WHEN c.estado = 'cancelada'  THEN 1 ELSE 0 END) AS canceladas
     FROM citas c
     JOIN usuarios u ON c.id_paciente = u.id
     WHERE c.id_medico = $id_medico
     GROUP BY u.id
     ORDER BY ultima_cita DESC"
);

$titulo   = 'Mis Pacientes';
$base_url = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-people text-info"></i> Mis Pacientes</h4>
        <small class="text-muted">Pacientes que han tenido citas contigo</small>
    </div>
</div>

<div class="card">
    <div class="card-header text-white" style="background:linear-gradient(135deg,#003f6b,#00b4d8)">
        <i class="bi bi-table"></i> Lista de pacientes (<?= $pacientes->num_rows ?>)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Total citas</th>
                        <th>Completadas</th>
                        <th>Canceladas</th>
                        <th>Última cita</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pacientes->num_rows > 0): ?>
                        <?php while ($p = $pacientes->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold">
                                <i class="bi bi-person-circle text-muted me-1"></i>
                                <?= htmlspecialchars($p['nombre'] . ' ' . $p['apellidos']) ?>
                            </td>
                            <td><?= htmlspecialchars($p['correo']) ?></td>
                            <td><?= htmlspecialchars($p['telefono'] ?? '—') ?></td>
                            <td><span class="badge bg-primary"><?= $p['total_citas'] ?></span></td>
                            <td><span class="badge bg-success"><?= $p['completadas'] ?></span></td>
                            <td><span class="badge bg-danger"><?= $p['canceladas'] ?></span></td>
                            <td><?= date('d/m/Y', strtotime($p['ultima_cita'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-people fs-4 d-block mb-2"></i>
                                Aún no tienes pacientes registrados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>