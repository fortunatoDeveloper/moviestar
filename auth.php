<?php
    require_once("templates/header.php")
?>

<div class="container-fluid d-flex align-items-center justify-content-center min-vh-100">
    <div class="row shadow-lg rounded overflow-hidden w-100" style="max-width: 1200px; min-height: 70vh;">

        <div class="col-md-6 bg-dark text-white d-flex flex-column justify-content-center p-5">
            <h2 class="mb-4 text-center">Entrar</h2>

            <form action="<?= $BASE_URL ?>/auth_process.php" method="POST">
                <input type="hidden" name="type" value="login">

                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" class="form-control form-control-lg" name="email" placeholder="Digite seu e-mail">
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" class="form-control form-control-lg" name="password" placeholder="Digite sua senha">
                </div>

                <button class="btn btn-lg btn-warning w-100 fw-bold">Entrar</button>
            </form>
        </div>

        <div class="col-md-6 bg-white d-flex flex-column justify-content-center p-5">
            <h2 class="mb-4 text-center">Criar conta</h2>

            <form action="<?= $BASE_URL ?>/auth_process.php" method="POST">
                <input type="hidden" name="type" value="register">

                <div class="mb-3">
                    <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Nome">
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control form-control-lg" name="lastname" id="lastname" placeholder="Sobrenome">
                </div>

                <div class="mb-3">
                    <input type="email" class="form-control form-control-lg" name="email" id="register-email" placeholder="E-mail">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control form-control-lg" name="password" id="register-password" placeholder="Senha">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control form-control-lg" name="confirmpassword" id="confirmpassword" placeholder="Confirmar senha">
                </div>

                <button class="btn btn-lg btn-dark w-100 fw-bold">Cadastrar</button>
            </form>
        </div>

    </div>
</div>

<?php
    require_once("templates/footer.php")
?>