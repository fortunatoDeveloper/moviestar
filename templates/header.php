<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once("globals.php");
    require_once("db.php");
    require_once("models/Message.php");
    require_once("dao/UserDAO.php");

    $message = new Message($BASE_URL);

    $flassMessage = $message->getMessage();

    if(!empty($flassMessage["msg"])) {
        $message->clearMessage();
    }

    $userDAO = new UserDAO($conn, $BASE_URL);

    $userData = $userDAO->verifyToken(false);   

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?= $BASE_URL ?>/img/moviestar.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/css/bootstrap.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= $BASE_URL ?>/css/styles.css">
    <title>MovieStar</title>
</head>
<body>
    <header>
        <nav id="main-navbar" class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid main-container">
                <div class="collapse navbar-collapse" id="navbar">
                    <a href="<?= $BASE_URL ?>" class="navbar-brand d-flex align-items-center gap-2">
                        <img src="<?= $BASE_URL ?>/img/logo.svg" alt="MovieStar" id="logo">
                        <span id="moviestar-title">MovieStar</span>
                    </a>
                    <button class="navbar-toggler" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#navbar"
                            aria-controls="navbar"
                            aria-expanded="false"
                            aria-label="Alternar navegação">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="navbar">
                    <form method="GET" id="search-form" class="d-flex ms-auto my-2 my-lg-0">
                        <input type="search" name="q" id="search" class="form-control me-sm-2" placeholder="Buscar filmes">
                        <button class="btn btn-outline-light" type="submit">Buscar</button>
                    </form>
                    <ul class="navbar-nav">
                        <?php if($userData): ?>
                            <li class="nav-item">
                                <a href="<?= $BASE_URL ?>/newmovie.php" class="nav-link">
                                    <i class="far fa-plus-square"></i>Incluir filme
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $BASE_URL ?>/dashboard.php" class="nav-link">Meus filmes</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $BASE_URL ?>/editprofile.php" class="nav-link bold">
                                    <?= $userData->name ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $BASE_URL ?>/logout.php" class="nav-link">Sair</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="<?= $BASE_URL ?>/auth.php" class="nav-link"> Entrar / Cadastrar</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <?php if(!empty($flassMessage['msg'])): ?>
        <div class="msg-container">
            <p class="msg <?= $flassMessage['type'] ?>"><?= $flassMessage["msg"]?></p>
        </div>
    <?php endif; ?>