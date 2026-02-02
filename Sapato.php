<?php
// Array com as roupas, preços e tamanhos
$roupas = [
    "Air Max 95" => [
        "imagem" => "AirMax.png",
        "preco" => "189,99€",
        "tamanhos" => ["40", "41", "42", "43", "44"]
    ],
    "Asics Gel" => [
        "imagem" => "AsicS.png",
        "preco" => "179,99€",
        "tamanhos" => ["-", "41", "42", "43", "44"]
    ],
    "Dior" => [
        "imagem" => "Dior.png",
        "preco" => "2099,99€",
        "tamanhos" => ["40", "41", "42", "-", "44","-"]
    ]
];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>808. The number In the world. PT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <ul>
        <li><a href="IndexProjeto.php">Inicio</a></li>
        <li><a href="SobreNos.php">Quem somos</a></li>
        <li><a href="carrinho.php">carrinho</a></li>
        <li><a href="FaleConnosco.php">Fale connosco</a></li>
    </ul>
</nav>

<p class="frase">Todos os produtos aqui!</p>

<div class="produtos">
    <?php foreach ($roupas as $nome => $dados): ?>
        <div class="produto">
            <img src="<?= $dados['imagem'] ?>" alt="<?= $nome ?>">
            <h3><?= $nome ?></h3>
            <p>Preço: <?= $dados['preco'] ?></p>

            <p>Tamanhos disponíveis:</p>

            <form method="post" action="carrinho.php">
                <select name="tamanho" required>
                    <option value="">Escolher tamanho</option>
                    <?php foreach ($dados['tamanhos'] as $tamanho): ?>
                        <option value="<?= $tamanho ?>"><?= $tamanho ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="hidden" name="produto" value="<?= $nome ?>">
                <input type="hidden" name="preco" value="<?= $dados['preco'] ?>">

                <button type="submit">Adicionar ao carrinho</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
