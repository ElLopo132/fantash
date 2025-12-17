<?php
ob_start();
require_once 'includes/header_admin.php';

$usuario_id = $_SESSION['usuario_id'] ?? 1;

function renderizarContenido($pdo, $busqueda, $paginaActual) {
    $por_pagina = 10;
    $inicio = ($paginaActual - 1) * $por_pagina;

    $sqlCount = "SELECT COUNT(*) FROM cupones WHERE codigo LIKE :b";
    $stmtC = $pdo->prepare($sqlCount);
    $stmtC->execute([':b' => "%$busqueda%"]);
    $total_resultados = $stmtC->fetchColumn();
    $total_paginas = ceil($total_resultados / $por_pagina);

    $sql = "SELECT * FROM cupones 
            WHERE codigo LIKE :b 
            ORDER BY fecha_expira DESC LIMIT $inicio, $por_pagina";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busqueda%"]);
    $cupones = $stmt->fetchAll();

    $htmlFilas = "";
    if (count($cupones) > 0) {
        foreach ($cupones as $c) {
            $codigo = htmlspecialchars($c['codigo']);
            $tipoStr = $c['tipo'] == 'porcentaje' ? intval($c['valor']).'%' : '$'.number_format($c['valor'], 2);
            $fecha = date('d/m/Y', strtotime($c['fecha_expira']));
            
            $hoy = date('Y-m-d');
            $vencido = ($c['fecha_expira'] < $hoy);

            if ($c['activo'] == 0) {
                $estadoBadge = "<span class='badge bg-secondary rounded-0'>INACTIVO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-success border-0' title='Activar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Reactivar este cupón?";
                $rowClass = "text-muted opacity-75"; 
            } elseif ($vencido) {
                $estadoBadge = "<span class='badge bg-danger rounded-0'>VENCIDO</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Desactivar este cupón?";
                $rowClass = "";
            } else {
                $estadoBadge = "<span class='badge bg-success rounded-0'>VIGENTE</span>";
                $btnAccion = "<button class='btn btn-sm btn-outline-danger border-0' title='Desactivar'><i class='bi bi-power'></i></button>";
                $confirmMsg = "¿Desactivar este cupón?";
                $rowClass = "fw-bold";
            }

            $htmlFilas .= "
            <tr class='{$rowClass}'>
                <td class='ps-4'>{$codigo}</td>
                <td>{$tipoStr}</td>
                <td>{$fecha}</td>
                <td>{$estadoBadge}</td>
                <td class='text-end pe-4'>
                    <a href='cupones.php?view=editar&id={$c['id']}' class='btn btn-sm btn-outline-dark border-0'><i class='bi bi-pencil-square'></i></a>
                    
                    <form method='POST' class='d-inline' onsubmit=\"return confirm('$confirmMsg');\">
                        <input type='hidden' name='accion' value='cambiar_estado'>
                        <input type='hidden' name='id_cup' value='{$c['id']}'>
                        <input type='hidden' name='estado_actual' value='{$c['activo']}'>
                        <input type='hidden' name='codigo_cup' value='{$codigo}'>
                        $btnAccion
                    </form>
                </td>
            </tr>";
        }
    } else {
        $htmlFilas = "<tr><td colspan='5' class='text-center py-5 text-muted'>No se encontraron cupones.</td></tr>";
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
    $cup_id = $_POST['id_cup'];
    $estado_actual = $_POST['estado_actual'];
    $cod_cup = $_POST['codigo_cup'];
    
    $nuevo_estado = ($estado_actual == 1) ? 0 : 1;
    $accion_txt = ($nuevo_estado == 1) ? "ACTIVAR" : "DESACTIVAR";
    
    $pdo->prepare("UPDATE cupones SET activo = ? WHERE id = ?")->execute([$nuevo_estado, $cup_id]);

    $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'ESTADO_CUPON', ?)")
        ->execute([$usuario_id, "Cambió estado a $accion_txt: $cod_cup"]);

    header("Location: cupones.php?msg=estado_cambiado");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion_guardar'])) {
    $codigo = strtoupper(trim($_POST['codigo'])); 
    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];
    $fecha = $_POST['fecha'];

    if ($view == 'crear') {
        $sql = "INSERT INTO cupones (codigo, tipo, valor, fecha_expira, activo) VALUES (?, ?, ?, ?, 1)";
        $pdo->prepare($sql)->execute([$codigo, $tipo, $valor, $fecha]);
        $msg_redirect = "creado";
        
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_CUPON', ?)")
            ->execute([$usuario_id, "Creó cupón: $codigo"]);
            
    } else {
        $sql = "UPDATE cupones SET codigo=?, tipo=?, valor=?, fecha_expira=? WHERE id=?";
        $pdo->prepare($sql)->execute([$codigo, $tipo, $valor, $fecha, $id]);
        $msg_redirect = "editado";

        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'EDITAR_CUPON', ?)")
            ->execute([$usuario_id, "Editó cupón ID $id ($codigo)"]);
    }

    header("Location: cupones.php?msg=$msg_redirect");
    exit;
}
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">GESTIÓN DE CUPONES</h2>
        
        <?php if ($view == 'lista'): ?>
            <a href="cupones.php?view=crear" class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-plus-lg"></i> NUEVO CUPÓN
            </a>
        <?php else: ?>
            <a href="cupones.php" class="btn btn-secondary rounded-0 px-4">
                <i class="bi bi-arrow-left"></i> VOLVER AL LISTADO
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-dark rounded-0 mb-4 text-center">
            <?php 
                if ($_GET['msg']=='creado') echo "Cupón creado correctamente."; 
                if ($_GET['msg']=='editado') echo "Cupón actualizado."; 
                if ($_GET['msg']=='estado_cambiado') echo "El estado del cupón ha cambiado."; 
            ?>
        </div>
    <?php endif; ?>


    <?php 
    if ($view == 'crear' || $view == 'editar'): 
        $cup_actual = null;
        if ($view == 'editar' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM cupones WHERE id = ?");
            $stmt->execute([$id]);
            $cup_actual = $stmt->fetch();
        }
    ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-0">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h5 class="m-0 fw-bold"><?= $view == 'crear' ? 'NUEVO CUPÓN' : 'EDITANDO: ' . htmlspecialchars($cup_actual['codigo']) ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <input type="hidden" name="accion_guardar" value="1">

                            <div class="mb-3">
                                <label class="fw-bold small">CÓDIGO (Ej: VERANO20)</label>
                                <input type="text" name="codigo" class="form-control rounded-0 text-uppercase" 
                                       value="<?= $cup_actual['codigo'] ?? '' ?>" placeholder="CÓDIGO..." required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">TIPO DE DESCUENTO</label>
                                    <select name="tipo" class="form-select rounded-0">
                                        <option value="porcentaje" <?= ($cup_actual && $cup_actual['tipo']=='porcentaje')?'selected':'' ?>>Porcentaje (%)</option>
                                        <option value="fijo" <?= ($cup_actual && $cup_actual['tipo']=='fijo')?'selected':'' ?>>Monto Fijo ($)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small">VALOR</label>
                                    <input type="number" step="0.01" name="valor" class="form-control rounded-0" 
                                           value="<?= $cup_actual['valor'] ?? '' ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold small">FECHA DE VENCIMIENTO</label>
                                <input type="date" name="fecha" class="form-control rounded-0" 
                                       value="<?= $cup_actual['fecha_expira'] ?? '' ?>" required>
                            </div>

                            <hr class="my-4">
                            <button class="btn btn-black w-100 rounded-0 fw-bold py-3 text-uppercase" style="background:black; color:white;">GUARDAR CUPÓN</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php 
    else: 
    ?>
    
        <div class="mb-4">
            <div class="d-flex gap-2 position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="inputBuscar" class="form-control rounded-0 ps-5 border-dark" 
                       placeholder="Buscar código..." autocomplete="off">
            </div>
        </div>

        <div class="table-responsive bg-white border shadow-sm" style="min-height: 200px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-black text-white text-uppercase small">
                    <tr>
                        <th class="ps-4">CÓDIGO</th>
                        <th>VALOR</th>
                        <th>VENCE</th>
                        <th>ESTADO</th>
                        <th class="text-end pe-4">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tablaBody">
                    </tbody>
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
                fetch(`cupones.php?ajax_search=1&buscar=${encodeURIComponent(termino)}&pagina=${pagina}`)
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