<?php
require_once 'includes/header_admin.php';

try {
    $sql = "
        SELECT 
            l.id,
            l.fecha_log,
            l.accion,
            l.descripcion,
            u.nombre
        FROM logs l
        LEFT JOIN usuarios u ON l.usuario_id = u.id
        ORDER BY l.fecha_log DESC
        LIMIT 500
    ";

    $stmt = $pdo->query($sql);
    $logs = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error al cargar la bitácora: " . $e->getMessage());
}
?>

<h2 class="text-uppercase fw-bold border-bottom border-dark pb-2 mb-4">
    Bitácora de Seguridad
</h2>

<div class="border border-dark bg-white">
    <table class="table table-hover table-sm mb-0">
        <thead class="bg-black text-white">
            <tr>
                <th>FECHA</th>
                <th>USUARIO</th>
                <th>ACCIÓN</th>
                <th>DETALLE</th>
            </tr>
        </thead>
        <tbody class="font-monospace small">
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No hay registros en la bitácora.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td>
                            <?php echo date('d/m/Y H:i:s', strtotime($log['fecha_log'])); ?>
                        </td>
                        <td class="fw-bold">
                            <?php echo htmlspecialchars($log['nombre'] ?? 'Sistema'); ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border border-dark rounded-0">
                                <?php echo htmlspecialchars($log['accion']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($log['descripcion']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer_admin.php'; ?>
