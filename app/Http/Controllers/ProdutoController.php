<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Fornecedor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProdutoController extends Controller
{
 
    public function index(Request $request): View
    {
        $busca     = $request->get('busca');
        $categoria = $request->get('categoria');

        $produtos = Produto::with('fornecedor')
            ->when($busca, fn($q) => $q
                ->where('nome', 'like', "%{$busca}%")
                ->orWhere('codigo_sku', 'like', "%{$busca}%")
            )
            ->when($categoria, fn($q) => $q->where('categoria', $categoria))
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        $categorias = Produto::select('categoria')
            ->whereNotNull('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return view('produtos.index', compact('produtos', 'busca', 'categoria', 'categorias'));
    }

    public function create(): View
    {
        $fornecedores = Fornecedor::where('ativo', true)->orderBy('nome')->get();
        return view('produtos.create', compact('fornecedores'));
    }

    
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'fornecedor_id'  => 'required|exists:fornecedores,id',
            'nome'           => 'required|string|max:150',
            'codigo_sku'     => 'required|string|max:50|unique:produtos,codigo_sku',
            'descricao'      => 'nullable|string',
            'categoria'      => 'nullable|string|max:100',
            'preco_custo'    => 'required|numeric|min:0',
            'preco_venda'    => 'required|numeric|min:0|gte:preco_custo',
            'estoque'        => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ], [
            'fornecedor_id.required' => 'Selecione um fornecedor.',
            'fornecedor_id.exists'   => 'Fornecedor inválido.',
            'nome.required'          => 'O nome do produto é obrigatório.',
            'codigo_sku.required'    => 'O código SKU é obrigatório.',
            'codigo_sku.unique'      => 'Este SKU já está em uso.',
            'preco_custo.required'   => 'O preço de custo é obrigatório.',
            'preco_venda.required'   => 'O preço de venda é obrigatório.',
            'preco_venda.gte'        => 'O preço de venda deve ser ≥ ao preço de custo.',
            'estoque.required'       => 'Informe a quantidade em estoque.',
            'estoque_minimo.required'=> 'Informe o estoque mínimo.',
        ]);

        $dados['ativo'] = $request->boolean('ativo', true);

        Produto::create($dados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    public function show(Produto $produto): View
    {
        $produto->load('fornecedor');
        return view('produtos.show', compact('produto'));
    }

    
    public function edit(Produto $produto): View
    {
        $fornecedores = Fornecedor::where('ativo', true)->orderBy('nome')->get();
        return view('produtos.edit', compact('produto', 'fornecedores'));
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validate([
            'fornecedor_id'  => 'required|exists:fornecedores,id',
            'nome'           => 'required|string|max:150',
            'codigo_sku'     => "required|string|max:50|unique:produtos,codigo_sku,{$produto->id}",
            'descricao'      => 'nullable|string',
            'categoria'      => 'nullable|string|max:100',
            'preco_custo'    => 'required|numeric|min:0',
            'preco_venda'    => 'required|numeric|min:0|gte:preco_custo',
            'estoque'        => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ], [
            'fornecedor_id.required' => 'Selecione um fornecedor.',
            'fornecedor_id.exists'   => 'Fornecedor inválido.',
            'nome.required'          => 'O nome do produto é obrigatório.',
            'codigo_sku.required'    => 'O código SKU é obrigatório.',
            'codigo_sku.unique'      => 'Este SKU já está em uso.',
            'preco_custo.required'   => 'O preço de custo é obrigatório.',
            'preco_venda.required'   => 'O preço de venda é obrigatório.',
            'preco_venda.gte'        => 'O preço de venda deve ser ≥ ao preço de custo.',
            'estoque.required'       => 'Informe a quantidade em estoque.',
            'estoque_minimo.required'=> 'Informe o estoque mínimo.',
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        $produto->update($dados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        $produto->delete();

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto excluído com sucesso!');
    }
}
