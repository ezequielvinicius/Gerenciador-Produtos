<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Adicionar Produto</h1>
    <form action="index.php?action=add" method="post">
        <label for="name">Nome:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="description">Descrição:</label>
        <textarea id="description" name="description"></textarea><br>

        <label for="quantity">Quantidade:</label>
        <input type="number" id="quantity" name="quantity" required><br>

        <label for="price">Preço:</label>
        <input type="number" step="0.01" id="price" name="price" required><br>

        <button type="submit">Adicionar</button>
    </form>
    <a href="index.php">Voltar</a>
</body>
</html>