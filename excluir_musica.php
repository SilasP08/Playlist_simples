<?php

require_once 'crud.php';

$idmusica = $_GET['id'];


$apagar = delete($pdo, 'playlist', 'id ='.$idmusica);

header('Location: index.php');
exit;