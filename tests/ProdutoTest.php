<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertEquals;

require_once('./classes/Produto.php');
// === ATIVIDADE 2 === \\
class ProdutoTest extends TestCase
{ 
    public function testInstanciarProdutoCorretamente()
    { //instânciar um objeto normalmente
        $p = new Produto("sabão", 2.50, 5);
        $this->assertInstanceOf(Produto::class, $p);
    }
    public function testImpedirNomeVazio()
    { //impedir q o nome do objeto seja vazio
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("", 2.50, 5);
    }

    public function testImpedirPrecoNegativo()
    { //impedir q o preço seja negativo
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("sabão", -2.50, 5);
    }

    public function testImpedirEstoqueNegativo()
    { //impedir q o estoque seja negativo
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("sabão", 2.50, -5);
    }

    public function testAplicarDescontoCorretamente()
    { //aplicando um desconto normalmente
        $p = new Produto("sabão", 2.50, 5);
        $resultado = $p->aplicarDesconto(10);
        $this->assertEquals(2.25, $resultado);
    }

    public function testAplicarDescontoZerado()
    { //aplicando 0 de desconto
        $p = new Produto("sabão", 2.50, 5);
        $resultado = $p->aplicarDesconto(0);
        $this->assertEquals(2.50, $resultado);
    }

    public function testAplicarDescontoNoMaximo()
    { //aplicando 100% de desconto
        $p = new Produto("sabão", 2.50, 5);
        $resultado = $p->aplicarDesconto(100);
        $this->assertEquals(0, $resultado);
    }

    public function testImpedirPercentualMenorQueZero()
    { //impedir que o percentual seja negativado
        $p = new Produto("sabão", 2.50, 5);
        $this->expectException(InvalidArgumentException::class);
        $p->aplicarDesconto(-5);
    }

    public function testImpedirPercentualMaiorQueCem()
    { //impedir que o percentual passe de 100%
        $p = new Produto("sabão", 2.50, 5);
        $this->expectException(InvalidArgumentException::class);
        $p->aplicarDesconto(224);
    }

    public function testRetornarTrueSeEstoqueForMaiorQueZero()
    { //volta true se tiver o produto no estoque
        $p = new Produto("sabão", 2.50, 5);
        $estoque = $p->temEstoque();
        $this->assertTrue($estoque);
    }

    public function testVerificarSeReduziuOEstoque()
    { //ver se a redução no estoque é possível
         $p = new Produto("sabão", 2.50, 5);
         $p->reduzirEstoque(1);
         $menos = $p->temEstoque();
         $this->assertTrue($menos);
    }
    public function testVerificarSeAQuantidadeEValida()
    { //impedir que reduza numero negativo no estoque
         $p = new Produto("sabão", 2.50, 5);
         $this->expectException(InvalidArgumentException::class);
         $p->reduzirEstoque(-2);
         
    }
    public function testVerificarSeExisteOEstoque()
    { //impedir que retire mais produtos que tem no estoque
         $p = new Produto("sabão", 2.50, 5);
         $this->expectException(RuntimeException::class);
         $p->reduzirEstoque(6);
         
    }
}
?>