 <?php

require_once '../includes/db_connect.php'; 


$tipo = $_GET['tipo'] ?? 'ventas_diarias';
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fin = $_GET['fin'] ?? date('Y-m-d');
$formato = $_GET['formato'] ?? 'csv';

$cols = [];
$data = [];
$titulo = "";
$total_final = 0;
try {
    switch ($tipo) {
        case 'ventas_diarias':
            $titulo = "Historial de Ventas (Diario)";
            $cols = ['FECHA', 'PEDIDOS', 'TOTAL'];
            $sql = "SELECT DATE(fecha_orden) as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE estado != 'Cancelado' AND fecha_orden BETWEEN ? AND ? 
                    GROUP BY c1 ORDER BY c1 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'ventas_mensuales':
            $titulo = "Crecimiento Mensual";
            $cols = ['MES', 'PEDIDOS', 'INGRESOS'];
            $sql = "SELECT DATE_FORMAT(fecha_orden, '%Y-%m') as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE estado != 'Cancelado' GROUP BY c1 ORDER BY c1 DESC LIMIT 12";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'pedidos_status':
            $titulo = "Estatus de Pedidos";
            $cols = ['ESTADO', 'CANTIDAD', 'VALOR'];
            $sql = "SELECT estado as c1, COUNT(*) as c2, SUM(total) as c3 
                    FROM ordenes WHERE fecha_orden BETWEEN ? AND ? GROUP BY c1 ORDER BY c2 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'top_productos':
            $titulo = "Productos Mas Vendidos";
            $cols = ['PRODUCTO', 'UNIDADES', 'INGRESOS'];
            $sql = "SELECT p.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id JOIN productos p ON d.producto_id=p.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY p.id ORDER BY c2 DESC LIMIT 50";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'ventas_artista':
            $titulo = "Ventas por Artista";
            $cols = ['ARTISTA', 'ITEMS VENDIDOS', 'TOTAL'];
            $sql = "SELECT a.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id JOIN productos p ON d.producto_id=p.id JOIN artistas a ON p.artista_id=a.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY a.id ORDER BY c3 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'productos_hueso':
            $titulo = "Productos Sin Ventas";
            $cols = ['PRODUCTO', 'CATEGORIA', 'STOCK PARADO'];
            $sql = "SELECT p.nombre as c1, c.nombre as c2, p.stock as c3
                    FROM productos p JOIN categorias c ON p.categoria_id=c.id
                    WHERE p.activo=1 AND p.id NOT IN (
                        SELECT DISTINCT d.producto_id FROM detalle_orden d JOIN ordenes o ON d.orden_id=o.id WHERE o.fecha_orden BETWEEN ? AND ?
                    ) ORDER BY p.stock DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'ventas_categoria':
            $titulo = "Ventas por Categoria";
            $cols = ['CATEGORIA', 'ITEMS VENDIDOS', 'TOTAL'];
            $sql = "SELECT c.nombre as c1, SUM(d.cantidad) as c2, SUM(d.cantidad * d.precio_unitario) as c3
                    FROM detalle_orden d JOIN ordenes o ON d.orden_id = o.id JOIN productos p ON d.producto_id = p.id JOIN categorias c ON p.categoria_id = c.id
                    WHERE o.estado != 'Cancelado' AND o.fecha_orden BETWEEN ? AND ?
                    GROUP BY c.id ORDER BY c3 DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$inicio, "$fin 23:59:59"]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'stock':
            $titulo = "Inventario Actual";
            $cols = ['PRODUCTO', 'PRECIO', 'STOCK'];
            $sql = "SELECT nombre as c1, precio as c2, stock as c3 
                    FROM productos WHERE activo=1 ORDER BY stock ASC";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'stock_bajo':
            $titulo = "Alerta Stock Bajo";
            $cols = ['PRODUCTO', 'ARTISTA', 'STOCK ACTUAL'];
            $sql = "SELECT p.nombre as c1, a.nombre as c2, p.stock as c3 
                    FROM productos p LEFT JOIN artistas a ON p.artista_id=a.id 
                    WHERE p.activo=1 AND p.stock < 5 ORDER BY p.stock ASC";
            $stmt = $pdo->query($sql);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
    }

    foreach($data as $d) {
        if(isset($d['c3']) && is_numeric($d['c3']) && $tipo != 'stock' && $tipo != 'stock_bajo' && $tipo != 'productos_hueso') {
            $total_final += $d['c3'];
        }
    }

} catch (Exception $e) { die("Error SQL: " . $e->getMessage()); }

