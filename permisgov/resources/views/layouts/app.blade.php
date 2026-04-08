<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PermisGov') — Système National des Permis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syne:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy:    #0f1f3d;
            --navy2:   #162447;
            --gold:    #c9a84c;
            --gold2:   #e8c97a;
            --white:   #ffffff;
            --gray-50: #f8fafc;
            --gray-100:#f1f5f9;
            --gray-200:#e2e8f0;
            --gray-300:#cbd5e1;
            --gray-400:#94a3b8;
            --gray-500:#64748b;
            --gray-600:#475569;
            --gray-700:#334155;
            --gray-800:#1e293b;
            --blue:    #3b82f6;
            --blue-dark:#1d4ed8;
            --green:   #10b981;
            --red:     #ef4444;
            --amber:   #f59e0b;
            --sidebar-w: 260px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--gray-50); color: var(--gray-800); display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; height: 100vh;
            z-index: 100; transition: transform .3s;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-logo .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--gold), var(--gold2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--navy); font-weight: 700;
        }
        .sidebar-logo .logo-text { color: white; }
        .sidebar-logo .logo-text strong { display: block; font-family: 'Syne', sans-serif; font-size: 16px; }
        .sidebar-logo .logo-text span { font-size: 11px; color: rgba(255,255,255,.5); }

        /* Badge rôle */
        .sidebar-role {
            margin: 16px 20px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px;
        }
        .role-admin    { background: rgba(201,168,76,.15); color: var(--gold2); border: 1px solid rgba(201,168,76,.3); }
        .role-policier { background: rgba(59,130,246,.15); color: #93c5fd; border: 1px solid rgba(59,130,246,.3); }
        .role-urbanisme{ background: rgba(245,158,11,.15); color: #fcd34d; border: 1px solid rgba(245,158,11,.3); }
        .role-commerce { background: rgba(16,185,129,.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,.3); }
        .role-demandeur{ background: rgba(139,92,246,.15); color: #c4b5fd; border: 1px solid rgba(139,92,246,.3); }

        .sidebar-nav { padding: 8px 12px; flex: 1; }
        .nav-section { margin-bottom: 20px; }
        .nav-section-title {
            font-size: 10px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 1px; color: rgba(255,255,255,.3);
            padding: 0 8px; margin-bottom: 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px;
            color: rgba(255,255,255,.65); text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all .15s; margin-bottom: 2px;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: white; }
        .nav-link.active { background: linear-gradient(135deg, rgba(201,168,76,.2), rgba(201,168,76,.08)); color: var(--gold2); }
        .nav-link .nav-icon { width: 20px; text-align: center; font-size: 14px; }
        .nav-badge {
            margin-left: auto; background: var(--red);
            color: white; font-size: 10px; font-weight: 700;
            padding: 2px 7px; border-radius: 20px;
        }

        /* Types permis dans sidebar (pour agents) */
        .sidebar-permis-types {
            margin: 0 12px 16px; padding: 12px;
            background: rgba(255,255,255,.04); border-radius: 10px;
            border: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-permis-types h4 { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,.3); margin-bottom: 8px; }
        .permis-type-chip {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11px; padding: 4px 8px; border-radius: 6px; margin: 2px;
        }
        .chip-conduire  { background: rgba(59,130,246,.2); color: #93c5fd; }
        .chip-arme      { background: rgba(239,68,68,.2);  color: #fca5a5; }
        .chip-construire{ background: rgba(245,158,11,.2); color: #fcd34d; }
        .chip-commercial{ background: rgba(16,185,129,.2); color: #6ee7b7; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px; margin-bottom: 12px;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold2));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: var(--navy); flex-shrink: 0;
        }
        .user-info .user-name { font-size: 13px; font-weight: 600; color: white; }
        .user-info .user-email { font-size: 11px; color: rgba(255,255,255,.4); }
        .btn-logout {
            width: 100%; padding: 8px; border-radius: 8px;
            background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.2);
            color: #fca5a5; font-size: 13px; cursor: pointer; transition: all .15s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.2); }

        /* ── MAIN ── */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        .topbar {
            background: white; border-bottom: 1px solid var(--gray-200);
            padding: 0 32px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-family: 'Syne',sans-serif; font-size: 20px; font-weight: 700; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-notif {
            position: relative; width: 38px; height: 38px; border-radius: 10px;
            background: var(--gray-50); border: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none; color: var(--gray-600);
            transition: all .15s;
        }
        .topbar-notif:hover { background: var(--gray-100); color: var(--navy); }
        .notif-dot {
            position: absolute; top: 6px; right: 6px;
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--red); border: 2px solid white;
        }

        .content { padding: 32px; flex: 1; }

        /* ── CARDS ── */
        .card {
            background: white; border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .card-header {
            padding: 20px 24px; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 16px; font-weight: 700; color: var(--gray-800); }
        .card-body { padding: 24px; }

        /* ── STATS CARDS ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background: white; border-radius: 16px; padding: 22px;
            border: 1px solid var(--gray-200);
            display: flex; align-items: center; gap: 16px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,.08); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-icon.navy   { background: rgba(15,31,61,.08); color: var(--navy); }
        .stat-icon.gold   { background: rgba(201,168,76,.12); color: var(--gold); }
        .stat-icon.green  { background: rgba(16,185,129,.1); color: var(--green); }
        .stat-icon.red    { background: rgba(239,68,68,.1); color: var(--red); }
        .stat-icon.blue   { background: rgba(59,130,246,.1); color: var(--blue); }
        .stat-icon.amber  { background: rgba(245,158,11,.1); color: var(--amber); }
        .stat-value { font-size: 28px; font-weight: 700; color: var(--gray-800); line-height: 1; }
        .stat-label { font-size: 13px; color: var(--gray-500); margin-top: 4px; }

        /* ── TABLES ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left; padding: 12px 16px;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px;
            color: var(--gray-500); background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }
        td {
            padding: 14px 16px; font-size: 14px; color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--gray-50); }

        /* ── BADGES ── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-success  { background: rgba(16,185,129,.1);  color: #059669; }
        .badge-warning  { background: rgba(245,158,11,.1);  color: #d97706; }
        .badge-danger   { background: rgba(239,68,68,.1);   color: #dc2626; }
        .badge-info     { background: rgba(59,130,246,.1);  color: #2563eb; }
        .badge-secondary{ background: rgba(100,116,139,.1); color: #475569; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; border-radius: 10px; font-size: 14px; font-weight: 600;
            cursor: pointer; border: none; text-decoration: none; transition: all .15s;
        }
        .btn-primary { background: var(--navy); color: white; }
        .btn-primary:hover { background: var(--navy2); box-shadow: 0 4px 12px rgba(15,31,61,.3); }
        .btn-gold { background: linear-gradient(135deg, var(--gold), var(--gold2)); color: var(--navy); }
        .btn-gold:hover { box-shadow: 0 4px 12px rgba(201,168,76,.4); }
        .btn-success { background: var(--green); color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger  { background: var(--red); color: white; }
        .btn-danger:hover  { background: #dc2626; }
        .btn-outline {
            background: transparent; border: 1.5px solid var(--gray-300);
            color: var(--gray-600);
        }
        .btn-outline:hover { border-color: var(--navy); color: var(--navy); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
        .form-label .required { color: var(--red); margin-left: 3px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--gray-200); border-radius: 10px;
            font-size: 14px; font-family: inherit; color: var(--gray-800);
            background: white; transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(15,31,61,.08); }
        .form-hint { font-size: 12px; color: var(--gray-400); margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* Upload zone */
        .upload-zone {
            border: 2px dashed var(--gray-300); border-radius: 12px;
            padding: 24px; text-align: center;
            cursor: pointer; transition: all .15s;
            background: var(--gray-50);
        }
        .upload-zone:hover { border-color: var(--navy); background: rgba(15,31,61,.02); }
        .upload-zone input[type="file"] { display: none; }
        .upload-zone i { font-size: 28px; color: var(--gray-400); margin-bottom: 8px; }
        .upload-zone p { font-size: 13px; color: var(--gray-500); }
        .upload-zone .upload-label { font-size: 12px; color: var(--gray-400); }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 18px; border-radius: 12px; font-size: 14px;
            margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px;
        }
        .alert-success { background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.2); color: #047857; }
        .alert-danger  { background: rgba(239,68,68,.08);  border: 1px solid rgba(239,68,68,.2);  color: #dc2626; }
        .alert-warning { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.2); color: #b45309; }
        .alert-info    { background: rgba(59,130,246,.08); border: 1px solid rgba(59,130,246,.2); color: #1d4ed8; }

        /* ── SECTION SPÉCIFIQUE PERMIS ── */
        .permis-type-header {
            display: flex; align-items: center; gap: 16px;
            padding: 20px 24px; border-radius: 16px; margin-bottom: 24px;
        }
        .permis-type-header.conduire  { background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #bfdbfe; }
        .permis-type-header.arme      { background: linear-gradient(135deg, #fef2f2, #fee2e2); border: 1px solid #fecaca; }
        .permis-type-header.construire{ background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1px solid #fde68a; }
        .permis-type-header.commercial{ background: linear-gradient(135deg, #ecfdf5, #d1fae5); border: 1px solid #a7f3d0; }
        .permis-type-icon {
            width: 56px; height: 56px; border-radius: 16px;
            display: flex; align-items: center; justify-content: center; font-size: 26px;
        }
        .conduire  .permis-type-icon { background: rgba(59,130,246,.15); color: #1d4ed8; }
        .arme      .permis-type-icon { background: rgba(239,68,68,.15);  color: #dc2626; }
        .construire .permis-type-icon{ background: rgba(245,158,11,.15); color: #b45309; }
        .commercial .permis-type-icon{ background: rgba(16,185,129,.15); color: #047857; }

        /* ── PAGINATION ── */
        .pagination { display: flex; gap: 4px; margin-top: 20px; justify-content: center; }
        .pagination a, .pagination span {
            padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 500;
            border: 1px solid var(--gray-200); text-decoration: none; color: var(--gray-600);
        }
        .pagination .active span { background: var(--navy); color: white; border-color: var(--navy); }
        .pagination a:hover { background: var(--gray-50); border-color: var(--gray-300); }

        /* ── DETAIL INFO GRID ── */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
        .info-row { padding: 12px 0; border-bottom: 1px solid var(--gray-100); display: flex; }
        .info-row:last-child { border-bottom: none; }
        .info-label { font-size: 13px; color: var(--gray-500); font-weight: 500; min-width: 200px; }
        .info-value { font-size: 14px; color: var(--gray-800); font-weight: 600; }

        /* ── MODAL ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.5); z-index: 1000;
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: white; border-radius: 20px; width: 90%; max-width: 520px;
            padding: 32px; position: relative;
        }
        .modal-title { font-size: 20px; font-weight: 700; margin-bottom: 20px; color: var(--navy); }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .form-grid, .form-grid-3, .info-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .content { padding: 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">P</div>
        <div class="logo-text">
            <strong>PermisGov</strong>
            <span>République du Sénégal</span>
        </div>
    </div>

    @php $user = auth()->user(); @endphp

    <div class="sidebar-role role-{{ $user->role }}">
        <i class="fas fa-{{ match($user->role) {
            'admin' => 'crown',
            'policier' => 'shield-halved',
            'urbanisme' => 'building',
            'commerce' => 'store',
            default => 'user'
        } }}"></i>
        {{ match($user->role) {
            'admin' => 'Administrateur',
            'policier' => 'Agent Policier',
            'urbanisme' => 'Agent Urbanisme',
            'commerce' => 'Agent Commerce',
            default => 'Demandeur'
        } }}
    </div>

    {{-- Pour les agents : afficher leurs types de permis accessibles --}}
    @if($user->isAgent())
    <div class="sidebar-permis-types">
        <h4><i class="fas fa-lock-open" style="margin-right:4px"></i>Mes compétences</h4>
        @foreach($user->typesPermisAccessibles() as $code)
        <span class="permis-type-chip chip-{{ $code }}">
            <i class="fas fa-{{ match($code) { 'conduire'=>'car', 'arme'=>'shield-halved', 'construire'=>'building', 'commercial'=>'store', default=>'file' } }}"></i>
            {{ match($code) { 'conduire'=>'Conduite', 'arme'=>'Port d\'arme', 'construire'=>'Construction', 'commercial'=>'Commercial', default=>$code } }}
        </span>
        @endforeach
    </div>
    @endif

    <nav class="sidebar-nav">
        {{-- ADMIN --}}
        @if($user->isAdmin())
        <div class="nav-section">
            <p class="nav-section-title">Administration</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-chart-pie"></i></span> Tableau de bord
            </a>
            <a href="{{ route('admin.demandes.index') }}" class="nav-link {{ request()->routeIs('admin.demandes.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span> Demandes
                @php $enAttente = \App\Models\DemandePermis::where('statut','en_attente')->count(); @endphp
                @if($enAttente > 0) <span class="nav-badge">{{ $enAttente }}</span> @endif
            </a>
            <a href="{{ route('admin.agents.index') }}" class="nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-user-shield"></i></span> Agents
            </a>
            <a href="{{ route('admin.sanctions.index') }}" class="nav-link {{ request()->routeIs('admin.sanctions.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-exclamation-triangle"></i></span> Infractions
                @php $infractions = \App\Models\Infraction::where('statut','signale')->count(); @endphp
                @if($infractions > 0) <span class="nav-badge">{{ $infractions }}</span> @endif
            </a>
        </div>
        @endif

        {{-- AGENTS --}}
        @if($user->isAgent())
        <div class="nav-section">
            <p class="nav-section-title">Mon espace</p>
            <a href="{{ route('agent.dashboard') }}" class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-chart-bar"></i></span> Tableau de bord
            </a>
            <a href="{{ route('agent.permis.index') }}" class="nav-link {{ request()->routeIs('agent.permis.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-id-card"></i></span> Permis
            </a>
            <a href="{{ route('agent.sanctions.index') }}" class="nav-link {{ request()->routeIs('agent.sanctions.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-gavel"></i></span> Mes signalements
            </a>
            <a href="{{ route('agent.sanctions.create') }}" class="nav-link {{ request()->routeIs('agent.sanctions.create') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-plus-circle"></i></span> Signaler infraction
            </a>
        </div>
        @endif

        {{-- DEMANDEUR --}}
        @if($user->isDemandeur())
        <div class="nav-section">
            <p class="nav-section-title">Mon espace</p>
            <a href="{{ route('demandeur.dashboard') }}" class="nav-link {{ request()->routeIs('demandeur.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span> Tableau de bord
            </a>
            <a href="{{ route('demandeur.demandes.index') }}" class="nav-link {{ request()->routeIs('demandeur.demandes.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span> Mes demandes
            </a>
            <a href="{{ route('demandeur.permis.index') }}" class="nav-link {{ request()->routeIs('demandeur.permis.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-id-card"></i></span> Mes permis
            </a>
            <a href="{{ route('demandeur.demandes.create') }}" class="nav-link">
                <span class="nav-icon"><i class="fas fa-plus-circle"></i></span> Nouvelle demande
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr($user->prenom,0,1).substr($user->nom,0,1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ $user->nomComplet() }}</div>
                <div class="user-email">{{ $user->email }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<main class="main">
    <header class="topbar">
        <h1 class="topbar-title">@yield('page-title', 'Tableau de bord')</h1>
        <div class="topbar-right">
            @php $nbNotif = $user->notifications()->where('lue',false)->count(); @endphp
            <a href="#" class="topbar-notif">
                <i class="fas fa-bell"></i>
                @if($nbNotif > 0)<span class="notif-dot"></span>@endif
            </a>
            @if($user->matricule)
            <span style="font-size:12px;color:var(--gray-500);">{{ $user->matricule }}</span>
            @endif
        </div>
    </header>

    <div class="content">
        {{-- Flash messages --}}
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        @yield('content')
    </div>
</main>

@stack('scripts')
</body>
</html>
