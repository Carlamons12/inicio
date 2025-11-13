<?php
    include 'php/components.php';
    include 'php/session.php';
?>
<!DOCTYPE html>
<html lang="es" data-mdb-theme="light">
    <head>
        <?php headContent("Administracion de Peliculas"); ?>
    </head>
    <body class="p-3">
        <nav class="nav-session mb-3">
            <div>
                <img src="static/img/utc_logo.webp" alt="Logo">
                <span>Peliculas</span>
            </div>
            
        </nav>

        <form action="insertLevel" class="card card-450 mb-3" id="levelsMovie">
            <div class="card-header text-center">
                <h3>Registrar Clasificaciones</h3>
            </div>
            <div class="card-body">
                <div class="form-outline" data-mdb-input-init>
                    <input type="text" id="description" name="description" class="form-control" />
                    <label class="form-label" for="description">Descripcion:</label>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-detail btn-block">
                    Agregar<i class="fas fa-plus-circle ms-2"></i>
                </button>
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Descripcion</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="levelsTableBody">
                        <tr>
                            <td>1</td>
                            <td>Descripcion 1</td>
                            <td><button >1</button></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Descripcion 2</td>
                            <td><button>2</button></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Descripcion 3</td>
                            <td><button>3</button></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Descripcion 4</td>
                            <td><button>4</button></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Descripcion 5</td>
                            <td><button>5</button></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

    <!-- <body>
    
        <h1>Administrar Peliculas</h1>
        <h2>Bienvenido <?php echo $_SESSION['Usuario'] ?></h2> -->


        <?php footerScripts(); ?>
    </body>
</html>