if ($formato == 'csv') {
    $filename = "Reporte_" . $tipo . "_" . date('Ymd') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); 
    fputcsv($output, $cols);
    foreach ($data as $row) { fputcsv($output, $row); }
    fclose($output);
    exit;
}

if ($formato == 'pdf') {
    require('fpdf/fpdf.php'); 

    class PDF extends FPDF {
        function Header() {
            if(file_exists('../img/Logo.png')) {
                $this->Image('../img/Logo.png', 10, 10, 25);
            }
            
            $this->SetFont('Arial', 'B', 16);
            $this->Cell(0, 10, 'FANSTASH', 0, 1, 'C');
            
            $this->SetFont('Arial', '', 10);
            $this->SetTextColor(100, 100, 100);
            $this->Cell(0, 5, 'REPORTE ADMINISTRATIVO', 0, 1, 'C');
            
            $this->SetDrawColor(0, 0, 0);
            $this->SetLineWidth(0.5);
            $this->Line(10, 28, 200, 28);
            $this->Ln(15);
        }

        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(128);
            $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb} - Generado el ' . date('d/m/Y H:i'), 0, 0, 'C');
        }

        function s($txt) {
            return mb_convert_encoding($txt, 'ISO-8859-1', 'UTF-8');
        }
    }

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(true, 20);

    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, $pdf->s(strtoupper($titulo)), 0, 1, 'L');

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(80, 80, 80);
    if($tipo != 'stock' && $tipo != 'stock_bajo') {
        $pdf->Cell(0, 5, "Periodo: " . date('d/m/Y', strtotime($inicio)) . " al " . date('d/m/Y', strtotime($fin)), 0, 1, 'L');
    } else {
        $pdf->Cell(0, 5, "Estado actual del inventario", 0, 1, 'L');
    }
    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(20, 20, 20); 
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetLineWidth(0.2);

    $w = array(90, 45, 45);

    for($i=0; $i<count($cols); $i++) {
        $pdf->Cell($w[$i], 9, $pdf->s($cols[$i]), 1, 0, 'C', true);
    }
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(0, 0, 0);
    $fill = false; 

    foreach($data as $row) {
        $pdf->SetFillColor(240, 240, 240); 
        $pdf->Cell($w[0], 8, $pdf->s($row['c1']), 1, 0, 'L', $fill);
        $c2 = $row['c2'];
        if(is_numeric($c2) && $tipo != 'stock_bajo' && $tipo != 'mejores_clientes') {
            $c2 = number_format($c2);
        }
        if($tipo == 'stock') { 
            $c2 = '$' . number_format($row['c2'], 2);
        }
        $pdf->Cell($w[1], 8, $pdf->s($c2), 1, 0, 'C', $fill);

        $c3 = $row['c3'] ?? '-';
        if(is_numeric($c3) && $tipo != 'stock' && $tipo != 'stock_bajo' && $tipo != 'productos_hueso') {
            $c3 = '$' . number_format($c3, 2);
        }
        $pdf->Cell($w[2], 8, $c3, 1, 0, 'R', $fill);

        $pdf->Ln();
        $fill = !$fill; 
    }

    if ($total_final > 0) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell($w[0] + $w[1], 10, 'TOTAL GENERAL', 1, 0, 'R');
        $pdf->Cell($w[2], 10, '$' . number_format($total_final, 2), 1, 1, 'R', true); 
    }

    $pdf->Output('I', 'Reporte_Fanstash.pdf');
    exit;
}
?>