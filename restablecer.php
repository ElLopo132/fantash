<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';
$show_form = false;

if (empty($token)) {
    $error = "Token no proporcionado.";
} else {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE reset_token = ? AND reset_token_expire > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $show_form = true;
    } else {
        $error = "Este enlace es inválido o ha expirado. Solicita uno nuevo.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $show_form) {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    
    if (strlen($pass1) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } elseif ($pass1 !== $pass2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $stmtUpdate = $pdo->prepare("UPDATE usuarios SET password_hash = ?, reset_token = NULL, reset_token_expire = NULL WHERE id = ?");
        
        if ($stmtUpdate->execute([$hash, $user['id']])) {
            $success = "¡Contraseña actualizada correctamente!";
            $show_form = false;
        } else {
            $error = "Error al actualizar. Intenta de nuevo.";
        }
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="border border-dark p-5 bg-white">
                <h3 class="text-center mb-4 text-uppercase fw-bold" style="font-family:'Oswald'">Nueva Contraseña</h3>
                
                <?php if($error): ?>
                    <div class="alert alert-danger rounded-0 border-dark text-center small mb-4"><?php echo $error; ?></div>
                    <div class="text-center"><a href="recuperar.php" class="btn btn-outline-dark rounded-0 btn-sm">SOLICITAR NUEVO LINK</a></div>
                <?php endif; ?>

                <?php if($success): ?>
                    <div class="alert alert-success rounded-0 border-dark text-center mb-4">
                        <i class="bi bi-check-circle-fill fs-1 d-block mb-2"></i>
                        <?php echo $success; ?>
                    </div>
                    <a href="login.php" class="btn btn-dark w-100 rounded-0 fw-bold">IR A INICIAR SESIÓN</a>
                <?php endif; ?>

                <?php if($show_form): ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">NUEVA CONTRASEÑA</label>
                            <input type="password" name="pass1" class="form-control rounded-0 border-dark" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">CONFIRMAR CONTRASEÑA</label>
                            <input type="password" name="pass2" class="form-control rounded-0 border-dark" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold">CAMBIAR CONTRASEÑA</button>
                    </form>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>