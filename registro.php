<?php
require_once 'includes/db_connect.php';

$redirect_to = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $redirect_to = $_POST['redirect'] ?? ''; 

    $regex_pass = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

    if (empty($nombre) || empty($email) || empty($pass)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!preg_match($regex_pass, $pass)) {
        $error = "La contraseña es muy débil. Debe tener:<br>
                  - Mínimo 8 caracteres<br>
                  - Al menos 1 mayúscula (A-Z)<br>
                  - Al menos 1 número (0-9)<br>
                  - Al menos 1 símbolo (!@#$%)";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = "Ese correo ya está registrado.";
        } else {
            $codigo = rand(100000, 999999);
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash, confirmado, codigo_verificacion) VALUES (?, ?, ?, 0, ?)");
            
            if ($stmt->execute([$nombre, $email, $hash, $codigo])) {
                
                $to = $email;
                $subject = "Verifica tu cuenta - FanStash";
                $message = "Hola $nombre,\n\nTu código de verificación es: $codigo\n\nIngrésalo en la página para activar tu cuenta.";
                $headers = "From: no-reply@fanstash.alwaysdata.net";
                
                mail($to, $subject, $message, $headers);

                $_SESSION['temp_email'] = $email;
                $_SESSION['temp_redirect'] = $redirect_to;

                header("Location: verificar_cuenta.php");
                exit;
            } else {
                $error = "Error en el sistema. Intenta más tarde.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="border border-dark p-5 bg-white">
                <h2 class="text-center mb-4 text-uppercase fw-bold" style="font-family:'Oswald'">Crear Cuenta</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger rounded-0 border-dark small text-center"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_to); ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">NOMBRE COMPLETO</label>
                        <input type="text" name="nombre" class="form-control rounded-0 border-dark" value="<?php echo $_POST['nombre'] ?? ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL</label>
                        <input type="email" name="email" class="form-control rounded-0 border-dark" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">CONTRASEÑA</label>
                        <input type="password" name="password" class="form-control rounded-0 border-dark" placeholder="Mín. 8 caracteres, 1 Mayúscula, 1 Símbolo" required>
                        <div class="form-text small">Debe incluir mayúsculas, números y símbolos.</div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold">CONTINUAR</button>
                </form>
                
                <div class="text-center mt-4 pt-3 border-top border-secondary">
                    <a href="login.php" class="text-dark fw-bold small">YA TENGO CUENTA</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>