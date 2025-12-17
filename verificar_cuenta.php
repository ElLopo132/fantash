<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['temp_email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['temp_email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_ingresado = trim($_POST['codigo']);

    $stmt = $pdo->prepare("SELECT id, nombre, rol FROM usuarios WHERE email = ? AND codigo_verificacion = ?");
    $stmt->execute([$email, $codigo_ingresado]);
    $user = $stmt->fetch();

    if ($user) {
        $pdo->prepare("UPDATE usuarios SET confirmado = 1, codigo_verificacion = NULL WHERE id = ?")->execute([$user['id']]);

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_rol'] = $user['rol'];

        $redirect = $_SESSION['temp_redirect'] ?? '';
        unset($_SESSION['temp_email']);
        unset($_SESSION['temp_redirect']);
        if (!empty($redirect)) {
            header("Location: " . $redirect);
        } else {
            header("Location: perfil.php");
        }
        exit;

    } else {
        $error = "Código incorrecto. Revisa tu correo.";
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="border border-dark p-5 bg-white text-center">
                <i class="bi bi-envelope-check fs-1 mb-3"></i>
                <h3 class="text-uppercase fw-bold mb-3" style="font-family:'Oswald'">Verifica tu Correo</h3>
                
                <p class="text-muted small mb-4">
                    Hemos enviado un código de 6 dígitos a <strong><?php echo htmlspecialchars($email); ?></strong>.<br>
                    Ingrésalo para activar tu cuenta.
                </p>

                <?php if($error): ?>
                    <div class="alert alert-danger rounded-0 border-dark small"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <input type="text" name="codigo" class="form-control form-control-lg rounded-0 border-dark text-center fw-bold fs-3" maxlength="6" placeholder="000000" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 rounded-0 py-3 fw-bold">VERIFICAR CUENTA</button>
                </form>
                
                <div class="mt-4">
                    <small class="text-muted">¿No recibiste el código? Revisa SPAM.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>