<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['carrito'])) {
    header('Location: index.php');
    exit;
}

$uid = $_SESSION['usuario_id'];

require_once 'includes/header.php';

$stmt = $pdo->prepare("SELECT * FROM direcciones WHERE usuario_id = ?");
$stmt->execute([$uid]);
$direcciones = $stmt->fetchAll();

$ids = implode(',', array_keys($_SESSION['carrito']));
$stmtProd = $pdo->query("SELECT * FROM productos WHERE id IN ($ids)");
$productos = $stmtProd->fetchAll();

$subtotal = 0;
foreach ($productos as $p) {
    $subtotal += $p['precio'] * $_SESSION['carrito'][$p['id']];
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
}
$subtotal_con_descuento = $subtotal - $descuento;

$costo_envio = ($subtotal_con_descuento > 999) ? 0.00 : 150.00;
$total_final = $subtotal_con_descuento + $costo_envio;
?>

<div class="container mt-5 mb-5">
    <div class="border-bottom border-dark mb-4 pb-2">
        <h1 class="display-5 fw-bold text-uppercase" style="font-family:'Oswald'">Checkout</h1>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=='cupon_ok'): ?>
        <div class="alert alert-success rounded-0 border-success mb-3">¡Cupón aplicado correctamente!</div>
    <?php endif; ?>
    <?php if(isset($_GET['err']) && $_GET['err']=='cupon_invalido'): ?>
        <div class="alert alert-danger rounded-0 border-danger mb-3">El código no es válido o ha expirado.</div>
    <?php endif; ?>

    <form action="procesar_orden.php" method="POST" id="formCheckout">
        <div class="row gx-5">
            
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 text-uppercase fw-bold">1. Dirección de Envío</h4>
                    <button type="button" class="btn btn-dark btn-sm rounded-0" onclick="abrirModalDireccion()">+ NUEVA DIRECCIÓN</button>
                </div>

                <?php if (!empty($direcciones)): ?>
                    <?php foreach ($direcciones as $i => $dir): ?>
                        <div class="border border-dark p-3 mb-2 bg-light d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="direccion_id" value="<?php echo $dir['id']; ?>" class="form-check-input me-3 border-dark rounded-0" required <?php echo $i===0?'checked':''; ?>>
                                <div>
                                    <strong class="text-uppercase"><?php echo htmlspecialchars($dir['calle']); ?></strong><br>
                                    <span class="small text-muted">
                                        <?php echo htmlspecialchars($dir['ciudad'] . ', ' . $dir['estado'] . ' - CP: ' . $dir['codigo_postal']); ?>
                                    </span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-link text-dark p-0 small text-decoration-underline" onclick='editarDireccion(<?php echo json_encode($dir); ?>)'>
                                EDITAR
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning rounded-0 border-dark">
                        No tienes direcciones guardadas. Por favor agrega una nueva para continuar.
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="sticky-top" style="top: 100px;">
                    <div class="border border-dark p-4 bg-light">
                        <h4 class="mb-4 border-bottom border-dark pb-2 text-uppercase fw-bold">2. Resumen</h4>
                        
                        <ul class="list-unstyled mb-4 border-bottom border-secondary pb-3">
                            <?php foreach ($productos as $p): ?>
                                <li class="d-flex justify-content-between mb-2 small">
                                    <span><?php echo $_SESSION['carrito'][$p['id']]; ?>x <?php echo htmlspecialchars($p['nombre']); ?></span>
                                    <span class="fw-bold">$<?php echo number_format($p['precio'] * $_SESSION['carrito'][$p['id']], 2); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="mb-4">
                            <?php if (isset($_SESSION['cupon'])): ?>
                                <div class="alert alert-success rounded-0 border-success d-flex justify-content-between align-items-center p-2 mb-0">
                                    <small class="text-uppercase">Cupón: <strong><?php echo $_SESSION['cupon']['codigo']; ?></strong></small>
                                    <button type="button" onclick="document.getElementById('formQuitarCupon').submit();" class="btn btn-link text-danger fw-bold text-decoration-none p-0 small" style="font-size: 0.8rem;">QUITAR</button>
                                </div>
                            <?php else: ?>
                                <div class="input-group">
                                    <input type="text" form="formAplicarCupon" name="codigo_cupon" class="form-control rounded-0 border-dark form-control-sm text-uppercase" placeholder="CÓDIGO DE DESCUENTO" required>
                                    <button type="submit" form="formAplicarCupon" class="btn btn-dark rounded-0 btn-sm">APLICAR</button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <?php if($descuento > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success fw-bold">
                            <span>Descuento</span>
                            <span>-$<?php echo number_format($descuento, 2); ?></span>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Envío</span>
                            <?php if($costo_envio == 0): ?>
                                <span class="text-success fw-bold">GRATIS</span>
                            <?php else: ?>
                                <span>$<?php echo number_format($costo_envio, 2); ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if($costo_envio > 0): ?>
                            <div class="progress rounded-0 mb-3" style="height: 5px;">
                                <div class="progress-bar bg-dark" role="progressbar" style="width: <?php echo ($subtotal_con_descuento/1000)*100; ?>%"></div>
                            </div>
                            <div class="text-center small text-muted mb-3">
                                Te faltan <strong>$<?php echo number_format(1000 - $subtotal_con_descuento, 2); ?></strong> para envío gratis.
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between border-top border-dark pt-3 mb-4">
                            <span class="h3 fw-bold mb-0 text-uppercase" style="font-family:'Oswald'">TOTAL</span>
                            <span class="h3 fw-bold mb-0">$<?php echo number_format($total_final, 2); ?></span>
                        </div>

                        <button type="submit" form="formCheckout" class="btn btn-dark w-100 rounded-0 btn-lg py-3 fw-bold" <?php echo empty($direcciones)?'disabled':''; ?>>
                            PAGAR CON MERCADO PAGO
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="formAplicarCupon" action="validar_cupon.php" method="POST">
        <input type="hidden" name="accion" value="aplicar">
    </form>
    <form id="formQuitarCupon" action="validar_cupon.php" method="POST">
        <input type="hidden" name="accion" value="quitar">
    </form>

</div>

<div class="modal fade" id="modalDireccion" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-0 border-2 border-dark">
      <div class="modal-header bg-black text-white rounded-0">
        <h5 class="modal-title fw-bold text-uppercase" id="modalTitle">Dirección</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="gestionar_perfil.php" method="POST" id="formDireccion">
            <input type="hidden" name="accion" value="guardar_direccion">
            <input type="hidden" name="origen" value="checkout.php">
            <input type="hidden" name="id_direccion" id="dirId">
            
            <div class="mb-3">
                <label class="small fw-bold">CALLE Y NÚMERO</label>
                <input type="text" name="calle" id="dirCalle" class="form-control rounded-0 border-dark" required>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="small fw-bold">CIUDAD</label>
                    <input type="text" name="ciudad" id="dirCiudad" class="form-control rounded-0 border-dark" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="small fw-bold">ESTADO</label>
                    <input type="text" name="estado" id="dirEstado" class="form-control rounded-0 border-dark" required>
                </div>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="small fw-bold">CP</label>
                    <input type="text" name="cp" id="dirCp" class="form-control rounded-0 border-dark" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="small fw-bold">PAÍS</label>
                    <input type="text" name="pais" id="dirPais" class="form-control rounded-0 border-dark" value="México" required>
                </div>
            </div>
            <button type="submit" class="btn btn-dark w-100 rounded-0">GUARDAR Y USAR</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
let modalInstance = null;
function getModal() {
    if (!modalInstance) {
        const el = document.getElementById('modalDireccion');
        if(el) modalInstance = new bootstrap.Modal(el);
    }
    return modalInstance;
}
function abrirModalDireccion() {
    document.getElementById('formDireccion').reset();
    document.getElementById('dirId').value = '';
    document.getElementById('modalTitle').innerText = 'NUEVA DIRECCIÓN';
    getModal().show();
}
function editarDireccion(dir) {
    document.getElementById('dirId').value = dir.id;
    document.getElementById('dirCalle').value = dir.calle;
    document.getElementById('dirCiudad').value = dir.ciudad;
    document.getElementById('dirEstado').value = dir.estado;
    document.getElementById('dirCp').value = dir.codigo_postal;
    document.getElementById('dirPais').value = dir.pais;
    document.getElementById('modalTitle').innerText = 'EDITAR DIRECCIÓN';
    getModal().show();
}
</script>

<?php require_once 'includes/footer.php'; ?>