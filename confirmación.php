<?php
require_once 'includes/header.php';

$orden_id = $_GET['orden'] ?? 0;
?>

<div class="container mt-5 mb-5 text-center">
    
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="border border-dark p-5 bg-white shadow-lg" style="box-shadow: 10px 10px 0px black !important;">
                
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                
                <h1 class="display-5 mt-3 mb-2">¡ORDEN RECIBIDA!</h1>
                <p class="lead text-muted">Gracias por comprar en FanStash.</p>
                
                <hr class="border-dark my-4">
                
                <h4 class="mb-3">TU NÚMERO DE ORDEN ES:</h4>
                <div class="bg-dark text-white p-3 mb-4 fs-2 fw-bold" style="font-family: 'Oswald';">
                    #<?php echo htmlspecialchars($orden_id); ?>
                </div>
                
                <p class="small text-muted mb-4">
                    Hemos recibido tu pedido. En breve recibirás un correo con los detalles de seguimiento.
                    Puedes ver el estado de tu compra en tu perfil.
                </p>

                <div class="d-grid gap-2">
                    <a href="perfil.php" class="btn btn-outline-dark rounded-0">VER MI PEDIDO</a>
                    <a href="index.php" class="btn btn-dark rounded-0">VOLVER AL INICIO</a>
                </div>

            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>