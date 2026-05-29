@extends('layouts.app')
@section('title','Novo Produto')
@section('page-title','Novo Produto')

@section('topbar-actions')
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
{{-- POST /produtos --}}
<form method="POST" action="{{ route('produtos.store') }}">
@csrf
<div class="row g-4">
    <div class="col-12 col-lg-8">

        {{-- Dados principais --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-box me-2" style="color:#3b82f6"></i>Dados do Produto</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="fornecedor_id" class="form-label">
                            Fornecedor <span class="text-danger">*</span>
                        </label>
                        <select id="fornecedor_id" name="fornecedor_id"
                                class="form-select @error('fornecedor_id') is-invalid @enderror">
                            <option value="">-- Selecione o fornecedor --</option>
                            @foreach($fornecedores as $f)
                                <option value="{{ $f->id }}"
                                    {{ (old('fornecedor_id', request('fornecedor_id'))==$f->id) ? 'selected':'' }}>
                                    {{ $f->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('fornecedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Cada produto pertence a apenas <strong>um</strong> fornecedor.
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <label for="nome" class="form-label">Nome do Produto <span class="text-danger">*</span></label>
                        <input type="text" id="nome" name="nome"
                               class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome') }}" placeholder="Ex: Notebook Dell Inspiron">
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="codigo_sku" class="form-label">Código SKU <span class="text-danger">*</span></label>
                        <input type="text" id="codigo_sku" name="codigo_sku"
                               class="form-control @error('codigo_sku') is-invalid @enderror"
                               value="{{ old('codigo_sku') }}" placeholder="Ex: NB-DELL-001"
                               style="font-family:monospace">
                        @error('codigo_sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="categoria" class="form-label">Categoria</label>
                        <input type="text" id="categoria" name="categoria"
                               class="form-control @error('categoria') is-invalid @enderror"
                               value="{{ old('categoria') }}"
                               placeholder="Ex: Informatica, Eletronicos..."
                               list="categorias-list">
                        <datalist id="categorias-list">
                            <option value="Informatica">
                            <option value="Eletronicos">
                            <option value="Moveis">
                            <option value="Papelaria">
                            <option value="Alimentos">
                            <option value="Vestuario">
                        </datalist>
                        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="descricao" class="form-label">Descricao</label>
                        <textarea id="descricao" name="descricao" rows="3"
                                  class="form-control @error('descricao') is-invalid @enderror"
                                  placeholder="Descricao detalhada do produto...">{{ old('descricao') }}</textarea>
                        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Precos --}}
        <div class="card mt-4">
            <div class="card-header"><i class="bi bi-currency-dollar me-2" style="color:#3b82f6"></i>Precos</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="preco_custo" class="form-label">Preco de Custo (R$) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" id="preco_custo" name="preco_custo" step="0.01" min="0"
                                   class="form-control @error('preco_custo') is-invalid @enderror"
                                   value="{{ old('preco_custo') }}" placeholder="0,00">
                            @error('preco_custo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="preco_venda" class="form-label">Preco de Venda (R$) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" id="preco_venda" name="preco_venda" step="0.01" min="0"
                                   class="form-control @error('preco_venda') is-invalid @enderror"
                                   value="{{ old('preco_venda') }}" placeholder="0,00">
                            @error('preco_venda')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div id="margem-info" class="alert alert-info py-2 mb-0 d-none" style="font-size:.82rem">
                            <i class="bi bi-graph-up me-1"></i>
                            Margem de lucro: <strong id="margem-val">0%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Estoque --}}
        <div class="card mt-4">
            <div class="card-header"><i class="bi bi-archive me-2" style="color:#3b82f6"></i>Estoque</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="estoque" class="form-label">Quantidade em Estoque <span class="text-danger">*</span></label>
                        <input type="number" id="estoque" name="estoque" min="0"
                               class="form-control @error('estoque') is-invalid @enderror"
                               value="{{ old('estoque', 0) }}">
                        @error('estoque')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="estoque_minimo" class="form-label">Estoque Minimo <span class="text-danger">*</span></label>
                        <input type="number" id="estoque_minimo" name="estoque_minimo" min="0"
                               class="form-control @error('estoque_minimo') is-invalid @enderror"
                               value="{{ old('estoque_minimo', 5) }}">
                        <div class="form-text">Alerta sera exibido quando o estoque atingir este valor.</div>
                        @error('estoque_minimo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Painel lateral --}}
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear me-2" style="color:#3b82f6"></i>Configuracoes</div>
            <div class="card-body p-4">
                <label class="form-label">Status</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"
                           {{ old('ativo', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ativo">Produto ativo</label>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body p-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-lg me-1"></i> Salvar Produto
                </button>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                    Cancelar
                </a>
            </div>
        </div>

        <div class="card mt-3" style="border-color:#e2e8f0;background:#f8fafc">
            <div class="card-body p-4">
                <p class="fw-semibold mb-2" style="font-size:.82rem;color:#475569">
                    <i class="bi bi-info-circle me-1"></i>Relacao Produto → Fornecedor
                </p>
                <p class="text-muted mb-0" style="font-size:.78rem">
                    Um produto so pode ter <strong>um unico fornecedor</strong>. 
                    Essa e uma relacao <code>belongsTo</code> no Eloquent ORM.
                </p>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
const custo  = document.getElementById('preco_custo');
const venda  = document.getElementById('preco_venda');
const info   = document.getElementById('margem-info');
const margemVal = document.getElementById('margem-val');

function calcMargem(){
    const c = parseFloat(custo.value) || 0;
    const v = parseFloat(venda.value) || 0;
    if(c > 0 && v > 0){
        const m = ((v - c) / c * 100).toFixed(2);
        margemVal.textContent = m + '%';
        info.classList.remove('d-none');
        info.className = info.className.replace(/alert-\w+/, m >= 0 ? 'alert-info' : 'alert-warning');
    } else {
        info.classList.add('d-none');
    }
}
custo.addEventListener('input', calcMargem);
venda.addEventListener('input', calcMargem);
</script>
@endpush
