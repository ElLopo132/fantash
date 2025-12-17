<?php
ob_start();
require_once 'includes/header_admin.php';

if (!tienePermiso('productos')) {
    header("Location: index.php"); exit;
}

$usuario_id = $_SESSION['usuario_id'] ?? 1;


function renderizarContenido($pdo, $busqueda, $paginaActual) {
    $por_pagina = 10;
    $inicio = ($paginaActual - 1) * $por_pagina;

    $sqlCount = "SELECT COUNT(p.id) FROM productos p 
                 LEFT JOIN categorias c ON p.categoria_id = c.id 
                 LEFT JOIN artistas a ON p.artista_id = a.id
                 WHERE p.nombre LIKE :b OR c.nombre LIKE :b OR a.nombre LIKE :b";
    $stmtC = $pdo->prepare($sqlCount);
    $stmtC->execute([':b' => "%$busqueda%"]);
    $total_resultados = $stmtC->fetchColumn();
    $total_paginas = ceil($total_resultados / $por_pagina);

    $sql = "SELECT p.*, c.nombre as cat_nom, a.nombre as art_nom 
            FROM productos p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            LEFT JOIN artistas a ON p.artista_id = a.id
            WHERE p.nombre LIKE :b OR c.nombre LIKE :b OR a.nombre LIKE :b
            ORDER BY p.id DESC LIMIT $inicio, $por_pagina";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busqueda%"]);
    $productos = $stmt->fetchAll();

    $htmlFilas = "";
    if (count($productos) > 0) {
        foreach ($productos as $p) {
            $stockClass = $p['stock'] < 5 ? 'text-danger fw-bold' : '';
            $img = $p['imagen_url'] ? "<img src='../{$p['imagen_url']}' width='40' height='40' class='border' style='object-fit:cover;'>" : "<span class='text-muted small'>--</span>";
            $cat = htmlspecialchars($p['cat_nom'] ?? 'Sin cat');
            $art = htmlspecialchars($p['art_nom'] ?? 'N/A');
            $nom = htmlspecialchars($p['nombre']);
            $precio = number_format($p['precio'], 2);

            if ($p['activo'] == 1) {
                $estadoBadge = "<span class='badge bg-success rounded-0'>ACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Desactivar este producto?";
            } else {
                $estadoBadge = "<span class='badge bg-secondary rounded-0'>INACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-success border-0' title='Activar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Reactivar este producto?";
            }

            $htmlFilas .= "
            <tr>
                <td class='ps-4'>{$img}</td>
                <td class='fw-bold'>{$nom}</td>
                <td>{$estadoBadge}</td>
                <td>{$art}</td>
                <td>\${$precio}</td>
                <td class='{$stockClass}'>{$p['stock']}</td>
                <td class='text-end pe-4'>
                    <a href='productos.php?view=editar&id={$p['id']}' class='btn btn-sm btn-outline-dark border-0'><i class='bi bi-pencil-square'></i></a>
                    
                    <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirmMsg');\">
                        <input type='hidden' name='accion' value='cambiar_estado'>
                        <input type='hidden' name='id_prod' value='{$p['id']}'>
                        <input type='hidden' name='estado_actual' value='{$p['activo']}'>
                        <input type='hidden' name='nombre_prod' value='{$nom}'>
                        $btnAccion
                    </form>
                </td>
            </tr>";
        }
    } else {
        $htmlFilas = "<tr><td colspan='7' class='text-center py-5 text-muted'>No se encontraron productos.</td></tr>";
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
    $prod_id = $_POST['id_prod'];
    $nuevo_estado = ($_POST['estado_actual'] == 1) ? 0 : 1;
    $accion_txt = ($nuevo_estado == 1) ? "ACTIVAR" : "DESACTIVAR";
    
    $pdo->prepare("UPDATE productos SET activo = ? WHERE id = ?")->execute([$nuevo_estado, $prod_id]);
    $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'ESTADO_PRODUCTO', ?)")
        ->execute([$usuario_id, "Cambió estado a $accion_txt: {$_POST['nombre_prod']}"]);

    header("Location: productos.php?msg=estado_cambiado");
    exit;
}

if (isset($_GET['hacer_principal'])) {
    $galeria_id = $_GET['hacer_principal'];
    $prod_id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT imagen_url FROM imagenes_producto WHERE id = ?");
    $stmt->execute([$galeria_id]);
    $img_data = $stmt->fetch();

    if ($img_data) {
        $pdo->prepare("UPDATE productos SET imagen_url = ? WHERE id = ?")
            ->execute([$img_data['imagen_url'], $prod_id]);

        $pdo->prepare("DELETE FROM imagenes_producto WHERE id = ?")
            ->execute([$galeria_id]);
            
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'IMG_PRINCIPAL', ?)")
            ->execute([$usuario_id, "Promovió imagen galería a portada. ID Prod: $prod_id"]);
    }
    header("Location: productos.php?view=editar&id=$prod_id&msg=portada_ok");
    exit;
}

