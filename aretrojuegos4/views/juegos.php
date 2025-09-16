<?php
//el archivo con los datos se  llama productos.php en la carpeta data 
//esto es el archivo comics de tienda comics
//la funcion de array de datos se llama catalogo_completo()

//pildora

/* "id" => 1,
            "consola" => "arcade",
            "categoria" => "accion",
            "titulo" => "contra",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "accion/contra" */ 





//pildora anterios
   /*"id" => 17,
            "personaje" => "mujer_maravilla",
            "serie" => "Wonder Woman",
            "volumen" => 2,
            "numero" => 2,
            "titulo" => "La Espada de Hephaestus",
            "publicacion" => "Marzo, 1987",
            "guion" => "George Pérez",
            "arte" => "George Pérez",
            "bajada" => "Wonder Woman busca la legendaria espada de Hephaestus para detener una amenaza inminente.",
            "portada" => "mujermaravilla5.jpg",
            "precio" => 3400
            */  

//function catalogo_todos_juegos() =catalogo_x_personajes($claseDeJuego);

 //$serieSeleccionada es $claseDeJuego
//$productos es $juego
//$miTituloBonito es $tituloJuego
//$comic es $retroJuego

    require_once "data/productos.php";   //exportacion de los datos de la carpeta data

    $claseDeJuego = isset($_GET['ser']) ? $_GET['ser'] : FALSE; //operador ternario, $GET es una veriable global si esta ser, que viene del index, le da true, sino, con la llave  

   //$juego= catalogo_todos_juegos($claseDeJuego);
   $juego= x_clase_juego($claseDeJuego);
   
    

   
    $tituloJuego =  $claseDeJuego ? ucwords($claseDeJuego) : FALSE; //reemplaza los _ por blancos

    /* COUNT: que va encontrar los productos que estan dentro de mi array , >0 trae algun producto */

?>


<h1 class="text-center my-5">Juegos de  <?= $tituloJuego ?> </h1> <!--preguntar-->


<div class="row">
    <?php  if(count($juego)){  ?>
    <?php foreach($juego as  $retroJuego){  ?>
    <div class="col-3">
        <div class="card mb-3">
            <img height="400px" src="img/<?=   $retroJuego['portada'] ?>" class="card-img-top" alt="<?=  $retroJuego['categoria'] ?>">
            <div class="card-body">
                <p class="fs-6 fw-bold text-danger"><?=   $retroJuego['titulo'] ?> - Vol.<?=   $retroJuego['consola'] ?>  - #<?=  $retroJuego['publicacion'] ?></p>
                <h5 class="card-title"><?=   $retroJuego['titulo'] ?></h5>
                <p class="card-text"><?=  substr( $retroJuego['bajada'],0,60) ?>...</p>
            </div>
         
            <div class="card-body">
               <!-- <p class="fs-3 mb-3 fw-bold text-danger text-center">$<?=  $comic['precio'] ?></p>-->
                <a href="index.php?sec=particular&id=<?= $retroJuego['id']  ?>" class="btn btn-danger w-100 fw-bold">Ver mas</a>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php }else{ ?>
        <div class="col-12">
            <h2 class="text-center text-danger mb-5"> No se encontraron mas retrojuegos</h2>
        </div>
    
    <?php } ?>   

</div>