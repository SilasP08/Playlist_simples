<?php

require_once 'crud.php';

$novamusica = [
    'nome' => $_POST['nome'],
    'tempo' => $_POST['tempo'],
    'cantor' => $_POST['nome_a'],
    'link' => $_POST['link'],
    'genero' => $_POST['genero'],
];

$idnovamusica = create($pdo, 'playlist', $novamusica);

header('Location: index.php');