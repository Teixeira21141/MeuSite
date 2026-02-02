<?php
session_start();

// Inicializar carrinho
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Adicionar item ao carrinho
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['produto'], $_POST['preco'], $_POST['tamanho'])) {
    $item = [
        "produto" => htmlspecialchars($_POST['produto']),
        "preco" => floatval($_POST['preco']),
        "tamanho" => htmlspecialchars($_POST['tamanho'])
    ];

    $_SESSION['carrinho'][] = $item;
}

// Remover item do carrinho
if (isset($_GET['remover'])) {
    $index = intval($_GET['remover']);
    if (isset($_SESSION['carrinho'][$index])) {
        unset($_SESSION['carrinho'][$index]);
        // Reorganizar índices
        $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    }
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'];
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - 808</title>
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

<h2>O seu carrinho</h2>

<?php if (empty($_SESSION['carrinho'])): ?>
    <p>O carrinho está vazio.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Tamanho</th>
                <th>Preço (€)</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['carrinho'] as $index => $item): ?>
                <tr>
                    <td><?= $item['produto'] ?></td>
                    <td><?= $item['tamanho'] ?></td>
                    <td><?= number_format($item['preco'], 2) ?></td>
                    <td><a href="?remover=<?= $index ?>" onclick="return confirm('Remover este item?')">Remover</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><strong>Total: <?= number_format($total, 2) ?>€</strong></p>
<?php endif; ?>

</body>
</html>
