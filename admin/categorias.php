<?php
ob_start();
require_once 'includes/header_admin.php';

$usuario_id = $_SESSION['usuario_id'] ?? 1;

function renderizarContenido($pdo, $busqueda, $paginaActual) {
    $por_pagina = 10;
    $inicio = ($paginaActual - 1) * $por_pagina;

    $sqlCount = "SELECT COUNT(*) FROM categorias WHERE nombre LIKE :b OR descripcion LIKE :b";
    $stmtC = $pdo->prepare($sqlCount);
    $stmtC->execute([':b' => "%$busqueda%"]);
    $total_resultados = $stmtC->fetchColumn();
    $total_paginas = ceil($total_resultados / $por_pagina);

    $sql = "SELECT * FROM categorias 
            WHERE nombre LIKE :b OR descripcion LIKE :b 
            ORDER BY id DESC LIMIT $inicio, $por_pagina";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busqueda%"]);
    $categorias = $stmt->fetchAll();

    $htmlFilas = "";
    if (count($categorias) > 0) {
        foreach ($categorias as $c) {
            $img = $c['imagen_url'] ? "<img src='../{$c['imagen_url']}' width='50' height='30' class='border border-dark' style='object-fit:cover;'>" : "<span class='text-muted small'>--</span>";
            $nom = htmlspecialchars($c['nombre']);
            $desc = htmlspecialchars($c['descripcion']);

            if ($c['activo'] == 1) {
                $estadoBadge = "<span class='badge bg-success rounded-0'>ACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Desactivar esta categoría? OJO: Se desactivarán todos sus productos.";
            } else {
                $estadoBadge = "<span class='badge bg-secondary rounded-0'>INACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-success border-0' title='Activar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Reactivar esta categoría? Se reactivarán todos sus productos.";
            }

            $htmlFilas .= "
            <tr>
                <td class='ps-4'>{$img}</td>
                <td class='fw-bold text-uppercase'>{$nom}</td>
                <td><small class='text-muted'>{$desc}</small></td>
                <td>{$estadoBadge}</td>
                <td class='text-end pe-4'>
                    <a href='categorias.php?view=editar&id={$c['id']}' class='btn btn-sm btn-outline-dark border-0'><i class='bi bi-pencil-square'></i></a>
                    <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirmMsg');\">
                        <input type='hidden' name='accion' value='cambiar_estado'>
                        <input type='hidden' name='id_cat' value='{$c['id']}'>
                        <input type='hidden' name='estado_actual' value='{$c['activo']}'>
                        <input type='hidden' name='nombre_cat' value='{$nom}'>
                        $btnAccion
                    </form>
                </td>
            </tr>";
        }
    } else {
        $htmlFilas = "<tr><td colspan='5' class='text-center py-5 text-muted'>No se encontraron categorías.</td></tr>";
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
    $cat_id = $_POST['id_cat'];
    $estado_actual = $_POST['estado_actual'];
    $nom_cat = $_POST['nombre_cat'];
    
    $nuevo_estado = ($estado_actual == 1) ? 0 : 1;
    $accion_txt = ($nuevo_estado == 1) ? "ACTIVAR" : "DESACTIVAR";
    
    $pdo->prepare("UPDATE categorias SET activo = ? WHERE id = ?")->execute([$nuevo_estado, $cat_id]);

    $pdo->prepare("UPDATE productos SET activo = ? WHERE categoria_id = ?")->execute([$nuevo_estado, $cat_id]);

    $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'ESTADO_CATEGORIA', ?)")
        ->execute([$usuario_id, "Cambió estado a $accion_txt: $nom_cat (y sus productos)"]);

    header("Location: categorias.php?msg=estado_cambiado");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion_guardar'])) {
    $nombre = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $img_url = $_POST['imagen_actual'] ?? '';
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_archivo = "cat_" . time() . "." . $ext;
        $target = '../uploads/cats/' . $nombre_archivo;
        if (!is_dir('../uploads/cats')) mkdir('../uploads/cats', 0755, true);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target)) {
            $img_url = 'uploads/cats/' . $nombre_archivo;
        }
    }

    if ($view == 'crear') {
        $pdo->prepare("INSERT INTO categorias (nombre, descripcion, imagen_url, activo) VALUES (?, ?, ?, 1)")
            ->execute([$nombre, $desc, $img_url]);
        $msg_redirect = "creado";
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_CATEGORIA', ?)")
            ->execute([$usuario_id, "Creó categoría: $nombre"]);
    } else {
        $pdo->prepare("UPDATE categorias SET nombre=?, descripcion=?, imagen_url=? WHERE id=?")
            ->execute([$nombre, $desc, $img_url, $id]);
        $msg_redirect = "editado";
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'EDITAR_CATEGORIA', ?)")
            ->execute([$usuario_id, "Editó categoría ID $id ($nombre)"]);
    }

    header("Location: categorias.php?msg=$msg_redirect");
    exit;
}
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">GESTIÓN DE CATEGORÍAS</h2>
        <?php if ($view == 'lista'): ?>
            <a href="categorias.php?view=crear" class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-plus-lg"></i> NUEVA CATEGORÍA
            </a>
        <?php else: ?>
            <a href="categorias.php" class="btn btn-secondary rounded-0 px-4">
                <i class="bi bi-arrow-left"></i> VOLVER AL LISTADO
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-dark rounded-0 mb-4 text-center">
            <?php 
                if ($_GET['msg']=='creado') echo "Categoría creada correctamente."; 
                if ($_GET['msg']=='editado') echo "Categoría actualizada."; 
                if ($_GET['msg']=='estado_cambiado') echo "Estado actualizado (se aplicó a los productos)."; 
            ?>
        </div>
    <?php endif; ?>

    <?php if ($view == 'crear' || $view == 'editar'): 
        $cat_actual = null;
        if ($view == 'editar' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
            $stmt->execute([$id]);
            $cat_actual = $stmt->fetch();
        }
    ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-0">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h5 class="m-0 fw-bold"><?= $view == 'crear' ? 'NUEVA CATEGORÍA' : 'EDITANDO: ' . htmlspecialchars($cat_actual['nombre']) ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="accion_guardar" value="1">
                            <input type="hidden" name="imagen_actual" value="<?= $cat_actual['imagen_url'] ?? '' ?>">
                            <div class="mb-3">
                                <label class="fw-bold small">NOMBRE</label>
                                <input type="text" name="nombre" class="form-control rounded-0" value="<?= $cat_actual['nombre'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small">DESCRIPCIÓN</label>
                                <textarea name="descripcion" rows="3" class="form-control rounded-0"><?= $cat_actual['descripcion'] ?? '' ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="fw-bold small mb-2">IMAGEN DE PORTADA</label>
                                <?php if(isset($cat_actual['imagen_url']) && $cat_actual['imagen_url']): ?>
                                    <div class="mb-2">
                                        <img src="../<?= $cat_actual['imagen_url'] ?>" width="100" class="border border-dark">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="imagen" class="form-control rounded-0">
                            </div>
                            <hr class="my-4">
                            <button class="btn btn-black w-100 rounded-0 fw-bold py-3 text-uppercase" style="background:black; color:white;">GUARDAR DATOS</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="mb-4">
            <div class="d-flex gap-2 position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="inputBuscar" class="form-control rounded-0 ps-5 border-dark" placeholder="Buscar categoría..." autocomplete="off">
            </div>
        </div>
        <div class="table-responsive bg-white border shadow-sm" style="min-height: 200px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-black text-white text-uppercase small">
                    <tr>
                        <th class="ps-4">IMG</th>
                        <th>NOMBRE</th>
                        <th>DESCRIPCIÓN</th>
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
                fetch(`categorias.php?ajax_search=1&buscar=${encodeURIComponent(termino)}&pagina=${pagina}`)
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