<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Panel de Administración</title>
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

        .container { max-width: 1200px; margin: 0 auto; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title { color: var(--text-primary); font-size: 1.8rem; font-weight: 700; }
        .page-subtitle { color: var(--text-secondary); font-size: 0.9rem; margin-top: 5px; }

        .card { background: var(--bg-secondary); border-radius: 16px; box-shadow: var(--card-shadow); overflow: hidden; border: 1px solid var(--border-color); }
        .card-header { padding: 20px 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .card-title { color: var(--text-primary); font-size: 1rem; font-weight: 600; }

        .btn { padding: 10px 18px; border: none; border-radius: 10px; cursor: pointer; font-size: 0.9rem; font-weight: 500; transition: all 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-family: inherit; }
        .btn-primary { background: var(--primary-blue); color: white; }
        .btn-primary:hover { background: var(--primary-navy); }
        .btn-outline { background: transparent; border: 2px solid var(--border-color); color: var(--text-secondary); }
        .btn-outline:hover { background: var(--hover-bg); color: var(--text-primary); }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 20px; text-align: left; border-bottom: 1px solid var(--border-light); color: var(--text-primary); }
        th { background: var(--bg-tertiary); color: var(--text-secondary); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background: var(--bg-tertiary); }

        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .badge-admin { background: #dbeafe; color: #1e40af; }
        .badge-delegado { background: #fef3c7; color: #92400e; }
        [data-theme="dark"] .badge-admin { background: rgba(59,130,246,0.2); color: #60a5fa; }
        [data-theme="dark"] .badge-delegado { background: rgba(245,158,11,0.2); color: #fbbf24; }

        .actions { display: flex; gap: 6px; }
        .text-muted { color: var(--text-muted); font-size: 0.85rem; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }

        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
        .modal.active { display: flex; }
        .modal-content { background: var(--bg-secondary); border-radius: 20px; width: 100%; max-width: 500px; box-shadow: 0 25px 50px rgba(0,0,0,0.25); }
        .modal-header { padding: 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
        .modal-header h3 { color: var(--text-primary); font-size: 1.2rem; }
        .modal-close { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); }
        .modal-body { padding: 25px; }
        .modal-footer { padding: 20px 25px; border-top: 1px solid var(--border-color); display: flex; gap: 10px; justify-content: flex-end; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: var(--text-primary); font-weight: 500; margin-bottom: 8px; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 0.9rem; background: var(--bg-secondary); color: var(--text-primary); transition: border-color 0.3s; font-family: inherit; }
        .form-control:focus { outline: none; border-color: var(--primary-blue); }
        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 35px; }
        [data-theme="dark"] select.form-control option { background: #1e293b; color: #f1f5f9; }
        .form-hint { font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; }
        .distrito-group { display: none; }
        .distrito-group.visible { display: block; }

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
            <a href="{{ route('admin.tramites') }}" class="navbar-link">Trámites</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.usuarios') }}" class="navbar-link active">Usuarios</a>
            @endif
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
                <h1 class="page-title">Gestión de Usuarios</h1>
                <p class="page-subtitle">Administrar usuarios del sistema: administradores y delegados</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">+ Nuevo Usuario</button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $usuarios->count() }} usuarios registrados</h3>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Distrito</th>
                            <th>Registrado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $u)
                            <tr>
                                <td style="font-weight: 500;">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td><span class="badge badge-{{ $u->rol }}">{{ ucfirst($u->rol) }}</span></td>
                                <td class="text-muted">{{ $u->distrito ?? '—' }}</td>
                                <td class="text-muted">{{ $u->created_at ? $u->created_at->format('d/m/Y') : '—' }}</td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-outline btn-sm" onclick="openEditModal({{ json_encode($u) }})">Editar</button>
                                        @if($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.usuarios.destroy', $u->id) }}" onsubmit="return confirm('¿Estás seguro de eliminar a {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">No hay usuarios registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mobile-cards-container">
                @forelse($usuarios as $u)
                    <div class="mobile-card">
                        <div class="mobile-card-header">
                            <div class="mobile-card-title">{{ $u->name }}</div>
                            <span class="badge badge-{{ $u->rol }}">{{ ucfirst($u->rol) }}</span>
                        </div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Correo</span><span class="mobile-card-value">{{ $u->email }}</span></div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Distrito</span><span class="mobile-card-value">{{ $u->distrito ?? '—' }}</span></div>
                        <div class="mobile-card-row"><span class="mobile-card-label">Registrado</span><span class="mobile-card-value">{{ $u->created_at ? $u->created_at->format('d/m/Y') : '—' }}</span></div>
                        <div class="mobile-card-actions">
                            <button class="btn btn-outline btn-sm" onclick="openEditModal({{ json_encode($u) }})">Editar</button>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.usuarios.destroy', $u->id) }}" onsubmit="return confirm('¿Eliminar?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">No hay usuarios.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal" id="createModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Usuario</h3>
                <button class="modal-close" onclick="closeCreateModal()">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.usuarios.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                        <div class="form-hint">Mínimo 6 caracteres</div>
                    </div>
                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol" class="form-control" onchange="toggleDistrito(this, 'create')">
                            <option value="admin">Administrador</option>
                            <option value="delegado">Delegado</option>
                        </select>
                    </div>
                    <div class="form-group distrito-group" id="createDistritoGroup">
                        <label>Distrito asignado</label>
                        <select name="distrito" class="form-control">
                            <option value="">Seleccione distrito</option>
                            <option value="San Juan Nonualco">San Juan Nonualco</option>
                            <option value="San Rafael Obrajuelo">San Rafael Obrajuelo</option>
                            <option value="Santiago Nonualco">Santiago Nonualco</option>
                            <option value="San Pedro Masahuat">San Pedro Masahuat</option>
                            <option value="Zacatecoluca">Zacatecoluca</option>
                            <option value="El Rosario">El Rosario</option>
                            <option value="San Juan Talpa">San Juan Talpa</option>
                            <option value="Olocuilta">Olocuilta</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeCreateModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Usuario</h3>
                <button class="modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nueva contraseña (dejar vacío para no cambiar)</label>
                        <input type="password" name="password" class="form-control" minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol" id="editRol" class="form-control" onchange="toggleDistrito(this, 'edit')">
                            <option value="admin">Administrador</option>
                            <option value="delegado">Delegado</option>
                        </select>
                    </div>
                    <div class="form-group distrito-group" id="editDistritoGroup">
                        <label>Distrito asignado</label>
                        <select name="distrito" id="editDistrito" class="form-control">
                            <option value="">Seleccione distrito</option>
                            <option value="San Juan Nonualco">San Juan Nonualco</option>
                            <option value="San Rafael Obrajuelo">San Rafael Obrajuelo</option>
                            <option value="Santiago Nonualco">Santiago Nonualco</option>
                            <option value="San Pedro Masahuat">San Pedro Masahuat</option>
                            <option value="Zacatecoluca">Zacatecoluca</option>
                            <option value="El Rosario">El Rosario</option>
                            <option value="San Juan Talpa">San Juan Talpa</option>
                            <option value="Olocuilta">Olocuilta</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeEditModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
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

        function toggleDistrito(select, prefix) {
            const group = document.getElementById(prefix + 'DistritoGroup');
            group.classList.toggle('visible', select.value === 'delegado');
        }

        function openCreateModal() { document.getElementById('createModal').classList.add('active'); }
        function closeCreateModal() { document.getElementById('createModal').classList.remove('active'); }

        function openEditModal(user) {
            document.getElementById('editForm').action = `/admin/usuarios/${user.id}`;
            document.getElementById('editName').value = user.name;
            document.getElementById('editEmail').value = user.email;
            document.getElementById('editRol').value = user.rol || 'admin';
            document.getElementById('editDistrito').value = user.distrito || '';
            toggleDistrito(document.getElementById('editRol'), 'edit');
            document.getElementById('editModal').classList.add('active');
        }
        function closeEditModal() { document.getElementById('editModal').classList.remove('active'); }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('active'); });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });
    </script>
</body>
</html>
