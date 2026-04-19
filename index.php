<?php
    session_start();

    require_once 'Usuario.php';
    require_once 'Administrador.php';
    require_once 'Gerente.php';

    // Usuários
    $usuario = new Usuario();
    $usuario->setIdUser(1);
    $usuario->setNomeUser("João Silva");
    $usuario->setEmail("joaosilva123@email.com");
    $usuario->setSenha("senha123");

    $admin = new Administrador();
    $admin->setIdUser(2);
    $admin->setNomeUser("Maria Oliveira");
    $admin->setEmail("mariaoliveira123@email.com");
    $admin->setSenha("senha456");
    $admin->setNivelAcesso("Alto");

    $gerente = new Gerente();
    $gerente->setIdUser(3);
    $gerente->setNomeUser("Carlos Souza");
    $gerente->setEmail("souzacarlos@email.com");
    $gerente->setSenha("senha789");
    $gerente->setSetor("Vendas");

    // LOGIN
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {

        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $usuarios = [$usuario, $admin, $gerente];

        foreach ($usuarios as $u) {
            if ($u->getEmail() == $email && $u->getSenha() == $senha) {

                $_SESSION['usuario'] = $u->getNomeUser();
                $_SESSION['tipo'] = get_class($u);

                break;
            }
        }

        if (!isset($_SESSION['usuario'])) {
            $erro = "Email ou senha incorretos.";
        }
    }

    // LOGOUT
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: index.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h1>Sistema</h1>

<?php if (!isset($_SESSION['usuario'])): ?>

    <!-- FORMULÁRIO -->
    <form method="post">
        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required><br><br>

        <input type="submit" value="Login">
    </form>

    <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

<?php else: ?>

    <!-- ÁREA LOGADA -->
    <h2>Bem-vindo, <?php echo $_SESSION['usuario']; ?>!</h2>
    <p>Tipo: <?php echo $_SESSION['tipo']; ?></p>

    <?php
        if ($_SESSION['tipo'] == 'Administrador') {
            echo "Gerenciando o sistema...";
        } elseif ($_SESSION['tipo'] == 'Gerente') {
            echo "Gerando relatório...";
        }
    ?>

    <br><br>

    <!-- LOGOUT -->
    <form method="post">
        <input type="submit" name="logout" value="Logout">
    </form>

<?php endif; ?>

</body>
</html>