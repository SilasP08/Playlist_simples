<?php 

require_once 'crud.php';

$idmusica = $_POST['id'];



$dadosAtualizados = [
    'nome' => $_POST['nome'],
    'tempo' => $_POST['tempo'],
    'cantor' => $_POST['nome_a'],
    'link' => $_POST['link'],
    'genero' => $_POST['genero'],
];

$linhasAfetadas = update($pdo, 'playlist', $dadosAtualizados, 'id = '.$idmusica);

if ($linhasAfetadas > 0) {
    echo 'Livro Atualizado com Sucesso!!!';
} else {
    echo 'Não foi possivel atualizar o livro!!!';
}

header('Location: index.php');
exit;