<?php
ob_start();
require_once 'includes/header_admin.php';

$backup_dir = '../backups/';
$usuario_id = $_SESSION['usuario_id'] ?? 1;

if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0755, true);
    file_put_contents($backup_dir . '.htaccess', 'Deny from all');
}

$msg = '';

if (isset($_GET['download'])) {
    $file = basename($_GET['download']);
    $filepath = $backup_dir . $file;
    
    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if ($_POST['accion'] == 'crear') {
        $filename = 'fanstash_db_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backup_dir . $filename;
        
        $cmd = "mysqldump --user=".DB_USER." --password=".DB_PASS." --host=".DB_HOST." ".DB_NAME." > " . $filepath;
        
        system($cmd, $output);
        
        $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'CREAR_BACKUP', ?)")
            ->execute([$usuario_id, "Generó respaldo: $filename"]);
            
        header("Location: backup.php?msg=creado");
        exit;
    }
    
    if ($_POST['accion'] == 'restaurar') {
        $file = basename($_POST['archivo']);
        $filepath = $backup_dir . $file;
        
        if (file_exists($filepath)) {
            $cmd = "mysql --user=".DB_USER." --password=".DB_PASS." --host=".DB_HOST." ".DB_NAME." < " . $filepath;
            system($cmd, $output);
            
            $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'RESTAURAR_DB', ?)")
                ->execute([$usuario_id, "Restauró sistema desde: $file"]);
                
            header("Location: backup.php?msg=restaurado");
            exit;
        }
    }

    if ($_POST['accion'] == 'eliminar') {
        $file = basename($_POST['archivo']);
        $filepath = $backup_dir . $file;
        
        if (file_exists($filepath)) {
            unlink($filepath);
            $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'BORRAR_BACKUP', ?)")
                ->execute([$usuario_id, "Eliminó archivo de respaldo: $file"]);
        }
        header("Location: backup.php?msg=eliminado");
        exit;
    }

    if ($_POST['accion'] == 'subir_restaurar') {
        if (isset($_FILES['archivo_sql']) && $_FILES['archivo_sql']['error'] == 0) {
            $ext = pathinfo($_FILES['archivo_sql']['name'], PATHINFO_EXTENSION);
            
            if ($ext == 'sql') {
                $temp_path = $_FILES['archivo_sql']['tmp_name'];
                
                $new_name = 'upload_restore_' . date('Y-m-d_H-i') . '.sql';
                $final_path = $backup_dir . $new_name;
                
                move_uploaded_file($temp_path, $final_path);
                
                $cmd = "mysql --user=".DB_USER." --password=".DB_PASS." --host=".DB_HOST." ".DB_NAME." < " . $final_path;
                system($cmd, $output);

                $pdo->prepare("INSERT INTO logs (usuario_id, accion, descripcion) VALUES (?, 'RESTAURAR_UPLOAD', ?)")
                    ->execute([$usuario_id, "Subió y restauró archivo: {$_FILES['archivo_sql']['name']}"]);
                
                header("Location: backup.php?msg=restaurado");
                exit;
            } else {
                $msg = "Solo se permiten archivos .sql";
            }
        }
    }
}


