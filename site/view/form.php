<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Novo Ponto Turístico</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header>
        <h1>Cadastrar Ponto Turístico</h1>
    </header>
    <main>
        <form method="post" action="index.php?action=salvar" class="formulario">
            <label>Nome:</label><br>
            <input type="text" name="nome" required><br><br>
            <label>Descrição:</label><br>
            <textarea name="descricao"></textarea><br><br>
            <label>Latitude:</label><br>
            <input type="text" name="latitude" required><br><br>
            <label>Longitude:</label><br>
            <input type="text" name="longitude" required><br><br>
            <button type="submit" class="btn">Salvar</button>
        </form>
        <div class="menu">
            <a href="index.php" class="btn">Voltar à Home</a>
        </div>
    </main>
</body>
</html>