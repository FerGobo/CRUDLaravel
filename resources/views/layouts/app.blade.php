<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockManager') — StockManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand:        #1d4ed8;
            --brand-light:  #eff6ff;
            --sidebar-bg:   #0f172a;
            --sidebar-w:    250px;
        }
        body { font-family:'Inter',sans-serif; background:#f1f5f9; color:#1e293b; }

        /* ── Sidebar ── */
        #sidebar {
            position:fixed; top:0; left:0; bottom:0;
            width:var(--sidebar-w);
            background:var(--sidebar-bg);
            display:flex; flex-direction:column;
            z-index:1040; transition:transform .25s;
        }
        .sb-brand {
            padding:1.4rem 1.25rem;
            border-bottom:1px solid rgba(255,255,255,.06);
        }
        .sb-brand h1 {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:1.05rem; font-weight:800; color:#fff; margin:0;
        }
        .sb-brand small { color:#64748b; font-size:.68rem; letter-spacing:.06em; text-transform:uppercase; }
        .sb-label {
            font-size:.62rem; font-weight:700; letter-spacing:.1em;
            text-transform:uppercase; color:#334155;
            padding:.9rem 1.25rem .3rem;
        }
        .sb-link {
            display:flex; align-items:center; gap:.6rem;
            padding:.55rem 1rem; margin:.1rem .6rem;
            border-radius:8px; color:#94a3b8;
            font-size:.84rem; font-weight:500;
            text-decoration:none; transition:all .15s;
        }
        .sb-link:hover  { background:rgba(255,255,255,.05); color:#fff; }
        .sb-link.active { background:rgba(29,78,216,.2);   color:#60a5fa; }
        .sb-link i      { width:1.1rem; text-align:center; }

        /* ── Main ── */
        #main { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; }

        /* ── Topbar ── */
        .topbar {
            background:#fff; border-bottom:1px solid #e2e8f0;
            padding:.8rem 1.5rem;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:900;
        }
        .topbar-title { font-family:'Plus Jakarta Sans',sans-serif; font-weight:800; font-size:1rem; color:#0f172a; }

        /* ── Page ── */
        .page-body { padding:1.75rem 1.5rem; flex:1; }

        /* ── Card ── */
        .card { border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
        .card-header {
            background:#fff; border-bottom:1px solid #f1f5f9;
            border-radius:12px 12px 0 0 !important;
            padding:.9rem 1.25rem; font-weight:600; font-size:.9rem; color:#0f172a;
        }

        /* ── Stat card ── */
        .stat-card {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:1.1rem 1.25rem;
        }
        .stat-icon {
            width:42px; height:42px; border-radius:10px;
            display:flex; align-items:center; justify-content:center; font-size:1.1rem;
        }
        .stat-val { font-size:1.7rem; font-weight:700; color:#0f172a; line-height:1; }
        .stat-lbl { font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#64748b; }

        /* ── Table ── */
        .table thead th {
            font-size:.72rem; font-weight:700; text-transform:uppercase;
            letter-spacing:.05em; color:#64748b;
            border-bottom:2px solid #e2e8f0; padding:.7rem 1rem;
        }
        .table tbody td { padding:.7rem 1rem; vertical-align:middle; font-size:.86rem; border-color:#f1f5f9; }
        .table tbody tr:hover td { background:#f8fafc; }

        /* ── Badges ── */
        .bs-ativo   { background:#dcfce7; color:#15803d; border-radius:20px; padding:.25em .7em; font-size:.72rem; font-weight:600; }
        .bs-inativo { background:#fee2e2; color:#b91c1c; border-radius:20px; padding:.25em .7em; font-size:.72rem; font-weight:600; }
        .bs-alerta  { background:#fef3c7; color:#92400e; border-radius:20px; padding:.25em .7em; font-size:.72rem; font-weight:600; }
        .bs-ok      { background:#dcfce7; color:#15803d; border-radius:20px; padding:.25em .7em; font-size:.72rem; font-weight:600; }

        /* ── Buttons ── */
        .btn-primary  { background:var(--brand); border-color:var(--brand); }
        .btn-primary:hover { background:#1e40af; border-color:#1e40af; }
        .btn-act { padding:.28rem .5rem; font-size:.78rem; border-radius:6px; }

        /* ── Form ── */
        .form-label { font-size:.78rem; font-weight:600; color:#374151; margin-bottom:.3rem; }
        .form-control,.form-select { border-color:#d1d5db; border-radius:8px; font-size:.875rem; }
        .form-control:focus,.form-select:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }

        /* ── Alert ── */
        .alert { border:none; border-radius:10px; font-size:.875rem; }

        /* ── Pagination ── */
        .pagination .page-link { border-radius:7px; margin:0 2px; font-size:.78rem; color:var(--brand); }
        .pagination .page-item.active .page-link { background:var(--brand); border-color:var(--brand); }

        /* ── Mobile ── */
        @media(max-width:768px){
            #sidebar { transform:translateX(-100%); }
            #sidebar.open { transform:translateX(0); }
            #main { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ══ Sidebar ══════════════════════════════════ --}}
<aside id="sidebar">
    <div class="sb-brand">
        <h1><i class="bi bi-box-seam me-2" style="color:#3b82f6"></i>StockManager</h1>
        <small>Gestão de Estoque</small>
    </div>
    <nav class="flex-fill py-2 overflow-auto">
        <div class="sb-label">Cadastros</div>
        <a href="{{ route('produtos.index') }}"
           class="sb-link {{ request()->routeIs('produtos.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Produtos
        </a>
        <a href="{{ route('fornecedores.index') }}"
           class="sb-link {{ request()->routeIs('fornecedores.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Fornecedores
        </a>

        <div class="sb-label mt-1">Ações Rápidas</div>
        <a href="{{ route('produtos.create') }}" class="sb-link">
            <i class="bi bi-plus-circle"></i> Novo Produto
        </a>
        <a href="{{ route('fornecedores.create') }}" class="sb-link">
            <i class="bi bi-plus-circle"></i> Novo Fornecedor
        </a>
    </nav>
    <div class="px-3 py-2" style="border-top:1px solid rgba(255,255,255,.05)">
        <small style="color:#334155;font-size:.68rem">Laravel · Blade · Bootstrap 5</small>
    </div>
</aside>

{{-- ══ Main ══════════════════════════════════════ --}}
<div id="main">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none"
                    onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            @yield('topbar-actions')
        </div>
    </header>

    {{-- Flash messages --}}
    <div class="px-4 pt-3">
        @if(session('sucesso'))
            <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show mb-0">
                <i class="bi bi-check-circle-fill"></i> {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('erro'))
            <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('erro') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Conteúdo --}}
    <main class="page-body">
        @yield('content')
    </main>

    <footer class="text-center py-3" style="font-size:.72rem;color:#94a3b8;border-top:1px solid #e2e8f0;background:#fff">
        &copy; {{ date('Y') }} StockManager &mdash; Laravel + Blade + Bootstrap 5
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Máscara CNPJ / Telefone (global) --}}
<script>
document.addEventListener('input', function(e){
    if(e.target.matches('[data-mask="cnpj"]')){
        let v = e.target.value.replace(/\D/g,'').slice(0,14);
        v = v.replace(/^(\d{2})(\d)/,'$1.$2');
        v = v.replace(/^(\d{2})\.(\d{3})(\d)/,'$1.$2.$3');
        v = v.replace(/\.(\d{3})(\d)/,'.$1/$2');
        v = v.replace(/(\d{4})(\d)/,'$1-$2');
        e.target.value = v;
    }
    if(e.target.matches('[data-mask="tel"]')){
        let v = e.target.value.replace(/\D/g,'').slice(0,11);
        v = v.length <= 10
            ? v.replace(/^(\d{2})(\d{4})(\d{0,4})$/,'($1) $2-$3')
            : v.replace(/^(\d{2})(\d{5})(\d{0,4})$/,'($1) $2-$3');
        e.target.value = v;
    }
});
</script>

@stack('scripts')
</body>
</html>
