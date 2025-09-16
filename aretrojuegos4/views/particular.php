

<?php
require_once "data/productos.php";

$id = isset($_GET['id']) ? $_GET['id'] : FALSE;

$retroJuego = juegos_x_id($id);

?>



<div class="row">
    <?php if (isset($retroJuego)) { ?>
        <h1 class="text-center my-5"><?= $retroJuego['consola'] ?> - Vol.<?= $retroJuego['categoria'] ?> - #<?= $retroJuego
['titulo'] ?></h1>

        <div class="col">
            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="img/<?= $retroJuego['portada'] ?>" class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><?= $retroJuego['titulo'] ?></h5>
                            <p class="card-text"><?= $retroJuego['bajada'] ?></p>
                        </div>
                      
                        <div class="card-body">
                          
                            <a href="index.php?sec=contacto" class="btn btn-danger w-100 fw-bold">Comprar</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    <?php } else { ?>
        <h2 class="text-center m-5 text-danger">No se encontro el retrojuego deseado</h2>
    <?php }  ?>


</div>


