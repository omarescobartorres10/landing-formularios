@extends('layouts.admin')

@section('title', 'Trámites Municipales - Panel de Administración')

@push('styles')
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
    .badge-aprobado { background: #dcfce7; color: #166534; }
    .badge-rechazado { background: #fef2f2; color: #991b1b; }
    .badge-observado { background: #fff7ed; color: #9a3412; }
    .badge-subsanado { background: #e0e7ff; color: #3730a3; }
    .badge-emision_recibos { background: #fef3c7; color: #854d0e; }
    .badge-envio_recibos { background: #cffafe; color: #155e75; }
    .badge-finalizado { background: #f0fdf4; color: #14532d; border: 1px solid #86efac; }

    [data-theme="dark"] .badge-pendiente { background: rgba(245,158,11,0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-en_proceso { background: rgba(59,130,246,0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-completado { background: rgba(16,185,129,0.2); color: #34d399; }
    [data-theme="dark"] .badge-aprobado { background: rgba(16,185,129,0.2); color: #34d399; }
    [data-theme="dark"] .badge-rechazado { background: rgba(239,68,68,0.2); color: #f87171; }
    [data-theme="dark"] .badge-observado { background: rgba(249,115,22,0.2); color: #fb923c; }
    [data-theme="dark"] .badge-subsanado { background: rgba(99,102,241,0.2); color: #a5b4fc; }
    [data-theme="dark"] .badge-emision_recibos { background: rgba(245,158,11,0.2); color: #fde68a; }
    [data-theme="dark"] .badge-envio_recibos { background: rgba(6,182,212,0.2); color: #67e8f9; }
    [data-theme="dark"] .badge-finalizado { background: rgba(34,197,94,0.2); color: #86efac; border-color: rgba(34,197,94,0.3); }

    .badge-pagado { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.65rem; padding: 3px 8px; border-radius: 99px; font-weight: 600; letter-spacing: 0.3px; white-space: nowrap; display: inline-block; vertical-align: middle; margin-left: 4px; }
    [data-theme="dark"] .badge-pagado { background: rgba(16,185,129,0.15); color: #34d399; border-color: rgba(16,185,129,0.3); }

    .type-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; white-space: nowrap; }
    .type-catastro { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .type-licencia { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .type-permiso { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }
    
    [data-theme="dark"] .type-catastro { background: rgba(245,158,11,0.2); color: #fbbf24; border-color: rgba(245,158,11,0.3); }
    [data-theme="dark"] .type-licencia { background: rgba(59,130,246,0.2); color: #60a5fa; border-color: rgba(59,130,246,0.3); }
    [data-theme="dark"] .type-permiso { background: rgba(139,92,246,0.2); color: #a78bfa; border-color: rgba(139,92,246,0.3); }

    .actions { display: flex; gap: 6px; flex-wrap: wrap; min-width: max-content; }
    .truncate-text { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
    .text-muted { color: var(--text-secondary); font-size: 0.85rem; }
    
    .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-secondary); }
    .pagination-wrapper { display: flex; justify-content: center; padding: 20px; }

    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal.active { display: flex; }
    .modal-content { background: var(--bg-secondary); border-radius: 20px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px rgba(0,0,0,0.25); max-height: 90vh; overflow-y: auto; }
    .modal-header { padding: 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
    .modal-header h3 { color: var(--text-primary); font-size: 1.2rem; }
    .modal-close { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-secondary); }
    .modal-body { padding: 25px; }
    .modal-footer { padding: 20px 25px; border-top: 1px solid var(--border-color); display: flex; gap: 10px; justify-content: flex-end; }
    
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; color: var(--text-primary); font-weight: 500; margin-bottom: 8px; font-size: 0.9rem; }
    textarea.form-control { min-height: 100px; resize: vertical; width: 100%; }
    
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .detail-item { background: var(--bg-tertiary); padding: 15px; border-radius: 10px; }
    .detail-label { font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 5px; }
    .detail-value { font-weight: 500; color: var(--text-primary); word-break: break-word; }

    .mobile-cards-container { display: none; }
    .mobile-card { background: var(--bg-secondary); border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: var(--card-shadow); border-left: 4px solid var(--primary-blue); }
    .mobile-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
    .mobile-card-title { font-weight: 600; color: var(--text-primary); font-size: 0.95rem; }
    .mobile-card-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-color); font-size: 0.85rem; }
    .mobile-card-row:last-child { border-bottom: none; }
    .mobile-card-label { color: var(--text-secondary); }
    .mobile-card-value { font-weight: 500; color: var(--text-primary); }
    .mobile-card-actions { display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap; }

    @media (max-width: 1200px) { .filter-form { flex-wrap: wrap; } .form-control { min-width: 150px; } }
    @media (max-width: 1024px) { table { min-width: 900px; } .truncate-text { max-width: 120px; } }
    @media (max-width: 768px) {
        .container { padding: 15px; }
        .page-title { font-size: 1.4rem; }
        .detail-grid { grid-template-columns: 1fr; }
        .filter-form { width: 100%; }
        .filter-form .form-control { flex: 1 1 100%; min-width: 100%; }
        .filter-form .btn { width: 100%; }
        table { display: none; }
        .mobile-cards-container { display: block; padding: 15px; }
    }
    @media (max-width: 480px) { .page-title { font-size: 1.2rem; } .card-header { flex-direction: column; align-items: stretch; } }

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

    /* móvil */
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
                        <option value="observado" {{ request('estado') == 'observado' ? 'selected' : '' }}>Observado</option>
                        <option value="subsanado" {{ request('estado') == 'subsanado' ? 'selected' : '' }}>Subsanado</option>
                        <option value="aprobado" {{ request('estado') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="emision_recibos" {{ request('estado') == 'emision_recibos' ? 'selected' : '' }}>Emisión de Recibos</option>
                        <option value="envio_recibos" {{ request('estado') == 'envio_recibos' ? 'selected' : '' }}>Envío de Recibos</option>
                        <option value="finalizado" {{ request('estado') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                        <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                    <input type="number" name="anio" id="yearFilter" placeholder="Año" aria-label="Filtrar por año de creación" value="{{ request('anio') }}" min="2000" max="{{ now()->year + 1 }}" class="form-control" style="width: 105px;" onchange="document.getElementById('filterForm').submit()">
                    @if(request()->hasAny(['buscar', 'estado', 'tipo', 'anio']))
                        <a href="{{ route('admin.tramites') }}" class="btn btn-outline">Limpiar</a>
                    @endif
                    <a href="{{ route('admin.tramites.export', request()->query()) }}" class="btn btn-export">📊 Exportar Excel</a>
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
                                <td>
                                    <span class="badge badge-{{ $t->estado }}">{{ ucfirst(str_replace('_', ' ', $t->estado)) }}</span>
                                    @if($t->comprobante_pago && in_array($t->estado_pago, ['recibido', 'verificado']))
                                        <span class="badge badge-pagado" title="Comprobante de pago recibido">✓ Pagado</span>
                                    @endif
                                </td>
                                <td class="text-muted" style="white-space: nowrap;">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-outline btn-sm" onclick="openDetailModal({{ $t->id }})" title="Ver Detalles">Ver</button>
                                        @if($t->comprobante_pago)
                                        <a href="{{ route('admin.comprobante.view', ['tipo' => 'tramite', 'id' => $t->id]) }}" 
                                            class="btn btn-outline btn-sm" target="_blank" title="Ver Comprobante de Pago"
                                            style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">
                                            💳
                                        </a>
                                        @endif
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
                <div class="pagination-wrap">
                    {{ $tramites->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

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

    <div class="modal" id="statusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Cambiar Estado</h3>
                <button class="modal-close" onclick="closeStatusModal()">&times;</button>
            </div>
            <form id="statusForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modalEstado">Nuevo Estado</label>
                        <select name="estado" id="modalEstado" class="form-control" style="width: 100%;">
                            <option value="pendiente">Pendiente</option>
                            <option value="en_proceso">En Proceso</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="rechazado">Rechazado</option>
                            <option value="observado">Observado</option>
                            <option value="subsanado">Subsanado</option>
                            <option value="emision_recibos">Emisión de Recibos</option>
                            <option value="envio_recibos">Envío de Recibos</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modalObservaciones">Observaciones (opcional)</label>
                        <textarea name="observaciones" id="modalObservaciones" class="form-control" placeholder="Agregue observaciones si es necesario..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="modalArchivo">Documento Adjunto (opcional, PDF)</label>
                        <input type="file" name="archivo_adjunto" id="modalArchivo" class="form-control" accept="application/pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const tramitesData = @json($tramites->items());
        const tiposLabels = @json($tipos);
        const statusLabels = {
            'pendiente': 'Pendiente', 'en_proceso': 'En Proceso', 'aprobado': 'Aprobado',
            'rechazado': 'Rechazado', 'observado': 'Observado', 'subsanado': 'Subsanado',
            'emision_recibos': 'Emisión de Recibos', 'envio_recibos': 'Envío de Recibos',
            'finalizado': 'Finalizado', 'completado': 'Completado'
        };

        const archivoLabels = {
            archivo_dui: 'Copia de DUI', archivo_escritura: 'Copia de Escritura',
            archivo_solvencia_municipal: 'Solvencia Municipal', archivo_solvencia_policial: 'Solvencia Policial',
            archivo_antecedentes_penales: 'Antecedentes Penales', archivo_solicitud_consejo: 'Solicitud Consejo Municipal',
            archivo_fotomontaje: 'Fotomontaje', archivo_plano: 'Plano de Instalación', archivo_nrc: 'NRC'
        };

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

            if (t.comprobante_pago) {
                html += `<div style="margin-top: 15px; padding: 15px; background: #f0fdf4; border-radius: 10px; border: 1px solid #86efac;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: #166534;">💳 Comprobante de Pago</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="/admin/comprobante/tramite/${t.id}" target="_blank" class="btn btn-outline btn-sm" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">📄 Ver Comprobante</a>
                        <button class="btn btn-sm" style="background: #3b82f6; color: white;" onclick="reenviarRecibo(${t.id})">📨 Reenviar Recibo</button>
                    </div>
                </div>`;
            }

            if (t.estado === 'emision_recibos' || t.estado === 'envio_recibos') {
                html += `<div style="margin-top: 15px; padding: 15px; background: #eff6ff; border-radius: 10px; border: 1px solid #bfdbfe;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: #1e40af;">⚡ Acciones Rápidas</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">`;
                if (t.estado === 'emision_recibos') {
                    html += `<button class="btn btn-sm" style="background: #0891b2; color: white;" onclick="quickStatus(${t.id}, 'envio_recibos')">📨 Envío de Recibos</button>`;
                }
                html += `<button class="btn btn-sm" style="background: #16a34a; color: white;" onclick="quickStatus(${t.id}, 'finalizado')">✅ Trámite Finalizado</button>
                    </div>
                </div>`;
            }

            const historialConArchivo = (t.historial || []).filter(h => h.archivo_adjunto);
            if (historialConArchivo.length > 0) {
                html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">📎 Documentos del Administrador</div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">`;
                historialConArchivo.slice().reverse().forEach(h => {
                    const fecha = new Date(h.created_at).toLocaleString('es-SV', {day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit'});
                    const label = h.observaciones ? h.observaciones : (statusLabels[h.estado_nuevo] || h.estado_nuevo);
                    html += `<div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; background: var(--bg-secondary); border-radius: 8px;">
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">${fecha} — ${label}</div>
                        <a href="/admin/tramite-adjuntos/${h.id}/ver" target="_blank" class="btn btn-outline btn-sm">📄 Ver documento</a>
                    </div>`;
                });
                html += `</div></div>`;
            }

            if (t.historial && t.historial.length > 0) {
                html += `<div style="margin-top: 20px; padding: 15px; background: var(--bg-tertiary); border-radius: 10px; border-top: 2px solid var(--border-color);">
                    <div style="font-weight: 600; margin-bottom: 10px; color: var(--text-secondary); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Historial</div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">`;
                t.historial.forEach(h => {
                    const fecha = new Date(h.created_at).toLocaleString('es-SV', {day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit'});
                    const usuario = h.user ? h.user.name : 'Sistema';
                    const anterior = h.estado_anterior ? h.estado_anterior.replace('_',' ') : '—';
                    const nuevo = h.estado_nuevo.replace('_',' ');
                    html += `<div style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; background: var(--bg-secondary); border-radius: 8px; font-size: 0.8rem; color: var(--text-secondary);">
                        <span style="color: var(--text-secondary); min-width: 120px; flex-shrink: 0;">${fecha}</span>
                        <span style="font-weight: 500; color: var(--text-primary);">${usuario}</span>
                        <span style="color: var(--text-secondary);">cambió estado:</span>
                        <span style="text-decoration: line-through; opacity: 0.6;">${anterior}</span>
                        <span style="color: var(--text-secondary);">→</span>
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

        function closeStatusModal() {
            document.getElementById('statusModal').classList.remove('active');
            const btn = document.querySelector('#statusForm button[type="submit"]');
            if (btn) { btn.disabled = false; btn.textContent = 'Guardar Cambios'; btn.style.opacity = '1'; }
        }

        function quickStatus(tramiteId, newStatus) {
            if (!confirm(`¿Cambiar estado a "${statusLabels[newStatus] || newStatus}"?`)) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/tramites/${tramiteId}/status`;
            form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="PATCH"><input type="hidden" name="estado" value="${newStatus}">`;
            document.body.appendChild(form);
            form.submit();
        }

        function reenviarRecibo(tramiteId) {
            if (!confirm('¿Reenviar recibo al contribuyente por correo?')) return;
            fetch(`/admin/tramites/${tramiteId}/reenviar-recibo`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => { alert(data.message || 'Recibo reenviado exitosamente.'); })
            .catch(() => { alert('Error al reenviar recibo.'); });
        }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('active'); });
        });

        const statusForm = document.getElementById('statusForm');
        if (statusForm) {
            statusForm.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.textContent = 'Guardando...'; btn.style.opacity = '0.7'; }
            });
        }

        let searchTimeout;
        document.getElementById('searchInput')?.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => document.getElementById('filterForm').submit(), 400);
        });
        document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') { clearTimeout(searchTimeout); document.getElementById('filterForm').submit(); }
        });
    </script>
@endpush
