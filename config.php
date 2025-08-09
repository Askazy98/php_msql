<?php
$db_servidor = 'localhost'; // sempre em minúsculas
$db_usuario = 'root';
$db_senha = '';
$db_nomeDB = 'db_clientes';

// Criando a conexão com o banco
$conexao = new mysqli($db_servidor, $db_usuario, $db_senha, $db_nomeDB);

// Verificando se houve erro na conexão
if ($conexao->connect_errno) {
    echo "Erro";
} else {
    echo "Parabéns! Você agora está inscrito para receber novidades e conteúdos exclusivos!";
}
?>
