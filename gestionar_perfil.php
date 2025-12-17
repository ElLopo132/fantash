<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['usuario_id'];
$accion = $_POST['accion'] ?? '';
$pagina_destino = $_POST['origen'] ?? 'perfil.php';

try {
    if ($accion == 'update_info') {
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $uid]);
        if ($stmt->fetch()) die("Error: Email en uso.");
        
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?");
        $stmt->execute([$nombre, $email, $uid]);
        $_SESSION['usuario_nombre'] = $nombre;
        if(strpos($pagina_destino, '?') === false) $pagina_destino .= "?tab=config&msg=datos_ok";
    }

    elseif ($accion == 'change_pass') {
        $actual = $_POST['pass_actual']; $nueva = $_POST['pass_nueva']; $confirmar = $_POST['pass_confirmar'];
        if ($nueva !== $confirmar) { header("Location: perfil.php?tab=config&err=pass_mismatch"); exit; }
        $stmt = $pdo->prepare("SELECT password_hash FROM usuarios WHERE id = ?");
        $stmt->execute([$uid]);
        $user = $stmt->fetch();
        if (password_verify($actual, $user['password_hash'])) {
            $stmt = $pdo->prepare("UPDATE usuarios SET password_hash = ? WHERE id = ?");
            $stmt->execute([password_hash($nueva, PASSWORD_DEFAULT), $uid]);
            if(strpos($pagina_destino, '?') === false) $pagina_destino .= "?tab=config&msg=pass_ok";
        } else {
            if(strpos($pagina_destino, '?') === false) $pagina_destino .= "?tab=config&err=pass_wrong";
        }
    }

    elseif ($accion == 'guardar_direccion') {
        $id_dir = $_POST['id_direccion'] ?? '';
        $calle = $_POST['calle']; $ciudad = $_POST['ciudad']; 
        $estado = $_POST['estado']; $cp = $_POST['cp']; $pais = $_POST['pais'];

        if (!empty($id_dir)) {
            $stmt = $pdo->prepare("UPDATE direcciones SET calle=?, ciudad=?, estado=?, codigo_postal=?, pais=? WHERE id=? AND usuario_id=?");
            $stmt->execute([$calle, $ciudad, $estado, $cp, $pais, $id_dir, $uid]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO direcciones (usuario_id, calle, ciudad, estado, codigo_postal, pais) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$uid, $calle, $ciudad, $estado, $cp, $pais]);
        }
        
        if (strpos($pagina_destino, 'checkout') === false) {
            $pagina_destino .= "?tab=direcciones";
        }
    }

    elseif ($accion == 'borrar_direccion') {
        $id_dir = $_POST['id_direccion'];
        $stmt = $pdo->prepare("DELETE FROM direcciones WHERE id=? AND usuario_id=?");
        $stmt->execute([$id_dir, $uid]);
        if (strpos($pagina_destino, 'checkout') === false) {
            $pagina_destino .= "?tab=direcciones";
        }
    }

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

header("Location: $pagina_destino");
exit;
?>