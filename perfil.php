<?php
require_once 'includes/header.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['usuario_id'];
$tab_activa = $_GET['tab'] ?? 'pedidos';

$stmtUser = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmtUser->execute([$uid]);
$usuario = $stmtUser->fetch();

$stmtOrd = $pdo->prepare("SELECT * FROM ordenes WHERE usuario_id = ? ORDER BY fecha_orden DESC");
$stmtOrd->execute([$uid]);
$pedidos = $stmtOrd->fetchAll();
$stmtDir = $pdo->prepare("SELECT * FROM direcciones WHERE usuario_id = ?");
$stmtDir->execute([$uid]);
$direcciones = $stmtDir->fetchAll();
?>

<div class="container mt-5 mb-5">
    
    <div class="d-flex justify-content-between align-items-end border-bottom border-dark pb-3 mb-4">
        <div>
            <h1 class="display-5 mb-0 text-uppercase" style="font-family:'Oswald'">Mi Cuenta</h1>
            <p class="text-muted mb-0">Gestiona tus pedidos y preferencias.</p>
        </div>
        <a href="logout.php" class="btn btn-outline-danger rounded-0 btn-sm fw-bold">CERRAR SESIÓN</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=='pass_ok'): ?>
        <div class="alert alert-success rounded-0 border-dark">Contraseña actualizada correctamente.</div>
    <?php endif; ?>
    <?php if(isset($_GET['err']) && $_GET['err']=='pass_wrong'): ?>
        <div class="alert alert-danger rounded-0 border-dark">La contraseña actual es incorrecta.</div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="list-group rounded-0 border border-dark">
                <a href="?tab=pedidos" class="list-group-item list-group-item-action <?php echo $tab_activa=='pedidos'?'bg-black text-white':''; ?> border-0 rounded-0 text-uppercase fw-bold">
                    <i class="bi bi-box-seam me-2"></i> Mis Pedidos
                </a>
                <a href="?tab=direcciones" class="list-group-item list-group-item-action <?php echo $tab_activa=='direcciones'?'bg-black text-white':''; ?> border-0 rounded-0 text-uppercase fw-bold">
                    <i class="bi bi-geo-alt me-2"></i> Direcciones
                </a>
                <a href="?tab=config" class="list-group-item list-group-item-action <?php echo $tab_activa=='config'?'bg-black text-white':''; ?> border-0 rounded-0 text-uppercase fw-bold">
                    <i class="bi bi-gear me-2"></i> Configuración
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            
            <?php if($tab_activa == 'pedidos'): ?>
                <h4 class="text-uppercase fw-bold mb-3 border-bottom border-dark pb-2">Historial de Compras</h4>
                <?php if (empty($pedidos)): ?>
                    <div class="p-5 border border-dark bg-light text-center">
                        <p class="text-muted mb-3">No tienes pedidos aún.</p>
                        <a href="tienda.php" class="btn btn-dark rounded-0">EMPEZAR A COMPRAR</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive border border-dark">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th># ORDEN</th>
                                    <th>FECHA</th>
                                    <th>TOTAL</th>
                                    <th>ESTADO</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pedidos as $orden): ?>
                                <tr>
                                    <td class="fw-bold">#<?php echo $orden['id']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($orden['fecha_orden'])); ?></td>
                                    <td>$<?php echo number_format($orden['total'], 2); ?></td>
                                    <td><span class="badge bg-secondary rounded-0 text-uppercase"><?php echo $orden['estado']; ?></span></td>
                                    <td class="text-end">
                                        <a href="detalle_pedido.php?id=<?php echo $orden['id']; ?>" class="btn btn-sm btn-outline-dark rounded-0">VER</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>


            <?php if($tab_activa == 'direcciones'): ?>
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom border-dark pb-2">
                    <h4 class="text-uppercase fw-bold mb-0">Mis Direcciones</h4>
                    <button class="btn btn-dark rounded-0 btn-sm" onclick="abrirModalDireccion()">+ NUEVA</button>
                </div>

                <div class="row g-3">
                    <?php foreach($direcciones as $dir): ?>
                    <div class="col-md-6">
                        <div class="border border-dark p-3 h-100 bg-white position-relative">
                            <h6 class="fw-bold text-uppercase"><?php echo htmlspecialchars($dir['calle']); ?></h6>
                            <p class="small text-muted mb-3">
                                <?php echo htmlspecialchars($dir['ciudad'].', '.$dir['estado']); ?><br>
                                CP: <?php echo htmlspecialchars($dir['codigo_postal']); ?> - <?php echo htmlspecialchars($dir['pais']); ?>
                            </p>
                            
                            <div class="d-flex gap-2">
                                <button onclick='editarDireccion(<?php echo json_encode($dir); ?>)' class="btn btn-outline-dark btn-sm rounded-0 flex-fill">EDITAR</button>
                                <form action="gestionar_perfil.php" method="POST" class="flex-fill" onsubmit="return confirm('¿Borrar dirección?');">
                                    <input type="hidden" name="accion" value="borrar_direccion">
                                    <input type="hidden" name="id_direccion" value="<?php echo $dir['id']; ?>">
                                    <button class="btn btn-outline-danger btn-sm rounded-0 w-100">BORRAR</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>


            <?php if($tab_activa == 'config'): ?>
                <h4 class="text-uppercase fw-bold mb-3 border-bottom border-dark pb-2">Configuración de Cuenta</h4>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="border border-dark p-4 bg-white h-100">
                            <h5 class="fw-bold mb-3 text-uppercase">Datos Personales</h5>
                            <form action="gestionar_perfil.php" method="POST">
                                <input type="hidden" name="accion" value="update_info">
                                <div class="mb-3">
                                    <label class="small fw-bold">NOMBRE COMPLETO</label>
                                    <input type="text" name="nombre" class="form-control rounded-0 border-dark" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">EMAIL</label>
                                    <input type="email" name="email" class="form-control rounded-0 border-dark" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                                </div>
                                <button class="btn btn-dark w-100 rounded-0">GUARDAR CAMBIOS</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border border-dark p-4 bg-light h-100">
                            <h5 class="fw-bold mb-3 text-uppercase">Seguridad</h5>
                            <form action="gestionar_perfil.php" method="POST">
                                <input type="hidden" name="accion" value="change_pass">
                                <div class="mb-3">
                                    <label class="small fw-bold">CONTRASEÑA ACTUAL</label>
                                    <input type="password" name="pass_actual" class="form-control rounded-0 border-dark" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">NUEVA CONTRASEÑA</label>
                                    <input type="password" name="pass_nueva" class="form-control rounded-0 border-dark" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">CONFIRMAR NUEVA</label>
                                    <input type="password" name="pass_confirmar" class="form-control rounded-0 border-dark" required>
                                </div>
                                <button class="btn btn-outline-dark w-100 rounded-0">CAMBIAR CONTRASEÑA</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<div class="modal fade" id="modalDireccion" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-0 border-2 border-dark">
      <div class="modal-header bg-black text-white rounded-0">
        <h5 class="modal-title fw-bold text-uppercase" id="modalTitle">Nueva Dirección</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="gestionar_perfil.php" method="POST" id="formDireccion">
            <input type="hidden" name="accion" value="guardar_direccion">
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
                    <label class="small fw-bold">CÓDIGO POSTAL</label>
                    <input type="text" name="cp" id="dirCp" class="form-control rounded-0 border-dark" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="small fw-bold">PAÍS</label>
                    <input type="text" name="pais" id="dirPais" class="form-control rounded-0 border-dark" value="México" required>
                </div>
            </div>
            <button type="submit" class="btn btn-dark w-100 rounded-0">GUARDAR</button>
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
        modalInstance = new bootstrap.Modal(el);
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