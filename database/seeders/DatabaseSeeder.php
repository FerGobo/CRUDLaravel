<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fornecedor;
use App\Models\Produto;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $fornecedores = [
            ['nome' => 'Tech Distribuidora Ltda',  'cnpj' => '12.345.678/0001-90', 'email' => 'contato@techdist.com.br',  'telefone' => '(11) 3456-7890', 'cidade' => 'Sao Paulo',     'estado' => 'SP', 'ativo' => true],
            ['nome' => 'Global Supply S.A.',        'cnpj' => '98.765.432/0001-10', 'email' => 'vendas@globalsupply.com', 'telefone' => '(21) 2345-6789', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ', 'ativo' => true],
            ['nome' => 'Sul Comercio e Logistica', 'cnpj' => '55.444.333/0001-22', 'email' => 'sul@sulcomercio.com.br',  'telefone' => '(51) 3344-5566', 'cidade' => 'Porto Alegre',  'estado' => 'RS', 'ativo' => true],
            ['nome' => 'Norte Import Ltda',         'cnpj' => '11.222.333/0001-44', 'email' => 'import@norteimport.com',  'telefone' => '(91) 9988-7766', 'cidade' => 'Belem',         'estado' => 'PA', 'ativo' => false],
        ];

        foreach ($fornecedores as $dados) {
            Fornecedor::create($dados);
        }

        $produtos = [
            ['fornecedor_id' => 1, 'nome' => 'Notebook Dell Inspiron 15',   'codigo_sku' => 'NB-DELL-001', 'categoria' => 'Informatica', 'preco_custo' => 2800.00, 'preco_venda' => 3599.90, 'estoque' => 15, 'estoque_minimo' => 3,  'ativo' => true],
            ['fornecedor_id' => 1, 'nome' => 'Monitor LG 24 Full HD',       'codigo_sku' => 'MN-LG-001',   'categoria' => 'Informatica', 'preco_custo' =>  650.00, 'preco_venda' =>  899.90, 'estoque' =>  8, 'estoque_minimo' => 5,  'ativo' => true],
            ['fornecedor_id' => 1, 'nome' => 'Teclado Mecanico Redragon',   'codigo_sku' => 'TC-RED-001',  'categoria' => 'Informatica', 'preco_custo' =>  180.00, 'preco_venda' =>  299.90, 'estoque' =>  3, 'estoque_minimo' => 5,  'ativo' => true],
            ['fornecedor_id' => 2, 'nome' => 'Smartphone Samsung Galaxy',   'codigo_sku' => 'SM-SAM-001',  'categoria' => 'Eletronicos', 'preco_custo' => 1200.00, 'preco_venda' => 1799.90, 'estoque' => 20, 'estoque_minimo' => 5,  'ativo' => true],
            ['fornecedor_id' => 2, 'nome' => 'Fone Bluetooth Sony',         'codigo_sku' => 'FN-SON-001',  'categoria' => 'Eletronicos', 'preco_custo' =>  280.00, 'preco_venda' =>  449.90, 'estoque' =>  2, 'estoque_minimo' => 4,  'ativo' => true],
            ['fornecedor_id' => 3, 'nome' => 'Cadeira Gamer ThunderX3',     'codigo_sku' => 'CG-THX-001',  'categoria' => 'Moveis',      'preco_custo' =>  780.00, 'preco_venda' => 1199.90, 'estoque' =>  5, 'estoque_minimo' => 2,  'ativo' => true],
            ['fornecedor_id' => 3, 'nome' => 'Mesa de Escritorio 1,5m',    'codigo_sku' => 'MS-ESC-001',  'categoria' => 'Moveis',      'preco_custo' =>  350.00, 'preco_venda' =>  599.90, 'estoque' =>  7, 'estoque_minimo' => 2,  'ativo' => true],
            ['fornecedor_id' => 1, 'nome' => 'Mouse Logitech MX Master 3',  'codigo_sku' => 'MS-LOG-001',  'categoria' => 'Informatica', 'preco_custo' =>  230.00, 'preco_venda' =>  399.90, 'estoque' => 12, 'estoque_minimo' => 5,  'ativo' => false],
        ];

        foreach ($produtos as $dados) {
            Produto::create($dados);
        }
    }
}
