<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT id, nombre FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expire = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $stmtUpdate = $pdo->prepare("UPDATE usuarios SET reset_token = ?, reset_token_expire = ? WHERE email = ?");
        $stmtUpdate->execute([$token, $expire, $email]);

        $reset_link = "https://fanstash.alwaysdata.net/restablecer.php?token=" . $token;
        
        $to = $email;
        $subject = "Restablecer Contraseña - FanStash";
        $message = "Hola " . $user['nombre'] . ",\n\n";
        $message .= "Recibimos una solicitud para restablecer tu contraseña.\n";
        $message .= "Haz clic en el siguiente enlace para crear una nueva:\n\n";
        $message .= $reset_link . "\n\n";
        $message .= "Este enlace expira en 1 hora.\n";
        $message .= "Si no solicitaste esto, ignora este correo.\n\n";
        $message .= "Atte. Equipo FanStash";
        
        $headers = "From: no-reply@fanstash.alwaysdata.net\r\n";
        $headers .= "Reply-To: soporte@fanstash.alwaysdata.net\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (mail($to, $subject, $message, $headers)) {
            $msg = "Hemos enviado un enlace de recuperación a tu correo. Revisa tu bandeja de entrada (y Spam).";
        } else {
            $error = "Error al enviar el correo. Contacta a soporte.";
        }

    } else {
        
        $msg = "Si el correo existe en nuestra base de datos, recibirás un enlace de recuperación.";
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="border border-dark p-5 bg-white">
                <h3 class="text-center mb-4 text-uppercase fw-bold" style="font-family:'Oswald'">Recuperar Cuenta</h3>
                
                <?php if($msg): ?>
                    <div class="alert alert-success rounded-0 border-dark text-center small"><?php echo $msg; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger rounded-0 border-dark text-center small"><?php echo $error; ?></div>
                <?php endif; ?>

                <p class="text-muted small text-center mb-4">Ingresa tu correo electrónico y te enviaremos instrucciones para restablecer tu contraseña.</p>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label small fw-bold">EMAIL REGISTRADO</label>
                        <input type="email" name="email" class="form-control rounded-0 border-dark" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold">ENVIAR ENLACE</button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="login.php" class="text-decoration-none text-dark small fw-bold">&larr; VOLVER A LOGIN</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>