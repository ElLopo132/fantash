<?php require_once 'includes/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row g-0 border border-dark">
        
        <div class="col-lg-5 bg-black text-white p-5 d-flex flex-column justify-content-center">
            <h2 class="text-uppercase fw-bold mb-4" style="font-family:'Oswald'">CONTÁCTANOS</h2>
            <p class="mb-5 text-white-50">Estamos aquí para ayudarte con tu pedido, preguntas sobre productos o colaboraciones.</p>
            
            <div class="mb-4">
                <h6 class="text-uppercase fw-bold mb-1">Email</h6>
                <p class="text-white-50">fanstash@alwaysdata.net</p>
            </div>
            
            <div class="mb-4">
                <h6 class="text-uppercase fw-bold mb-1">Horario</h6>
                <p class="text-white-50">Lun - Vie: 9:00 AM - 6:00 PM</p>
            </div>

            <div class="mt-auto">
                <a href="https://www.instagram.com/fanstashstore/" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-twitter-x fs-4"></i></a>
                <a href="#" class="text-white"><i class="bi bi-facebook fs-4"></i></a>
            </div>
        </div>

        <div class="col-lg-7 bg-white p-5">
    <form action="enviar.php" method="POST">
        
        <input type="hidden" name="tipo_formulario" value="contacto">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="small fw-bold mb-1">NOMBRE</label>
                <input type="text" name="nombre" class="form-control rounded-0 border-dark" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="small fw-bold mb-1">EMAIL</label>
                <input type="email" name="email" class="form-control rounded-0 border-dark" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="small fw-bold mb-1">ASUNTO</label>
            <select name="asunto_opcion" class="form-select rounded-0 border-dark">
                <option value="Estado de mi pedido">Estado de mi pedido</option>
                <option value="Duda sobre producto">Duda sobre producto</option>
                <option value="Devoluciones">Devoluciones</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="small fw-bold mb-1">MENSAJE</label>
            <textarea name="mensaje" class="form-control rounded-0 border-dark" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold">ENVIAR MENSAJE</button>
    </form>
</div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>