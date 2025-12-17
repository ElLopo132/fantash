<?php
ob_start();
require_once 'includes/header_admin.php';

$tipo = $_GET['tipo'] ?? 'ventas_diarias';
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fin = $_GET['fin'] ?? date('Y-m-d');

$cols = [];     
$data = [];     
$titulo = "";   
$total_kpi = 0; 
$count_kpi = 0; 

try {
    switch ($tipo) {
        case 'ventas_diarias':
            $titulo = "Historial de Ventas (Diario)";
            $cols = ['FECHA', 'PEDIDOS', 'TOTAL VENDIDO'];
            $sql = "SELECT DATE(fecha_orden) as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE estado != 'Cancelado' AND fecha_orden BETWEEN ? AND ? 
                    GROUP BY c1 ORDER BY c1 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'ventas_mensuales':
            $titulo = "Crecimiento Mensual";
            $cols = ['MES', 'PEDIDOS', 'INGRESOS'];
            $sql = "SELECT DATE_FORMAT(fecha_orden, '%Y-%m') as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE estado != 'Cancelado' GROUP BY c1 ORDER BY c1 DESC LIMIT 12";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll();
            break;

        case 'pedidos_status':
            $titulo = "Estatus de Pedidos";
            $cols = ['ESTADO', 'CANTIDAD', 'VALOR ACUMULADO'];
            $sql = "SELECT estado as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE fecha_orden BETWEEN ? AND ? GROUP BY c1 ORDER BY c2 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'top_productos':
            $titulo = "Productos Más Vendidos";
            $cols = ['PRODUCTO', 'UNIDADES', 'INGRESOS'];
            $sql = "SELECT p.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id JOIN productos p ON d.producto_id=p.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY p.id ORDER BY c2 DESC LIMIT 50";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'ventas_artista':
            $titulo = "Ventas por Artista";
            $cols = ['ARTISTA', 'ITEMS VENDIDOS', 'TOTAL GENERADO'];
            $sql = "SELECT a.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id JOIN productos p ON d.producto_id=p.id JOIN artistas a ON p.artista_id=a.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY a.id ORDER BY c3 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'productos_hueso':
            $titulo = "Productos Sin Ventas (Hueso)";
            $cols = ['PRODUCTO', 'CATEGORÍA', 'STOCK PARADO'];
            $sql = "SELECT p.nombre as c1, c.nombre as c2, p.stock as c3
                    FROM productos p JOIN categorias c ON p.categoria_id=c.id
                    WHERE p.activo=1 AND p.id NOT IN (
                        SELECT DISTINCT d.producto_id FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id WHERE o.fecha_orden BETWEEN ? AND ?
                    ) ORDER BY p.stock DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'ventas_categoria':
            $titulo = "Ventas por Categoría";
            $cols = ['CATEGORÍA', 'ITEMS VENDIDOS', 'TOTAL'];
            $sql = "SELECT c.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id = o.id JOIN productos p ON d.producto_id = p.id JOIN categorias c ON p.categoria_id = c.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY c.id ORDER BY c3 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;

        case 'mejores_clientes':
            $titulo = "Top Clientes (Gasto)";
            $cols = ['CLIENTE', 'EMAIL', 'TOTAL GASTADO'];
            $sql = "SELECT u.nombre as c1, u.email as c2, SUM(o.total) as c3
                    FROM ordenes o JOIN usuarios u ON o.usuario_id=u.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY u.id ORDER BY c3 DESC LIMIT 50";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll();
            break;
            
        case 'stock':
            $titulo = "Inventario Actual";
            $cols = ['PRODUCTO', 'PRECIO', 'STOCK'];
            $sql = "SELECT nombre as c1, precio as c2, stock as c3 
                    FROM productos WHERE activo=1 ORDER BY stock ASC";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll();
            break;

        case 'stock_bajo':
            $titulo = "Alerta Stock Bajo (< 5)";
            $cols = ['PRODUCTO', 'ARTISTA', 'STOCK ACTUAL'];
            $sql = "SELECT p.nombre as c1, a.nombre as c2, p.stock as c3 
                    FROM productos p LEFT JOIN artistas a ON p.artista_id=a.id 
                    WHERE p.activo=1 AND p.stock < 5 ORDER BY p.stock ASC";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll();
            break;
    }

    foreach($data as $d) {
        if(is_numeric($d['c2']) && $tipo != 'stock') $count_kpi += $d['c2'];
        
        if(isset($d['c3']) && is_numeric($d['c3'])) {
            if ($tipo != 'stock' && $tipo != 'stock_bajo' && $tipo != 'productos_hueso') {
                $total_kpi += $d['c3']; 
            } else {
                if($tipo == 'productos_hueso') $count_kpi += $d['c3']; 
            }
        }
    }
    if ($tipo == 'stock' || $tipo == 'stock_bajo' || $tipo == 'mejores_clientes') $count_kpi = count($data);

} catch (Exception $e) { $error = "Error DB"; }


