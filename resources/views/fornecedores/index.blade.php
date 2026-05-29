@extends('layouts.app')
@section('title','Fornecedores')
@section('page-title','Fornecedores')

@section('topbar-actions')
    <a href="{{ route('fornecedores.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Novo Fornecedor
    </a>
@endsection

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-lbl">Total</span>
                <div class="stat-icon" style="background:#eff6ff"><i class="bi bi-truck" style="color:#3b82f6"></i></div>
            </div>
            <div class="stat-val">{{ $fornecedores->total() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-lbl">Ativos</span>
                <div class="stat-icon" style="background:#f0fdf4"><i class="bi bi-check-circle" style="color:#22c55e"></i></div>
            </div>
            <div class="stat-val">{{ $fornecedores->getCollection()->where('ativo',true)->count() }}</div>
        </div>
    </div>
</div>

{{-- Busca --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('fornecedores.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-8">
                <label class="form-label">Pesquisar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="busca" class="form-control"
                           placeholder="Nome, CNPJ ou e-mail…" value="{{ $busca }}">
                </div>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Buscar</button>
                @if($busca)
                    <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary ms-1">Limpar</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabela --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-truck me-2" style="color:#3b82f6"></i>Lista de Fornecedores</span>
        <small class="text-muted">{{ $fornecedores->total() }} registro(s)</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome / Empresa</th>
                    <th>CNPJ</th>
                    <th>E-mail</th>
                    <th>Cidade / UF</th>
                    <th>Produtos</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
            @forelse($fornecedores as $f)
                <tr>
                    <td class="text-muted" style="font-size:.75rem">{{ $f->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $f->nome }}</div>
                        @if($f->telefone)
                            <div class="text-muted" style="font-size:.75rem">
                                <i class="bi bi-telephone me-1"></i>{{ $f->telefone }}
                            </div>
                        @endif
                    </td>
                    <td style="font-family:monospace;font-size:.82rem">{{ $f->cnpj }}</td>
                    <td style="font-size:.82rem">{{ $f->email }}</td>
                    <td style="font-size:.82rem">
                        {{ $f->cidade }}
                        @if($f->estado)
                            <span class="badge bg-light text-secondary ms-1">{{ $f->estado }}</span>
                        @endif
                    </td>
                    <td>
                        <span style="background:#eff6ff;color:#1d4ed8;border-radius:20px;padding:.2em .7em;font-size:.72rem;font-weight:600">
                            {{ $f->produtos_count }} produto(s)
                        </span>
                    </td>
                    <td>
                        @if($f->ativo)
                            <span class="bs-ativo"><i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>Ativo</span>
                        @else
                            <span class="bs-inativo"><i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>Inativo</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            {{-- GET /fornecedores/{id} --}}
                            <a href="{{ route('fornecedores.show',$f) }}"
                               class="btn btn-outline-info btn-act" title="Visualizar">
                                <i class="bi bi-eye"></i>
                            </a>
                            {{-- GET /fornecedores/{id}/edit --}}
                            <a href="{{ route('fornecedores.edit',$f) }}"
                               class="btn btn-outline-warning btn-act" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            {{-- DELETE /fornecedores/{id} --}}
                            <form method="POST" action="{{ route('fornecedores.destroy',$f) }}"
                                  onsubmit="return confirm('Excluir o fornecedor «{{ addslashes($f->nome) }}»?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-act" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-truck" style="font-size:2.5rem;opacity:.25"></i>
                        <p class="mt-2 mb-0">Nenhum fornecedor encontrado.</p>
                        <a href="{{ route('fornecedores.create') }}" class="btn btn-primary btn-sm mt-3">
                            <i class="bi bi-plus-lg me-1"></i> Cadastrar primeiro fornecedor
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($fornecedores->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Exibindo {{ $fornecedores->firstItem() }}–{{ $fornecedores->lastItem() }}
                de {{ $fornecedores->total() }}
            </small>
            {{ $fornecedores->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
