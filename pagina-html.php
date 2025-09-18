<?php
$faculdade = "FATEC Jahu";
?>

<!-- JAMAIS REALIZE ECHO ANTES DO <!DOCTYPE html> -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML + PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1 class="mx-5 mb-3 mt-4">PHP + HTML</h1>

    <a href="https://fatecjahu.edu.br/" class="btn btn-primary mx-5 mb-3" target="_blank"><?php echo $faculdade; ?></a>

    <?php
    $local = "Rua Frei Galvão, s/n - Jaú - SP";
    $foto = "https://fatecjahu.edu.br/wp-content/uploads/2024/09/logofatecsite.png";
    $telefone = "(14) 3624-8000";
    $email = "contato@fatecjahu.edu.br";
    $html = "<div class='alert alert-primary mx-5' role='alert'> $faculdade </div>";
    $site = "https://fatecjahu.edu.br/";
    echo $html;
    ?>

    <div class="card mx-5" style="width: 18rem;">
        <img src="<?= $foto ?>" class="card-img-top m" alt="<?php echo $faculdade; ?>">
        <div class="card-body">
            <h5 class="card-title"><?= $faculdade ?></h5>
            <p class="card-text"> <?= $local ?></p>
            <p class="card-text"> Telefone:
                <a href="tel:<?= $telefone ?>"> <?= $telefone ?></a>
            </p>
            <p class="card-text"> Email:
                <a href="mailto:<?= $email ?>"> <?= $email ?></a>
            </p>
            <a href="<?= $site ?>" target="_blank" class="btn btn-primary">IR PARA O SITE</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>