if (isset($_POST['exportar_excel'])) {
    ob_clean();
    $filename = "Reporte_Fanstash_" . date('Y-m-d_Hi') . ".xls";
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=$filename");
    header("Pragma: no-cache"); 
    header("Expires: 0");

    echo "
    <html xmlns:x='urn:schemas-microsoft-com:office:excel'>
    <head>
        <meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
        <style>
            th { background-color: #000000; color: #ffffff; font-weight: bold; border: 1px solid #000; padding: 10px; }
            td { border: 1px solid #cccccc; vertical-align: middle; padding: 5px; }
            .money { mso-number-format:'\#\,\#\#0\.00'; }
            .text { mso-number-format:'\@'; } 
            .header { font-size: 14pt; font-weight: bold; background-color: #f4f4f4; text-align: center; border: 1px solid #000; }
        </style>
    </head>
    <body>
        <table>
            <tr><td colspan='3' class='header'>REPORTE: ".strtoupper($titulo)."</td></tr>
            <tr><td colspan='3' style='text-align:center;'>Generado: ".date('d/m/Y H:i')."</td></tr>
            <tr><td colspan='3' style='text-align:center;'>Filtro: ".date('d/m/Y', strtotime($inicio))." al ".date('d/m/Y', strtotime($fin))."</td></tr>
            <tr></tr>
            <tr>";
                foreach($cols as $c) echo "<th>$c</th>"; 
    echo "  </tr>";

    foreach($data as $row) {
        echo "<tr>";
        echo "<td>".mb_convert_encoding($row['c1'], 'ISO-8859-1', 'UTF-8')."</td>";
        
        echo "<td>";
        if ($tipo == 'stock') {
            echo '$'.number_format((float)$row['c2'], 2);
        } elseif ($tipo == 'stock_bajo' || $tipo == 'mejores_clientes') {
            echo mb_convert_encoding($row['c2'], 'ISO-8859-1', 'UTF-8'); 
        } else {
            echo number_format((float)$row['c2']); 
        }
        echo "</td>";

        if(isset($row['c3'])) {
            $val = $row['c3'];
            if($tipo=='stock' || $tipo=='stock_bajo' || $tipo=='productos_hueso') echo "<td>$val</td>";
            else echo "<td class='money'>$val</td>";
        }
        echo "</tr>";
    }
    echo "</table></body></html>";
    exit;
}
?>

<style>
    .sticky-filters {
        position: relative;
        z-index: 0;
    }
    
    @media (min-width: 992px) {
        .sticky-filters {
            position: sticky;
            top: 20px;
            z-index: 100;
        }
    }
</style>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <div>
            <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">CENTRO DE REPORTES</h2>
            <small class="text-muted">Estadísticas e Inteligencia de Negocios</small>
        </div>
        
        <?php if(!empty($data)): ?>
        <div class="btn-group">
            <a href="exportar.php?formato=csv&tipo=<?= $tipo ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>" class="btn btn-outline-dark rounded-0 fw-bold">
                <i class="bi bi-filetype-csv"></i> CSV
            </a>
            <a href="exportar.php?formato=pdf&tipo=<?= $tipo ?>&inicio=<?= $inicio ?>&fin=<?= $fin ?>" target="_blank" class="btn btn-outline-dark rounded-0 fw-bold">
                <i class="bi bi-filetype-pdf"></i> PDF
            </a>
            <form method="POST" target="_blank" class="d-inline">
                <button type="submit" name="exportar_excel" class="btn btn-success rounded-0 fw-bold">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> EXCEL
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm rounded-0 bg-white sticky-filters">
                <div class="card-header bg-black text-white py-3 rounded-0">
                    <h5 class="m-0 fw-bold small"><i class="bi bi-funnel me-2"></i>CONFIGURACIÓN</h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET">
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1">TIPO DE REPORTE</label>
                            <select name="tipo" class="form-select rounded-0 border-dark shadow-none" onchange="this.form.submit()">
                                <optgroup label="Ventas y Finanzas">
                                    <option value="ventas_diarias" <?= $tipo=='ventas_diarias'?'selected':'' ?>>Historial Diario</option>
                                    <option value="ventas_mensuales" <?= $tipo=='ventas_mensuales'?'selected':'' ?>>Historial Mensual</option>
                                    <option value="pedidos_status" <?= $tipo=='pedidos_status'?'selected':'' ?>>Pedidos por Estatus</option>
                                </optgroup>
                                <optgroup label="Productos">
                                    <option value="top_productos" <?= $tipo=='top_productos'?'selected':'' ?>>Más Vendidos</option>
                                    <option value="ventas_artista" <?= $tipo=='ventas_artista'?'selected':'' ?>>Por Artista</option>
                                    <option value="ventas_categoria" <?= $tipo=='ventas_categoria'?'selected':'' ?>>Por Categoría</option>
                                    <option value="productos_hueso" <?= $tipo=='productos_hueso'?'selected':'' ?>>Sin Movimiento (Hueso)</option>
                                </optgroup>
                                <optgroup label="Inventario">
                                    <option value="stock" <?= $tipo=='stock'?'selected':'' ?>>Inventario Completo</option>
                                    <option value="stock_bajo" <?= $tipo=='stock_bajo'?'selected':'' ?>>Alerta Stock Bajo</option>
                                </optgroup>
                                <optgroup label="Clientes">
                                    <option value="mejores_clientes" <?= $tipo=='mejores_clientes'?'selected':'' ?>>Mejores Clientes</option>
                                </optgroup>
                            </select>
                        </div>

                        <?php if(!in_array($tipo, ['ventas_mensuales', 'stock', 'stock_bajo'])): ?>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1">FECHA INICIO</label>
                            <input type="date" name="inicio" value="<?= $inicio ?>" class="form-control rounded-0 border-dark shadow-none">
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-1">FECHA FIN</label>
                            <input type="date" name="fin" value="<?= $fin ?>" class="form-control rounded-0 border-dark shadow-none">
                        </div>
                        <button class="btn btn-dark w-100 rounded-0 fw-bold py-2">ACTUALIZAR DATOS</button>
                        <?php else: ?>
                            <div class="alert alert-secondary rounded-0 small text-center mb-0">
                                Este reporte utiliza datos históricos completos.
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            
            <?php if(!empty($data)): ?>
            <div class="row mb-4 g-3">
                <div class="col-md-6">
                    <div class="p-4 bg-white border border-dark shadow-sm h-100 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block">Registros / Cantidad</small>
                            <span class="display-5 fw-bold text-dark"><?= number_format($count_kpi) ?></span>
                        </div>
                        <i class="bi bi-clipboard-data fs-1 text-secondary opacity-25"></i>
                    </div>
                </div>
                <?php if($total_kpi > 0): ?>
                <div class="col-md-6">
                    <div class="p-4 bg-black text-white shadow-sm h-100 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 text-uppercase fw-bold d-block">Monto Total</small>
                            <span class="display-5 fw-bold font-monospace">$<?= number_format($total_kpi, 2) ?></span>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-white opacity-25"></i>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-uppercase" style="font-family:'Oswald'"><?= $titulo ?></h5>
                    <span class="badge bg-light text-dark border rounded-0"><?= count($data) ?> filas</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="bg-black text-white text-uppercase small">
                                <tr>
                                    <th class="py-3 ps-4"><?= $cols[0] ?></th>
                                    <th class="py-3"><?= $cols[1] ?></th>
                                    <th class="py-3 pe-4 text-end"><?= $cols[2] ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data)): ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted">No se encontraron resultados.</td></tr>
                                <?php else: ?>
                                    <?php foreach($data as $row): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= $row['c1'] ?></td>
                                        
                                        <td>
                                            <?php 
                                            if ($tipo == 'stock') {
                                                echo '$'.number_format((float)$row['c2'], 2); // Precio
                                            } elseif ($tipo == 'stock_bajo' || $tipo == 'mejores_clientes') {
                                                echo $row['c2']; // Texto
                                            } else {
                                                echo number_format((float)$row['c2']); // Cantidad
                                            }
                                            ?>
                                        </td>

                                        <td class="pe-4 text-end font-monospace">
                                            <?php 
                                            if(isset($row['c3'])) {
                                                if($tipo == 'stock' || $tipo == 'stock_bajo' || $tipo == 'productos_hueso') {
                                                    echo '<span class="badge bg-danger rounded-0">'.$row['c3'].'</span>';
                                                } else {
                                                    echo '$'.number_format((float)$row['c3'], 2);
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        
        </div>
    </div>
</div>

<?php 
require_once 'includes/footer_admin.php'; 
ob_end_flush(); 
?>