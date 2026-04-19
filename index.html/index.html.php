<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laser & Transportes | Póvoa</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { background: #f8f9fa; color: #333; }
        .hero { background: #212529; color: white; padding: 60px 0; }
        .card-service { border: none; transition: 0.3s; }
        .card-service:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    <section class="hero text-center">
        <h1>Serviços de Laser e Mudanças</h1>
        <p>Qualidade na gravação, confiança no transporte.</p>
    </section>

    <div class="container my-5">
        <div class="row g-4">
            <!-- Serviço 1 -->
            <div class="col-md-6">
                <div class="card card-service p-4 shadow-sm text-center">
                    <h3>Gravação Laser DIY</h3>
                    <p>Anime, Pokémon, QR Codes e personalização em madeira.</p>
                </div>
            </div>
            <!-- Serviço 2 -->
            <div class="col-md-6">
                <div class="card card-service p-4 shadow-sm text-center">
                    <h3>Mudanças e Entregas</h3>
                    <p>Serviço de carrinha disponível para a zona da Póvoa e arredores.</p>
                </div>
            </div>
        </div>

        <!-- Formulário -->
        <div class="row mt-5 justify-content-center">
            <div class="col-md-8">
                <div class="bg-white p-4 shadow-sm rounded">
                    <h3 class="text-center mb-4">Pedir Orçamento</h3>
                    <!-- Substitui o link abaixo pelo que o Formspree te der -->
                    <form action="https://formspree.io" method="POST">
                        <div class="mb-3">
                            <label class="form-label">O teu nome</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">O teu Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">O que precisas?</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Ex: Mudança de um quarto ou gravação de um Pikachu..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Enviar Pedido</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 bg-dark text-white mt-5">
        <p>Pagamentos via <strong>MBWay</strong> disponível</p>
    </footer>

</body>
</html> 