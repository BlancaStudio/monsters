<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Oca Ockham</title>

    <link
        rel="stylesheet"
        href="css/index.css?v=30"
    >

    <style>
.boton-volver {
    position: fixed;
    z-index: 1000;
    top: 28px;
    left: 5%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 19px;
    color: #075b60;
    background: rgba(255, 255, 255, .68);
    border: 1px solid rgba(7, 91, 96, .30);
    border-radius: 999px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-decoration: none;
    transition: transform .2s ease, background .2s ease;
}

.boton-volver:hover {
    transform: translateX(-4px);
    background: rgba(255, 255, 255, .96);
}
</style>

</head>

<body>

<a class="boton-volver" href="index.php">
   ← VOLVER
</a>

    <main class="pantalla-inicio" style="background: #fff;">

        

        <section class="interfaz-inicio">

            <div class="zona-titulo">

                <img
                    class="letrero-homeopatia"
                    src="assets/imagenes/inicio/letrero-oca-ockham.png"
                    alt="Oca Ockham"
                >

               

            </div>

            <a
                class="boton boton-jugar"
                href="consentimiento.php"
            >
                <img
                    src="assets/imagenes/inicio/boton-jugar-nuevo.png"
                    alt="Jugar"
                >
            </a>

            <div class="botones-secundarios">

                <a
                    class="boton boton-instrucciones"
                    href="instrucciones.php"
                >
                    <img
                        src="assets/imagenes/inicio/boton-instrucciones.png"
                        alt="Instrucciones"
                    >
                </a>

                <a
                    class="boton boton-sobre"
                    href="sobre.php"
                >
                    <img
                        src="assets/imagenes/inicio/boton-sobrehomeopatia.png"
                        alt="Sobre la homeopatía"
                    >
                </a>

            </div>

            <!-- BOTÓN OPCIONES = ACCESO PRIVADO -->

            <a
                class="boton boton-opciones"
                href="admin/login.php"
                title="Acceso privado"
                aria-label="Acceso al panel de administración"
            >
                <img
                    src="assets/imagenes/inicio/boton-opciones.png"
                    alt="Opciones"
                >
            </a>

        </section>

    </main>

</body>

</html>
