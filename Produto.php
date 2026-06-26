<?php
class Produto{
private $codigo;
private $nome;
Private $preco;
private $quantidade;

public  function __construct($codigo,$nome, $preco, $quantidade) {
$this->codigo = $codigo;
$this->nome= $nome;
$this->preco = $preco;
$this->quantidade = $quantidade;

}
public function exibirProduto(){

echo "<h2> Produto Cadastrado</h2>";
echo "Código: {$this->codigo}<br>";
echo "Nome:{$this->nome}<br>";
echo "Preco R$:". number_format($this->preco,2,",",".")."<br>";
echo "Quantidade: {$this->quantidade}<br>";
}
}
?>