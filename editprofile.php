<?php
    require_once("templates/header.php");
    require_once("models/User.php");
    require_once("dao/UserDAO.php");

    $user = new User();
    $userDAO = new UserDAO($conn, $BASE_URL);
    $userData = $userDAO->verifyToken(true);
    $fullName = $user->getFullName($userData);

    if (empty($userData->image)) {
        $userData->image = "user.png";
    }
?>

<div id="main-container" class="container py-5">
    <div class="profile-card shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-lg-5 profile-left p-5 text-white d-flex flex-column pt-5">
                <div class="text-center mb-4 pt-5">
                    <div
                        class="profile-avatar mx-auto mb-3"
                        style="background-image: url('<?= $BASE_URL ?>/img/users/<?= htmlspecialchars($userData->image) ?>')">
                    </div>
                    <h2 class="fw-light mb-2"><?= htmlspecialchars($fullName) ?></h2>
                    <p class="mb-0 text-white-50">Atualize suas informações de perfil</p>
                </div>

                <div class="profile-summary mt-4">
                    <div class="summary-item">
                        <span>Nome</span>
                        <strong><?= htmlspecialchars($userData->name) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Sobrenome</span>
                        <strong><?= htmlspecialchars($userData->lastname) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>E-mail</span>
                        <strong><?= htmlspecialchars($userData->email) ?></strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 profile-right p-5 bg-white">
                <h2 class="fw-light text-center mb-4">Editar perfil</h2>

                <form action="<?= $BASE_URL ?>/user_process.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="update">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nome</label>
                            <input
                                type="text"
                                class="form-control profile-input"
                                id="name"
                                name="name"
                                placeholder="Digite o seu nome"
                                value="<?= htmlspecialchars($userData->name) ?>"
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="lastname" class="form-label">Sobrenome</label>
                            <input
                                type="text"
                                class="form-control profile-input"
                                id="lastname"
                                name="lastname"
                                placeholder="Digite o seu sobrenome"
                                value="<?= htmlspecialchars($userData->lastname) ?>"
                            >
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                                type="email"
                                class="form-control profile-input"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($userData->email) ?>"
                                readonly
                            >
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label">Foto</label>
                            <input type="file" class="form-control profile-input-file" id="image" name="image">
                        </div>

                        <div class="col-12">
                            <label for="bio" class="form-label">Sobre você</label>
                            <textarea
                                class="form-control profile-textarea"
                                name="bio"
                                id="bio"
                                rows="6"
                                placeholder="Conte quem você é, o que faz e onde trabalha..."
                            ><?= htmlspecialchars(trim($userData->bio ?? '')) ?></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn profile-btn w-100 fw-bold">
                                Salvar alterações
                            </button>
                        </div>
                    </div>
                </form>

                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-dark mb-2 text-center">Alterar a senha</h3>

                        <form action="<?= $BASE_URL ?>/user_process.php" method="POST">
                            <input type="hidden" name="type" value="changepass">

                            <div class="mb-3">
                                <label for="password" class="form-label">Nova senha</label>
                                <input
                                    type="password"
                                    class="form-control profile-input"
                                    name="password"
                                    id="password"
                                    placeholder="Digite a sua nova senha"
                                >
                            </div>

                            <div class="mb-4">
                                <label for="confirmpassword" class="form-label">Confirmar senha</label>
                                <input
                                    type="password"
                                    class="form-control profile-input"
                                    name="confirmpassword"
                                    id="confirmpassword"
                                    placeholder="Confirme a sua nova senha"
                                >
                            </div>

                            <button type="submit" class="btn profile-btn w-100 fw-bold">
                                Alterar senha
                            </button>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</div>

<?php
    require_once("templates/footer.php");
?>