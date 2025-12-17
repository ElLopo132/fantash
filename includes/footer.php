<footer class="bg-black text-white pt-5 pb-3 mt-auto border-top border-dark">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 text-center text-md-start">
                <h2 class="fw-bold mb-3" style="font-family:'Oswald'">FANSTASH</h2>
                <p class="text-white-50 small">
                    Tu destino definitivo para música física y mercancía oficial. 
                    Hecho por fans, para fans.
                </p>
            </div>

            <div class="col-md-4 text-center">
                <h6 class="text-uppercase fw-bold mb-3 ls-2">Explorar</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="tienda.php" class="text-white-50 text-decoration-none hover-white">Catálogo</a></li>
                    <li class="mb-2"><a href="artistas.php" class="text-white-50 text-decoration-none hover-white">Artistas</a></li>
                    <li class="mb-2"><a href="nosotros.php" class="text-white-50 text-decoration-none hover-white">Sobre Nosotros</a></li>
                </ul>
            </div>

            <div class="col-md-4 text-center text-md-end">
                <h6 class="text-uppercase fw-bold mb-3 ls-2">Soporte</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="faq.php" class="text-white-50 text-decoration-none hover-white">Preguntas Frecuentes</a></li>
                    <li class="mb-2"><a href="contacto.php" class="text-white-50 text-decoration-none hover-white">Contacto</a></li>
                    <li class="mb-2"><a href="terms.php" class="text-white-50 text-decoration-none hover-white">Términos y Condiciones</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-white-50 text-decoration-none hover-white">Política de Privacidad</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small text-white-50 mb-0">&copy; 2025 FanStash Music Store. Todos los derechos reservados.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <i class="bi bi-credit-card-2-front fs-4 me-2 text-white-50"></i>
                <i class="bi bi-paypal fs-4 me-2 text-white-50"></i>
                <i class="bi bi-cash-coin fs-4 text-white-50"></i>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-white:hover { color: white !important; text-decoration: underline !important; }
    .ls-2 { letter-spacing: 2px; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    const darkStyle = {
        background: '#000000',
        color: '#ffffff',
        confirmButtonColor: '#333333',
        iconColor: '#ffffff'
    };

    if (status === 'suscrito') {
        Swal.fire({
            ...darkStyle,
            title: 'TE HAS UNIDO AL CULTO',
            text: 'Revisa tu correo para confirmar tu entrada.',
            icon: 'success',
            confirmButtonText: 'ENTENDIDO'
        }).then(() => {
            window.history.replaceState(null, null, window.location.pathname);
        });
    } 
    else if (status === 'enviado') {
        Swal.fire({
            ...darkStyle,
            title: 'MENSAJE RECIBIDO',
            text: 'El equipo de Fanstash te responderá pronto.',
            icon: 'success',
            confirmButtonText: 'PERFECTO'
        }).then(() => {
            window.history.replaceState(null, null, window.location.pathname);
        });
    }
    else if (status === 'error') {
        Swal.fire({
            ...darkStyle,
            title: 'ERROR',
            text: 'Hubo un problema con tu correo. Inténtalo de nuevo.',
            icon: 'error',
            confirmButtonText: 'CERRAR'
        });
    }
</script>
</body>
</html>