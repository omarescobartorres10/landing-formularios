@extends('layouts.admin')

@section('title', 'Declaraciones - Panel de Administración')

@push('styles')
<link rel="stylesheet" href="{{ asset('asset/css/admin-views.css') }}">
<style>
    .filters-container {
        background: var(--bg-secondary);
        padding: 20px;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        margin-bottom: 20px;
        border: 1px solid var(--border-color);
    }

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

    .export-modal {
        width: min(420px, calc(100% - 32px));
        box-sizing: border-box;
        border: 0;
        border-radius: 16px;
        padding: 24px;
        background: var(--bg-secondary);
        color: var(--text-primary);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    }

    .export-modal::backdrop { background: rgba(15, 23, 42, 0.55); }
    .export-modal h3 { margin-bottom: 18px; }
    .export-modal label { display: block; margin-bottom: 8px; color: var(--text-secondary); }
    .export-modal select { width: 100%; margin-bottom: 20px; }
    .export-modal-actions { display: flex; justify-content: flex-end; gap: 10px; }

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

    [data-theme="dark"] .btn-outline {
        border-color: var(--border-color);
        color: var(--text-secondary);
    }
    
    [data-theme="dark"] .btn-outline:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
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
    .badge-en_revision { background: #dbeafe; color: #1e40af; }
    .badge-fiscalizacion { background: #ede9fe; color: #5b21b6; }
    .badge-en_proceso { background: #dbeafe; color: #1e40af; }
    .badge-aprobado { background: #dcfce7; color: #166534; }
    .badge-rechazado { background: #fef2f2; color: #991b1b; }
    .badge-observado { background: #fff7ed; color: #9a3412; }
    .badge-subsanado { background: #e0e7ff; color: #3730a3; }
    .badge-emision_recibos { background: #fef3c7; color: #92400e; }
    .badge-envio_recibos { background: #cffafe; color: #155e75; }
    .badge-finalizado { background: #f0fdf4; color: #14532d; border: 1px solid #86efac; }
    .badge-pagado { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.65rem; padding: 3px 8px; border-radius: 99px; font-weight: 600; letter-spacing: 0.3px; white-space: nowrap; display: inline-block; vertical-align: middle; margin-left: 4px; }

    [data-theme="dark"] .badge-pendiente { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-en_revision { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-fiscalizacion { background: rgba(124, 58, 237, 0.2); color: #c4b5fd; }
    [data-theme="dark"] .badge-en_proceso { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-aprobado { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    [data-theme="dark"] .badge-rechazado { background: rgba(239, 68, 68, 0.2); color: #f87171; }
    [data-theme="dark"] .badge-observado { background: rgba(249,115,22,0.2); color: #fb923c; }
    [data-theme="dark"] .badge-subsanado { background: rgba(99,102,241,0.2); color: #a5b4fc; }
    [data-theme="dark"] .badge-emision_recibos { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-envio_recibos { background: rgba(6,182,212,0.2); color: #22d3ee; }
    [data-theme="dark"] .badge-finalizado { background: rgba(20,83,45,0.3); color: #86efac; }
    [data-theme="dark"] .badge-pagado { background: rgba(16,185,129,0.15); color: #34d399; border-color: rgba(16,185,129,0.3); }
    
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

    .type-propietario { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .type-representante { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .type-apoderado { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

    [data-theme="dark"] .type-propietario { background: rgba(16, 185, 129, 0.2); color: #34d399; border-color: rgba(16, 185, 129, 0.3); }
    [data-theme="dark"] .type-representante { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
    [data-theme="dark"] .type-apoderado { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border-color: rgba(245, 158, 11, 0.3); }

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
        color: #9ca3af;
    }

    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 1200px) {
        .filter-form { flex-wrap: wrap; }
        .form-control { min-width: 150px; }
        .actions { gap: 4px; }
        .btn-sm { padding: 6px 10px; font-size: 0.75rem; }
    }

    @media (max-width: 1024px) {
        .card { overflow-x: auto; }
        table { min-width: 900px; }
        .truncate-text { max-width: 120px; }
    }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
        
        .filter-form { width: 100%; }
        .filter-form .form-control { flex: 1 1 100%; min-width: 100%; }
        .filter-form .btn { width: 100%; }
        
        table { display: none; }
        .mobile-card { display: block; }
        
        .modal-content {
            width: 95%;
            max-width: 95%;
            margin: 20px;
        }
        
        .actions { flex-direction: column; align-items: stretch; }
        .actions .btn { width: 100%; }
    }

    @media (max-width: 480px) {
        .page-title { font-size: 1.2rem; }
        .card-header { flex-direction: column; align-items: stretch; }
        .pagination { flex-wrap: wrap; justify-content: center; }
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
        color: #9ca3af;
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
    
    .mobile-card {
        display: none;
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

    .pagination-wrap .page-item{
        margin: 0 !important;
    }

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

    .pagination-wrap .page-link svg{
        width: 16px !important;
        height: 16px !important;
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

    .pagination-wrap .page-item:first-child,
    .pagination-wrap .page-item:last-child{
        display: inline-block !important;
    }

    .pagination-wrap .page-item:nth-child(2),
    .pagination-wrap .page-item:nth-last-child(2){
        display: none !important;
    }
</style>
@endpush

@section('content')
    @php
        $statusLabels = [
            'pendiente' => 'Pendiente',
            'en_revision' => 'En Revisión',
            'fiscalizacion' => 'Fiscalización',
            'en_proceso' => 'En Proceso',
            'aprobado' => 'Aprobado',
            'rechazado' => 'Rechazado',
            'observado' => 'Observado',
            'subsanado' => 'Subsanado',
            'emision_recibos' => 'Emisión de Recibos',
            'envio_recibos' => 'Envío de Recibos',
            'finalizado' => 'Finalizado',

            // Compatibilidad con valores viejos
            'Pendiente' => 'Pendiente',
            'En Revisión' => 'En Revisión',
            'En Proceso' => 'En Proceso',
            'Aprobado' => 'Aprobado',
            'Denegado' => 'Rechazado',
            'Observado' => 'Observado',
            'Subsanado' => 'Subsanado',
            'Emisión de Recibos' => 'Emisión de Recibos',
            'Envío de Recibos' => 'Envío de Recibos',
            'Finalizado' => 'Finalizado',
        ];
    @endphp

    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Listado de Declaraciones</h1>
                <p class="page-subtitle">Gestión y seguimiento de todas las declaraciones</p>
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
                <h3 class="card-title">{{ $declaraciones->total() }} declaraciones encontradas</h3>

                <form method="GET" action="{{ route('admin.index') }}" class="filter-form" id="filterForm">
                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        placeholder="Buscar contribuyente, NIT..."
                        value="{{ request('search') }}"
                        class="form-control"
                        style="width: 200px;"
                    >
                
                    <select name="fecha_rango" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todas las Fechas</option>
                        <option value="24h" {{ request('fecha_rango') == '24h' ? 'selected' : '' }}>Últimas 24 horas</option>
                        <option value="7d" {{ request('fecha_rango') == '7d' ? 'selected' : '' }}>Últimos 7 días</option>
                        <option value="30d" {{ request('fecha_rango') == '30d' ? 'selected' : '' }}>Últimos 30 días</option>
                    </select>
                
                    <select name="estado" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_revision" {{ request('estado') == 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                        <option value="fiscalizacion" {{ request('estado') == 'fiscalizacion' ? 'selected' : '' }}>Fiscalización</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="observado" {{ request('estado') == 'observado' ? 'selected' : '' }}>Observado</option>
                        <option value="subsanado" {{ request('estado') == 'subsanado' ? 'selected' : '' }}>Subsanado</option>
                        <option value="aprobado" {{ request('estado') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="emision_recibos" {{ request('estado') == 'emision_recibos' ? 'selected' : '' }}>Emisión de Recibos</option>
                        <option value="envio_recibos" {{ request('estado') == 'envio_recibos' ? 'selected' : '' }}>Envío de Recibos</option>
                        <option value="finalizado" {{ request('estado') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                        <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                
                    <select name="distrito" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Distritos</option>
                        @foreach($distritosDisponibles as $distrito)
                            <option value="{{ $distrito }}" {{ request('distrito') == $distrito ? 'selected' : '' }}>
                                {{ $distrito }}
                            </option>
                        @endforeach
                    </select>
                
                    <input type="number" name="anio" id="yearFilter" placeholder="Año" aria-label="Filtrar por año declarado" value="{{ $year }}" min="2000" max="{{ now()->year + 1 }}" class="form-control" style="width: 105px;" onchange="document.getElementById('filterForm').submit()">
                
                    @if(request()->anyFilled(['search', 'fecha_rango', 'estado', 'anio', 'distrito']))
                        <a href="{{ route('admin.index') }}" class="btn btn-outline btn-sm">Limpiar</a>
                    @endif
                </form>

                <button type="button" class="btn btn-export" id="openExportModal">📥 Descargar</button>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Contribuyente</th>
                            <th>Razón Social</th>
                            <th>NIT/DUI</th>
                            <th>Monto</th>
                            <th>Distrito</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($declaraciones as $declaracion)
                            @php
                                $estadoClass = (string) \Illuminate\Support\Str::of($declaracion->estado)->lower()->ascii()->replace(' ', '_');
                                $estadoLabel = $statusLabels[$declaracion->estado] ?? ucfirst(str_replace('_', ' ', $estadoClass));
                            @endphp
                            <tr>
                                <td style="white-space: nowrap; font-weight: 500;">{{ $declaracion->codigo_seguimiento }}</td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                        <span class="truncate-text" title="{{ $declaracion->nombre_contribuyente }}" style="font-weight: 500;">
                                            {{ $declaracion->nombre_contribuyente }}
                                        </span>
                                        @php $tipo = $declaracion->tipo_solicitante ?? 'propietario'; @endphp
                                        <span class="type-badge type-{{ $tipo }}">{{ ucfirst($tipo) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="truncate-text text-muted" title="{{ $declaracion->razon_social ?? '-' }}">
                                        {{ $declaracion->razon_social ?? '-' }}
                                    </span>
                                </td>
                                <td style="white-space: nowrap;">{{ $declaracion->nit_dui }}</td>
                                <td class="monto" style="white-space: nowrap;">
                                    ${{ number_format($declaracion->monto_activo, 2) }}
                                </td>
                                <td>{{ $declaracion->municipio_residencia_fiscal }}</td>
                                <td>
                                    <span class="truncate-text" title="{{ $declaracion->correo }}">{{ $declaracion->correo }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $estadoClass }}">
                                        {{ $estadoLabel }}
                                    </span>

                                    @if($declaracion->comprobante_pago)
                                        <span class="badge badge-pagado" title="Comprobante de pago recibido">✓ Pagado</span>
                                    @endif

                                    @if($declaracion->respuestas->count() > 0)
                                        <div style="margin-top: 5px; font-size: 0.75rem; color: var(--primary-blue);">
                                            ↩ Respondido
                                        </div>
                                    @endif
                                </td>
                                <td class="text-muted" style="white-space: nowrap;">{{ $declaracion->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-outline btn-sm" onclick="openDetailModal({{ $declaracion->id }})" title="Ver Detalles">Ver</button>
                                        @if($declaracion->comprobante_pago)
                                            <a
                                                href="{{ route('admin.comprobante.view', ['tipo' => 'declaracion', 'id' => $declaracion->id]) }}"
                                                target="_blank"
                                                class="btn btn-outline btn-sm"
                                                title="Ver Comprobante"
                                                style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;"
                                            >💳</a>
                                        @endif
                                        <button class="btn btn-primary btn-sm" onclick="openStatusModal({{ $declaracion->id }})" title="Cambiar Estado">Estado</button>
                                        @can('download', $declaracion)
                                            <a href="{{ route('admin.download', $declaracion->id) }}" target="_blank" class="btn btn-outline btn-sm" title="Descargar PDF">PDF</a>
                                        @endcan
                                    </div>

                                    @if($declaracion->correcciones->count() > 0)
                                        <div style="margin-top: 5px;">
                                            <button
                                                class="btn btn-sm"
                                                style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; width: 100%; font-size: 0.75rem;"
                                                onclick="openCorreccionesModal({{ $declaracion->id }})"
                                            >
                                                📋 Ver Correcciones
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="empty-state">
                                        <div style="font-size: 3rem; margin-bottom: 20px;">📂</div>
                                        <h3>No se encontraron declaraciones</h3>
                                        <p>Intenta ajustar los filtros de búsqueda</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mobile-only" style="padding: 15px; display: none;">
                @foreach($declaraciones as $declaracion)
                    @php
                        $estadoClass = (string) \Illuminate\Support\Str::of($declaracion->estado)->lower()->ascii()->replace(' ', '_');
                        $estadoLabel = $statusLabels[$declaracion->estado] ?? ucfirst(str_replace('_', ' ', $estadoClass));
                    @endphp
                    <div class="mobile-card">
                        <div class="mobile-card-header">
                            <span class="mobile-card-title">#{{ $declaracion->id }} - {{ $declaracion->nombre_contribuyente }}</span>
                            <span class="badge badge-{{ $estadoClass }}">{{ $estadoLabel }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">NIT/DUI:</span>
                            <span class="mobile-card-value">{{ $declaracion->nit_dui }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Municipio:</span>
                            <span class="mobile-card-value">{{ $declaracion->municipio_residencia_fiscal }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Monto:</span>
                            <span class="mobile-card-value">${{ number_format($declaracion->monto_activo, 2) }}</span>
                        </div>

                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Fecha:</span>
                            <span class="mobile-card-value">{{ $declaracion->created_at->format('d/m/Y') }}</span>
                        </div>

                        <div class="mobile-card-actions">
                            <button onclick="openStatusModal({{ $declaracion->id }})" class="btn btn-primary btn-sm">
                                Gestionar
                            </button>
                            @can('download', $declaracion)
                                <a href="{{ route('admin.download', $declaracion->id) }}" target="_blank" class="btn btn-outline btn-sm" title="Descargar PDF">PDF</a>
                            @endcan
                            @if($declaracion->comprobante_pago)
                                <a href="{{ route('admin.comprobante.view', ['tipo' => 'declaracion', 'id' => $declaracion->id]) }}" target="_blank" class="btn btn-outline btn-sm">
                                    Ver Pago
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($declaraciones->hasPages())
                <div style="padding: 20px 25px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                    <div style="color: #64748b; font-size: 0.9rem;">
                        Mostrando {{ $declaraciones->firstItem() }} a {{ $declaraciones->lastItem() }} de {{ $declaraciones->total() }} declaraciones
                    </div>

                    <div style="display: flex; gap: 5px;">
                        @if($declaraciones->onFirstPage())
                            <span class="btn btn-outline btn-sm" style="opacity: 0.5; cursor: not-allowed;">Anterior</span>
                        @else
                            <a href="{{ $declaraciones->previousPageUrl() }}" class="btn btn-outline btn-sm">Anterior</a>
                        @endif

                        @foreach($declaraciones->getUrlRange(1, $declaraciones->lastPage()) as $page => $url)
                            @if($page == $declaraciones->currentPage())
                                <span class="btn btn-primary btn-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="btn btn-outline btn-sm">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($declaraciones->hasMorePages())
                            <a href="{{ $declaraciones->nextPageUrl() }}" class="btn btn-outline btn-sm">Siguiente</a>
                        @else
                            <span class="btn btn-outline btn-sm" style="opacity: 0.5; cursor: not-allowed;">Siguiente</span>
                        @endif
                    </div>
                </div>
            @endif

            <div style="padding:15px 20px; border-top:1px solid var(--border-color); background:var(--bg-tertiary);">
                <details>
                    <summary style="cursor:pointer; font-size:0.85rem; font-weight:600; color:var(--text-secondary); user-select:none;">ℹ️ Guía de Estados</summary>
                    <div style="margin-top:12px; display:flex; flex-wrap:wrap; gap:10px; font-size:0.8rem;">
                        <span><span class="badge badge-pendiente">Pendiente</span> — Recibida, pendiente de revisión</span>
                        <span><span class="badge badge-en_revision">En Revisión</span> — En cola de revisión inicial</span>
                        <span><span class="badge badge-fiscalizacion">Fiscalización</span> — En proceso de fiscalización</span>
                        <span><span class="badge badge-en_proceso">En Proceso</span> — Siendo revisada por el equipo</span>
                        <span><span class="badge badge-observado">Observado</span> — Requiere corrección del contribuyente</span>
                        <span><span class="badge badge-subsanado">Subsanado</span> — Contribuyente respondió/corrigió</span>
                        <span><span class="badge badge-aprobado">Aprobado</span> — Declaración aprobada, pendiente de recibos</span>
                        <span><span class="badge badge-emision_recibos">Emisión de Recibos</span> — Generando recibos de pago</span>
                        <span><span class="badge badge-envio_recibos">Envío de Recibos</span> — Recibos enviados al contribuyente</span>
                        <span><span class="badge badge-finalizado">Finalizado</span> — Proceso completamente concluido</span>
                        <span><span class="badge badge-rechazado">Rechazado</span> — Declaración no procedente</span>
                        <span style="color:var(--primary-blue); font-style:italic;">↩ Respondido — El contribuyente adjuntó una respuesta a la observación (sub-indicador)</span>
                    </div>
                </details>
            </div>

            @include('partials.modales.modal-detalle-declaracion')
            @include('partials.modales.modal-estado-declaracion')
            @include('partials.modales.modal-correcciones-declaracion')
        </div>
    </div>

    <dialog class="export-modal" id="exportModal" aria-labelledby="exportModalTitle">
        <form method="GET" action="{{ route('admin.export') }}">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <input type="hidden" name="fecha_rango" value="{{ request('fecha_rango') }}">
            <input type="hidden" name="estado" value="{{ request('estado') }}">
            <input type="hidden" name="distrito" value="{{ request('distrito') }}">
            <input type="hidden" name="anio" value="{{ $year }}">

            <h3 id="exportModalTitle">¿En qué formato prefieres descargar?</h3>
            <label for="exportFormat">Formato</label>
            <select name="formato" id="exportFormat" class="form-control">
                <option value="excel">Excel (.xlsx)</option>
                <option value="csv">CSV (.csv)</option>
            </select>
            <div class="export-modal-actions">
                <button type="button" class="btn btn-outline" id="closeExportModal">Cancelar</button>
                <button type="submit" class="btn btn-export">Descargar</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    const declaracionesData = @json($declaraciones->items());

    function normalizeEstadoKey(estado) {
        return (estado || '')
            .toString()
            .trim()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, '_');
    }

    function normalizeEstadoClass(estado) {
        return normalizeEstadoKey(estado);
    }

    function openStatusModal(id) {
        const d = declaracionesData.find(i => i.id === id);
        if (!d) return;

        document.getElementById('statusId').textContent = id;
        document.getElementById('statusForm').action = `/admin/${id}/status`;

        document.getElementById('statusForm').reset();

        const estadoSelect = document.getElementById('estadoSelect');
        estadoSelect.value = normalizeEstadoKey(d.estado);

        const obs = document.getElementById('observaciones');
        obs.value = d.observaciones || '';

        toggleArchivoField();

        document.getElementById('statusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function openDetailModal(id) {
        const d = declaracionesData.find(i => i.id === id);
        if (!d) return;

        document.getElementById('detailId').textContent = '#' + id;
        document.getElementById('detailModal').classList.add('active');
        document.body.style.overflow = 'hidden';

        loadDetails(d);
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function openCorreccionesModal(id) {
        const d = declaracionesData.find(i => i.id === id);
        if (!d) return;

        document.getElementById('correccionesId').textContent = id;
        document.getElementById('correccionesModal').classList.add('active');
        document.body.style.overflow = 'hidden';

        loadCorrecciones(d);
    }

    function closeCorreccionesModal() {
        document.getElementById('correccionesModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function toggleArchivoField() {
        const estado = document.getElementById('estadoSelect').value;
        const archivoField = document.getElementById('archivoField');

        if (['emision_recibos', 'envio_recibos', 'finalizado', 'aprobado'].includes(estado)) {
            archivoField.style.display = 'block';
        } else {
            archivoField.style.display = 'none';
        }
    }

    const statusLabels = {
        pendiente: 'Pendiente',
        en_revision: 'En Revisión',
        fiscalizacion: 'Fiscalización',
        en_proceso: 'En Proceso',
        aprobado: 'Aprobado',
        rechazado: 'Rechazado',
        observado: 'Observado',
        subsanado: 'Subsanado',
        emision_recibos: 'Emisión de Recibos',
        envio_recibos: 'Envío de Recibos',
        finalizado: 'Finalizado'
    };

    function getStatusLabel(estado) {
        const key = normalizeEstadoKey(estado);
        return statusLabels[key] || key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    }

    function loadDetails(d) {
        const container = document.getElementById('declaracionDetails');

        let html = `
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Código</div>
                    <div class="detail-value">${d.codigo_seguimiento}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Contribuyente</div>
                    <div class="detail-value">${d.nombre_contribuyente}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Razón Social</div>
                    <div class="detail-value">${d.razon_social || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Nombre Comercial</div>
                    <div class="detail-value">${d.nombre_comercial || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Actividad Económica</div>
                    <div class="detail-value">${d.actividad_economica || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tipo de contribuyente</div>
                    <div class="detail-value">${d.tipo_contribuyente === 'persona_natural' ? 'Persona natural' : d.tipo_contribuyente === 'persona_juridica' ? 'Persona jurídica' : '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">NIT / DUI</div>
                    <div class="detail-value">${d.nit_dui}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">NRC</div>
                    <div class="detail-value">${d.nrc || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Municipio</div>
                    <div class="detail-value">${d.municipio_residencia_fiscal || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Distrito</div>
                    <div class="detail-value">${d.distrito_fiscal || '-'}</div>
                </div>
                <div class="detail-item" style="grid-column: span 2;">
                    <div class="detail-label">Dirección</div>
                    <div class="detail-value">${d.direccion_establecimiento}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Año Declarado</div>
                    <div class="detail-value">${d.anio}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Monto de Activo</div>
                    <div class="detail-value">$${parseFloat(d.monto_activo).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Correo</div>
                    <div class="detail-value">${d.correo}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Estado</div>
                    <div class="detail-value">
                        <span class="badge badge-${normalizeEstadoClass(d.estado)}">${getStatusLabel(d.estado)}</span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tipo Solicitante</div>
                    <div class="detail-value" style="text-transform: capitalize;">${d.tipo_solicitante ?? 'Propietario'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Declaración y Balance</div>
                    <div class="detail-value">
                        <a href="/admin/${d.id}/download" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 5px;">
                            📄 Ver PDF
                        </a>
                    </div>
                </div>
            </div>
        `;

        if (d.tipo_solicitante === 'apoderado' || d.tipo_solicitante === 'representante') {
            html += `
                <div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">Documentación Legal (${d.tipo_solicitante})</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            `;

            if (d.archivo_dui_apoderado) {
                html += `<a href="/admin/${d.id}/download?type=dui" target="_blank" class="btn btn-outline btn-sm">📄 DUI Apoderado</a>`;
            }
            if (d.archivo_poder) {
                html += `<a href="/admin/${d.id}/download?type=poder" target="_blank" class="btn btn-outline btn-sm">⚖️ Poder Legal</a>`;
            }
            if (d.archivo_autorizacion) {
                html += `<a href="/admin/${d.id}/download?type=autorizacion" target="_blank" class="btn btn-outline btn-sm">✍️ Autorización</a>`;
            }

            html += `</div></div>`;
        }

        if (d.comprobante_pago) {
            html += `
                <div style="margin-top: 20px; padding: 15px; background: #f0fdf4; border-radius: 10px; border: 1px solid #86efac;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: #166534;">💳 Comprobante de Pago</div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 1.5rem;">🧾</span>
                        <div>
                            <div style="font-weight: 500;">Comprobante adjunto</div>
                            <div style="font-size: 0.8rem; color: #166534;">Estado: ${d.estado_pago || 'Pendiente de verificación'}</div>
                        </div>
                        <a href="/admin/comprobante/declaracion/${d.id}" target="_blank" class="btn btn-outline btn-sm" style="margin-left: auto; background: white;">Ver Comprobante</a>
                    </div>
                </div>
            `;
        }

        const historialConArchivo = (d.historial || []).filter(h => h.archivo_adjunto);
        if (historialConArchivo.length > 0) {
            html += `
                <div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">📎 Documentos del Administrador</div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
            `;

            historialConArchivo.forEach(h => {
                const fecha = formatDate(h.created_at);
                html += `
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; background: var(--bg-secondary); border-radius: 8px;">
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">
                            ${fecha} — <span class="badge badge-${normalizeEstadoClass(h.estado_nuevo)}" style="font-size:0.7rem;">${getStatusLabel(h.estado_nuevo)}</span>
                        </div>
                        <a href="/admin/adjuntos/${d.id}/ver?path=${encodeURIComponent(h.archivo_adjunto)}" target="_blank" class="btn btn-outline btn-sm">📄 Ver documento</a>
                    </div>
                `;
            });

            html += `</div></div>`;
        }

        if (d.respuestas && d.respuestas.length > 0) {
            html += `
                <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                    <h4 style="margin-bottom: 10px; color: var(--primary-blue);">Historial de Respuestas</h4>
            `;

            d.respuestas.forEach(resp => {
                html += `
                    <div style="background: var(--bg-primary); padding: 10px; border-radius: 8px; margin-bottom: 10px;">
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">${new Date(resp.created_at).toLocaleString()}</div>
                        <div style="margin-top: 5px;">${resp.mensaje}</div>
                        ${resp.archivo_path ? `<a href="/storage/${resp.archivo_path}" target="_blank" style="display: inline-block; margin-top: 5px; font-size: 0.85rem;">📎 Ver Archivo Adjunto</a>` : ''}
                    </div>
                `;
            });

            html += `</div>`;
        }

        if (d.historial && d.historial.length > 0) {
            html += `
                <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                    <h4 style="margin-bottom: 10px; color: var(--primary-blue);">📋 Historial de Cambios</h4>
            `;

            d.historial.slice().reverse().forEach(h => {
                const fecha = formatDate(h.created_at);
                const usuario = h.user ? h.user.name : 'Sistema';
                html += `
                    <div style="background: var(--bg-primary); padding: 12px; border-radius: 8px; margin-bottom: 8px; border-left: 3px solid var(--primary-blue);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <span style="font-weight: 500; font-size: 0.85rem;">${usuario}</span>
                            <span style="font-size: 0.75rem; color: var(--text-secondary);">${fecha}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem;">
                            <span class="badge badge-${normalizeEstadoClass(h.estado_anterior)}" style="font-size: 0.7rem;">${getStatusLabel(h.estado_anterior)}</span>
                            <span style="color: var(--text-secondary);">→</span>
                            <span class="badge badge-${normalizeEstadoClass(h.estado_nuevo)}" style="font-size: 0.7rem;">${getStatusLabel(h.estado_nuevo)}</span>
                        </div>
                        ${h.descripcion ? `<div style="margin-top: 6px; font-size: 0.8rem; color: var(--text-secondary);">${h.descripcion}</div>` : ''}
                    </div>
                `;
            });

            html += `</div>`;
        }

        container.innerHTML = html;
    }

    function loadCorrecciones(d) {
        const container = document.getElementById('correccionesContent');

        if (d.correcciones && d.correcciones.length > 0) {
            const groups = {};
            d.correcciones.forEach(corr => {
                const dateKey = formatDate(corr.created_at);
                if (!groups[dateKey]) {
                    groups[dateKey] = [];
                }
                groups[dateKey].push(corr);
            });

            let html = '';

            for (const date of Object.keys(groups)) {
                html += `
                    <div style="margin-bottom: 20px; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
                        <div style="background: var(--bg-secondary); padding: 10px; font-weight: 500;">
                            Corrección del ${date}
                        </div>
                        <div style="padding: 15px;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <th style="padding: 8px; text-align: left; color: var(--text-secondary);">Campo</th>
                                        <th style="padding: 8px; text-align: left; color: var(--text-secondary);">Antes</th>
                                        <th style="padding: 8px; text-align: left; color: var(--text-secondary);">Después</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;

                groups[date].forEach(item => {
                    html += `
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 8px; font-weight: 500;">${item.campo}</td>
                            <td style="padding: 8px; color: #ef4444; background: #fef2f2;">${item.valor_anterior || '-'}</td>
                            <td style="padding: 8px; color: #22c55e; background: #f0fdf4;">${item.valor_nuevo || '-'}</td>
                        </tr>
                    `;
                });

                html += `</tbody></table></div></div>`;
            }

            container.innerHTML = html;
        } else {
            container.innerHTML = '<div class="empty-state"><p>No hay registro de correcciones.</p></div>';
        }
    }

    function formatDate(dateString) {
        let date = new Date(dateString);
        const now = new Date();

        if (date > new Date(now.getTime() + 5 * 60000)) {
            date = new Date(date.getTime() - 6 * 60 * 60 * 1000);
        }

        return date.toLocaleString('es-SV', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
    }

    window.onclick = function(event) {
        if (event.target == document.getElementById('detailModal')) {
            closeDetailModal();
        }
        if (event.target == document.getElementById('statusModal')) {
            closeStatusModal();
        }
        if (event.target == document.getElementById('correccionesModal')) {
            closeCorreccionesModal();
        }
    }

    function checkMobileView() {
        if (window.innerWidth <= 768) {
            document.querySelector('.mobile-only').style.display = 'block';
        } else {
            document.querySelector('.mobile-only').style.display = 'none';
        }
    }

    window.addEventListener('resize', checkMobileView);
    checkMobileView();

    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 400);
        });
    }

    const exportModal = document.getElementById('exportModal');
    document.getElementById('openExportModal')?.addEventListener('click', () => exportModal.showModal());
    document.getElementById('closeExportModal')?.addEventListener('click', () => exportModal.close());
    exportModal?.addEventListener('click', event => {
        if (event.target === exportModal) exportModal.close();
    });
</script>
@endpush