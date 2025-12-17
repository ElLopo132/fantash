<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/header.php';

$orden_id = $_GET['id'] ?? 0;
$uid = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM ordenes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$orden_id, $uid]);
$orden = $stmt->fetch();

if(!$orden) die("<div class='container mt-5 alert alert-danger'>Orden no encontrada.</div>");

$stmtD = $pdo->prepare("SELECT do.*, p.nombre, p.imagen_url FROM detalle_orden do JOIN productos p ON do.producto_id = p.id WHERE do.orden_id = ?");
$stmtD->execute([$orden_id]);
$items = $stmtD->fetchAll();

$pasos = ['Pendiente_Pago' => 0, 'Procesando' => 1, 'Enviado' => 2, 'Entregado' => 3];
$paso_actual = isset($pasos[$orden['estado']]) ? $pasos[$orden['estado']] : -1;
$porcentaje = ($paso_actual / 3) * 100;
if($orden['estado'] == 'Cancelado') $porcentaje = 0;
?>

<style>
    .timeline-dot { width: 15px; height: 15px; background: #ddd; border-radius: 50%; position: relative; z-index: 2; }
    .timeline-dot.active { background: #000; border: 2px solid #fff; outline: 2px solid #000; }
    .timeline-text { font-family: 'Oswald'; text-transform: uppercase; font-size: 0.8rem; margin-top: 10px; color: #aaa; }
    .timeline-text.active { color: #000; font-weight: bold; }
</style>

<div class="container mt-5 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="perfil.php" class="btn btn-outline-dark rounded-0 btn-sm">&larr; VOLVER</a>
        <h2 class="text-uppercase fw-bold mb-0">Seguimiento #<?php echo $orden_id; ?></h2>
    </div>

    <?php if($orden['estado'] != 'Cancelado'): ?>
    <div class="border border-dark p-5 bg-white mb-4 position-relative overflow-hidden">
        <div class="position-absolute top-50 start-0 w-100 bg-light" style="height: 4px; transform: translateY(-20px);"></div>
        <div class="position-absolute top-50 start-0 bg-black transition" style="height: 4px; transform: translateY(-20px); width: <?php echo $porcentaje; ?>%;"></div>

        <div class="d-flex justify-content-between position-relative">
            <div class="text-center"><div class="timeline-dot mx-auto <?php echo $paso_actual >= 0 ? 'active' : ''; ?>"></div><div class="timeline-text <?php echo $paso_actual >= 0 ? 'active' : ''; ?>">Pago</div></div>
            <div class="text-center"><div class="timeline-dot mx-auto <?php echo $paso_actual >= 1 ? 'active' : ''; ?>"></div><div class="timeline-text <?php echo $paso_actual >= 1 ? 'active' : ''; ?>">Preparando</div></div>
            <div class="text-center"><div class="timeline-dot mx-auto <?php echo $paso_actual >= 2 ? 'active' : ''; ?>"></div><div class="timeline-text <?php echo $paso_actual >= 2 ? 'active' : ''; ?>">En Camino</div></div>
            <div class="text-center"><div class="timeline-dot mx-auto <?php echo $paso_actual >= 3 ? 'active' : ''; ?>"></div><div class="timeline-text <?php echo $paso_actual >= 3 ? 'active' : ''; ?>">Entregado</div></div>
        </div>

        <?php if($orden['estado'] == 'Enviado'): ?>
            <div class="mt-5 p-3 bg-light border border-dark text-center">
                <h5 class="fw-bold text-uppercase mb-2"><i class="bi bi-truck"></i> TU PAQUETE ESTÁ EN CAMINO</h5>
                <p class="mb-0 small text-muted">Rastrea tu envío con la guía abajo.</p>
            </div>
        <?php elseif($orden['estado'] == 'Entregado'): ?>
            <div class="mt-5 p-3 bg-success bg-opacity-10 border border-success text-center">
                <h5 class="fw-bold text-uppercase mb-0 text-success"><i class="bi bi-box-seam-fill"></i> PAQUETE ENTREGADO</h5>
            </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
        <div class="alert alert-danger rounded-0 border-dark text-center fw-bold">ESTE PEDIDO FUE CANCELADO</div>
    <?php endif; ?>


    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="border border-dark bg-white p-4 position-relative">
                
                <div class="position-absolute top-0 end-0 m-4">
                    <span class="badge bg-dark rounded-0 fs-6"><?php echo $orden['estado']; ?></span>
                </div>

                <h5 class="fw-bold border-bottom border-dark pb-2 mb-4">DETALLES DE COMPRA</h5>
                
                <div class="row mb-4 bg-light p-3 border border-light mx-0">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <small class="text-muted text-uppercase d-block">Fecha</small>
                        <span class="fw-bold"><?php echo date('d/m/Y', strtotime($orden['fecha_orden'])); ?></span>
                    </div>
                    
                    <?php if($orden['paqueteria']): ?>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <small class="text-muted text-uppercase d-block">Paquetería</small>
                        <span class="fw-bold"><?php echo htmlspecialchars($orden['paqueteria']); ?></span>
                        <br>
                        <small class="font-monospace text-dark bg-white border px-1"><?php echo htmlspecialchars($orden['guia_rastreo']); ?></small>
                    </div>
                    <?php endif; ?>

                    <div class="col-md-4 text-md-end">
                        <small class="text-muted text-uppercase d-block">Total</small>
                        <span class="fw-bold fs-5">$<?php echo number_format($orden['total'], 2); ?></span>
                    </div>
                </div>

                <table class="table mb-4">
                    <?php foreach($items as $i): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($i['imagen_url']); ?>" style="width:50px; height:50px; object-fit:cover;" class="border border-dark me-3">
                                <div>
                                    <span class="fw-bold text-uppercase d-block"><?php echo htmlspecialchars($i['nombre']); ?></span>
                                    <span class="small text-muted">$<?php echo number_format($i['precio_unitario'], 2); ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="text-end fw-bold">x<?php echo $i['cantidad']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <?php if($orden['estado'] == 'Pendiente_Pago'): ?>
                    <form action="gestionar_pedido_usuario.php" method="POST" onsubmit="return confirm('¿Cancelar?');">
                        <input type="hidden" name="accion" value="cancelar">
                        <input type="hidden" name="orden_id" value="<?php echo $orden_id; ?>">
                        <button class="btn btn-danger w-100 rounded-0 fw-bold">CANCELAR PEDIDO</button>
                    </form>
                <?php elseif($orden['estado'] == 'Entregado' && $orden['estado_devolucion'] == 'Ninguno'): ?>
                    <div class="bg-light border border-dark p-3 mt-4">
                        <h6 class="fw-bold mb-2 text-uppercase">¿Problemas con tu pedido?</h6>
                        <form action="gestionar_pedido_usuario.php" method="POST">
                            <input type="hidden" name="accion" value="devolver">
                            <input type="hidden" name="orden_id" value="<?php echo $orden_id; ?>">
                            <select name="motivo" class="form-select rounded-0 border-dark mb-2 small" required>
                                <option value="">Selecciona un motivo...</option>
                                <option>Producto dañado</option>
                                <option>Producto incorrecto</option>
                                <option>Arrepentimiento</option>
                            </select>
                            <button class="btn btn-outline-dark w-100 rounded-0 btn-sm">SOLICITAR DEVOLUCIÓN</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>