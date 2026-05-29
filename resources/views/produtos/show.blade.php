@extends('layouts.app')
@section('title','Produto: '.$produto->nome)
@section('page-title','Detalhes do Produto')

@section('topbar-actions')
    <a href="{{ route('produtos.edit',$produto) }}" class="btn btn-warning btn-sm text-dark">
        <i class="bi bi-pencil me-1"></i> Editar
    </a>
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <div style="width:38px;height:38px;border-radius:9px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-box" style="color:#3b82f6"></i>
                </div>
                <div>
                    <div class="fw-semibold">{{ $produto->nome }}</div>
                    <small class="text-muted" style="font-family:monospace">{{ $produto->codigo_sku }}</small>
                </div>
                <div class="ms-auto d-flex gap-2">
                    @if($produto->ativo)<span class="bs-ativo">Ativo</span>
                    @else<span class="bs-inativo">Inativo</span>@endif
                    @if($produto->estoque_baixo)
                        <span class="bs-alerta"><i class="bi bi-exclamation-triangle me-1"></i>Estoque Baixo</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label text-muted mb-1">Descricao</label>
                        <p class="mb-0">{{ $produto->descricao ?: 'Sem descricao.' }}</p>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label text-muted mb-1">Categoria</label>
                        <div>{{ $produto->categoria ?: '-' }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label text-muted mb-1">Cadastrado em</label>
                        <div>{{ $produto->created_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label text-muted mb-1">Atualizado em</label>
                        <div>{{ $produto->updated_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preco e estoque --}}
        <div class="row g-3 mt-0">
            <div class="col-6 col-md-4">
                <div class="stat-card">
                    <div class="stat-lbl mb-2">Preco de Custo</div>
                    <div class="stat-val" style="font-size:1.3rem">R$ {{ number_format($produto->preco_custo,2,',','.') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="stat-card">
                    <div class="stat-lbl mb-2">Preco de Venda</div>
                    <div class="stat-val" style="font-size:1.3rem;color:#15803d">R$ {{ number_format($produto->preco_venda,2,',','.') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="stat-card">
                    <div class="stat-lbl mb-2">Margem de Lucro</div>
                    <div class="stat-val" style="font-size:1.3rem;color:#1d4ed8">{{ $produto->margem_lucro }}%</div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="stat-card">
                    <div class="stat-lbl mb-2">Estoque Atual</div>
                    <div class="stat-val" style="font-size:1.3rem;color:{{ $produto->estoque_baixo ? '#92400e' : '#15803d' }}">
                        {{ $produto->estoque }} un.
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="stat-card">
                    <div class="stat-lbl mb-2">Estoque Minimo</div>
                    <div class="stat-val" style="font-size:1.3rem">{{ $produto->estoque_minimo }} un.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        {{-- Fornecedor --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-truck me-2" style="color:#3b82f6"></i>Fornecedor</div>
            <div class="card-body p-4">
                @if($produto->fornecedor)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:42px;height:42px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-building" style="color:#3b82f6;font-size:1.1rem"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $produto->fornecedor->nome }}</div>
                            @if($produto->fornecedor->ativo)
                                <span class="bs-ativo" style="font-size:.65rem">Ativo</span>
                            @else
                                <span class="bs-inativo" style="font-size:.65rem">Inativo</span>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-1" style="font-size:.82rem">
                        <div><i class="bi bi-envelope me-2 text-muted"></i>{{ $produto->fornecedor->email }}</div>
                        @if($produto->fornecedor->telefone)
                            <div><i class="bi bi-telephone me-2 text-muted"></i>{{ $produto->fornecedor->telefone }}</div>
                        @endif
                        @if($produto->fornecedor->cidade)
                            <div><i class="bi bi-geo-alt me-2 text-muted"></i>
                                {{ $produto->fornecedor->cidade }}
                                {{ $produto->fornecedor->estado ? '/ '.$produto->fornecedor->estado : '' }}
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('fornecedores.show',$produto->fornecedor) }}"
                       class="btn btn-outline-primary btn-sm w-100 mt-3">
                        <i class="bi bi-eye me-1"></i> Ver Fornecedor
                    </a>
                @else
                    <p class="text-muted mb-0">Nenhum fornecedor vinculado.</p>
                @endif
            </div>
        </div>

        {{-- Acoes --}}
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-lightning me-2" style="color:#3b82f6"></i>Acoes</div>
            <div class="card-body p-4 d-flex flex-column gap-2">
                <a href="{{ route('produtos.edit',$produto) }}" class="btn btn-warning text-dark fw-semibold">
                    <i class="bi bi-pencil me-2"></i> Editar Produto
                </a>
                <a href="{{ route('produtos.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i> Novo Produto
                </a>
                <hr class="my-1">
                <form method="POST" action="{{ route('produtos.destroy',$produto) }}"
                      onsubmit="return confirm('Excluir este produto?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-2"></i> Excluir Produto
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
