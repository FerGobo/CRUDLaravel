@extends('layouts.app')
@section('title','Produtos')
@section('page-title','Produtos')

@section('topbar-actions')
    <a href="{{ route('produtos.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Novo Produto
    </a>
@endsection

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-lbl">Total</span>
                <div class="stat-icon" style="background:#eff6ff"><i class="bi bi-box" style="color:#3b82f6"></i></div>
            </div>
            <div class="stat-val">{{ $produtos->total() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-lbl">Ativos</span>
                <div class="stat-icon" style="background:#f0fdf4"><i class="bi bi-check-circle" style="color:#22c55e"></i></div>
            </div>
            <div class="stat-val">{{ $produtos->getCollection()->where('ativo',true)->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-lbl">Est. Baixo</span>
                <div class="stat-icon" style="background:#fefce8"><i class="bi bi-exclamation-triangle" style="color:#eab308"></i></div>
            </div>
            <div class="stat-val">{{ $produtos->getCollection()->filter(fn($p)=>$p->estoque_baixo)->count() }}</div>
        </div>
    </div>
</div>

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('produtos.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label">Pesquisar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="busca" class="form-control"
                           placeholder="Nome ou SKU..." value="{{ $busca }}">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select">
                    <option value="">Todas as categorias</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat }}" {{ $categoria==$cat ? 'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Filtrar</button>
                @if($busca || $categoria)
                    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary ms-1">Limpar</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabela --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box me-2" style="color:#3b82f6"></i>Lista de Produtos</span>
        <small class="text-muted">{{ $produtos->total() }} registro(s)</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>SKU</th><th>Produto</th><th>Fornecedor</th>
                    <th>Custo</th><th>Venda</th><th>Estoque</th>
                    <th>Status</th><th class="text-center">Acoes</th>
                </tr>
            </thead>
            <tbody>
            @forelse($produtos as $p)
                <tr>
                    <td style="font-family:monospace;font-size:.78rem;color:#64748b">{{ $p->codigo_sku }}</td>
                    <td>
                        <div class="fw-semibold">{{ $p->nome }}</div>
                        @if($p->categoria)<small class="text-muted">{{ $p->categoria }}</small>@endif
                    </td>
                    <td>
                        @if($p->fornecedor)
                            <a href="{{ route('fornecedores.show',$p->fornecedor) }}"
                               class="text-decoration-none" style="font-size:.82rem">
                                <i class="bi bi-truck me-1 text-muted"></i>{{ $p->fornecedor->nome }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem">R$ {{ number_format($p->preco_custo,2,',','.') }}</td>
                    <td style="font-size:.82rem;font-weight:600">R$ {{ number_format($p->preco_venda,2,',','.') }}</td>
                    <td>
                        @if($p->estoque_baixo)
                            <span class="bs-alerta" title="Minimo: {{ $p->estoque_minimo }}">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $p->estoque }}
                            </span>
                        @else
                            <span class="bs-ok">{{ $p->estoque }}</span>
                        @endif
                    </td>
                    <td>
                        @if($p->ativo)<span class="bs-ativo">Ativo</span>
                        @else<span class="bs-inativo">Inativo</span>@endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('produtos.show',$p) }}" class="btn btn-outline-info btn-act" title="Ver"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('produtos.edit',$p) }}" class="btn btn-outline-warning btn-act" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('produtos.destroy',$p) }}"
                                  onsubmit="return confirm('Excluir o produto?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-act" title="Excluir"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-box" style="font-size:2.5rem;opacity:.25"></i>
                        <p class="mt-2 mb-0">Nenhum produto encontrado.</p>
                        <a href="{{ route('produtos.create') }}" class="btn btn-primary btn-sm mt-3">
                            <i class="bi bi-plus-lg me-1"></i> Cadastrar primeiro produto
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($produtos->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Exibindo {{ $produtos->firstItem() }}-{{ $produtos->lastItem() }} de {{ $produtos->total() }}</small>
            {{ $produtos->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
