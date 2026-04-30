<?php
require_once 'crud.php';



?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playlist</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
</head>

<body>

    <h1>Playlist</h1>
    <div class="estoque">

        <div class="cabecalho">
            <div>Musica</div>
            <div>Duracao</div>
            <div>Artista</div>
            <div>Genero</div>
            <div>Link</div>
        </div>
        <?php
        $playlists = readALL($pdo, 'playlist');
        foreach ($playlists as $playlist) {
            
            $json = htmlspecialchars(json_encode($playlist), ENT_QUOTES, 'UTF-8');
            print '
            <div class="linha">
                <div>' . $playlist['nome'] . '</div>
                <div>' . $playlist['tempo'] . '</div>
                <div>' . $playlist['cantor'] . '</div>
                <div>' . $playlist['genero'] . '</div>
                <div> <a href="' . htmlspecialchars($playlist['link'], ENT_QUOTES, 'UTF-8') . '" target="_blank">Abrir</a>
                    <i class="bi bi-pencil-square btn-editar"
                    onclick=\'abrirModal(' . $json . ')\'></i>
                </div>

            </div>';
        }
        ?>
        <div id="modalPlaylist" class="modal">
            <div class="modal-content">
                <div class="modal-body">
                    <span class="fechar" onclick="fecharModal()">&times;</span>
                    <div class="modal-form">
                        <h2>Editar Musica</h2>

                        <form method="POST" action="editar_musica.php">
                            <input type="hidden" name="id" id="id">
                            <div class="input-group">
                                <input type="text" name="nome" id="nome" required>
                                <label for="nome">Nome da Musica</label>
                            </div>

                            <div class="input-group">
                                <input type="text" placeholder="00:00" name="tempo" id="tempo" required>
                                <label for="tempo">Duração</label>
                            </div>

                            <div class="input-group">
                                <input type="text" placeholder="coloque o genero" name="genero" id="genero" required>
                                <label for="genero">Genero</label>
                            </div>

                            <div class="input-group">
                                <input type="text" name="nome_a" id="nome_a" required>
                                <label for="nome_a">Nome do Artista</label>
                            </div>

                            <div class="input-group">
                                <input type="text" placeholder="Link da Musica" name="link" id="link">
                                <label for="link">Link</label>
                            </div>

                            <div class="botoes">
                                <button type="submit" class="btn-salvar">
                                    Salvar Alterações
                                </button>

                                <button type="button" class="btn-excluir" onclick="excluirMusica()">
                                    <span><i class="bi bi-trash3-fill"></i>Excluir</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="rodape-tabela">
            
            </div>
        </div>
    </div>

        <div class="content">
            <div class="content-title">
                <h2>Nova Musica</h2>
            </div>
            <div class="container">
                <div class="form-card">
                    <h2>Cadastrar Nova Musica</h2>

                    <form action="nova_musica.php" method="POST">
                        <div class="form-group">
                            <label>Nome da Musica</label>
                            <input type="text" placeholder="Digite o nome do produto" name="nome" required>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label>Genero</label>
                                <input type="text" placeholder="coloque o genero" name="genero" required>
                            </div>
                            <div class="form-group">
                                <label>Duração</label>
                                <input type="text" placeholder="00:00" name="tempo" required>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Link da Musica</label>
                            <input type="text" placeholder="Link da Musica" name="link">
                        </div>

                        <div class="form-group">
                            <label>Nome do Artista</label>
                            <input type="text" placeholder="Coloque o nome do cantor" name="nome_a" required>
                        </div>

                        <button class="btn">Cadastrar Produto</button>


                    </form>

                </div>

            </div>
        </div>



        <script src="./js/musica.js"></script>
</body>

</html>