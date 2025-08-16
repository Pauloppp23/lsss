<?php
// login.php

// 1. Inicia a sessão. Isso DEVE ser a primeira coisa no seu script.
session_start();

// 2. Inclui o arquivo de conexão com o banco de dados
include 'conexao.php';

// 3. Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Pega os dados do formulário
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 5. Validação básica
    if (empty($email) || empty($password)) {
        die("Erro: Email e senha são obrigatórios. <a href='index.php#cadastro'>Tentar novamente</a>");
    }

    // 6. Prepara a consulta para buscar o usuário pelo email
    $stmt = $conexao->prepare("SELECT id, username, password_hash FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 7. Verifica se encontrou o usuário
    if ($result->num_rows === 1) {
        // Usuário encontrado, agora vamos verificar a senha
        $usuario = $result->fetch_assoc();

        // 8. Compara a senha enviada com o hash salvo no banco de dados
        if (password_verify($password, $usuario['password_hash'])) {
            // Senha correta! Login bem-sucedido.
            
            // 9. Armazena os dados do usuário na sessão
            // Pense na sessão como um "crachá" temporário que o usuário carrega pelo site.
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];

            // 10. Redireciona o usuário de volta para a página inicial
            header("Location: index.php#inicio");
            exit(); // Garante que o script pare de ser executado após o redirecionamento

        } else {
            // Senha incorreta
            die("Erro: Email ou senha inválidos. <a href='index.php#cadastro'>Tentar novamente</a>");
        }
    } else {
        // Usuário não encontrado
        die("Erro: Email ou senha inválidos. <a href='index.php#cadastro'>Tentar novamente</a>");
    }

    $stmt->close();
    $conexao->close();

} else {
    // Acesso inválido
    header("Location: index.php");
    exit();
}
?>