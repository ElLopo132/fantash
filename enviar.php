<?php
$email_admin = "fanstash@alwaysdata.net";
$nombre_marca = "Fanstash";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tipo = $_POST['tipo_formulario'] ?? '';

    if ($tipo == "newsletter") {
        $email_usuario = filter_var($_POST['correo_newsletter'], FILTER_SANITIZE_EMAIL);
        
        if (filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {
            
            $headers_utf8 = "MIME-Version: 1.0" . "\r\n";
            $headers_utf8 .= "Content-type:text/plain;charset=UTF-8" . "\r\n";

            $asunto_admin = "Nueva Suscripción (Newsletter)";
            $msg_admin = "Nuevo miembro del culto.\nCorreo: $email_usuario";
            $headers_admin = $headers_utf8 . "From: Web Fanstash <no-reply@fanstash.alwaysdata.net>\r\n";
            
            mail($email_admin, $asunto_admin, $msg_admin, $headers_admin);

            $asunto_user = "Bienvenido al culto - Fanstash";
            $msg_user = "¡Gracias por unirte a Fanstash!\n\n";
            $msg_user .= "Has entrado a la lista exclusiva. Recibirás noticias sobre drops y descuentos antes que nadie.\n\n";
            $msg_user .= "Stay tuned.\n\nAtte: Fanstash Team.";
            
            $headers_user = $headers_utf8 . "From: $nombre_marca <no-reply@fanstash.alwaysdata.net>\r\n";
            $headers_user .= "Reply-To: $email_admin\r\n";

            mail($email_usuario, $asunto_user, $msg_user, $headers_user);
            
            header("Location: index.php?status=suscrito");
            exit();

        } else {
            header("Location: index.php?status=error");
            exit();
        }
    }

    elseif ($tipo == "contacto") {
        $nombre = htmlspecialchars($_POST['nombre']);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $asunto_elegido = htmlspecialchars($_POST['asunto_opcion']);
        $mensaje = htmlspecialchars($_POST['mensaje']);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            
            $asunto_email = "Contacto: $asunto_elegido - $nombre";
            
            $contenido = "Nuevo mensaje de contacto.\n\n";
            $contenido .= "Nombre: $nombre\n";
            $contenido .= "Email: $email\n";
            $contenido .= "Asunto: $asunto_elegido\n"; 
            $contenido .= "------------------------\n";
            $contenido .= "Mensaje:\n$mensaje\n";
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
            $headers .= "From: Web Fanstash <no-reply@fanstash.alwaysdata.net>\r\n";
            $headers .= "Reply-To: $email\r\n";

            mail($email_admin, $asunto_email, $contenido, $headers);

            header("Location: contact.php?status=enviado");
            exit();

        } else {
            header("Location: contact.php?status=error");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>