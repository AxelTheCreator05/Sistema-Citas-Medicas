<?php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$error  = '';
$exito  = '';
$datos  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre'    => trim($_POST['nombre']    ?? ''),
        'apellidos' => trim($_POST['apellidos'] ?? ''),
        'correo'    => trim($_POST['correo']    ?? ''),
        'telefono'  => trim($_POST['telefono']  ?? ''),
        'contrasena'       => $_POST['contrasena']        ?? '',
        'contrasena_conf'  => $_POST['contrasena_conf']   ?? '',
    ];

    // Validaciones
    if (empty($datos['nombre']) || empty($datos['apellidos']) ||
        empty($datos['correo']) || empty($datos['contrasena'])) {
        $error = 'Por favor completa todos los campos obligatorios.';

    } elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';

    } elseif (strlen($datos['contrasena']) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';

    } elseif ($datos['contrasena'] !== $datos['contrasena_conf']) {
        $error = 'Las contraseñas no coinciden.';

    } else {
        // Verificar si el correo ya existe
        $stmt = $conexion->prepare('SELECT id FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->bind_param('s', $datos['correo']);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Este correo ya está registrado.';
        } else {
            $stmt->close();

            // Insertar nuevo paciente
            $hash = password_hash($datos['contrasena'], PASSWORD_DEFAULT);
            $stmt = $conexion->prepare(
                'INSERT INTO usuarios (nombre, apellidos, correo, contrasena, telefono, tipo)
                 VALUES (?, ?, ?, ?, ?, "paciente")'
            );
            $stmt->bind_param(
                'sssss',
                $datos['nombre'],
                $datos['apellidos'],
                $datos['correo'],
                $hash,
                $datos['telefono']
            );

            if ($stmt->execute()) {
                $exito = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
                $datos = [];
            } else {
                $error = 'Ocurrió un error al crear la cuenta. Intenta de nuevo.';
            }
        }
        $stmt->close();
    }
}

$titulo   = 'Crear cuenta';
$base_url = '../';
include '../includes/header.php';
?>

<div class="card card-auth" style="max-width:500px">
  <div class="card-header">
    <i class="bi bi-person-plus-fill"></i>
    <h4 class="mb-0 fw-bold">Crear cuenta</h4>
    <small class="opacity-75">Regístrate para agendar tus citas</small>
  </div>

  <div class="card-body p-4">

    <?php if ($error): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if ($exito): ?>
      <div class="alert alert-success d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        <?= htmlspecialchars($exito) ?>
      </div>
      <div class="d-grid">
        <a href="login.php" class="btn btn-primary">
          <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </a>
      </div>
    <?php else: ?>

    <form method="POST" novalidate>
      <div class="row g-3">

        <!-- Nombre -->
        <div class="col-6">
          <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
          <input type="text" name="nombre" class="form-control"
            placeholder="Juan"
            value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>" required>
        </div>

        <!-- Apellidos -->
        <div class="col-6">
          <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
          <input type="text" name="apellidos" class="form-control"
            placeholder="Pérez López"
            value="<?= htmlspecialchars($datos['apellidos'] ?? '') ?>" required>
        </div>

        <!-- Correo -->
        <div class="col-12">
          <label class="form-label fw-semibold">
            <i class="bi bi-envelope"></i> Correo <span class="text-danger">*</span>
          </label>
          <input type="email" name="correo" class="form-control"
            placeholder="correo@ejemplo.com"
            value="<?= htmlspecialchars($datos['correo'] ?? '') ?>" required>
        </div>

        <!-- Teléfono -->
        <div class="col-12">
          <label class="form-label fw-semibold">
            <i class="bi bi-telephone"></i> Teléfono
          </label>
          <input type="tel" name="telefono" class="form-control"
            placeholder="461 123 4567"
            value="<?= htmlspecialchars($datos['telefono'] ?? '') ?>">
        </div>

        <!-- Contraseña -->
        <div class="col-12">
          <label class="form-label fw-semibold">
            <i class="bi bi-lock"></i> Contraseña <span class="text-danger">*</span>
          </label>
          <input type="password" name="contrasena" class="form-control"
            placeholder="Mínimo 6 caracteres" required>
        </div>

        <!-- Confirmar contraseña -->
        <div class="col-12">
          <label class="form-label fw-semibold">
            <i class="bi bi-lock-fill"></i> Confirmar contraseña <span class="text-danger">*</span>
          </label>
          <input type="password" name="contrasena_conf" class="form-control"
            placeholder="Repite tu contraseña" required>
        </div>

        <!-- Botón -->
        <div class="col-12 d-grid mt-2">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-person-check"></i> Crear cuenta
          </button>
        </div>

      </div>
    </form>

    <hr class="my-4">
    <p class="text-center text-muted mb-0">
      ¿Ya tienes cuenta?
      <a href="login.php" class="fw-semibold text-primary">Inicia sesión</a>
    </p>

    <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
