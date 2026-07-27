<?php

include_once("./functions.php");

session_start();

$generated_password = "";

if (isset($_GET['pw-length']) && $_GET['pw-length'] >= 4) {

    $letters = isset($_GET['letters']);
    $numbers = isset($_GET['numbers']);
    $symbols = isset($_GET['symbols']);

    $generated_password = generatePassword($_GET['pw-length'], $letters, $numbers, $symbols);
}


if ($generated_password !== "") {

    $_SESSION['password'] = $generated_password;
    header('Location: ./result.php');
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <h1>Generatore password efficaci</h1>
        <form action="" method="GET">
            <div class="my-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="letters" id="letters" value="1" checked>
                    <label class="form-check-label" for="letters">Lettere</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="numbers" id="numbers" value="1" checked>
                    <label class="form-check-label" for="numbers">Numeri</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="symbols" id="symbols" value="1" checked>
                    <label class="form-check-label" for="symbols">Simboli</label>
                </div>
            </div>
            <label for="pw-length">Lunghezza Password:</label>
            <input type="number" name="pw-length" id="pw-length" min="4" max="40">
            <button type="submit">Genera</button>
        </form>

        <?php
        if (isset($_GET['pw-length']) && strlen($generated_password) === 0) {
        ?>
            <div class="alert alert-danger mt-3">
                Scegli di quanti caratteri vuoi che sia la password
            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>