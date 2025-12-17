<?php
ob_start();
require_once 'includes/header_admin.php';

$usuario_id = $_SESSION['usuario_id'] ?? 1;

function renderizarContenido($pdo, $busqueda, $paginaActual) {
    $por_pagina = 10;
    $inicio = ($paginaActual - 1) * $por_pagina;


    $sqlCount = "SELECT COUNT(*) FROM artistas WHERE nombre LIKE :b OR bio LIKE :b";
    $stmtC = $pdo->prepare($sqlCount);
    $stmtC->execute([':b' => "%$busqueda%"]);
    $total_resultados = $stmtC->fetchColumn();
    $total_paginas = ceil($total_resultados / $por_pagina);

    $sql = "SELECT * FROM artistas 
            WHERE nombre LIKE :b OR bio LIKE :b 
            ORDER BY id DESC LIMIT $inicio, $por_pagina";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busqueda%"]);
    $artistas = $stmt->fetchAll();

    $htmlFilas = "";
    if (count($artistas) > 0) {
        foreach ($artistas as $a) {
            $img = $a['imagen_url'] ? "<img src='../{$a['imagen_url']}' width='40' height='40' class='rounded-circle border border-dark' style='object-fit:cover;'>" : "<span class='text-muted small'>--</span>";
            $nom = htmlspecialchars($a['nombre']);
            $bio = strlen($a['bio']) > 50 ? substr(htmlspecialchars($a['bio']), 0, 50) . "..." : htmlspecialchars($a['bio']);

            if ($a['activo'] == 1) {
                $estadoBadge = "<span class='badge bg-success rounded-0'>ACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Desactivar este artista? OJO: Sus productos también se desactivarán.";
            } else {
                $estadoBadge = "<span class='badge bg-secondary rounded-0'>INACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-success border-0' title='Activar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Reactivar este artista? Sus productos volverán a ser visibles.";
            }

            $socials = "";
            if($a['instagram']) $socials .= "<i class='bi bi-instagram text-muted me-1'></i>";
            if($a['spotify']) $socials .= "<i class='bi bi-spotify text-muted me-1'></i>";
            if($a['twitter']) $socials .= "<i class='bi bi-twitter-x text-muted me-1'></i>";

            $htmlFilas .= "
            <tr>
                <td class='ps-4'>{$img}</td>
                <td class='fw-bold text-uppercase'>{$nom}</td>
                <td><small class='text-muted'>{$bio}</small></td>
                <td>{$socials}</td>
                <td>{$estadoBadge}</td>
                <td class='text-end pe-4'>
                    <a href='artistas.php?view=editar&id={$a['id']}' class='btn btn-sm btn-outline-dark border-0'><i class='bi bi-pencil-square'></i></a>
                    <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirmMsg');\">
                        <input type='hidden' name='accion' value='cambiar_estado'>
                        <input type='hidden' name='id_art' value='{$a['id']}'>
                        <input type='hidden' name='estado_actual' value='{$a['activo']}'>
                        <input type='hidden' name='nombre_art' value='{$nom}'>
                        $btnAccion
                    </form>
                </td>
            </tr>";
        }
    } else {
        $htmlFilas = "<tr><td colspan='6' class='text-center py-5 text-muted'>No se encontraron artistas.</td></tr>";
    }

    $htmlPaginacion = "";
    if ($total_paginas > 1) {
        $htmlPaginacion .= '<nav class="mt-4"><ul class="pagination justify-content-center">';
        $prevPage = $paginaActual - 1;
        $prevDisabled = ($paginaActual <= 1) ? 'disabled' : '';
        $htmlPaginacion .= "<li class='page-item $prevDisabled'><a class='page-link rounded-0 text-dark' href='#' onclick='buscarDatos($prevPage); return false;'>Anterior</a></li>";

        for ($i = 1; $i <= $total_paginas; $i++) {
            $active = ($i == $paginaActual) ? 'bg-black border-black text-white' : 'text-dark';
            $htmlPaginacion .= "<li class='page-item'><a class='page-link rounded-0 $active' href='#' onclick='buscarDatos($i); return false;'>$i</a></li>";
        }
        $nextPage = $paginaActual + 1;
        $nextDisabled = ($paginaActual >= $total_paginas) ? 'disabled' : '';
        $htmlPaginacion .= "<li class='page-item $nextDisabled'><a class='page-link rounded-0 text-dark' href='#' onclick='buscarDatos($nextPage); return false;'>Siguiente</a></li>";
        $htmlPaginacion .= '</ul></nav>';
    }

    return json_encode(['filas' => $htmlFilas, 'paginacion' => $htmlPaginacion]);
}

