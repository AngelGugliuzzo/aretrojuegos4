<?php

 require ("partials/header.php");
?>

    <main class="container">
        <?php
        require ("views/$vista.php")  ? "views/$vista.php" : "views/404.php";
        ?>
    </main>

<?php
    require("partials/footer.php");
?>
