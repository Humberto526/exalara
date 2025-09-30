<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica Dental Sonrisa Perfecta</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
</head>
<body>

 
    <header class="header">
        <div class="header-content">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Clínica" class="logo">
            <div>
                <h1>Clínica Dental Sonrisa Perfecta</h1>
                <p>Cuidamos tu sonrisa con los mejores profesionales</p>
            </div>
        </div>
    </header>


    <section class="section servicios">
        <h2>Nuestros Servicios</h2>
        <div class="grid-servicios">
            <div class="card">
                <h3>Limpieza Dental</h3>
                <p>Mantén tu sonrisa saludable y brillante con nuestros tratamientos profesionales.</p>
            </div>
            <div class="card">
                <h3>Ortodoncia</h3>
                <p>Corrección de la alineación de los dientes para una sonrisa perfecta.</p>
            </div>
            <div class="card">
                <h3>Implantes Dentales</h3>
                <p>Soluciones duraderas para reemplazar dientes perdidos y recuperar tu confianza.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section cta">
        <h2>Agenda tu cita hoy</h2>
        <p>¡Contáctanos y empieza a cuidar tu sonrisa!</p>
        <a href="#contacto" class="btn-primary">Contactar</a>
    </section>

    <!-- Formulario de contacto -->
    <section id="contacto" class="section contacto">
        <h2>Contáctanos</h2>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contacto.enviar') }}" method="POST" class="form-contacto">
            @csrf
            <input type="text" name="nombre" placeholder="Tu nombre" required>
            <input type="email" name="email" placeholder="Tu correo electrónico" required>
            <textarea name="mensaje" placeholder="Tu mensaje" rows="5" required></textarea>
            <button type="submit">Enviar</button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Clínica Dental Sonrisa Perfecta | Dirección: Calle Ejemplo 123, Ciudad | Tel: 123-456-789</p>
        <div class="socials">
            <a href="#">Facebook</a> | <a href="#">Instagram</a> | <a href="#">WhatsApp</a>
        </div>
    </footer>

</body>
</html>
