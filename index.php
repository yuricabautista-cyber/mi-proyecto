
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Landing Page</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #101a2a, #263b65);
    color: white;
    display: flex;
    flex-direction: column;
}

/* ENCABEZADO */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 8%;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #8555ff;
}

header nav a {
    color: white;
    text-decoration: none;
    margin-left: 25px;
    transition: 0.3s;
}

header nav a:hover {
    color: #55ff66;
}

/* CONTENIDO PRINCIPAL */
main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 40px 20px;
}

.contenido {
    max-width: 750px;
}

.contenido h1 {
    font-size: 48px;
    margin-bottom: 20px;
}

.contenido h1 span {
    color: #d45e15;
}

.contenido p {
    color: #e1cbd1;
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 40px;
}

/* BOTONES */
.menu {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.boton {
    text-decoration: none;
    color: white;
    background: #d626d9;
    padding: 18px 35px;
    border-radius: 12px;
    font-size: 17px;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px #00000030;

   font-weight: bold; 
}

.boton4 {
    text-decoration: none;
    color: white;
    background: #fb660a;
    padding: 18px 35px;
    border-radius: 12px;
    font-size: 17px;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px #00000030;

   font-weight: bold; 
}

.boton:hover {
    background: #ff5555;
    color: #1e102a;
    transform: translateY(-5px);
}

/* PIE DE PAGINA */
footer {
    text-align: center;
    padding: 20px;
    color: #b894af;
    font-size: 14px;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    header {
        flex-direction: column;
        gap: 20px;
    }

    header nav a {
        margin: 0 8px;
    }

    .contenido h1 {
        font-size: 34px;
    }

    .menu {
        flex-direction: column;
        align-items: center;
    }

    .boton {
        width: 85%;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">saturno</div>

    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#menu">Menú</a>
    </nav>
</header>

<main id="inicio">
    <div class="contenido">

        <h1>yurica <span>katy bautista</span></h1>

        <p>
            Descubre nuestros servicios y encuentra
            todo lo que necesitas en un solo lugar.
        </p>


        <div class="menu" id="menu">
            <a href="pagina1.html" class="boton">noso 1</a>

            <a href="pagina2.html" class="boton">entrada 2</a>

            <a href="pagina3.html" class="boton">salir 3</a>
             <a href="pagina3.html" class="boton4">perfil 4</a>
        </div>

    </div>
</main>

<footer>
    © 2026 Mi Empresa - Todos los derechos reservados
</footer>

</body>
</html>
