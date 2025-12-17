<?php require_once 'includes/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="border-bottom border-dark mb-5 pb-2 text-center">
                <h1 class="display-4 fw-bold text-uppercase" style="font-family:'Oswald'">PREGUNTAS FRECUENTES</h1>
                <p class="text-muted text-uppercase ls-2">Todo lo que necesitas saber antes de comprar</p>
            </div>

            <div class="accordion accordion-flush" id="faqAccordion">
                
                <div class="accordion-item border-bottom border-dark">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-uppercase fw-bold text-dark shadow-none py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            ¿CUÁNTO TARDA EL ENVÍO?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Procesamos los pedidos en 24-48 horas hábiles. Una vez enviado, el tiempo de entrega estándar es de <strong>3 a 5 días hábiles</strong> dependiendo de tu ubicación. Recibirás un número de guía para rastrear tu paquete en todo momento.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom border-dark">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-uppercase fw-bold text-dark shadow-none py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            ¿LOS VINILOS SON NUEVOS Y SELLADOS?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Absolutamente. Todos nuestros productos son <strong>100% oficiales, nuevos y sellados de fábrica</strong>. No vendemos copias usadas ni bootlegs (piratas), a menos que se especifique claramente como "Vintage/Used" en el título del producto.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom border-dark">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-uppercase fw-bold text-dark shadow-none py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            POLÍTICA DE DEVOLUCIONES
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Aceptamos devoluciones dentro de los <strong>30 días</strong> posteriores a la compra, siempre y cuando el producto esté cerrado y en su condición original. Si el producto llegó dañado (disco doblado o roto), contáctanos inmediatamente para un reemplazo sin costo.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom border-dark">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-uppercase fw-bold text-dark shadow-none py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            ¿QUÉ MÉTODOS DE PAGO ACEPTAN?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Aceptamos todas las tarjetas de crédito y débito (Visa, Mastercard, Amex) y pagos en efectivo en OXXO a través de nuestra plataforma segura <strong>Mercado Pago</strong>.
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-5 p-4 bg-light border border-dark text-center">
                <h5 class="fw-bold text-uppercase mb-2">¿NO ENCONTRASTE TU RESPUESTA?</h5>
                <a href="contacto.php" class="btn btn-dark rounded-0 px-4">CONTÁCTANOS</a>
            </div>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>