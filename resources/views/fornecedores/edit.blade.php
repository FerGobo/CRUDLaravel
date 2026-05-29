@extends('layouts.app')
@section('title','Editar Fornecedor')
@section('page-title','Editar Fornecedor')

@section('topbar-actions')
    <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
{{-- PUT /fornecedores/{id} via _method spoofing --}}
<form method="POST" action="{{ route('fornecedores.update', $fornecedor) }}">
@csrf
@method('PUT')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2" style="color:#f59e0b"></i>Editar: {{ $fornecedor->nome }}</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome" class="form-label">Nome / Razão Social <span class="text-danger">*</span></label>
                        <input type="text" id="nome" name="nome"
                               class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome',$fornecedor->nome) }}">
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="cnpj" class="form-label">CNPJ <span class="text-danger">*</span></label>
                        <input type="text" id="cnpj" name="cnpj" data-mask="cnpj"
                               class="form-control @error('cnpj') is-invalid @enderror"
                               value="{{ old('cnpj',$fornecedor->cnpj) }}" maxlength="18">
                        @error('cnpj')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" id="telefone" name="telefone" data-mask="tel"
                               class="form-control @error('telefone') is-invalid @enderror"
                               value="{{ old('telefone',$fornecedor->telefone) }}">
                        @error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email',$fornecedor->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="endereco" class="form-label">Endereço</label>
                        <input type="text" id="endereco" name="endereco"
                               class="form-control @error('endereco') is-invalid @enderror"
                               value="{{ old('endereco',$fornecedor->endereco) }}">
                        @error('endereco')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-8">
                        <label for="cidade" class="form-label">Cidade</label>
                        <input type="text" id="cidade" name="cidade"
                               class="form-control @error('cidade') is-invalid @enderror"
                               value="{{ old('cidade',$fornecedor->cidade) }}">
                        @error('cidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="estado" class="form-label">UF</label>
                        <select id="estado" name="estado"
                                class="form-select @error('estado') is-invalid @enderror">
                            <option value="">— Selecione —</option>
                            @foreach(['AC','AL','AM','AP','BA','CE','DF','ES','GO','MA','MG','MS','MT',
                                      'PA','PB','PE','PI','PR','RJ','RN','RO','RR','RS','SC','SE','SP','TO'] as $uf)
                                <option value="{{ $uf }}"
                                    {{ old('estado',$fornecedor->estado)==$uf ? 'selected':'' }}>{{ $uf }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear me-2" style="color:#3b82f6"></i>Configurações</div>
            <div class="card-body p-4">
                <label class="form-label">Status</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"
                           {{ old('ativo', $fornecedor->ativo) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ativo">Fornecedor ativo</label>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body p-4">
                <button type="submit" class="btn btn-warning w-100 text-dark fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Atualizar Fornecedor
                </button>
                <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                    Cancelar
                </a>
            </div>
        </div>
        <div class="card mt-3 border-danger">
            <div class="card-body p-4">
                <p class="text-danger fw-semibold mb-2" style="font-size:.82rem">
                    <i class="bi bi-exclamation-triangle me-1"></i> Zona de Perigo
                </p>
                <p class="text-muted mb-3" style="font-size:.78rem">
                    A exclusão só é permitida se não houver produtos vinculados.
                </p>
                <form method="POST" action="{{ route('fornecedores.destroy',$fornecedor) }}"
                      onsubmit="return confirm('Excluir o fornecedor «{{ addslashes($fornecedor->nome) }}»?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1"></i> Excluir Fornecedor
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</form>
@endsection
