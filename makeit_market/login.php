<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="market.css">

</head>

<body>

    <div class="container-fluid">
        <div class="row justify-content-center align-content-center">
            <div class="col-8 barra">
                <h4 class="text-light">Makeit Market</h4>
            </div>
            <div class="col-4 text-right barra">
                <ul class="navbar-nav mr-auto">
                    <li>
                        <a href="#" class="px-3 text-light perfil dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user-circle user"></i></a>

                        <div class="dropdown-menu" aria-labelledby="navbar-dropdown">
                            <a class="dropdown-item menuperfil cerrar" href="inicio.php"><i class="fas fa-sign-out-alt m-1"></i>Salir
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="barra-lateral col-12 col-sm-auto">
                <nav class="menu d-flex d-sm-block justify-content-center flex-wrap">
                   <a href="inicio.php"><i class="fas fa-home"></i><span>Inicio</span></a>
                 <!--    <a href="#"><i class="bi bi-person-workspace"></i><span>Oficinas</span></a>
                    <a href="#"><i class="bi bi-buildings"></i><span>Diseño</span></a>
                    <a href="#"><i class="bi bi-shield-fill-check"></i><span>Seguridad</span></a>
                    <a href="#"><i class="bi bi-cart"></i><span>Comercio</span></a>
                    <a href="#"><i class="bi bi-person-walking"></i><span>Uniformes</span></a> -->
                </nav>
            </div>
            <main class="main col">
                <div class="row justify-content-center align-content-center text-center">
                    <div class="columna col-lg-6">
                        <div class="login-card">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold"><i class="bi bi-person-fill"></i></h2>
                                <p class="text-muted">Inicia sesión </p>
                            </div>
                            <form action="loguearse.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Usuario</label>
                                    <input type="text" class="form-control" name="usuario" required placeholder="Ingresa tu usuario">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" name="contraseña" required placeholder="••••••••">
                                </div>
                                <button type="submit" name="ingresar" class="btn btn-dark w-100">Ingresar</button>
                            </form>
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

    



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/646c794df3.js"></script>
</body>

    <footer>
    Copyright todos los derechos reservados a Makeit Market <br>
    MakeitMarket.com S.A.S. NIT 900.499.862-8 - Bogotá, Colombia
</footer>

</html>