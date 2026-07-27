<?php
session_start();

$generated_password = $_SESSION['password'] ?? '';

if ($generated_password === "") {

    header('Location:./index.php');
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Password Generata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <h2>Risultato del Password Generator</h2>
        <?php
        if (strlen($generated_password) > 0) {
        ?>
            <div class="alert alert-success mt-3">
                La tua password è: <strong><?php echo $generated_password ?></strong>
            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>