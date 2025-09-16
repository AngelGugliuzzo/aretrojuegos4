

        
        <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = $_POST['valor'];

    // Array de definiciones de colores
    $mensaje = [
        "verde" => [
            "mensaje" => "Naturaleza, crecimiento, fertilidad, dinero, aire libre",
            "clase" => "success",
            "img" => "verde.jfif"
        ],
        "amarillo" => [
            "mensaje" => "Alegría, energía, creatividad, luz, optimismo",
            "clase" => "warning",
            "img" => "amarillo.webp"
        ],
        "azul" => [
            "mensaje" => "Tranquilidad, confianza, sabiduría, cielo, mar",
            "clase" => "primary",
            "img" => "azul.jpg"
        ],
        "rojo" => [
            "mensaje" => "Pasión, amor, energía, fuerza, peligro",
            "clase" => "danger",
            "img" => "rojo.jpg"
        ]
    ];

    $colorSeleccionado = $mensaje[$valor];
}
?>

<?php require "partials/header.php"; ?>

<?php if (isset($colorSeleccionado)) : ?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-<?php echo $colorSeleccionado['clase']; ?>">
                <img src="img/<?php echo $colorSeleccionado['img']; ?>" 
                     class="card-img-top" 
                     alt="<?php echo $valor; ?>">
                <div class="card-body text-center">
                    <h5 class="card-title text-<?php echo $colorSeleccionado['clase']; ?>">
                        <?php echo ucfirst($valor); ?>
                    </h5>
                    <p class="card-text">
                        <?php echo $colorSeleccionado['mensaje']; ?>
                    </p>
                    <a href="index.php" class="btn btn-outline-dark">Volver</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require "partials/footer.php"; ?>

    


    

?>


<?php require "partials/header.php" ?>

<?php require "partials/footer.php" ?>