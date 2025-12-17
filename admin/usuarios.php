<?php
ob_start();
require_once 'includes/header_admin.php';


if (!tienePermiso('usuarios')) {
    echo "<div class='alert alert-danger m-4'>ACCESO DENEGADO</div>";
    exit;
}

$current_user_id = $_SESSION['usuario_id'];

function renderizarContenido($pdo, $busqueda, $paginaActual) {
    $por_pagina = 10;
    $inicio = ($paginaActual - 1) * $por_pagina;

    $sqlCount = "SELECT COUNT(*) FROM usuarios WHERE (nombre LIKE :b OR email LIKE :b)";
    $stmtC = $pdo->prepare($sqlCount);
    $stmtC->execute([':b' => "%$busqueda%"]);
    $total = $stmtC->fetchColumn();
    $paginas = ceil($total / $por_pagina);

    $sql = "SELECT * FROM usuarios WHERE (nombre LIKE :b OR email LIKE :b) ORDER BY rol ASC, id ASC LIMIT $inicio, $por_pagina";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busqueda%"]);
    $usuarios = $stmt->fetchAll();

    $html = "";
    if ($usuarios) {
        foreach ($usuarios as $u) {
            if ($u['rol'] == 'admin') $rolBadge = "<span class='badge bg-black text-white rounded-0'>ADMIN / STAFF</span>";
            else $rolBadge = "<span class='badge bg-light text-dark border rounded-0'>CLIENTE</span>";

            $perms = json_decode($u['permisos'] ?? '[]', true);
            $permsTags = "";
            
            if ($u['rol'] == 'cliente') {
                $permsTags = "<span class='text-muted small'>-</span>";
            } elseif ($u['id'] == 1) {
                $permsTags = "<span class='badge bg-warning text-dark rounded-0'>SUPER ADMIN</span>";
            } else {
                foreach($perms as $p) $permsTags .= "<span class='badge bg-secondary me-1 rounded-0'>".strtoupper($p)."</span>";
            }

            if ($u['activo']) {
                $estado = "<span class='badge bg-success rounded-0'>ACTIVO</span>";
                $btnPower = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar/Banear'><i class='bi bi-power'></i></button>";
                $confirm = "¿Desactivar usuario?";
            } else {
                $estado = "<span class='badge bg-secondary rounded-0'>INACTIVO</span>";
                $btnPower = "<button class='btn btn-sm btn-outline-success border-0' title='Activar'><i class='bi bi-power'></i></button>";
                $confirm = "¿Reactivar usuario?";
            }

            $botones = "";
            
            if ($u['id'] == 1) {
                $botones = "<span class='text-muted small'>Principal</span>";
            } 
            elseif ($u['rol'] == 'cliente') {
                $botones = "
                <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirm');\">
                    <input type='hidden' name='accion' value='estado'>
                    <input type='hidden' name='id_u' value='{$u['id']}'>
                    <input type='hidden' name='estado_act' value='{$u['activo']}'>
                    $btnPower
                </form>";
            } 
            else {
                $botones = "
                <a href='usuarios.php?view=editar&id={$u['id']}' class='btn btn-sm btn-outline-dark border-0' title='Editar permisos'><i class='bi bi-pencil-square'></i></a>
                <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirm');\">
                    <input type='hidden' name='accion' value='estado'>
                    <input type='hidden' name='id_u' value='{$u['id']}'>
                    <input type='hidden' name='estado_act' value='{$u['activo']}'>
                    $btnPower
                </form>";
            }

            $html .= "
            <tr>
                <td class='ps-4 fw-bold'>{$u['nombre']}</td>
                <td>{$u['email']}</td>
                <td>{$rolBadge}</td>
                <td>{$permsTags}</td>
                <td>{$estado}</td>
                <td class='text-end pe-4'>{$botones}</td>
            </tr>";
        }
    } else {
        $html = "<tr><td colspan='6' class='text-center py-5'>No se encontraron usuarios.</td></tr>";
    }

    $htmlPag = ""; 
    if ($paginas > 1) {
        $htmlPag .= '<nav class="mt-4"><ul class="pagination justify-content-center">';
        for ($i=1; $i<=$paginas; $i++) {
            $act = ($i==$paginaActual)?'bg-black border-black text-white':'text-dark';
            $htmlPag .= "<li class='page-item'><a class='page-link rounded-0 $act' href='#' onclick='buscar($i); return false;'>$i</a></li>";
        }
        $htmlPag .= '</ul></nav>';
    }

    return json_encode(['filas' => $html, 'paginacion' => $htmlPag]);
}

