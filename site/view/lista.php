<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pontos Cadastrados</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body class="container">
    <header class="lateral">
        <h1 class="logos-sidebar">ChorumeGram</h1>
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://uxwing.com/wp-content/themes/uxwing/download/web-app-development/home-page-white-icon.png" alt="" class="icones">
            <p>Pagina Inicial</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://www.citypng.com/public/uploads/preview/white-search-icon-button-png-img-735811696240431a0p3ex0i2v.png" alt="" class="icones">
            <p>Pesquisa</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://img.icons8.com/ios7/512w/FFFFFF/compass--v2.png" alt="" class="icones">
            <p>Explorar</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://static.virtubox.io/project/file/20240315-071412-jmmm-lovepik_com-450131562-message-instagram.png" alt="" class="icones">
            <p>Mensagens</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://i.pinimg.com/564x/7e/b7/69/7eb769656fab5577d247737e3ab033d2.jpg" alt="" class="icones">
            <p>Notificacoes</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://img.icons8.com/ios7/600/FFFFFF/plus--v2.png" alt="" class="icones">
            <p>Criar</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://img.icons8.com/ios7/512/FFFFFF/power-bi.png" alt="" class="icones">
            <p>Painel</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://img.icons8.com/ios11/512w/FFFFFF/person-male.png" alt="" class="icones">
            <p>Perfil</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://registry.npmmirror.com/@lobehub/icons-static-png/latest/files/dark/meta.png" alt="" class="icones">
            <p>Meta AI</p>
        </a> 
        <a href="index.php" id="opcoes" class="sidebar">
            <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
            <p>Threads</p>
        </a> 
    </header>

    <main>
        <ul class="lista-pontos">
            <?php foreach ($pontos as $p): ?>
                <li>
                    <h3><?= htmlspecialchars($p->nome) ?></h3>
                    <p><?= htmlspecialchars($p->descricao) ?></p>
                </li>
            <?php endforeach; ?>z
        </ul>
    </main>

    <aside>
        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Mudar</a>
        </div>

        <div id="opcoes">
                    <p>Sugestoes para voce</p>
                    <a href="#" class="link-follow">Ver tudo</a>
        </div>
        
        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Seguir</a>
        </div>

        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Seguir</a>
        </div>

        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Seguir</a>
        </div>

        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Seguir</a>
        </div>

        <div id="opcoes">
                <img src="https://assets.ifttt.com/images/channels/734120843/icons/monochrome_large.webp" alt="" class="icones">
                <div>
                    <p>user_test_ui</p>
                    <p>Usuario Teste</p>
                </div>
                <a href="#" class="link-follow">Seguir</a>
        </div>
    </aside>

</body>
</html>