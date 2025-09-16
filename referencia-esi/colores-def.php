<?php


    // logica backend
    // $_SERVER["REQUEST_METHOD"]

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        //Capturar cada uno de los colores :  amarillo, verde, azul o rojo
        $valor = $_POST['valor'];

         echo "<pre>";
         var_dump($valor);
        echo "<pre>";
        

        $mensaje = [
            "verde" => [
                "mensaje" => "naturaleza, crecimiento, fertilidad, dinero , aire libre",
                "clase" => "success",
                "img" => "verde.jfif"
            ]
        ];



        
    }
    


    

?>


<?php require "partials/header.php" ?>

<?php require "partials/footer.php" ?>