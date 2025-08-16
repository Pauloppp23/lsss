<?php
// logout.php

// Inicia a sessão para poder acessá-la
session_start();

// Destroi todas as variáveis da sessão
$_SESSION = array();

// Finalmente, destroi a sessão
session_destroy();

// Redireciona para a página inicial
header("Location: index.php");
exit();
?>