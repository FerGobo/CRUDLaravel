@extends('layouts.app')
@section('title','Fornecedor: '.$fornecedor->nome)
@section('page-title','Detalhes do Fornecedor')

@section('topbar-actions')
    <a href="{{ route('fornecedores.edit',$fornecedor) }}" class="btn btn-warning btn-sm text-dark">
        <i class="bi bi-pencil me-1"></i> Editar
    </a>
    <a href="{{ route('fornecedores.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <div style="width:36px;height:36px;border-radius:9px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-building" style="color:#3b82f6"></i>
                </div>
                <div>
                    <div class="fw-semibold">{{ $fornecedor->nome }}</div>
                    <small class="text-muted">ID #{{ $fornecedor->id }}</small>
                </div>
                <div class="ms-auto">
                    @if($fornecedor->ativo)
                        <span class="bs-ativo">Ativo</span>
                    @else
                        <span class="bs-inativo">Inativo</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-6"><label class="form-label text-muted mb-1">CNPJ</label>
                        <div class="fw-semibold" style="font-family:monospace">{{ $fornecedor->cnpj }}</div></div>
                    <div class="col-6"><label class="form-label text-muted mb-1">Telefone</label>
                        <div>{{ $fornecedor->telefone ?: '—' }}</div></div>
                    <div class="col-12"><label class="form-label text-muted mb-1">E-mail</label>
                        <div>{{ $fornecedor->email }}</div></div>
                    <div class="col-12"><label class="form-label text-muted mb-1">Endereço</label>
                        <div>{{ $fornecedor->endereco ?: '—' }}</div></div>
                    <div class="col-6"><label class="form-label text-muted mb-1">Cidade</label>
                        <div>{{ $fornecedor->cidade ?: '—' }}</div></div>
                    <div class="col-6"><label class="form-label text-muted mb-1">Estado</label>
                        <div>{{ $fornecedor->estado ?: '—' }}</div></div>
                    <div class="col-6"><label class="form-label text-muted mb-1">Cadastrado em</label>
                        <div>{{ $fornecedor->created_at->format('d/m/Y H:i') }}</div></div>
                    <div class="col-6"><label class="form-label text-muted mb-1">Atualizado em</label>
                        <div>{{ $fornecedor->updated_at->format('d/m/Y H:i') }}</div></div>
                </div>
            </div>
        </div>

        {{-- Produtos vinculados --}}
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box me-2" style="color:#3b82f6"></i>Produtos Vinculados</span>
                <span style="background:#eff6ff;color:#1d4ed8;border-radius:20px;padding:.2em .8em;font-size:.72rem;font-weight:600">
                    {{ $fornecedor->produtos->count() }} produto(s)
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>SKU</th><th>Produto</th><th>Categoria</th>
                            <th>Preço Venda</th><th>Estoque</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($fornecedor->produtos as $p)
                        <tr>
                            <td style="font-family:monospace;font-size:.78rem">{{ $p->codigo_sku }}</td>
                            <td><a href="{{ route('produtos.show',$p) }}" class="text-decoration-none fw-semibold">{{ $p->nome }}</a></td>
                            <td>{{ $p->categoria ?: '—' }}</td>
                            <td>R$ {{ number_format($p->preco_venda,2,',','.') }}</td>
                            <td>
                                @if($p->estoque_baixo)
                                    <span class="bs-alerta">{{ $p->estoque }}</span>
                                @else
                                    <span class="bs-ok">{{ $p->estoque }}</span>
                                @endif
                            </td>
                            <td>
                                @if($p->ativo)<span class="bs-ativo">Ativo</span>
                                @else<span class="bs-inativo">Inativo</span>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhum produto vinculado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-lightning me-2" style="color:#3b82f6"></i>Ações</div>
            <div class="card-body p-4 d-flex flex-column gap-2">
                <a href="{{ route('fornecedores.edit',$fornecedor) }}" class="btn btn-warning text-dark fw-semibold">
                    <i class="bi bi-pencil me-2"></i> Editar Fornecedor
                </a>
                <a href="{{ route('produtos.create') }}?fornecedor_id={{ $fornecedor->id }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i> Novo Produto para este Fornecedor
                </a>
                <hr class="my-1">
                <form method="POST" action="{{ route('fornecedores.destroy',$fornecedor) }}"
                      onsubmit="return confirm('Excluir «{{ addslashes($fornecedor->nome) }}»?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-2"></i> Excluir Fornecedor
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
