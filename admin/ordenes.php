<?php
require_once 'includes/header_admin.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['accion']) && $_POST['accion'] == 'actualizar_envio') {
        $orden_id = $_POST['orden_id'];
        $nuevo_estado = $_POST['nuevo_estado'];
        $paq = $_POST['paqueteria'];
        $guia = $_POST['guia_rastreo'];

        $stmt = $pdo->prepare("UPDATE ordenes SET estado = ?, paqueteria = ?, guia_rastreo = ? WHERE id = ?");
        $stmt->execute([$nuevo_estado, $paq, $guia, $orden_id]);
        echo "<div class='alert alert-success rounded-0 border-dark'>Orden #$orden_id actualizada.</div>";
    }

    if (isset($_POST['accion']) && $_POST['accion'] == 'gestionar_devolucion') {
        $orden_id = $_POST['orden_id'];
        $decision = $_POST['decision'];

        $stmt = $pdo->prepare("UPDATE ordenes SET estado_devolucion = ? WHERE id = ?");
        $stmt->execute([$decision, $orden_id]);

        echo "<div class='alert alert-info rounded-0 border-dark'>Devolución marcada como: $decision</div>";
    }
}

$sql = "SELECT o.*, u.nombre as cliente, u.email 
        FROM ordenes o 
        JOIN usuarios u ON o.usuario_id = u.id 
        ORDER BY o.fecha_orden DESC";

$ordenes = $pdo->query($sql)->fetchAll();
?>

<h2 class="text-uppercase fw-bold border-bottom border-dark pb-2 mb-4">Gestión de Pedidos</h2>

<div class="mb-3">
    <input type="text" id="buscadorOrdenes" class="form-control rounded-0 border-dark"
           placeholder="Buscar por ID, cliente, correo o total...">
</div>

<div class="table-responsive border border-dark bg-white">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-black text-white">
            <tr>
                <th>ID</th>
                <th>CLIENTE</th>
                <th>TOTAL</th>
                <th>ESTADO ACTUAL</th>
                <th>GESTIÓN DE ENVÍO</th>
                <th class="text-end">ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($ordenes as $o): ?>
            <tr class="<?php echo $o['estado_devolucion']=='Solicitada' ? 'table-warning' : ''; ?>">
                <td class="fw-bold">#<?php echo $o['id']; ?></td>
                <td>
                    <?php echo htmlspecialchars($o['cliente']); ?><br>
                    <small class="text-muted"><?php echo $o['email']; ?></small>
                </td>
                <td class="fw-bold">$<?php echo number_format($o['total'], 2); ?></td>
                <td>
                    <span class="badge bg-dark rounded-0 mb-1"><?php echo $o['estado']; ?></span>
                    
                    <?php if($o['mp_status']): ?>
                        <br><small class="text-muted" style="font-size: 0.7rem;">MP: <?php echo $o['mp_status']; ?></small>
                    <?php endif; ?>

                    <?php if($o['estado_devolucion'] == 'Solicitada'): ?>
                        <div class="mt-2 p-1 bg-white border border-danger text-danger small fw-bold text-center">
                            ! DEVOLUCIÓN !
                        </div>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if($o['estado_devolucion'] == 'Solicitada'): ?>
                        <small class="d-block mb-1">Motivo: <em><?php echo htmlspecialchars($o['motivo_devolucion']); ?></em></small>
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="accion" value="gestionar_devolucion">
                            <input type="hidden" name="orden_id" value="<?php echo $o['id']; ?>">
                            <button name="decision" value="Aprobada" class="btn btn-success btn-sm rounded-0 py-0">APROBAR</button>
                            <button name="decision" value="Rechazada" class="btn btn-danger btn-sm rounded-0 py-0">RECHAZAR</button>
                        </form>

                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="accion" value="actualizar_envio">
                            <input type="hidden" name="orden_id" value="<?php echo $o['id']; ?>">

                            <div class="input-group input-group-sm mb-1">
                                <select name="nuevo_estado" class="form-select rounded-0 border-dark">
                                    <option <?php echo $o['estado']=='Pendiente_Pago'?'selected':''; ?>>Pendiente_Pago</option>
                                    <option <?php echo $o['estado']=='Procesando'?'selected':''; ?>>Procesando</option>
                                    <option <?php echo $o['estado']=='Enviado'?'selected':''; ?>>Enviado</option>
                                    <option <?php echo $o['estado']=='Entregado'?'selected':''; ?>>Entregado</option>
                                    <option <?php echo $o['estado']=='Cancelado'?'selected':''; ?>>Cancelado</option>
                                </select>
                                <button class="btn btn-dark rounded-0"><i class="bi bi-save"></i></button>
                            </div>

                            <div class="d-flex gap-1">
                                <input type="text" name="paqueteria" value="<?php echo $o['paqueteria']; ?>" placeholder="Paquetería" class="form-control form-control-sm rounded-0 border-dark">
                                <input type="text" name="guia_rastreo" value="<?php echo $o['guia_rastreo']; ?>" placeholder="No. Guía" class="form-control form-control-sm rounded-0 border-dark">
                            </div>
                        </form>
                    <?php endif; ?>
                </td>

                <td class="text-end">
                    <a href="detalle_orden.php?id=<?php echo $o['id']; ?>" class="btn btn-outline-dark btn-sm rounded-0">VER</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("buscadorOrdenes");
    const filas = Array.from(document.querySelectorAll("table tbody tr"));

    input.addEventListener("keyup", () => {
        const texto = input.value.trim().toLowerCase();

        filas.forEach(fila => {
            const celdas = fila.querySelectorAll("td");
            let contenido = "";

            if (celdas.length >= 3) {
                contenido += " " + (celdas[0].innerText || "");
                contenido += " " + (celdas[1].innerText || "");
                contenido += " " + (celdas[2].innerText || "");
            } else {
                contenido = fila.innerText || "";
            }

            contenido = contenido.toLowerCase();
            fila.style.display = contenido.includes(texto) ? "" : "none";
        });
    });
});
</script>

<?php require_once 'includes/footer_admin.php'; ?>
