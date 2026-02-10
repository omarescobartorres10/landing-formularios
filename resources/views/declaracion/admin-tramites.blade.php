<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trámites Municipales - Panel de Administración</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #f1f5f9; --bg-secondary: #ffffff; --bg-tertiary: #f8fafc;
            --text-primary: #02042a; --text-secondary: #64748b; --text-muted: #94a3b8;
            --border-color: #e2e8f0; --border-light: #f1f5f9;
            --primary-blue: #195fd3; --primary-navy: #144eb3;
            --hover-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --navbar-bg: linear-gradient(135deg, #02042a 0%, #191b53 100%);
        }
        [data-theme="dark"] {
            --bg-primary: #0f172a; --bg-secondary: #1e293b; --bg-tertiary: #334155;
            --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b;
            --border-color: #334155; --border-light: #334155;
            --primary-blue: #3b82f6; --primary-navy: #2563eb;
            --hover-bg: #334155;
            --card-shadow: 0 4px 6px -1px rgba(0,0,0,0.3), 0 2px 4px -1px rgba(0,0,0,0.2);
            --navbar-bg: #0e103f;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-primary); color: var(--text-primary); min-height: 100vh; transition: background-color 0.3s ease, color 0.3s ease; }

        .navbar { background: var(--navbar-bg); padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 100; }
        .navbar-brand { display: flex; align-items: center; gap: 15px; color: white; text-decoration: none; }
        .navbar-brand img { height: 60px; width: auto; }
        .navbar-brand span { font-size: 1.2rem; font-weight: 600; }
        .navbar-links { display: flex; gap: 5px; align-items: center; }
        .navbar-link { color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; transition: all 0.3s; font-size: 0.9rem; }
        .navbar-link:hover { background: rgba(255,255,255,0.1); }
        .navbar-link.active { background: rgba(255,255,255,0.2); font-weight: 600; }
        .theme-toggle { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 8px 12px; border-radius: 8px; font-size: 1.2rem; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; margin-left: 10px; }
        .theme-toggle:hover { background: rgba(255,255,255,0.2); transform: scale(1.05); }
        .btn-logout { background: rgba(239,68,68,0.2); border: 1px solid rgba(239,68,68,0.5); color: #fca5a5; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; cursor: pointer; transition: all 0.3s; font-family: inherit; margin-left: 10px; }
        .btn-logout:hover { background: rgba(239,68,68,0.4); color: white; }

        .container { max-width: 1600px; margin: 0 auto; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title { color: var(--text-primary); font-size: 1.8rem; font-weight: 700; }
        .page-subtitle { color: var(--text-secondary); font-size: 0.9rem; margin-top: 5px; }

        .card { background: var(--bg-secondary); border-radius: 16px; box-shadow: var(--card-shadow); overflow: hidden; border: 1px solid var(--border-color); }
        .card-header { padding: 20px 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .card-title { color: var(--text-primary); font-size: 1rem; font-weight: 600; }

        .filter-form { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .form-control { padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 0.9rem; background: var(--bg-secondary); color: var(--text-primary); transition: border-color 0.3s; font-family: inherit; appearance: none; }
        select.form-control { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 35px; }
        [data-theme="dark"] select.form-control option { background: #1e293b; color: #f1f5f9; }
        .form-control:focus { outline: none; border-color: var(--primary-blue); }

        .btn { padding: 10px 18px; border: none; border-radius: 10px; cursor: pointer; font-size: 0.9rem; font-weight: 500; transition: all 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-family: inherit; }
        .btn-primary { background: var(--primary-blue); color: white; }
        .btn-primary:hover { background: var(--primary-navy); }
        .btn-outline { background: transparent; border: 2px solid var(--border-color); color: var(--text-secondary); }
        .btn-outline:hover { background: var(--hover-bg); color: var(--text-primary); }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }
        .btn-export { background: #10b981; color: white; border-color: #10b981; }
        .btn-export:hover { background: #059669; }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 20px; text-align: left; border-bottom: 1px solid var(--border-light); color: var(--text-primary); }
        th { background: var(--bg-tertiary); color: var(--text-secondary); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background: var(--bg-tertiary); }

        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-en_proceso { background: #dbeafe; color: #1e40af; }
        .badge-completado { background: #dcfce7; color: #166534; }
        .badge-rechazado { background: #fef2f2; color: #991b1b; }
        [data-theme="dark"] .badge-pendiente { background: rgba(245,158,11,0.2); color: #fbbf24; }
        [data-theme="dark"] .badge-en_proceso { background: rgba(59,130,246,0.2); color: #60a5fa; }
        [data-theme="dark"] .badge-completado { background: rgba(16,185,129,0.2); color: #34d399; }
        [data-theme="dark"] .badge-rechazado { background: rgba(239,68,68,0.2); color: #f87171; }

        .type-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; white-space: nowrap; }
        .type-catastro { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .type-licencia { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .type-permiso { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }
        [data-theme="dark"] .type-catastro { background: rgba(245,158,11,0.2); color: #fbbf24; border-color: rgba(245,158,11,0.3); }
        [data-theme="dark"] .type-licencia { background: rgba(59,130,246,0.2); color: #60a5fa; border-color: rgba(59,130,246,0.3); }
        [data-theme="dark"] .type-permiso { background: rgba(139,92,246,0.2); color: #a78bfa; border-color: rgba(139,92,246,0.3); }

        .actions { display: flex; gap: 6px; flex-wrap: wrap; min-width: max-content; }
        .truncate-text { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
        .text-muted { color: var(--text-muted); font-size: 0.85rem; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
        .pagination-wrapper { display: flex; justify-content: center; padding: 20px; }

        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
        .modal.active { display: flex; }
        .modal-content { background: var(--bg-secondary); border-radius: 20px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px rgba(0,0,0,0.25); max-height: 90vh; overflow-y: auto; }
        .modal-header { padding: 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
        .modal-header h3 { color: var(--text-primary); font-size: 1.2rem; }
        .modal-close { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); }
        .modal-body { padding: 25px; }
        .modal-footer { padding: 20px 25px; border-top: 1px solid var(--border-color); display: flex; gap: 10px; justify-content: flex-end; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: var(--text-primary); font-weight: 500; margin-bottom: 8px; font-size: 0.9rem; }
        textarea.form-control { min-height: 100px; resize: vertical; width: 100%; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .detail-item { background: var(--bg-tertiary); padding: 15px; border-radius: 10px; }
        .detail-label { font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 5px; }
        .detail-value { font-weight: 500; color: var(--text-primary); word-break: break-word; }

        .hamburger { display: none; flex-direction: column; gap: 5px; background: none; border: none; cursor: pointer; padding: 10px; }
        .hamburger span { width: 25px; height: 3px; background: white; border-radius: 2px; transition: all 0.3s; }
        .mobile-cards-container { display: none; }
        .mobile-card { background: var(--bg-secondary); border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: var(--card-shadow); border-left: 4px solid var(--primary-blue); }
        .mobile-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .mobile-card-title { font-weight: 600; color: var(--text-primary); font-size: 0.95rem; }
        .mobile-card-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light); font-size: 0.85rem; }
        .mobile-card-row:last-child { border-bottom: none; }
        .mobile-card-label { color: var(--text-secondary); }
        .mobile-card-value { font-weight: 500; color: var(--text-primary); }
        .mobile-card-actions { display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap; }

        @media (max-width: 1200px) { .filter-form { flex-wrap: wrap; } .form-control { min-width: 150px; } }
        @media (max-width: 1024px) { table { min-width: 900px; } .truncate-text { max-width: 120px; } }
        @media (max-width: 768px) {
            .hamburger { display: flex; }
            .navbar { flex-wrap: wrap; padding: 10px 15px; }
            .navbar-brand span { font-size: 1rem; }
            .navbar-brand img { height: 45px; }
            .navbar-links { display: none; width: 100%; flex-direction: column; gap: 5px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px; }
            .navbar-links.active { display: flex; }
            .navbar-link { width: 100%; text-align: center; padding: 12px; }
            .btn-logout { width: 100%; margin: 0; text-align: center; }
            .container { padding: 15px; }
            .page-title { font-size: 1.4rem; }
            .detail-grid { grid-template-columns: 1fr; }
            .filter-form { width: 100%; }
            .filter-form .form-control { flex: 1 1 100%; min-width: 100%; }
            .filter-form .btn { width: 100%; }
            table { display: none; }
            .mobile-cards-container { display: block; padding: 15px; }
        }
        @media (max-width: 480px) { .navbar-brand span { display: none; } .page-title { font-size: 1.2rem; } .card-header { flex-direction: column; align-items: stretch; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            <img src="{{ asset('LAPAZESTE(1).webp') }}" alt="Logo">
            <span>Panel de Administración</span>
        </a>
        <button class="hamburger" onclick="toggleMenu()" aria-label="Menú"><span></span><span></span><span></span></button>
        <div class="navbar-links" id="navLinks">
            <a href="{{ route('admin.dashboard') }}" class="navbar-link">Dashboard</a>
            <a href="{{ route('admin.index') }}" class="navbar-link">Declaraciones</a>
            <a href="{{ route('admin.estados-cuenta') }}" class="navbar-link">Estados de Cuenta</a>
            <a href="{{ route('admin.tramites') }}" class="navbar-link active">Trámites</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.usuarios') }}" class="navbar-link">Usuarios</a>
            @endif
            <a href="{{ route('tramites.create') }}" class="navbar-link">Formulario Público</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn-logout">Cerrar Sesión</a>
            <button class="theme-toggle" onclick="toggleTheme()" aria-label="Cambiar tema">
                <span id="themeIcon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg></span>
            </button>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Trámites Municipales</h1>
                <p class="page-subtitle">Gestión y seguimiento de trámites: catastro, licencias y permisos</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $tramites->total() }} trámites encontrados</h3>
                <form method="GET" action="{{ route('admin.tramites') }}" class="filter-form" id="filterForm">
                    <input type="text" name="buscar" id="searchInput" placeholder="Buscar código, nombre, NIT..." value="{{ request('buscar') }}" class="form-control" style="width: 200px;">
                    <select name="tipo" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Tipos</option>
                        @foreach($tipos as $key => $label)
                            <option value="{{ $key }}" {{ request('tipo') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="estado" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="completado" {{ request('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
                        <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                    @if(request()->hasAny(['buscar', 'estado', 'tipo']))
                        <a href="{{ route('admin.tramites') }}" class="btn btn-outline">Limpiar</a>
                    @endif
                    <a href="{{ route('admin.tramites.export', request()->query()) }}" class="btn btn-export">📊 Exportar CSV</a>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Solicitante</th>
                            <th>Tipo</th>
                            <th>Distrito</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tramites as $t)
                            <tr>
                                <td style="white-space: nowrap; font-weight: 500;">{{ $t->codigo_seguimiento }}</td>
                                <td><span class="truncate-text" title="{{ $t->nombre_solicitante }}">{{ $t->nombre_solicitante }}</span></td>
                                <td>
                                    @php
                                        $catClass = match(true) {
                                            str_starts_with($t->tipo, 'acta_') || str_starts_with($t->tipo, 'constancia_') => 'catastro',
                                            str_starts_with($t->tipo, 'licencia_') => 'licencia',
                                            default => 'permiso',
                                        };
                                    @endphp
                                    <span class="type-badge type-{{ $catClass }}">{{ $tipos[$t->tipo] ?? $t->tipo }}</span>
                                </td>
                                <td>{{ $t->distrito }}</td>
                                <td><span class="truncate-text" title="{{ $t->correo }}">{{ $t->correo }}</span></td>
                                <td><span class="badge badge-{{ $t->estado }}">{{ ucfirst(str_replace('_', ' ', $t->estado)) }}</span></td>
                                <td class="text-muted" style="white-space: nowrap;">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-outline btn-sm" onclick="openDetailModal({{ $t->id }})" title="Ver Detalles">Ver</button>
                                        <button class="btn btn-primary btn-sm" onclick="openStatusModal({{ $t->id }}, '{{ $t->estado }}')" title="Cambiar Estado">Estado</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-state">No hay trámites que coincidan con los filtros.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mobile-cards-container">
                @forelse($tramites as $t)
                    <div class="mobile-card">
                        <div class="mobile-card-header">
                            <div class="mobile-card-title">{{ $t->nombre_solicitante }}</div>
                            <span class="badge badge-{{ $t->estado }}">{{ ucfirst(str_replace('_', ' ', $t->estado)) }}</span>
                        </div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Código</span><span class="mobile-card-value">{{ $t->codigo_seguimiento }}</span></div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Tipo</span><span class="mobile-card-value">{{ $tipos[$t->tipo] ?? $t->tipo }}</span></div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Distrito</span><span class="mobile-card-value">{{ $t->distrito }}</span></div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Fecha</span><span class="mobile-card-value">{{ $t->created_at->format('d/m/Y') }}</span></div>
                        <div class="mobile-card-actions">
                            <button class="btn btn-outline btn-sm" onclick="openDetailModal({{ $t->id }})">Ver</button>
                            <button class="btn btn-primary btn-sm" onclick="openStatusModal({{ $t->id }}, '{{ $t->estado }}')">Estado</button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">No hay trámites.</div>
                @endforelse
            </div>

            @if($tramites->hasPages())
                <div class="pagination-wrapper">{{ $tramites->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detalles del Trámite</h3>
                <button class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="modal-body" id="detailModalBody"></div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeDetailModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div class="modal" id="statusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Cambiar Estado</h3>
                <button class="modal-close" onclick="closeStatusModal()">&times;</button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modalEstado">Nuevo Estado</label>
                        <select name="estado" id="modalEstado" class="form-control" style="width: 100%;">
                            <option value="pendiente">Pendiente</option>
                            <option value="en_proceso">En Proceso</option>
                            <option value="completado">Completado</option>
                            <option value="rechazado">Rechazado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modalObservaciones">Observaciones (opcional)</label>
                        <textarea name="observaciones" id="modalObservaciones" class="form-control" placeholder="Agregue observaciones si es necesario..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const tramitesData = @json($tramites->items());
        const tiposLabels = @json($tipos);

        const archivoLabels = {
            archivo_dui: 'Copia de DUI', archivo_escritura: 'Copia de Escritura',
            archivo_solvencia_municipal: 'Solvencia Municipal', archivo_solvencia_policial: 'Solvencia Policial',
            archivo_antecedentes_penales: 'Antecedentes Penales', archivo_solicitud_consejo: 'Solicitud Consejo Municipal',
            archivo_fotomontaje: 'Fotomontaje', archivo_plano: 'Plano de Instalación', archivo_nrc: 'NRC'
        };

        function toggleMenu() { document.getElementById('navLinks').classList.toggle('active'); }

        function toggleTheme() {
            const html = document.documentElement;
            const newTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            icon.innerHTML = theme === 'dark'
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
        }

        function openDetailModal(id) {
            const t = tramitesData.find(item => item.id === id);
            if (!t) return;
            let html = `<div class="detail-grid">
                <div class="detail-item"><div class="detail-label">Código</div><div class="detail-value">${t.codigo_seguimiento}</div></div>
                <div class="detail-item"><div class="detail-label">Tipo</div><div class="detail-value">${tiposLabels[t.tipo] || t.tipo}</div></div>
                <div class="detail-item"><div class="detail-label">Solicitante</div><div class="detail-value">${t.nombre_solicitante}</div></div>
                <div class="detail-item"><div class="detail-label">Correo</div><div class="detail-value">${t.correo}</div></div>
                <div class="detail-item"><div class="detail-label">Distrito</div><div class="detail-value">${t.distrito}</div></div>
                <div class="detail-item"><div class="detail-label">Estado</div><div class="detail-value"><span class="badge badge-${t.estado}">${t.estado.replace('_',' ')}</span></div></div>`;

            if (t.direccion) html += `<div class="detail-item"><div class="detail-label">Dirección</div><div class="detail-value">${t.direccion}</div></div>`;
            if (t.nit_dui) html += `<div class="detail-item"><div class="detail-label">NIT/DUI</div><div class="detail-value">${t.nit_dui}</div></div>`;
            if (t.razon_social) html += `<div class="detail-item"><div class="detail-label">Razón Social</div><div class="detail-value">${t.razon_social}</div></div>`;
            if (t.nombre_comercial) html += `<div class="detail-item"><div class="detail-label">Nombre Comercial</div><div class="detail-value">${t.nombre_comercial}</div></div>`;
            if (t.nrc) html += `<div class="detail-item"><div class="detail-label">NRC</div><div class="detail-value">${t.nrc}</div></div>`;
            if (t.actividad_economica) html += `<div class="detail-item"><div class="detail-label">Actividad Económica</div><div class="detail-value">${t.actividad_economica}</div></div>`;
            if (t.matricula_inmueble) html += `<div class="detail-item"><div class="detail-label">Matrícula Inmueble</div><div class="detail-value">${t.matricula_inmueble}</div></div>`;
            if (t.alto) html += `<div class="detail-item"><div class="detail-label">Alto</div><div class="detail-value">${t.alto} m</div></div>`;
            if (t.ancho) html += `<div class="detail-item"><div class="detail-label">Ancho</div><div class="detail-value">${t.ancho} m</div></div>`;
            if (t.metros_cuadrados) html += `<div class="detail-item"><div class="detail-label">M²</div><div class="detail-value">${t.metros_cuadrados}</div></div>`;
            if (t.cantidad_caras) html += `<div class="detail-item"><div class="detail-label">Caras</div><div class="detail-value">${t.cantidad_caras}</div></div>`;
            if (t.cantidad_postes) html += `<div class="detail-item"><div class="detail-label">Postes</div><div class="detail-value">${t.cantidad_postes}</div></div>`;
            if (t.metros_lineales_cable) html += `<div class="detail-item"><div class="detail-label">Metros Cable</div><div class="detail-value">${t.metros_lineales_cable} m</div></div>`;

            html += `<div class="detail-item"><div class="detail-label">Fecha</div><div class="detail-value">${new Date(t.created_at).toLocaleString('es-SV')}</div></div>`;
            html += `</div>`;

            // Archivos
            const archivoCampos = Object.keys(archivoLabels);
            const archivosPresentes = archivoCampos.filter(c => t[c]);
            if (archivosPresentes.length > 0) {
                html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">Documentos Adjuntos</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">`;
                archivosPresentes.forEach(campo => {
                    html += `<a href="/admin/tramites/${t.id}/download/${campo}" target="_blank" class="btn btn-outline btn-sm">📄 ${archivoLabels[campo]}</a>`;
                });
                html += `</div></div>`;
            }

            if (t.observaciones) {
                html += `<div style="margin-top: 15px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-weight: 600; margin-bottom: 5px; color: var(--text-primary);">Observaciones</div>
                    <div style="color: var(--text-secondary);">${t.observaciones}</div></div>`;
            }

            // Historial de cambios
            if (t.historial && t.historial.length > 0) {
                html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px; border-top: 2px solid var(--border-color);">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Historial</div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">`;
                t.historial.forEach(h => {
                    const fecha = new Date(h.created_at).toLocaleString('es-SV', {day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit'});
                    const usuario = h.user ? h.user.name : 'Sistema';
                    const anterior = h.estado_anterior ? h.estado_anterior.replace('_',' ') : '—';
                    const nuevo = h.estado_nuevo.replace('_',' ');
                    html += `<div style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; background: var(--bg-secondary); border-radius: 8px; font-size: 0.8rem; color: var(--text-secondary);">
                        <span style="color: var(--text-muted); min-width: 120px; flex-shrink: 0;">${fecha}</span>
                        <span style="font-weight: 500; color: var(--text-primary);">${usuario}</span>
                        <span style="color: var(--text-muted);">cambió estado:</span>
                        <span style="text-decoration: line-through; opacity: 0.6;">${anterior}</span>
                        <span style="color: var(--text-muted);">→</span>
                        <span class="badge badge-${h.estado_nuevo}" style="font-size: 0.72rem;">${nuevo}</span>
                    </div>`;
                });
                html += `</div></div>`;
            }

            document.getElementById('detailModalBody').innerHTML = html;
            document.getElementById('detailModal').classList.add('active');
        }

        function closeDetailModal() { document.getElementById('detailModal').classList.remove('active'); }

        function openStatusModal(id, currentStatus) {
            document.getElementById('statusForm').action = `/admin/tramites/${id}/status`;
            document.getElementById('modalEstado').value = currentStatus;
            document.getElementById('modalObservaciones').value = '';
            document.getElementById('statusModal').classList.add('active');
        }

        function closeStatusModal() { document.getElementById('statusModal').classList.remove('active'); }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('active'); });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });

        let searchTimeout;
        document.getElementById('searchInput')?.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => document.getElementById('filterForm').submit(), 400);
        });
        document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') { clearTimeout(searchTimeout); document.getElementById('filterForm').submit(); }
        });
    </script>
</body>
</html>
