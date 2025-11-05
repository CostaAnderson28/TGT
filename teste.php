<?php
include_once "index.php";

$meuCofre = new cofre("minha_senha_secreta");

$meuCofre->conteudo = ["joias", "documentos importantes"];

echo "Conteúdo do cofre: ";
print_r($meuCofre->obterConteudo("minha_senha_secreta"));

?>