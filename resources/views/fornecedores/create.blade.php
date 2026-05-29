@extends('layouts.app')
@section('title','Novo Fornecedor')
@section('page-title','Novo Fornecedor')

@section('topbar-actions')
    <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
{{-- POST /fornecedores --}}
<form method="POST" action="{{ route('fornecedores.store') }}">
@csrf
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-building me-2" style="color:#3b82f6"></i>Dados do Fornecedor</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome" class="form-label">Nome / Razão Social <span class="text-danger">*</span></label>
                        <input type="text" id="nome" name="nome"
                               class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome') }}" placeholder="Ex: Distribuidora ABC Ltda">
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="cnpj" class="form-label">CNPJ <span class="text-danger">*</span></label>
                        <input type="text" id="cnpj" name="cnpj" data-mask="cnpj"
                               class="form-control @error('cnpj') is-invalid @enderror"
                               value="{{ old('cnpj') }}" placeholder="00.000.000/0000-00" maxlength="18">
                        @error('cnpj')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" id="telefone" name="telefone" data-mask="tel"
                               class="form-control @error('telefone') is-invalid @enderror"
                               value="{{ old('telefone') }}" placeholder="(00) 00000-0000">
                        @error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="contato@empresa.com.br">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="endereco" class="form-label">Endereço</label>
                        <input type="text" id="endereco" name="endereco"
                               class="form-control @error('endereco') is-invalid @enderror"
                               value="{{ old('endereco') }}" placeholder="Rua, número, bairro…">
                        @error('endereco')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-8">
                        <label for="cidade" class="form-label">Cidade</label>
                        <input type="text" id="cidade" name="cidade"
                               class="form-control @error('cidade') is-invalid @enderror"
                               value="{{ old('cidade') }}" placeholder="Ex: São Paulo">
                        @error('cidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="estado" class="form-label">UF</label>
                        <select id="estado" name="estado"
                                class="form-select @error('estado') is-invalid @enderror">
                            <option value="">— Selecione —</option>
                            @foreach(['AC','AL','AM','AP','BA','CE','DF','ES','GO','MA','MG','MS','MT',
                                      'PA','PB','PE','PI','PR','RJ','RN','RO','RR','RS','SC','SE','SP','TO'] as $uf)
                                <option value="{{ $uf }}" {{ old('estado')==$uf ? 'selected':'' }}>{{ $uf }}</option>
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
                           {{ old('ativo', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ativo">Fornecedor ativo</label>
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size:.75rem">
                    Apenas fornecedores ativos ficam disponíveis para seleção nos produtos.
                </p>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body p-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-lg me-1"></i> Salvar Fornecedor
                </button>
                <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</div>
</form>
@endsection
