<?php
require_once 'includes/db_connect.php';

$redirect_to = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

if (isset($_SESSION['usuario_id'])) {
    header("Location: " . ($redirect_to ?: 'perfil.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $redirect_to = $_POST['redirect'] ?? ''; 
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($pass, $user['password_hash'])) {
        
        if ($user['confirmado'] == 0) {
            $_SESSION['temp_email'] = $user['email'];
            $_SESSION['temp_redirect'] = $redirect_to;
            
            if (empty($user['codigo_verificacion'])) {
                $nuevo_codigo = rand(100000, 999999);
                $pdo->prepare("UPDATE usuarios SET codigo_verificacion = ? WHERE id = ?")->execute([$nuevo_codigo, $user['id']]);
                mail($user['email'], "Tu código de acceso", "Código: $nuevo_codigo", "From: no-reply@fanstash.alwaysdata.net");
            }
            
            header("Location: verificar_cuenta.php");
            exit;
        }

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_rol'] = $user['rol'];
        
        if ($user['rol'] == 'admin') {
            header('Location: admin/index.php');
        } else {
            header("Location: " . ($redirect_to ?: 'perfil.php'));
        }
        exit;
    } else {
        $error = "Credenciales incorrectas.";
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="border border-dark p-5 bg-white shadow-lg" style="box-shadow: 10px 10px 0px black !important;">
                <h2 class="text-center mb-4 text-uppercase" style="font-family:'Oswald'">Login</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger rounded-0 border-dark text-center small"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($redirect_to): ?>
                    <div class="alert alert-info rounded-0 border-dark text-center small mb-4">Inicia sesión para continuar.</div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_to); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL</label>
                        <input type="email" name="email" class="form-control rounded-0 border-dark" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">CONTRASEÑA</label>
                        <input type="password" name="password" class="form-control rounded-0 border-dark" required>
                        <div class="text-end mt-1"><a href="recuperar.php" class="small text-muted text-decoration-none">¿Olvidaste tu contraseña?</a></div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold">ENTRAR</button>
                </form>
                
                <div class="text-center mt-4 pt-3 border-top border-dark">
                    <p class="small text-muted mb-1">¿Nuevo en FanStash?</p>
                    <a href="registro.php<?php echo $redirect_to ? '?redirect='.urlencode($redirect_to) : ''; ?>" class="btn btn-outline-dark w-100 rounded-0">CREAR CUENTA</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>