<?php
require_once 'includes/db_connect.php';
require_once 'includes/mp_credenciales.php'; 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['carrito'])) {
    header('Location: index.php');
    exit;
}

$uid = $_SESSION['usuario_id'];
$dir_id = $_POST['direccion_id'] ?? 0;

try {
    $pdo->beginTransaction();

    $stmtUser = $pdo->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
    $stmtUser->execute([$uid]);
    $user_real = $stmtUser->fetch();

    if (!$user_real) throw new Exception("Usuario no encontrado.");

    $ids = implode(',', array_keys($_SESSION['carrito']));
    $stmtP = $pdo->query("SELECT id, nombre, precio, stock, descripcion FROM productos WHERE id IN ($ids)");
    $productos_db = $stmtP->fetchAll();
    
    $subtotal = 0;
    $items_mp = []; 

    foreach ($productos_db as $p) {
        $cantidad = $_SESSION['carrito'][$p['id']];
        $subtotal += $p['precio'] * $cantidad;

        $desc = preg_replace('/[^a-zA-Z0-9 áéíóúÁÉÍÓÚñÑ.,-]/', '', substr($p['descripcion'], 0, 200));
        if(empty($desc)) $desc = "Producto FanStash";

        $items_mp[] = [
            "id" => (string)$p['id'],
            "title" => substr($p['nombre'], 0, 250),
            "description" => $desc,
            "picture_url" => "https://fanstash.alwaysdata.net/img/logo.png",
            "quantity" => (int)$cantidad,
            "currency_id" => "MXN", 
            "unit_price" => (float)$p['precio']
        ];
    }

    $descuento = 0;
    if (isset($_SESSION['cupon'])) {
        $c = $_SESSION['cupon'];
        if ($c['tipo'] == 'porcentaje') {
            $descuento = $subtotal * ($c['valor'] / 100);
        } else {
            $descuento = $c['valor'];
        }
        if ($descuento > $subtotal) $descuento = $subtotal;


        if ($descuento > 0) {
            $items_mp[] = [
                "id" => "DISCOUNT",
                "title" => "Descuento (" . $c['codigo'] . ")",
                "quantity" => 1,
                "currency_id" => "MXN",
                "unit_price" => (float)-$descuento 
            ];
        }
    }
    
    $subtotal_con_descuento = $subtotal - $descuento;

    $costo_envio = ($subtotal_con_descuento > 999) ? 0.00 : 150.00;
    
    if ($costo_envio > 0) {
        $items_mp[] = [
            "id" => "SHIP",
            "title" => "Costo de Envío",
            "quantity" => 1,
            "currency_id" => "MXN",
            "unit_price" => (float)$costo_envio
        ];
    }

    $total_final = $subtotal_con_descuento + $costo_envio;

    $stmtOrden = $pdo->prepare("INSERT INTO ordenes (usuario_id, direccion_id, total, descuento, estado) VALUES (?, ?, ?, ?, 'Pendiente_Pago')");
    $stmtOrden->execute([$uid, $dir_id, $total_final, $descuento]);
    $orden_id = $pdo->lastInsertId();
    $stmtDetalle = $pdo->prepare("INSERT INTO detalle_orden (orden_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    $stmtStock = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");

    foreach ($productos_db as $p) {
        $cantidad = $_SESSION['carrito'][$p['id']];
        $stmtDetalle->execute([$orden_id, $p['id'], $cantidad, $p['precio']]);
        $stmtStock->execute([$cantidad, $p['id']]);
    }

    $pdo->commit();
    $base_url = "https://fanstash.alwaysdata.net"; 
    
    $preference_data = [
        "items" => $items_mp,
        "payer" => [
            "name" => $user_real['nombre'],
            "email" => $user_real['email']
        ],
        "back_urls" => [
            "success" => $base_url . "/mp_retorno.php",
            "failure" => $base_url . "/mp_retorno.php",
            "pending" => $base_url . "/mp_retorno.php"
        ],
        "auto_return" => "approved",
        "external_reference" => (string)$orden_id,
        "statement_descriptor" => "FANSTASH STORE"
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.mercadopago.com/checkout/preferences",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($preference_data),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . MP_ACCESS_TOKEN,
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) throw new Exception("Error cURL: " . $err);

    $mp_obj = json_decode($response);

    if (!isset($mp_obj->init_point)) {
        echo "<h3>Error Mercado Pago</h3><pre>"; print_r($mp_obj); echo "</pre>"; die();
    }

    header("Location: " . $mp_obj->init_point); 
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("Error crítico: " . $e->getMessage());
}
?>