if (isset($_GET['borrar_foto'])) {
    $foto_id = $_GET['borrar_foto'];
    $prod_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT imagen_url FROM imagenes_producto WHERE id = ?");
    $stmt->execute([$foto_id]);
    $foto = $stmt->fetch();
    
    if ($foto) {
        if (file_exists("../" . $foto['imagen_url'])) unlink("../" . $foto['imagen_url']);
        $pdo->prepare("DELETE FROM imagenes_producto WHERE id = ?")->execute([$foto_id]);
        
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'ELIMINAR_FOTO', ?)")
            ->execute([$usuario_id, "Borró foto ID $foto_id del producto $prod_id"]);
    }
    header("Location: productos.php?view=editar&id=$prod_id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion_guardar'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria_id'];
    $artista = $_POST['artista_id'];
    $descripcion = $_POST['descripcion'];
    
    $img_principal = $_POST['imagen_actual_principal'] ?? '';
    if (isset($_FILES['imagen_principal']) && $_FILES['imagen_principal']['error'] == 0) {
        $ext = pathinfo($_FILES['imagen_principal']['name'], PATHINFO_EXTENSION);
        $name_main = "main_" . time() . "_" . uniqid() . "." . $ext;
        $target = "../uploads/productos/" . $name_main;
        
        if (!is_dir("../uploads/productos")) mkdir("../uploads/productos", 0755, true);
        
        if (move_uploaded_file($_FILES['imagen_principal']['tmp_name'], $target)) {
            if($img_principal && file_exists("../".$img_principal)) unlink("../".$img_principal);
            $img_principal = "uploads/productos/" . $name_main;
        }
    }
    if ($view == 'crear') {
        $sql = "INSERT INTO productos (nombre, precio, stock, categoria_id, artista_id, descripcion, imagen_url, activo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
        $pdo->prepare($sql)->execute([$nombre, $precio, $stock, $categoria, $artista, $descripcion, $img_principal]);
        $id_producto = $pdo->lastInsertId();
        $msg_redirect = "creado";
        
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_PRODUCTO', ?)")
            ->execute([$usuario_id, "Creó: $nombre"]);
            
    } else {
        $sql = "UPDATE productos SET nombre=?, precio=?, stock=?, categoria_id=?, artista_id=?, descripcion=?, imagen_url=? WHERE id=?";
        $pdo->prepare($sql)->execute([$nombre, $precio, $stock, $categoria, $artista, $descripcion, $img_principal, $id]);
        $id_producto = $id;
        $msg_redirect = "editado";
        
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'EDITAR_PRODUCTO', ?)")
            ->execute([$usuario_id, "Editó ID $id: $nombre"]);
    }

    if (!empty($_FILES['galeria']['name'][0])) {
        $total = count($_FILES['galeria']['name']);
        for ($i = 0; $i < $total; $i++) {
            if ($_FILES['galeria']['error'][$i] == 0) {
                $ext = pathinfo($_FILES['galeria']['name'][$i], PATHINFO_EXTENSION);
                $new_name = "gal_" . $id_producto . "_" . uniqid() . "." . $ext;
                $destino = "../uploads/productos/" . $new_name;
                
                if (move_uploaded_file($_FILES['galeria']['tmp_name'][$i], $destino)) {
                    $pdo->prepare("INSERT INTO imagenes_producto (producto_id, imagen_url) VALUES (?, ?)")
                        ->execute([$id_producto, "uploads/productos/" . $new_name]);
                }
            }
        }
    }
    
    header("Location: productos.php?msg=$msg_redirect");
    exit;
}
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">GESTIÓN DE PRODUCTOS</h2>
        <?php if ($view == 'lista'): ?>
            <a href="productos.php?view=crear" class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-plus-lg"></i> AGREGAR PRODUCTO
            </a>
        <?php else: ?>
            <a href="productos.php" class="btn btn-secondary rounded-0 px-4">
                <i class="bi bi-arrow-left"></i> VOLVER AL INVENTARIO
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-dark rounded-0 mb-4 text-center">
            <?php 
                if ($_GET['msg']=='creado') echo "Producto creado correctamente."; 
                if ($_GET['msg']=='editado') echo "Producto actualizado."; 
                if ($_GET['msg']=='estado_cambiado') echo "Estado del producto actualizado."; 
                if ($_GET['msg']=='portada_ok') echo "¡Imagen de portada actualizada!";
            ?>
        </div>
    <?php endif; ?>

    <?php 
    if ($view == 'crear' || $view == 'editar'): 
        $prod_actual = null;
        $galeria_actual = [];
        if ($view == 'editar' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            $prod_actual = $stmt->fetch();
            $stmt_img = $pdo->prepare("SELECT * FROM imagenes_producto WHERE producto_id = ?");
            $stmt_img->execute([$id]);
            $galeria_actual = $stmt_img->fetchAll();
        }
        $cats = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
        $arts = $pdo->query("SELECT * FROM artistas ORDER BY nombre")->fetchAll();
    ?>
        <div class="card border-0 shadow-sm rounded-0">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="m-0 fw-bold"><?= $view == 'crear' ? 'NUEVO PRODUCTO' : 'EDITANDO: ' . htmlspecialchars($prod_actual['nombre']) ?></h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="accion_guardar" value="1">
                    
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="fw-bold small">NOMBRE DEL PRODUCTO</label>
                                <input type="text" name="nombre" class="form-control rounded-0" value="<?= $prod_actual['nombre'] ?? '' ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">PRECIO</label>
                                    <input type="number" step="0.01" name="precio" class="form-control rounded-0" value="<?= $prod_actual['precio'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">STOCK</label>
                                    <input type="number" name="stock" class="form-control rounded-0" value="<?= $prod_actual['stock'] ?? '' ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">CATEGORÍA</label>
                                    <select name="categoria_id" class="form-select rounded-0">
                                        <?php foreach($cats as $c): ?>
                                            <option value="<?= $c['id'] ?>" <?= ($prod_actual && $prod_actual['categoria_id'] == $c['id']) ? 'selected' : '' ?>><?= $c['nombre'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">ARTISTA</label>
                                    <select name="artista_id" class="form-select rounded-0">
                                        <option value="">(Ninguno)</option>
                                        <?php foreach($arts as $a): ?>
                                            <option value="<?= $a['id'] ?>" <?= ($prod_actual && $prod_actual['artista_id'] == $a['id']) ? 'selected' : '' ?>><?= $a['nombre'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small">DESCRIPCIÓN</label>
                                <textarea name="descripcion" rows="5" class="form-control rounded-0"><?= $prod_actual['descripcion'] ?? '' ?></textarea>
                            </div>
                        </div>

                        <div class="col-lg-4 border-start">
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold small">IMAGEN PRINCIPAL (PORTADA)</label>
                                <input type="hidden" name="imagen_actual_principal" value="<?= $prod_actual['imagen_url'] ?? '' ?>">
                                <input type="file" name="imagen_principal" class="form-control rounded-0 border-dark mb-2">
                                
                                <?php if (isset($prod_actual['imagen_url']) && $prod_actual['imagen_url']): ?>
                                    <div class="border border-dark p-1 bg-light text-center">
                                        <img src="../<?= $prod_actual['imagen_url'] ?>" class="img-fluid" style="height: 150px; object-fit: contain;">
                                        <small class="d-block text-muted mt-1">Portada Actual</small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3 p-3 bg-light border border-secondary">
                                <label class="form-label fw-bold small mb-1">GALERÍA ADICIONAL</label>
                                <small class="d-block text-muted mb-2" style="font-size: 0.75rem;">Sube varias fotos o selecciona una para hacerla Portada.</small>
                                <input type="file" name="galeria[]" multiple class="form-control form-control-sm rounded-0 border-dark mb-2">
                                
                                <?php if (!empty($galeria_actual)): ?>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <?php foreach($galeria_actual as $foto): ?>
                                            <div class="position-relative d-inline-block border border-secondary bg-white p-1">
                                                <img src="../<?= $foto['imagen_url'] ?>" style="width: 60px; height: 60px; object-fit: cover;">
                                                
                                                <div class="position-absolute top-0 end-0 d-flex flex-column">
                                                    
                                                    <a href="productos.php?view=editar&id=<?= $id ?>&borrar_foto=<?= $foto['id'] ?>" 
                                                       class="btn btn-danger p-0 rounded-0 d-flex align-items-center justify-content-center mb-1" 
                                                       style="width: 20px; height: 20px; font-size: 12px; line-height: 1;"
                                                       title="Borrar Foto"
                                                       onclick="return confirm('¿Eliminar esta foto?')">&times;</a>
                                                    
                                                    <a href="productos.php?view=editar&id=<?= $id ?>&hacer_principal=<?= $foto['id'] ?>" 
                                                       class="btn btn-warning p-0 rounded-0 d-flex align-items-center justify-content-center border border-dark" 
                                                       style="width: 20px; height: 20px; font-size: 10px;"
                                                       title="Usar como Portada"
                                                       onclick="return confirm('¿Usar esta imagen como portada del producto?')"><i class="bi bi-star-fill"></i></a>
                                                </div>

                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <button class="btn btn-black w-100 rounded-0 fw-bold py-3 text-uppercase" style="background:black; color:white;">GUARDAR CAMBIOS</button>
                </form>
            </div>
        </div>

    <?php 
    else: 
    ?>
        <div class="mb-4">
            <div class="d-flex gap-2 position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="inputBuscar" class="form-control rounded-0 ps-5 border-dark" 
                       placeholder="Buscar por Nombre, Artista o Categoría..." autocomplete="off">
            </div>
        </div>

        <div class="table-responsive bg-white border shadow-sm" style="min-height: 300px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-black text-white text-uppercase small">
                    <tr>
                        <th class="ps-4">Portada</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Artista</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th class="text-end pe-4">Acciones</th>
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
                fetch(`productos.php?ajax_search=1&buscar=${encodeURIComponent(termino)}&pagina=${pagina}`)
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

<?php 
require_once 'includes/footer_admin.php'; 
ob_end_flush(); 
?>