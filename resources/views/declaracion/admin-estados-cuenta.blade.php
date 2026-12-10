@extends('layouts.admin')

@section('title', 'Estados de Cuenta - Panel de Administración')

@push('styles')
<link rel="stylesheet" href="{{ asset('asset/css/admin-views.css') }}">
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        color: var(--text-primary);
        font-size: 1.8rem;
        font-weight: 700;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-top: 5px;
    }

    .card {
        background: var(--bg-secondary);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .card-title {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 600;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .form-control {
        padding: 10px 14px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        font-size: 0.9rem;
        background: var(--bg-secondary);
        color: var(--text-primary);
        transition: border-color 0.3s;
        font-family: inherit;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    select.form-control {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        padding-right: 35px;
    }

    [data-theme="dark"] select.form-control {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    }

    [data-theme="dark"] select.form-control option {
        background: #1e293b;
        color: #f1f5f9;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-blue);
    }

    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
    }

    .btn-primary {
        background: var(--primary-blue);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-navy);
    }

    .btn-outline {
        background: transparent;
        border: 2px solid var(--border-color);
        color: var(--text-secondary);
    }

    .btn-outline:hover {
        background: var(--hover-bg);
        border-color: var(--border-color);
        color: var(--text-primary);
    }
    
    [data-theme="dark"] .btn-outline:hover {
        color: var(--text-primary);
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
    }

    .btn-export {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }

    .btn-export:hover {
        background: #059669;
    }

    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px 20px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    th {
        background: var(--bg-tertiary);
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tr:hover {
        background: var(--bg-tertiary);
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-pendiente { background: #fef3c7; color: #92400e; }
    .badge-en_proceso { background: #dbeafe; color: #1e40af; }
    .badge-completado { background: #dcfce7; color: #166534; }
    .badge-rechazado { background: #fef2f2; color: #991b1b; }
    .badge-observado { background: #fff7ed; color: #9a3412; }
    .badge-subsanado { background: #e0e7ff; color: #3730a3; }
    .badge-aprobado { background: #dcfce7; color: #166534; }
    .badge-emision_recibos { background: #fef3c7; color: #92400e; }
    .badge-envio_recibos { background: #cffafe; color: #155e75; }
    .badge-finalizado { background: #f0fdf4; color: #14532d; border: 1px solid #86efac; }

    [data-theme="dark"] .badge-pendiente { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-en_proceso { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-completado { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    [data-theme="dark"] .badge-rechazado { background: rgba(239, 68, 68, 0.2); color: #f87171; }
    [data-theme="dark"] .badge-observado { background: rgba(249,115,22,0.2); color: #fb923c; }
    [data-theme="dark"] .badge-subsanado { background: rgba(99,102,241,0.2); color: #a5b4fc; }
    [data-theme="dark"] .badge-aprobado { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    [data-theme="dark"] .badge-emision_recibos { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-envio_recibos { background: rgba(6,182,212,0.2); color: #22d3ee; }
    [data-theme="dark"] .badge-finalizado { background: rgba(20,83,45,0.3); color: #86efac; }
    
    .badge-pagado { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.65rem; padding: 3px 8px; border-radius: 99px; font-weight: 600; letter-spacing: 0.3px; white-space: nowrap; display: inline-block; vertical-align: middle; margin-left: 4px; }
    [data-theme="dark"] .badge-pagado { background: rgba(16,185,129,0.15); color: #34d399; border-color: rgba(16,185,129,0.3); }

    .type-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .type-empresa { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .type-inmueble { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

    [data-theme="dark"] .type-empresa { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
    [data-theme="dark"] .type-inmueble { background: rgba(16, 185, 129, 0.2); color: #34d399; border-color: rgba(16, 185, 129, 0.3); }

    .actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        min-width: max-content;
    }

    .truncate-text {
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: block;
    }

    .text-muted {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 20px;
    }

    .modal.active { display: flex; }

    .modal-content {
        background: var(--bg-secondary);
        border-radius: 20px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        padding: 25px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        color: var(--text-primary);
        font-size: 1.2rem;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--text-secondary);
    }

    .modal-body { padding: 25px; }

    .modal-footer {
        padding: 20px 25px;
        border-top: 1px solid var(--border-color);
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .form-group { margin-bottom: 20px; }

    .form-group label {
        display: block;
        color: var(--text-primary);
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
        width: 100%;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .detail-item {
        background: var(--bg-tertiary);
        padding: 15px;
        border-radius: 10px;
    }

    .detail-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 5px;
    }

    .detail-value {
        font-weight: 500;
        color: var(--text-primary);
    }

    .mobile-cards-container { display: none; }

    .mobile-card {
        background: var(--bg-secondary);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--primary-blue);
    }

    .mobile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .mobile-card-title {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
    }

    .mobile-card-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.85rem;
    }

    .mobile-card-row:last-child { border-bottom: none; }
    .mobile-card-label { color: var(--text-secondary); }
    .mobile-card-value { font-weight: 500; color: var(--text-primary); }

    .mobile-card-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 1200px) {
        .filter-form { flex-wrap: wrap; }
        .form-control { min-width: 150px; }
    }

    @media (max-width: 1024px) {
        .card .table-wrapper { overflow-x: auto; }
        table { min-width: 900px; }
        .truncate-text { max-width: 120px; }
    }

    @media (max-width: 768px) {
        .container { padding: 15px; }
        .page-title { font-size: 1.4rem; }
        .detail-grid { grid-template-columns: 1fr; }

        .filter-form {
            width: 100%;
        }
        .filter-form .form-control {
            flex: 1 1 100%;
            min-width: 100%;
        }
        .filter-form .btn {
            width: 100%;
        }

        table { display: none; }
        .mobile-cards-container { display: block; padding: 15px; }
    }

    @media (max-width: 480px) {
        .page-title { font-size: 1.2rem; }
        .card-header { flex-direction: column; align-items: stretch; }
    }

    .pagination-wrap{
        padding: 12px 0;
        display: flex;
        justify-content: center;
    }

    .pagination-wrap nav{
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .pagination-wrap .pagination{
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
    }

    .pagination-wrap p,
    .pagination-wrap .small,
    .pagination-wrap .text-sm,
    .pagination-wrap .text-muted{
        display: none !important;
    }

    .pagination-wrap .page-item{ margin: 0 !important; }

    .pagination-wrap .page-link{
        width: 38px !important;
        height: 38px !important;
        min-width: 38px !important;

        padding: 0 !important;
        margin: 0 !important;

        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        border-radius: 12px !important;
        border: 1px solid var(--border-color) !important;

        background: var(--bg-secondary) !important;
        color: var(--text-primary) !important;

        font-size: 0.85rem !important;
        font-weight: 700 !important;

        text-decoration: none !important;
        box-shadow: none !important;
        line-height: 38px !important;
    }

    .pagination-wrap .page-link:hover{
        background: var(--hover-bg) !important;
        border-color: var(--border-color) !important;
    }

    .pagination-wrap .page-item.active .page-link{
        background: var(--primary-blue) !important;
        border-color: var(--primary-blue) !important;
        color: #fff !important;
    }

    .pagination-wrap .page-item.disabled .page-link{
        opacity: 0.55 !important;
        pointer-events: none !important;
    }

    .pagination-wrap .page-item:nth-child(2),
    .pagination-wrap .page-item:nth-last-child(2){
        display: none !important;
    }

    @media (max-width:480px){
        .pagination-wrap .page-link{
            width: 34px !important;
            height: 34px !important;
            min-width: 34px !important;
            line-height: 34px !important;
            border-radius: 10px !important;
            font-size: 0.8rem !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Estados de Cuenta en Línea</h1>
                <p class="page-subtitle">Gestión y seguimiento de solicitudes de estados de cuenta</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ✕ {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">{{ $estadosCuenta->total() }} solicitudes encontradas</h3>
                    @if(request()->hasAny(['buscar', 'estado', 'tipo', 'distrito', 'anio']))
                        <div style="margin-top: 6px; font-size: 0.85rem; color: var(--text-secondary);">
                            Listado filtrado actualmente
                        </div>
                    @endif
                </div>

                <form method="GET" action="{{ route('admin.estados-cuenta') }}" class="filter-form" id="filterForm">
                    <input
                        type="text"
                        name="buscar"
                        id="searchInput"
                        placeholder="Buscar código, nombre, NIT..."
                        value="{{ request('buscar') }}"
                        class="form-control"
                        style="width: 200px;"
                    >

                    <select name="estado" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="observado" {{ request('estado') == 'observado' ? 'selected' : '' }}>Observado</option>
                        <option value="subsanado" {{ request('estado') == 'subsanado' ? 'selected' : '' }}>Subsanado</option>
                        <option value="aprobado" {{ request('estado') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="emision_recibos" {{ request('estado') == 'emision_recibos' ? 'selected' : '' }}>Emisión de Recibos</option>
                        <option value="envio_recibos" {{ request('estado') == 'envio_recibos' ? 'selected' : '' }}>Envío de Recibos</option>
                        <option value="finalizado" {{ request('estado') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                        <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>

                    <input type="number" name="anio" id="yearFilter" placeholder="Año" aria-label="Filtrar por año de creación" value="{{ request('anio') }}" min="2000" max="{{ now()->year + 1 }}" class="form-control" style="width: 105px;" onchange="document.getElementById('filterForm').submit()">

                    <select name="tipo" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Tipos</option>
                        <option value="empresa" {{ request('tipo') == 'empresa' ? 'selected' : '' }}>Empresa</option>
                        <option value="inmueble" {{ request('tipo') == 'inmueble' ? 'selected' : '' }}>Inmueble</option>
                    </select>

                    @if($user->isAdmin())
                        <select name="distrito" class="form-control" onchange="document.getElementById('filterForm').submit()">
                            <option value="">Todos los Distritos</option>
                            <option value="San Rafael Obrajuelo" {{ request('distrito') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
                            <option value="San Juan Nonualco" {{ request('distrito') == 'San Juan Nonualco' ? 'selected' : '' }}>San Juan Nonualco</option>
                            <option value="Zacatecoluca" {{ request('distrito') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                        </select>
                    @endif

                    @if(request()->hasAny(['buscar', 'estado', 'tipo', 'distrito', 'anio']))
                        <a href="{{ route('admin.estados-cuenta') }}" class="btn btn-outline">Limpiar</a>
                    @endif

                    <a href="{{ route('admin.estados-cuenta.export', request()->query()) }}" class="btn btn-export">
                        📊 Exportar Excel
                    </a>
                </form>
            </div>

            @if(request()->hasAny(['buscar', 'estado', 'tipo', 'distrito', 'anio']))
                <div style="padding: 12px 25px 0 25px;">
                    <div class="alert alert-error" style="margin-bottom: 0;">
                        Hay filtros aplicados. Si no ves registros, presiona "Limpiar".
                    </div>
                </div>
            @endif

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Contribuyente</th>
                            <th>Razón Social</th>
                            <th>NIT/DUI</th>
                            <th>Distrito</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($estadosCuenta as $ec)
                            <tr>
                                <td>#{{ $ec->id }}</td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                        <span
                                            class="truncate-text"
                                            title="{{ $ec->tipo_consulta === 'empresa' ? $ec->nombre_contribuyente : $ec->nombre_propietario }}"
                                            style="font-weight: 500;"
                                        >
                                            {{ $ec->tipo_consulta === 'empresa' ? $ec->nombre_contribuyente : $ec->nombre_propietario }}
                                        </span>
                                        <span class="type-badge type-{{ $ec->tipo_consulta }}">
                                            {{ ucfirst($ec->tipo_consulta) }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="truncate-text text-muted" title="{{ $ec->denominacion_comercial ?? $ec->direccion_inmueble ?? '-' }}">
                                        {{ $ec->denominacion_comercial ?? $ec->direccion_inmueble ?? '-' }}
                                    </span>
                                </td>
                                <td style="white-space: nowrap;">
                                    {{ $ec->tipo_consulta === 'empresa' ? $ec->nit_dui : $ec->dui_nit_inmueble }}
                                </td>
                                <td>{{ $ec->distrito }}</td>
                                <td>
                                    <span class="truncate-text" title="{{ $ec->correo }}">
                                        {{ $ec->correo }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $ec->estado }}">
                                        {{ ucfirst(str_replace('_', ' ', $ec->estado)) }}
                                    </span>

                                    @if($ec->comprobante_pago)
                                        <span class="badge badge-pagado" title="Comprobante de pago recibido">✓ Pagado</span>
                                    @endif
                                </td>
                                <td class="text-muted" style="white-space: nowrap;">
                                    {{ $ec->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    <div class="actions">
                                        <button type="button" class="btn btn-outline btn-sm" onclick="openDetailModal({{ $ec->id }})">
                                            Ver
                                        </button>

                                        @if($ec->comprobante_pago)
                                            <a
                                                href="{{ route('admin.comprobante.view', ['tipo' => 'estado-cuenta', 'id' => $ec->id]) }}"
                                                class="btn btn-outline btn-sm"
                                                target="_blank"
                                                title="Ver Comprobante"
                                                style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;"
                                            >
                                                💳
                                            </a>
                                        @endif

                                        <button type="button" class="btn btn-primary btn-sm" onclick="openStatusModal({{ $ec->id }}, '{{ $ec->estado }}')">
                                            Estado
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-state">
                                    No se encontraron solicitudes.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mobile-cards-container">
                @forelse($estadosCuenta as $ec)
                    <div class="mobile-card">
                        <div class="mobile-card-header">
                            <span class="mobile-card-title">
                                #{{ $ec->id }} - {{ $ec->tipo_consulta === 'empresa' ? $ec->nombre_contribuyente : $ec->nombre_propietario }}
                            </span>
                            <span class="badge badge-{{ $ec->estado }}">
                                {{ ucfirst(str_replace('_', ' ', $ec->estado)) }}
                            </span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Tipo</span>
                            <span class="mobile-card-value">{{ ucfirst($ec->tipo_consulta) }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">NIT/DUI</span>
                            <span class="mobile-card-value">
                                {{ $ec->tipo_consulta === 'empresa' ? $ec->nit_dui : $ec->dui_nit_inmueble }}
                            </span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Distrito</span>
                            <span class="mobile-card-value">{{ $ec->distrito }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Fecha</span>
                            <span class="mobile-card-value">{{ $ec->created_at->format('d/m/Y') }}</span>
                        </div>

                        <div class="mobile-card-actions">
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                style="width: 100%; margin-bottom: 5px;"
                                onclick="openStatusModal({{ $ec->id }}, '{{ $ec->estado }}')"
                            >
                                Actualizar Estado
                            </button>

                            <button
                                type="button"
                                class="btn btn-outline btn-sm"
                                style="width: 100%;"
                                onclick="openDetailModal({{ $ec->id }})"
                            >
                                Ver Detalles
                            </button>

                            @if($ec->comprobante_pago)
                                <a
                                    href="{{ route('admin.comprobante.view', ['tipo' => 'estado-cuenta', 'id' => $ec->id]) }}"
                                    class="btn btn-outline btn-sm"
                                    target="_blank"
                                    style="width: 100%; margin-top: 5px;"
                                >
                                    💳 Ver Pago
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">No hay solicitudes</div>
                @endforelse
            </div>

            @if($estadosCuenta->hasPages())
                <div class="pagination-wrap">
                    {{ $estadosCuenta->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    @include('partials.modales.modal-detalle-estado-cuenta')
    @include('partials.modales.modal-estado-estado-cuenta')
@endsection

@push('scripts')
<script>
    const estadosCuentaData = @json($estadosCuenta->items());
    const statusLabels = {
        'pendiente': 'Pendiente',
        'en_proceso': 'En Proceso',
        'aprobado': 'Aprobado',
        'rechazado': 'Rechazado', 
        'observado': 'Observado', 
        'subsanado': 'Subsanado',
        'emision_recibos': 'Emisión de Recibos', 
        'envio_recibos': 'Envío de Recibos',
        'finalizado': 'Finalizado'
    };

    function openDetailModal(id) {
        const item = estadosCuentaData.find(i => i.id === id);
        if (!item) return;

        document.getElementById('modalDetailId').textContent = '#' + item.id;
        
        let html = `<div class="detail-grid">`;

        html += `<div class="detail-item"><div class="detail-label">Código</div><div class="detail-value">${item.codigo_seguimiento}</div></div>`;
        html += `<div class="detail-item"><div class="detail-label">Estado</div><div class="detail-value"><span class="badge badge-${item.estado}">${statusLabels[item.estado] || item.estado}</span></div></div>`;

        html += `<div class="detail-item"><div class="detail-label">Tipo</div><div class="detail-value" style="text-transform: capitalize;">${item.tipo_consulta}</div></div>`;
        html += `<div class="detail-item"><div class="detail-label">Distrito</div><div class="detail-value">${item.distrito}</div></div>`;
        html += `<div class="detail-item"><div class="detail-label">Correo</div><div class="detail-value">${item.correo}</div></div>`;
        html += `<div class="detail-item"><div class="detail-label">Fecha</div><div class="detail-value">${new Date(item.created_at).toLocaleString('es-SV', {day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit',hour12:true})}</div></div>`;
        
        if(item.tipo_consulta === 'empresa') {
            html += `<div class="detail-item"><div class="detail-label">Contribuyente</div><div class="detail-value">${item.nombre_contribuyente}</div></div>`;
            html += `<div class="detail-item"><div class="detail-label">NIT/DUI</div><div class="detail-value">${item.nit_dui}</div></div>`;
            html += `<div class="detail-item"><div class="detail-label">Denom. Comercial</div><div class="detail-value">${item.denominacion_comercial ?? '-'}</div></div>`;
            if (item.tipo_persona) {
                html += `<div class="detail-item"><div class="detail-label">Tipo Persona</div><div class="detail-value" style="text-transform: capitalize;">${item.tipo_persona}</div></div>`;
            }
            if (item.direccion) {
                html += `<div class="detail-item" style="grid-column: span 2;"><div class="detail-label">Dirección</div><div class="detail-value">${item.direccion}</div></div>`;
            }
        } else {
             html += `<div class="detail-item"><div class="detail-label">Propietario</div><div class="detail-value">${item.nombre_propietario}</div></div>`;
             html += `<div class="detail-item"><div class="detail-label">DUI/NIT</div><div class="detail-value">${item.dui_nit_inmueble}</div></div>`;
             html += `<div class="detail-item" style="grid-column: span 2;"><div class="detail-label">Dirección Inmueble</div><div class="detail-value">${item.direccion_inmueble}</div></div>`;
             html += `<div class="detail-item"><div class="detail-label">Matrícula</div><div class="detail-value">${item.matricula_inmueble ?? '-'}</div></div>`;
        }

        html += `</div>`;

        if ((item.archivo_dui || item.archivo_nit || item.archivo_representante || item.archivo_escritura)) {
            html += `<div style="margin-top: 20px; font-weight: 600; margin-bottom: 10px;">Documentos Adjuntos</div><div style="display:flex; gap: 10px; flex-wrap: wrap;">`;
            
            if(item.archivo_dui) html += `<a href="/admin/estados-cuenta/${item.id}/download/dui" target="_blank" class="btn btn-outline btn-sm">📄 DUI</a>`;
            if(item.archivo_poder) html += `<a href="/admin/estados-cuenta/${item.id}/download/poder" target="_blank" class="btn btn-outline btn-sm">📄 Poder Legal</a>`;
            if(item.archivo_autorizacion) html += `<a href="/admin/estados-cuenta/${item.id}/download/autorizacion" target="_blank" class="btn btn-outline btn-sm">📄 Autorización</a>`;
            if(item.archivo_nit) html += `<a href="/admin/estados-cuenta/${item.id}/download/nit" target="_blank" class="btn btn-outline btn-sm">📄 NIT</a>`;
             if(item.archivo_representante) html += `<a href="/admin/estados-cuenta/${item.id}/download/representante" target="_blank" class="btn btn-outline btn-sm">📄 Credencial Rep.</a>`;
             if(item.archivo_escritura) html += `<a href="/admin/estados-cuenta/${item.id}/download/escritura" target="_blank" class="btn btn-outline btn-sm">📄 Escritura</a>`;

            html += `</div>`;
        }
        
        if (item.observaciones) {
            html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                        <div style="font-weight: 600; margin-bottom: 5px; color: var(--text-primary);">Observaciones Actuales</div>
                        <div style="color: var(--text-secondary); overflow-wrap: break-word; word-break: break-word; white-space: pre-wrap;">
                            ${item.observaciones}
                        </div>
                     </div>`;
        }

        if (item.comprobante_pago) {
            html += `<div style="margin-top: 15px; padding: 15px; background: #f0fdf4; border-radius: 10px; border: 1px solid #86efac;">
                <div style="font-weight: 600; margin-bottom: 10px; color: #166534;">💳 Comprobante de Pago</div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="/admin/comprobante/estado-cuenta/${item.id}" target="_blank" class="btn btn-outline btn-sm" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">📄 Ver Comprobante</a>
                <!-- <button class="btn btn-sm" style="background: #3b82f6; color: white;" onclick="reenviarRecibo(${item.id})">📨 Reenviar Recibo</button> -->
                </div>
            </div>`;
        }

        if (item.estado === 'emision_recibos' || item.estado === 'envio_recibos') {
            html += `<div style="margin-top: 15px; padding: 15px; background: #eff6ff; border-radius: 10px; border: 1px solid #bfdbfe;">
                <div style="font-weight: 600; margin-bottom: 10px; color: #1e40af;">⚡ Acciones Rápidas</div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">`;
            if (item.estado === 'emision_recibos') {
                html += `<button class="btn btn-sm" style="background: #0891b2; color: white;" onclick="quickStatus(${item.id}, 'envio_recibos')">📨 Envío de Recibos</button>`;
            }
            html += `<button class="btn btn-sm" style="background: #16a34a; color: white;" onclick="quickStatus(${item.id}, 'finalizado')">✅ Finalizado</button>
                </div>
            </div>`;
        }

        const historialConArchivo = (item.historial || []).filter(h => h.archivo_adjunto);
        if (historialConArchivo.length > 0) {
            html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">📎 Documentos del Administrador</div>
                <div style="display: flex; flex-direction: column; gap: 8px;">`;
            historialConArchivo.slice().reverse().forEach(h => {
                const fecha = new Date(h.created_at).toLocaleString('es-SV', { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hour12: true });
                html += `<div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; background: var(--bg-secondary); border-radius: 8px;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary);">${fecha} — <span class="badge badge-${h.estado_nuevo}" style="font-size:0.7rem;">${statusLabels[h.estado_nuevo] || h.estado_nuevo}</span></div>
                    <a href="/admin/ec-adjuntos/${h.id}/ver" target="_blank" class="btn btn-outline btn-sm">📄 Ver documento</a>
                </div>`;
            });
            html += `</div></div>`;
        }

        if (item.historial && item.historial.length > 0) {
            html += `<div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                <h4 style="margin-bottom: 10px; color: var(--primary-blue);">📋 Historial de Cambios</h4>`;
            
            item.historial.slice().reverse().forEach(h => {
                const fecha = new Date(h.created_at).toLocaleString('es-SV', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                const usuario = h.user ? h.user.name : 'Sistema';
            
                html += `
                    <div style="background: var(--bg-primary); padding: 12px; border-radius: 8px; margin-bottom: 8px; border-left: 3px solid var(--primary-blue);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <span style="font-weight: 500; font-size: 0.85rem;">${usuario}</span>
                            <span style="font-size: 0.75rem; color: var(--text-secondary);">${fecha}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem;">
                            <span class="badge badge-${h.estado_anterior}" style="font-size: 0.7rem;">${statusLabels[h.estado_anterior] || h.estado_anterior}</span>
                            <span style="color: var(--text-secondary);">→</span>
                            <span class="badge badge-${h.estado_nuevo}" style="font-size: 0.7rem;">${statusLabels[h.estado_nuevo] || h.estado_nuevo}</span>
                        </div>
                        ${h.observaciones ? `
                            <div style="
                                margin-top: 6px;
                                font-size: 0.8rem;
                                color: var(--text-secondary);
                                overflow-wrap: break-word;
                                word-break: break-word;
                                white-space: pre-wrap;
                            ">
                                ${h.observaciones}
                            </div>
                        ` : ''}
                    </div>
                `;
            });
            html += `</div>`;
        }

        document.getElementById('detailModalBody').innerHTML = html;
        document.getElementById('detailModal').classList.add('active');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.remove('active');
    }

    function openStatusModal(id, currentStatus) {
        document.getElementById('statusForm').action = `/admin/estados-cuenta/${id}/status`;
        document.getElementById('modalEstado').value = currentStatus;
        document.getElementById('modalObservaciones').value = '';
        document.getElementById('statusModal').classList.add('active');
    }
    
    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        const btn = document.querySelector('#statusForm button[type="submit"]');
        if (btn) { btn.disabled = false; btn.textContent = 'Guardar Cambios'; btn.style.opacity = '1'; }
    }

    function quickStatus(id, newStatus) {
        if (!confirm(`¿Cambiar estado a "${statusLabels[newStatus] || newStatus}"?`)) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/estados-cuenta/${id}/status`;
        form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="PATCH"><input type="hidden" name="estado" value="${newStatus}">`;
        document.body.appendChild(form);
        form.submit();
    }

    function reenviarRecibo(id) {
        if (!confirm('¿Reenviar recibo al contribuyente por correo?')) return;
         fetch(`/admin/tramites/${id}/reenviar-recibo`, {
            method: 'POST', 
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => { alert(data.message || 'Acción completada.'); })
        .catch(() => { alert('Nota: Verifique si existe la ruta específica para reenviar recibo de estados de cuenta.'); });
    }

    let searchTimeout;
    document.getElementById('searchInput')?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 500);
    });

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.remove('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const statusForm = document.getElementById('statusForm');
        if (statusForm) {
            statusForm.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.textContent = 'Guardando...'; btn.style.opacity = '0.7'; }
            });
        }
    });
</script>
@endpush
