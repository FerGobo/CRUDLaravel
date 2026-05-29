<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FornecedorController extends Controller
{

    public function index(Request $request): View
    {
        $busca = $request->get('busca');

        $fornecedores = Fornecedor::withCount('produtos')
            ->when($busca, fn($q) => $q
                ->where('nome', 'like', "%{$busca}%")
                ->orWhere('cnpj', 'like', "%{$busca}%")
                ->orWhere('email', 'like', "%{$busca}%")
            )
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('fornecedores.index', compact('fornecedores', 'busca'));
    }

    public function create(): View
    {
        return view('fornecedores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome'     => 'required|string|max:150',
            'cnpj'     => 'required|string|max:18|unique:fornecedores,cnpj',
            'email'    => 'required|email|max:150|unique:fornecedores,email',
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'cidade'   => 'nullable|string|max:100',
            'estado'   => 'nullable|string|size:2',
        ], [
            'nome.required'  => 'O nome é obrigatório.',
            'cnpj.required'  => 'O CNPJ é obrigatório.',
            'cnpj.unique'    => 'Este CNPJ já está cadastrado.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email'    => 'Informe um e-mail válido.',
            'email.unique'   => 'Este e-mail já está cadastrado.',
            'estado.size'    => 'Informe a sigla do estado com 2 letras (ex: SP).',
        ]);

        $dados['ativo'] = $request->boolean('ativo', true);

        Fornecedor::create($dados);

        return redirect()
            ->route('fornecedores.index')
            ->with('sucesso', 'Fornecedor cadastrado com sucesso!');
    }

    public function show(Fornecedor $fornecedor): View
    {
        $fornecedor->load('produtos');
        return view('fornecedores.show', compact('fornecedor'));
    }

    public function edit(Fornecedor $fornecedor): View
    {
        return view('fornecedores.edit', compact('fornecedor'));
    }

    public function update(Request $request, Fornecedor $fornecedor): RedirectResponse
    {
        $dados = $request->validate([
            'nome'     => 'required|string|max:150',
            'cnpj'     => "required|string|max:18|unique:fornecedores,cnpj,{$fornecedor->id}",
            'email'    => "required|email|max:150|unique:fornecedores,email,{$fornecedor->id}",
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'cidade'   => 'nullable|string|max:100',
            'estado'   => 'nullable|string|size:2',
        ], [
            'nome.required'  => 'O nome é obrigatório.',
            'cnpj.required'  => 'O CNPJ é obrigatório.',
            'cnpj.unique'    => 'Este CNPJ já está cadastrado.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email'    => 'Informe um e-mail válido.',
            'email.unique'   => 'Este e-mail já está cadastrado.',
            'estado.size'    => 'Informe a sigla do estado com 2 letras (ex: SP).',
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        $fornecedor->update($dados);

        return redirect()
            ->route('fornecedores.index')
            ->with('sucesso', 'Fornecedor atualizado com sucesso!');
    }

    public function destroy(Fornecedor $fornecedor): RedirectResponse
    {
        if ($fornecedor->produtos()->exists()) {
            return redirect()
                ->route('fornecedores.index')
                ->with('erro', 'Não é possível excluir: este fornecedor possui produtos vinculados.');
        }

        $fornecedor->delete();

        return redirect()
            ->route('fornecedores.index')
            ->with('sucesso', 'Fornecedor excluído com sucesso!');
    }
}
