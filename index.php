<?php

function inverterString($str) {

    $tamanho = mb_strlen($str, 'UTF-8');

    $stringInvertida = '';

    for ($i = $tamanho - 1; $i >= 0; $i--) {

        $stringInvertida .= mb_substr($str, $i, 1, 'UTF-8');

    }

    return $stringInvertida;
}

function calcularFatorial($n) {

    if ($n < 0) {

        return null; 

    } elseif ($n === 0 || $n === 1) {

        return 1; 

    } else {

        $fatorial = 1;

        for ($i = 2; $i <= $n; $i++) {

            $fatorial *= $i;

        }

        return $fatorial;

    }

}

class livro {
    public $titulo;
    public $autor;
    public $anoPublicacao;

    public function __construct($titulo, $autor, $anoPublicacao) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anoPublicacao = $anoPublicacao;
    }

    public function exibirDetalhes() {
        return "Título: " . $this->titulo . ", Autor: " . $this->autor . ", Ano de Publicação: " . $this->anoPublicacao;
    }
}

class cofre {
    private $senha;
    private $conteudo;

    public function __construct($senha) {
        $this->senha = $senha;
        $this->conteudo = [];
    }

    public function adicionarItem($item, $senhaFornecida) {
        if ($senhaFornecida === $this->senha) {
            $this->conteudo[] = $item;
            return "Item adicionado com sucesso.";
        } else {
            return "Senha incorreta. Acesso negado.";
        }
    }

    public function obterConteudo($senhaFornecida) {
        if ($senhaFornecida === $this->senha) {
            return $this->conteudo;
        } else {
            return "Senha incorreta. Acesso negado.";
        }
    }
}

//$testeString = "Olá, Mundo!";
//echo inverterString($testeString);
//print "\n";

//$testefatorial = 5;
//echo calcularFatorial($testefatorial);
//print "\n";

$meuLivro = new livro("Senhor Dos Anéis", "J.R.R. Tolkien", 1954);
echo $meuLivro->exibirDetalhes();
print "\n";

?>