if (isset($_GET['ajax'])) {
    ob_clean();
    header('Content-Type: application/json');
    echo renderizarContenido($pdo, $_GET['q']??'', (int)($_GET['p']??1));
    exit;
}

$view = $_GET['view'] ?? 'lista';
$id = $_GET['id'] ?? null;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_POST['accion']) && $_POST['accion'] == 'estado') {
        $uid = $_POST['id_u'];
        if ($uid == 1) { header("Location: usuarios.php"); exit; }
        
        $newSt = $_POST['estado_act'] == 1 ? 0 : 1;
        $pdo->prepare("UPDATE usuarios SET activo=? WHERE id=?")->execute([$newSt, $uid]);
        
        $accion_log = ($newSt == 1) ? "ACTIVAR_USUARIO" : "BANEAR_USUARIO";
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, ?, ?)")
            ->execute([$current_user_id, $accion_log, "ID Usuario afectado: $uid"]);

        header("Location: usuarios.php?msg=estado");
        exit;
    }

    if (isset($_POST['guardar'])) {
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $pass = $_POST['password'];
        $rol = $_POST['rol'];
        
        $permisos = isset($_POST['permisos']) ? json_encode($_POST['permisos']) : '[]';

        if ($view == 'crear') {
            $chk = $pdo->prepare("SELECT id FROM usuarios WHERE email=?");
            $chk->execute([$email]);
            if ($chk->rowCount() > 0) {
                $error = "El correo ya existe.";
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol, permisos, activo) VALUES (?,?,?,?,?,1)");
                $stmt->execute([$nombre, $email, $hash, 'admin', $permisos]);
                
                $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_STAFF', ?)")
                    ->execute([$current_user_id, "Creó staff: $email"]);
                
                header("Location: usuarios.php?msg=creado");
                exit;
            }
        } else {
            $chk = $pdo->prepare("SELECT rol FROM usuarios WHERE id=?");
            $chk->execute([$id]);
            $u_check = $chk->fetch();
            if ($u_check['rol'] == 'cliente') {
                header("Location: usuarios.php");
                exit;
            }

            if (!empty($pass)) {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET nombre=?, email=?, password_hash=?, permisos=? WHERE id=?";
                $params = [$nombre, $email, $hash, $permisos, $id];
            } else {
                $sql = "UPDATE usuarios SET nombre=?, email=?, permisos=? WHERE id=?";
                $params = [$nombre, $email, $permisos, $id];
            }
            $pdo->prepare($sql)->execute($params);
            
            $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'EDITAR_STAFF', ?)")
                ->execute([$current_user_id, "Editó permisos de ID $id"]);

            header("Location: usuarios.php?msg=editado");
            exit;
        }
    }
}
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">GESTIÓN DE USUARIOS</h2>
        <?php if ($view == 'lista'): ?>
            <a href="usuarios.php?view=crear" class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-shield-lock-fill me-2"></i> NUEVO STAFF / ADMIN
            </a>
        <?php else: ?>
            <a href="usuarios.php" class="btn btn-secondary rounded-0 px-4">VOLVER</a>
        <?php endif; ?>
    </div>

    <?php if(isset($error)): ?><div class="alert alert-danger rounded-0"><?= $error ?></div><?php endif; ?>
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-dark rounded-0 text-center">Acción realizada con éxito.</div><?php endif; ?>

    <?php if ($view == 'crear' || $view == 'editar'): 
        $u = null;
        $u_perms = [];
        
        if ($view == 'editar') {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id=?");
            $stmt->execute([$id]);
            $u = $stmt->fetch();
            
            if ($u['rol'] == 'cliente') {
                echo "<script>window.location.href='usuarios.php';</script>";
                exit;
            }

            $u_perms = json_decode($u['permisos'] ?? '[]', true);
        }
    ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="alert alert-info rounded-0 small">
                <i class="bi bi-info-circle me-2"></i> Desde aquí solo gestionas cuentas de <strong>Administradores y Staff</strong>. Los datos de los clientes no son editables.
            </div>

            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-header bg-black text-white py-3"><h5 class="m-0 fw-bold"><?= $view=='crear'?'REGISTRAR NUEVO STAFF':'EDITAR PERMISOS' ?></h5></div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="guardar" value="1">
                        <input type="hidden" name="rol" value="admin"> 
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold small">NOMBRE</label>
                                <input type="text" name="nombre" class="form-control rounded-0" value="<?= $u['nombre']??'' ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold small">CORREO (Login)</label>
                                <input type="email" name="email" class="form-control rounded-0" value="<?= $u['email']??'' ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold small">CONTRASEÑA</label>
                            <input type="password" name="password" class="form-control rounded-0" placeholder="<?= $view=='editar'?'Dejar vacío para mantener la actual':'Requerida' ?>" <?= $view=='crear'?'required':'' ?>>
                        </div>

                        <div class="bg-light p-4 border mt-3">
                            <h6 class="fw-bold border-bottom border-dark pb-2 mb-3 text-uppercase">Áreas de Acceso</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input border-dark" type="checkbox" name="permisos[]" value="productos" id="p1" <?= in_array('productos', $u_perms)?'checked':'' ?>>
                                        <label class="form-check-label" for="p1">
                                            <strong>Inventario</strong><br>
                                            <small class="text-muted">Crear y editar productos, categorías y artistas.</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input border-dark" type="checkbox" name="permisos[]" value="ventas" id="p2" <?= in_array('ventas', $u_perms)?'checked':'' ?>>
                                        <label class="form-check-label" for="p2">
                                            <strong>Ventas</strong><br>
                                            <small class="text-muted">Ver pedidos, cambiar estatus y gestionar cupones.</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input border-dark" type="checkbox" name="permisos[]" value="usuarios" id="p3" <?= in_array('usuarios', $u_perms)?'checked':'' ?>>
                                        <label class="form-check-label" for="p3">
                                            <strong>Usuarios</strong><br>
                                            <small class="text-muted">Crear otros administradores y banear clientes.</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input border-dark" type="checkbox" name="permisos[]" value="config" id="p4" <?= in_array('config', $u_perms)?'checked':'' ?>>
                                        <label class="form-check-label" for="p4">
                                            <strong>Sistema</strong><br>
                                            <small class="text-muted">Acceso a copias de seguridad (Backups) y Logs.</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-black w-100 rounded-0 py-3 mt-4 fw-bold text-uppercase" style="background:black; color:white;">GUARDAR USUARIO</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
        <div class="mb-4">
            <div class="d-flex gap-2 position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="inputB" class="form-control rounded-0 ps-5 border-dark" placeholder="Buscar usuario..." onkeyup="buscar(1)">
            </div>
        </div>
        <div class="table-responsive bg-white border shadow-sm" style="min-height: 200px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-black text-white text-uppercase small">
                    <tr>
                        <th class="ps-4">NOMBRE</th>
                        <th>EMAIL</th>
                        <th>TIPO</th>
                        <th>PERMISOS</th>
                        <th>ESTADO</th>
                        <th class="text-end pe-4">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tblBody"></tbody>
            </table>
        </div>
        <div id="pagNav"></div>

        <script>
            function buscar(p) {
                let q = document.getElementById('inputB').value;
                fetch(`usuarios.php?ajax=1&q=${q}&p=${p}`)
                .then(r=>r.json())
                .then(d=>{
                    document.getElementById('tblBody').innerHTML = d.filas;
                    document.getElementById('pagNav').innerHTML = d.paginacion;
                });
            }
            document.addEventListener("DOMContentLoaded", ()=>buscar(1));
        </script>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer_admin.php'; ob_end_flush(); ?>