<?php include "assets/php/header.php"; ?>

<div class="container-cont">

    <h2>Conversemos sobre tu Proyecto</h2>

    <p>
        ¿Tienes una idea o un espacio que necesita encontrar su calma? Cuéntanos un poco sobre tu jardín y el tipo de servicio que te interesa. Te contactaremos en menos de 24 horas para comenzar a planificar tu santuario.
    </p>

    <p>
        A continuación, se incluiría un formulario básico con campos para Nombre, Email, Teléfono, Tipo de Servicio (lista de opciones) y Mensaje.
    </p>

    <p>
        <span class="s-bold">Teléfono:</span> +34 123 45 67 89
    </p>

    <form action="/submit-contact" method="POST">
        
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div>
            <label for="email">Mail:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
        </div>

        <div>
            <button type="submit">Enviar</button>
        </div>

    </form>

</div>

<?php include "assets/php/sidebar.php"; ?>
<?php include "assets/php/footer.php"; ?>