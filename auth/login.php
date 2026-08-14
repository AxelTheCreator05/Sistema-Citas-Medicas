<?php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo    = trim($_POST['correo']    ?? '');
    $contrasena = $_POST['contrasena']    ?? '';

    if (empty($correo) || empty($contrasena)) {
        $error = 'Por favor completa todos los campos.';
    } else {
        $stmt = $conexion->prepare(
            'SELECT id, nombre, apellidos, correo, contrasena, tipo, activo
             FROM usuarios WHERE correo = ? LIMIT 1'
        );
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($usuario && $usuario['activo'] == 1 && password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['apellidos']  = $usuario['apellidos'];
            $_SESSION['correo']     = $usuario['correo'];
            $_SESSION['tipo']       = $usuario['tipo'];

            // Redirigir según tipo
            switch ($usuario['tipo']) {
                case 'admin':
                    header('Location: ../admin/inicio.php');
                    break;
                case 'medico':
                    header('Location: ../medico/inicio.php');
                    break;
                default:
                    header('Location: ../paciente/inicio.php');
            }
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}

$titulo   = 'Iniciar sesión';
$base_url = '../';
include '../includes/header.php';
?>

<div class="card card-auth">
  <div class="card-header">
    <img src="../assets/img/logo.png"
        alt="MediCitas"
        style="height:130px;width:130px;object-fit:contain;margin-bottom:0.75rem;filter:brightness(0) invert(1);">
    <h4 class="mb-1 fw-bold">MediCitas</h4>
    <small class="opacity-75">Inicia sesión para continuar</small>
  </div>
  <div class="card-body p-4">

    <?php if ($error): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label fw-semibold">
          <i class="bi bi-envelope"></i> Correo electrónico
        </label>
        <input type="email" name="correo" class="form-control form-control-lg"
               placeholder="correo@ejemplo.com"
               value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>"
               autofocus required>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold">
          <i class="bi bi-lock"></i> Contraseña
        </label>
        <div class="input-group">
          <input type="password" name="contrasena" id="inputPass"
                 class="form-control form-control-lg"
                 placeholder="Tu contraseña" required>
          <button type="button" class="btn btn-outline-secondary"
                  onclick="togglePass()">
            <i class="bi bi-eye" id="iconoOjo"></i>
          </button>
        </div>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </button>
      </div>
    </form>

    <hr class="my-4">
    <p class="text-center text-muted mb-0">
      ¿No tienes cuenta?
      <a href="registro.php" class="fw-semibold" style="color:#003f6b">Regístrate aquí</a>
    </p>
  </div>
</div>

<script>
function togglePass() {
    const input = document.getElementById('inputPass');
    const icono = document.getElementById('iconoOjo');
    if (input.type === 'password') {
        input.type = 'text';
        icono.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icono.className = 'bi bi-eye';
    }
}
</script>

<?php include '../includes/footer.php'; ?>