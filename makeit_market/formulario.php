<?php
    session_start();

    if (!isset($_SESSION['username'])) {
        header("location: login.php");
        exit();
    }

    $usuario = $_SESSION ['username'];



?>

 
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="market.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


</head>

<body>

    <div class="container-fluid">
        <div class="row justify-content-center align-content-center">
            <div class="col-8 barra">
                <h4 class="text-light">Makeit  market</h4>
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
                   <!--
                    <a href="#"><i class="bi bi-person-workspace"></i><span>Oficinas</span></a>
                    <a href="#"><i class="bi bi-buildings"></i><span>Diseño</span></a>
                    <a href="#"><i class="bi bi-shield-fill-check"></i><span>Seguridad</span></a>
                    <a href="#"><i class="bi bi-cart"></i><span>Comercio</span></a>
                    <a href="#"><i class="bi bi-person-walking"></i><span>Uniformes</span></a> -->
                </nav>
            </div>
            <main class="main col">
                        <div class="row justify-content-center align-content-center text-center">
                            <div class="columna col-lg-10">
                                <div class="col-md-9 col-lg-10 d-flex align-items-center justify-content-center py-5">
                                <div class="card-form">

                                    <h2>Nuevo producto</h2>

                                    <form >
                                       
                                        <div class="mb-3">
                                            <label id="CAT" class="form-label">Categoria</label>
                                            <select  id="SEL" class="form-select">
                                                <option selected>Seleccionar</option>
                                                <option>Arquitectura y diseño</option>
                                                <option>Equipamiento  para  comercios</option>
                                                <option>Uniforme y Ropa de trabajo</option>
                                                <option>Equipamiento de Oficinas</option>
                                                <option>Seguridad laboral</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Marca</label>
                                            <select  id="SEL" class="form-select">
                                                 <option selected>Seleccionar</option>
                                                <option>IKEA</option>
                                                <option>Noblechair</option>
                                                <option>Razer</option>
                                                <option>Lakeland Fire</option>
                                                <option>Iturri</option>
                                                <option>Fem S.A.</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Nombre del producto</label>
                                            <input type="text" class="form-control" required placeholder="Ej: Escritorio">
                                        </div>

                                        

                                        <div class="mb-3">
                                            <label class="form-label">Código</label>
                                            <input type="text" class="form-control" required placeholder="Ej: C567576">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Descripción del producto</label>
                                            <textarea class="form-control" rows="3"  placeholder="Ejemplo:  Color/Capacidad/Medidas"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Precio</label>
                                            <input type="number" class="form-control" placeholder="$">
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label">Insertar imágenes</label>
                                            <div class="image-box">+</div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-3">
                                            <button type="button" class="btn btn-yellow"> <a href="login.php"></a>Cancelar</button>
                                            <button type="submit" class="btn btn-yellow">Ingresar</button>
                                        </div>
                                    </form>

                                </div>
                           </div>
                        </div>
                     </div>
            </main>
        </div>
    </div>
    <footer>
    Copyright todos los derechos reservados a Makeit Market <br>
    MakeitMarket.com S.A.S. NIT 900.499.862-8 - Bogotá, Colombia
</footer>





    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/646c794df3.js"></script>
</body>

</html>