if (isset($_GET['ajax_search'])) {
    ob_clean();
    header('Content-Type: application/json');
    echo renderizarContenido($pdo, $_GET['buscar'] ?? '', (int)($_GET['pagina'] ?? 1));
    exit;
}

$view = $_GET['view'] ?? 'lista';
$id = $_GET['id'] ?? null;

if (isset($_POST['accion']) && $_POST['accion'] === 'cambiar_estado') {
    $art_id = $_POST['id_art'];
    $estado_actual = $_POST['estado_actual'];
    $nom_art = $_POST['nombre_art'];
    
    $nuevo_estado = ($estado_actual == 1) ? 0 : 1;
    $accion_txt = ($nuevo_estado == 1) ? "ACTIVAR" : "DESACTIVAR";
    
    $pdo->prepare("UPDATE artistas SET activo = ? WHERE id = ?")->execute([$nuevo_estado, $art_id]);
    $pdo->prepare("UPDATE productos SET activo = ? WHERE artista_id = ?")->execute([$nuevo_estado, $art_id]);
    
    $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'ESTADO_ARTISTA', ?)")
        ->execute([$usuario_id, "Cambió estado a $accion_txt: $nom_art (y sus productos)"]);

    header("Location: artistas.php?msg=estado_cambiado");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion_guardar'])) {
    $nombre = $_POST['nombre'];
    $bio = $_POST['bio'];
    
    $ig = $_POST['instagram'] ?: null; $tw = $_POST['twitter'] ?: null;
    $sp = $_POST['spotify'] ?: null; $fb = $_POST['facebook'] ?: null;
    $yt = $_POST['youtube'] ?: null; $tk = $_POST['tiktok'] ?: null;
    $am = $_POST['apple_music'] ?: null; $wb = $_POST['website'] ?: null;

    $img_url = $_POST['imagen_actual'] ?? '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_archivo = "art_" . time() . "." . $ext;
        $target = '../uploads/artistas/' . $nombre_archivo;
        if (!is_dir('../uploads/artistas')) mkdir('../uploads/artistas', 0755, true);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target)) {
            $img_url = 'uploads/artistas/' . $nombre_archivo;
        }
    }

    if ($view == 'crear') {
        $sql = "INSERT INTO artistas (nombre, bio, imagen_url, instagram, twitter, spotify, facebook, youtube, tiktok, apple_music, website, activo) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?, 1)";
        $pdo->prepare($sql)->execute([$nombre, $bio, $img_url, $ig, $tw, $sp, $fb, $yt, $tk, $am, $wb]);
        $msg_redirect = "creado";
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_ARTISTA', ?)")
            ->execute([$usuario_id, "Creó artista: $nombre"]);
            
    } else {
        $sql = "UPDATE artistas SET nombre=?, bio=?, imagen_url=?, instagram=?, twitter=?, spotify=?, facebook=?, youtube=?, tiktok=?, apple_music=?, website=? WHERE id=?";
        $pdo->prepare($sql)->execute([$nombre, $bio, $img_url, $ig, $tw, $sp, $fb, $yt, $tk, $am, $wb, $id]);
        $msg_redirect = "editado";
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'EDITAR_ARTISTA', ?)")
            ->execute([$usuario_id, "Editó artista ID $id ($nombre)"]);
    }

    header("Location: artistas.php?msg=$msg_redirect");
    exit;
}
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">GESTIÓN DE ARTISTAS</h2>
        <?php if ($view == 'lista'): ?>
            <a href="artistas.php?view=crear" class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-plus-lg"></i> NUEVO ARTISTA
            </a>
        <?php else: ?>
            <a href="artistas.php" class="btn btn-secondary rounded-0 px-4">
                <i class="bi bi-arrow-left"></i> VOLVER AL LISTADO
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-dark rounded-0 mb-4 text-center">
            <?php 
                if ($_GET['msg']=='creado') echo "Artista creado correctamente."; 
                if ($_GET['msg']=='editado') echo "Datos del artista actualizados."; 
                if ($_GET['msg']=='estado_cambiado') echo "Estado actualizado (se aplicó a sus productos)."; 
            ?>
        </div>
    <?php endif; ?>

    <?php if ($view == 'crear' || $view == 'editar'): 
        $art_actual = null;
        if ($view == 'editar' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM artistas WHERE id = ?");
            $stmt->execute([$id]);
            $art_actual = $stmt->fetch();
        }
    ?>
        <div class="card border-0 shadow-sm rounded-0">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="m-0 fw-bold"><?= $view == 'crear' ? 'NUEVO ARTISTA' : 'EDITANDO: ' . htmlspecialchars($art_actual['nombre']) ?></h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="accion_guardar" value="1">
                    <input type="hidden" name="imagen_actual" value="<?= $art_actual['imagen_url'] ?? '' ?>">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="mb-3">
                                <label class="fw-bold small">NOMBRE ARTÍSTICO</label>
                                <input type="text" name="nombre" class="form-control rounded-0" value="<?= $art_actual['nombre'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small">BIOGRAFÍA</label>
                                <textarea name="bio" rows="5" class="form-control rounded-0"><?= $art_actual['bio'] ?? '' ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold small mb-2">FOTO DE PERFIL</label>
                                <?php if(isset($art_actual['imagen_url']) && $art_actual['imagen_url']): ?>
                                    <div class="mb-2"><img src="../<?= $art_actual['imagen_url'] ?>" width="100" class="rounded-circle border border-dark"></div>
                                <?php endif; ?>
                                <input type="file" name="imagen" class="form-control rounded-0">
                            </div>
                        </div>
                        <div class="col-lg-7 border-start">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">REDES SOCIALES & PLATAFORMAS</h6>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-instagram"></i> Instagram</label><input type="text" name="instagram" class="form-control form-control-sm rounded-0" value="<?= $art_actual['instagram'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-twitter-x"></i> Twitter / X</label><input type="text" name="twitter" class="form-control form-control-sm rounded-0" value="<?= $art_actual['twitter'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-spotify"></i> Spotify</label><input type="text" name="spotify" class="form-control form-control-sm rounded-0" value="<?= $art_actual['spotify'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-apple"></i> Apple Music</label><input type="text" name="apple_music" class="form-control form-control-sm rounded-0" value="<?= $art_actual['apple_music'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-youtube"></i> YouTube</label><input type="text" name="youtube" class="form-control form-control-sm rounded-0" value="<?= $art_actual['youtube'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-tiktok"></i> TikTok</label><input type="text" name="tiktok" class="form-control form-control-sm rounded-0" value="<?= $art_actual['tiktok'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-facebook"></i> Facebook</label><input type="text" name="facebook" class="form-control form-control-sm rounded-0" value="<?= $art_actual['facebook'] ?? '' ?>"></div>
                                <div class="col-md-6"><label class="small text-muted"><i class="bi bi-globe"></i> Website</label><input type="text" name="website" class="form-control form-control-sm rounded-0" value="<?= $art_actual['website'] ?? '' ?>"></div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <button class="btn btn-black w-100 rounded-0 fw-bold py-3 text-uppercase" style="background:black; color:white;">GUARDAR ARTISTA</button>
                </form>
            </div>
        </div>

    <?php else: ?>
        <div class="mb-4">
            <div class="d-flex gap-2 position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="inputBuscar" class="form-control rounded-0 ps-5 border-dark" placeholder="Buscar artista..." autocomplete="off">
            </div>
        </div>
        <div class="table-responsive bg-white border shadow-sm" style="min-height: 200px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-black text-white text-uppercase small">
                    <tr>
                        <th class="ps-4">FOTO</th>
                        <th>NOMBRE</th>
                        <th>BIO (PREVIEW)</th>
                        <th>REDES</th>
                        <th>ESTADO</th>
                        <th class="text-end pe-4">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tablaBody"></tbody>
            </table>
        </div>
        <div id="paginacionContainer"></div>
        <script>
            let timeout = null;
            const input = document.getElementById('inputBuscar');
            const tbody = document.getElementById('tablaBody');
            const pagNav = document.getElementById('paginacionContainer');
            function buscarDatos(pagina = 1) {
                const termino = input.value;
                fetch(`artistas.php?ajax_search=1&buscar=${encodeURIComponent(termino)}&pagina=${pagina}`)
                    .then(response => response.json())
                    .then(data => {
                        tbody.innerHTML = data.filas;
                        pagNav.innerHTML = data.paginacion;
                    })
                    .catch(err => console.error(err));
            }
            input.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => { buscarDatos(1); }, 300);
            });
            document.addEventListener('DOMContentLoaded', () => { buscarDatos(1); });
        </script>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer_admin.php'; ob_end_flush(); ?>