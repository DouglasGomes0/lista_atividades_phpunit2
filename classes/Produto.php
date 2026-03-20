
<?php

class Produto
{
    private string $nome;
    private float $preco;
    private int $estoque;

    public function __construct(string $nome, float $preco, int $estoque)
    {
        if (empty($nome)) {
            throw new InvalidArgumentException("Nome não pode ser vazio");
        }
        if ($preco < 0) {
            throw new InvalidArgumentException("Preço não pode ser negativo");
        }
        if ($estoque < 0) {
            throw new InvalidArgumentException("Estoque não pode ser negativo");
        }
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function aplicarDesconto(float $percentual): float
    {
        if ($percentual < 0 || $percentual > 100) {
            throw new InvalidArgumentException("Percentual inválido");
        }
        return $this->preco - ($this->preco * ($percentual / 100));
    }

    public function temEstoque(): bool
    {
        return $this->estoque > 0;
    }

    public function reduzirEstoque(int $quantidade): void
    {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException("Quantidade inválida");
        }
        if ($quantidade > $this->estoque) {
            throw new RuntimeException("Estoque insuficiente");
        }
        $this->estoque -= $quantidade;
    }
}
?>