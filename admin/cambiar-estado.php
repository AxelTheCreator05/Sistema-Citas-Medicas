<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$id_cita = intval($_GET['id']     ?? 0);
$estado  = $_GET['estado']        ?? '';
$estados_validos = ['pendiente','confirmada','completada','cancelada'];

if ($id_cita > 0 && in_array($estado, $estados_validos)) {
    $stmt = $conexion->prepare('UPDATE citas SET estado = ? WHERE id = ?');
    $stmt->bind_param('si', $estado, $id_cita);
    $stmt->execute();
    $stmt->close();
}

header('Location: reportes.php');
exit;