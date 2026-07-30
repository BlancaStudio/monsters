<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Juego de la Homeopatía</title>

    <link
        rel="stylesheet"
        href="css/index.css?v=30"
    >

</head>

<body>

    <main class="pantalla-inicio">

        <img
            class="fondo-inicio"
            src="assets/imagenes/inicio/fondo-inicio.png"
            alt=""
        >

        <section class="interfaz-inicio">

            <div class="zona-titulo">

                <img
                    class="letrero-homeopatia"
                    src="assets/imagenes/inicio/letrero-homeopatia.png"
                    alt="Juego de la Homeopatía"
                >

                <img
                    class="logo-hoja"
                    src="assets/imagenes/inicio/logo-hojaazul.png"
                    alt="Logotipo"
                >

            </div>

            <a
                class="boton boton-jugar"
                href="ruleta.php"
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