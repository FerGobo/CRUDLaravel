@extends('layouts.app')
@section('title','Editar Produto')
@section('page-title','Editar Produto')

@section('topbar-actions')
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
{{-- PUT /produtos/{id} via _method spoofing --}}
<form method="POST" action="{{ route('produtos.update', $produto) }}">
@csrf
@method('PUT')
<div class="row g-4">
    <div class="col-12 col-lg-8">

        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2" style="color:#f59e0b"></i>Editar: {{ $produto->nome }}</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="fornecedor_id" class="form-label">Fornecedor <span class="text-danger">*</span></label>
                        <select id="fornecedor_id" name="fornecedor_id"
                                class="form-select @error('fornecedor_id') is-invalid @enderror">
                            <option value="">-- Selecione --</option>
                            @foreach($fornecedores as $f)
                                <option value="{{ $f->id }}"
                                    {{ old('fornecedor_id',$produto->fornecedor_id)==$f->id ? 'selected':'' }}>
                                    {{ $f->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('fornecedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-8">
                        <label for="nome" class="form-label">Nome do Produto <span class="text-danger">*</span></label>
                        <input type="text" id="nome" name="nome"
                               class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome',$produto->nome) }}">
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="codigo_sku" class="form-label">SKU <span class="text-danger">*</span></label>
                        <input type="text" id="codigo_sku" name="codigo_sku"
                               class="form-control @error('codigo_sku') is-invalid @enderror"
                               value="{{ old('codigo_sku',$produto->codigo_sku) }}"
                               style="font-family:monospace">
                        @error('codigo_sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="categoria" class="form-label">Categoria</label>
                        <input type="text" id="categoria" name="categoria"
                               class="form-control @error('categoria') is-invalid @enderror"
                               value="{{ old('categoria',$produto->categoria) }}"
                               list="categorias-list">
                        <datalist id="categorias-list">
                            <option value="Informatica"><option value="Eletronicos">
                            <option value="Moveis"><option value="Papelaria">
                        </datalist>
                        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="descricao" class="form-label">Descricao</label>
                        <textarea id="descricao" name="descricao" rows="3"
                                  class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao',$produto->descricao) }}</textarea>
                        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header"><i class="bi bi-currency-dollar me-2" style="color:#3b82f6"></i>Precos</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="preco_custo" class="form-label">Custo (R$) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" id="preco_custo" name="preco_custo" step="0.01" min="0"
                                   class="form-control @error('preco_custo') is-invalid @enderror"
                                   value="{{ old('preco_custo',$produto->preco_custo) }}">
                            @error('preco_custo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="preco_venda" class="form-label">Venda (R$) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" id="preco_venda" name="preco_venda" step="0.01" min="0"
                                   class="form-control @error('preco_venda') is-invalid @enderror"
                                   value="{{ old('preco_venda',$produto->preco_venda) }}">
                            @error('preco_venda')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="margem-info" class="alert alert-info py-2 mb-0" style="font-size:.82rem">
                            <i class="bi bi-graph-up me-1"></i>
                            Margem atual: <strong id="margem-val">{{ $produto->margem_lucro }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header"><i class="bi bi-archive me-2" style="color:#3b82f6"></i>Estoque</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="estoque" class="form-label">Quantidade <span class="text-danger">*</span></label>
                        <input type="number" id="estoque" name="estoque" min="0"
                               class="form-control @error('estoque') is-invalid @enderror"
                               value="{{ old('estoque',$produto->estoque) }}">
                        @error('estoque')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="estoque_minimo" class="form-label">Estoque Minimo <span class="text-danger">*</span></label>
                        <input type="number" id="estoque_minimo" name="estoque_minimo" min="0"
                               class="form-control @error('estoque_minimo') is-invalid @enderror"
                               value="{{ old('estoque_minimo',$produto->estoque_minimo) }}">
                        @error('estoque_minimo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear me-2" style="color:#3b82f6"></i>Configuracoes</div>
            <div class="card-body p-4">
                <label class="form-label">Status</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"
                           {{ old('ativo',$produto->ativo) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ativo">Produto ativo</label>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body p-4">
                <button type="submit" class="btn btn-warning w-100 text-dark fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Atualizar Produto
                </button>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
            </div>
        </div>
        <div class="card mt-3 border-danger">
            <div class="card-body p-4">
                <p class="text-danger fw-semibold mb-2" style="font-size:.82rem">
                    <i class="bi bi-exclamation-triangle me-1"></i>Zona de Perigo
                </p>
                <form method="POST" action="{{ route('produtos.destroy',$produto) }}"
                      onsubmit="return confirm('Excluir o produto?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1"></i> Excluir Produto
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
const custo = document.getElementById('preco_custo');
const venda = document.getElementById('preco_venda');
const margemVal = document.getElementById('margem-val');
function calcMargem(){
    const c = parseFloat(custo.value)||0, v = parseFloat(venda.value)||0;
    margemVal.textContent = c > 0 ? ((v-c)/c*100).toFixed(2)+'%' : '0%';
}
custo.addEventListener('input',calcMargem);
venda.addEventListener('input',calcMargem);
</script>
@endpush
