<?php
$servidor = "localhost";
$usuario = "root";
$senha = ""; // ajuste se usar senha
$banco = "meu_banco";


$conexao = new mysqli($servidor, $usuario, $senha, $banco);
if ($conexao->connect_error) {
// em ambiente de produção, não exiba detalhes da conexão
die("falha na conexão: " . $conexao->connect_error);
}
// define o charset para evitar problemas com acentuação
$conexao->set_charset("utf8mb4");