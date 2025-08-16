<?php
// Arquivo: conexao.php

// --- INFORMAÇÕES DO BANCO DE DADOS ---
// Substitua os valores abaixo pelos dados do seu banco de dados.

$servidor = "localhost";                  // Endereço do servidor do banco. Geralmente é "localhost".
$usuario_db = "SEU_USUARIO_DO_BANCO";     // O nome de usuário que você criou para o banco.
$senha_db = "SUA_SENHA_DO_BANCO";         // A senha deste usuário.
$nome_db = "SEU_NOME_DO_BANCO";           // O nome do banco de dados que você criou.


// --- CRIA A CONEXÃO ---
// O código abaixo tenta se conectar ao banco de dados com as informações fornecidas.
$conexao = new mysqli($servidor, $usuario_db, $senha_db, $nome_db);


// --- VERIFICA A CONEXÃO ---
// Se houver algum erro (senha errada, usuário inválido, etc.), o script irá parar e mostrar uma mensagem.
if ($conexao->connect_error) {
    // Em um ambiente de produção, é melhor registrar o erro em um log em vez de exibi-lo na tela.
    // Mas para desenvolvimento, isso ajuda a identificar o problema.
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}


// --- CONFIGURA O CHARSET ---
// Isso garante que acentos e caracteres especiais (ç, á, ê) sejam salvos e lidos corretamente.
if (!$conexao->set_charset("utf8mb4")) {
    // Se houver um erro ao definir o charset, mostra uma mensagem.
    printf("Erro ao carregar o conjunto de caracteres utf8mb4: %s\n", $conexao->error);
    exit();
}

// Se o script chegou até aqui, significa que a conexão foi bem-sucedida
// e o arquivo está pronto para ser incluído por outros scripts.
?>