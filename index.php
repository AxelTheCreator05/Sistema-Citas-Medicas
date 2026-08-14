<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    switch ($_SESSION['tipo']) {
        case 'admin':
            header('Location: admin/inicio.php');
            break;
        case 'medico':
            header('Location: medico/inicio.php');
            break;
        default:
            header('Location: paciente/inicio.php');
    }
    exit;
}

header('Location: auth/login.php');
exit;