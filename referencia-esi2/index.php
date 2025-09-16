
<?php require "partials/header.php"; ?>

    <h1 class="text-center mb-4">Seleccione un color</h1>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <form action="colores-def.php" method="POST" class="card p-4 shadow">

                <div class="mb-3">
                    <label for="valor" class="form-label">Elige un color</label>

                    <select name="valor" id="valor" class="form-select">
                        <option value="verde">Verde</option>
                        <option value="amarillo">Amarillo</option>
                        <option value="azul">Azul</option>
                        <option value="rojo">Rojo</option>
                    </select>
                    
                </div>

                <button type="submit" class="btn btn-primary w-100">Ver mensaje</button>
            </form>

        </div>
    </div>

<?php require "partials/footer.php"; ?>
