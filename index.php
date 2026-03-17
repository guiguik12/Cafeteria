<!doctype html>
<html lang="pt-br">
<?php
require_once "assets/cafe.php";
require_once "assets/almoco.php";
$cafes = [
    new CafeDaManha("Café Cremoso", 5.0, "Café cremoso irresistivelmente suave e que envolve seu paladar"),
    new CafeDaManha("Café com Leite", 2.0, "A harmonia perfeita do café e do leite, uma experiência reconfortante"),
    new CafeDaManha("Cappuccino", 7.0, "Café suave, leite cremoso e uma pitada de sabor adocicado"),
    new CafeDaManha("Café Gelado", 3.0, "Café gelado refrescante, adoçado e com notas sutis de baunilha ou caramelo."),
];
$almocos = [
    new Almoco("Bife", 27.90, "Bife, arroz com feijão e uma deliciosa batata frita"),
    new Almoco("Filé de peixe", 24.99, "Filé de peixe salmão assado, arroz, feijão verde e tomate."),
    new Almoco("Frango", 23.00, "Saboroso frango à milanesa com batatas fritas, salada de repolho e molho picante"),
    new Almoco("Fettuccine", 22.50, "Prato italiano autêntico da massa do fettuccine com peito de frango grelhado")
];

$imagens = [
    "Café Cremoso" => "cafe-cremoso.jpg",
    "Café com Leite" => "cafe-com-leite.jpg",
    "Cappuccino" => "cappuccino.jpg",
    "Café Gelado" => "cafe-gelado.jpg",
    "Bife" => "bife.jpg",
    "Filé de peixe" => "prato-peixe.jpg",
    "Frango" => "prato-frango.jpg",
    "Fettuccine" => "fettuccine.jpg",
];


?>




<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="img/icone-serenatto.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Serenatto - Cardápio</title>
</head>

<body>
    <main>
        <section class="container-banner">
            <div class="container-texto-banner">
                <img src="img/logo-serenatto.png" class="logo" alt="logo-serenatto">
            </div>
        </section>
        <h2>Cardápio Digital</h2>

        <section class="container-cafe-manha">
            <div class="container-cafe-manha-titulo">
                <h3>Opções para o Café</h3>
                <img class="ornaments" src="img/ornaments-coffee.png" alt="ornaments">
            </div>
            <div class="container-cafe-manha-produtos">

                <?php foreach ($cafes as $cafe): ?>
                    <div class="container-produto">
                        <div class="container-foto">
                            <img src="img/<?= $imagens[$cafe->getNome()] ?>" alt="<?= $cafe->getNome() ?>">
                        </div>
                        <p><?= $cafe->getNome() ?></p>
                        <p><?= $cafe->getDescricao() ?></p>
                        <p>R$ <?= $cafe->getPrecoFormatado() ?></p>
                    </div>
                <?php endforeach; ?>

            </div>
        </section>

        <section class="container-almoco">
            <div class="container-almoco-titulo">
                <h3>Opções para o Almoço</h3>
                <img class="ornaments" src="img/ornaments-coffee.png" alt="ornaments">
            </div>
            <div class="container-almoco-produtos">
                <?php foreach ($almocos as $almoco): ?>
                    <div class="container-produto">
                        <div class="container-foto">
                            <img src="img/<?= $imagens[$almoco->getNome()] ?>" alt="<? $almoco->getNome() ?>">
                        </div>
                        <p><?= $almoco->getNome() ?></p>
                        <p><?= $almoco->getDescricao() ?></p>
                        <p>R$ <?= $almoco->getPrecoFormatado() ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>

</html>