<?php
$generated_password = "";

if (isset($_GET['pw-length']) && $_GET['pw-length'] > 0) {

    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!?&%$<>^+-*/()[]{}';

    for ($i = 0; $i < $_GET['pw-length']; $i++) {
        $random_character = rand(0, strlen($characters) - 1);
        $picked_character = $characters[$random_character];
        $generated_password .= $picked_character;
    }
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
            <label for="pw-length">Lunghezza Password:</label>
            <input type="number" name="pw-length" id="pw-length" min="4" max="40">
            <button type="submit">Genera</button>
        </form>
        <?php
        if (strlen($generated_password) > 0) {
        ?>
            <div class="alert alert-success mt-3">
                La tua password è: <strong><?php echo $generated_password ?></strong>
            </div>
        <?php
        }
        ?>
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