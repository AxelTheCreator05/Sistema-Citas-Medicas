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

$id_cita = intval($_GET['id']     ?? 0);
$estado  = $_GET['estado']        ?? '';
$fecha   = $_GET['fecha']         ?? date('Y-m-d');

$estados_validos = ['completada', 'cancelada', 'confirmada'];

if ($id_cita > 0 && in_array($estado, $estados_validos)) {
    // Verificar que la cita pertenece a este médico
    $stmt = $conexion->prepare(
        'SELECT id FROM citas WHERE id = ? AND id_medico = ?'
    );
    $stmt->bind_param('ii', $id_cita, $id_medico);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $stmt = $conexion->prepare(
            'UPDATE citas SET estado = ? WHERE id = ? AND id_medico = ?'
        );
        $stmt->bind_param('sii', $estado, $id_cita, $id_medico);
        $stmt->execute();
    }
    $stmt->close();
}

header("Location: agenda.php?fecha=$fecha");
exit;