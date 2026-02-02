<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>808. The number In the world. PT</title>
    <link rel="stylesheet" href="style.css">

<nav class="navbar">
    <ul>
        <li><a href="IndexProjeto.php">Inicio</a></li>
        <li><a href="SobreNos.php">Quem somos</a></li>
        <li><a href="carrinho.php">carrinho</a></li>
        <li><a href="FaleConnosco.php">Fale connosco</a></li>
    </ul>
</nav>
<h2>Fale diretamente com um responsável</h2>

<p>
    Tens alguma dúvida?
    <br>Preencha o formulário abaixo e vamos entrar em contacto consigo o mais rápido possível.
</p>

<!-- Formulário -->
<form id="form_contacto" action="#" method="post" target="_self" name="form_contacto">
    <fieldset>
        <legend>Informações Pessoais*</legend>

        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" size="40" placeholder="Escreve o teu nome" required><br><br>

        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" size="40" placeholder="808shop@exemplo.com" required><br><br>

        <label>Género:</label><br>
        <input type="radio" id="masculino" name="genero" value="Masculino" class="radio"> Masculino
        <input type="radio" id="feminino" name="genero" value="Feminino" class="radio"> Feminino
        <br><br>

    </fieldset>

    <fieldset>
        <legend>Mensagem</legend>

        <label for="tipo">Tipo de mensagem:</label><br>
        <select id="tipo" name="tipo" class="select">
            <option value="duvida">Dúvida</option>
            <option value="sugestao">Sugestão</option>
        </select><br><br>

        <label for="mensagem">Escreve a tua mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" cols="40" rows="8" placeholder="Escreve aqui..." required></textarea>
    </fieldset>

    <sub> "*" = obrigatório </sub>
    <br>
    <button type="submit" name="enviar" class="btn-enviar">Enviar</button>
    <button type="reset" name="limpar" class="btn-limpar">Limpar</button>
</form>

</head>
</html>