<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Inventário de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Inventário de Produtos</h1>
    <a href="index.php?action=add">Adicionar Produto</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Quantidade</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                    <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                    <td>R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></td>
                    <td>
                        <a href="index.php?action=edit&id=<?php echo $product['id']; ?>">Editar</a>
                        <a href="index.php?action=delete&id=<?php echo $product['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>