$archivos = glob($backup_dir . "*.sql"); 
rsort($archivos); 
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <h2 class="fw-bold text-uppercase m-0" style="font-family:'Oswald'">COPIAS DE SEGURIDAD</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="crear">
            <button class="btn btn-dark rounded-0 fw-bold px-4">
                <i class="bi bi-plus-circle me-2"></i> GENERAR NUEVO RESPALDO
            </button>
        </form>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-dark rounded-0 mb-4 text-center">
            <?php 
                if ($_GET['msg']=='creado') echo "Copia de seguridad generada y guardada correctamente."; 
                if ($_GET['msg']=='restaurado') echo "¡Sistema restaurado exitosamente!"; 
                if ($_GET['msg']=='eliminado') echo "Archivo de respaldo eliminado."; 
            ?>
        </div>
    <?php endif; ?>
    <?php if($msg): ?><div class="alert alert-danger rounded-0"><?= $msg ?></div><?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-header bg-black text-white py-3 rounded-0">
                    <h5 class="m-0 fw-bold text-uppercase" style="font-family:'Oswald'">HISTORIAL DE RESPALDOS</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase small">
                                <tr>
                                    <th class="ps-4">ARCHIVO</th>
                                    <th>FECHA</th>
                                    <th>TAMAÑO</th>
                                    <th class="text-end pe-4">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($archivos) > 0): ?>
                                    <?php foreach($archivos as $archivo): 
                                        $nombre = basename($archivo);
                                        $fecha = date("d/m/Y H:i", filemtime($archivo));
                                        $peso = round(filesize($archivo) / 1024, 2) . ' KB';
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary">
                                            <i class="bi bi-filetype-sql me-2"></i> <?= $nombre ?>
                                        </td>
                                        <td><?= $fecha ?></td>
                                        <td><?= $peso ?></td>
                                        <td class="text-end pe-4">
                                            <a href="backup.php?download=<?= $nombre ?>" class="btn btn-sm btn-outline-dark rounded-0 me-1" title="Descargar">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            
                                            <form method="POST" class="d-inline" onsubmit="return confirm('¡PELIGRO! \n\nAl restaurar este archivo, se borrarán todos los datos actuales y se reemplazarán por los de esta copia.\n\n¿Estás 100% seguro?');">
                                                <input type="hidden" name="accion" value="restaurar">
                                                <input type="hidden" name="archivo" value="<?= $nombre ?>">
                                                <button class="btn btn-sm btn-outline-warning rounded-0 me-1" title="Restaurar Base de Datos">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>

                                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este archivo de respaldo permanentemente?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="archivo" value="<?= $nombre ?>">
                                                <button class="btn btn-sm btn-outline-danger rounded-0" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center py-5 text-muted">No hay copias de seguridad creadas.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-0 mb-4">
                <div class="card-header bg-light py-3 rounded-0 border-bottom">
                    <h5 class="m-0 fw-bold text-uppercase" style="font-family:'Oswald'">RESTAURAR EXTERNO</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <i class="bi bi-cloud-upload display-1 text-muted mb-3"></i>
                    <p class="small text-muted mb-4">
                        Si tienes un archivo <strong>.sql</strong> guardado en tu computadora, puedes subirlo aquí para restaurar el sistema.
                    </p>
                    
                    <form method="POST" enctype="multipart/form-data" onsubmit="return confirm('¡ADVERTENCIA CRÍTICA! \n\nEsto sobrescribirá toda la base de datos con el archivo que estás subiendo.\n\n¿Proceder?');">
                        <input type="hidden" name="accion" value="subir_restaurar">
                        
                        <input type="file" name="archivo_sql" class="form-control rounded-0 mb-3" accept=".sql" required>
                        
                        <button class="btn btn-danger w-100 rounded-0 fw-bold py-3">
                            <i class="bi bi-upload me-2"></i> SUBIR Y RESTAURAR
                        </button>
                    </form>
                </div>
            </div>

            <div class="alert alert-info rounded-0 border-0 shadow-sm">
                <h6 class="fw-bold"><i class="bi bi-info-circle-fill me-2"></i> NOTA IMPORTANTE</h6>
                <p class="small mb-0">
                    La restauración sobrescribe tablas de Productos, Usuarios, Ventas, etc. 
                    Si restauras una copia de hace un mes, perderás las ventas realizadas este mes.
                    <br><br>
                    <strong>Recomendación:</strong> Crea un respaldo nuevo antes de restaurar uno viejo.
                </p>
            </div>
        </div>
    </div>

</div>

<?php 
require_once 'includes/footer_admin.php'; 
ob_end_flush(); 
?>