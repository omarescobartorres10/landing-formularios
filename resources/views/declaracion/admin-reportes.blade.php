@extends('layouts.admin')

@section('title', 'Reportería - Panel de Administración')

@push('styles')
<link rel="stylesheet" href="{{ asset('asset/css/admin-views.css') }}">
<style>
    .report-filters { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .report-filters .form-control { min-width: 140px; }
    .export-btn { background: #10b981; color: white; border: none; padding: 10px 18px; border-radius: 10px; cursor: pointer; font-size: 0.9rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.3s; }
    .export-btn:hover { background: #059669; }
    .export-modal { width: min(420px, calc(100% - 32px)); box-sizing: border-box; border: 0; border-radius: 16px; padding: 24px; background: var(--bg-secondary); color: var(--text-primary); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25); }
    .export-modal::backdrop { background: rgba(15, 23, 42, 0.55); }
    .export-modal h3 { margin-bottom: 18px; }
    .export-modal label { display: block; margin-bottom: 8px; color: var(--text-secondary); }
    .export-modal select { width: 100%; margin-bottom: 20px; }
    .export-modal-actions { display: flex; justify-content: flex-end; gap: 10px; }
    .stat-bar { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
    .stat-pill { background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 20px; display: flex; flex-direction: column; gap: 4px; }
    .stat-pill-value { font-size: 1.5rem; font-weight: 700; color: var(--text-primary); }
    .stat-pill-label { font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; }
    .pdf-btn { background: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 0.8rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: background 0.3s; }
    .pdf-btn:hover { background: #2563eb; }
    .pdf-btn.disabled { background: #94a3b8; cursor: not-allowed; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1 class="page-title">📊 Reportería</h1>
            <p class="page-subtitle">Listado de declaraciones con documentos generados</p>
        </div>
    </div>

    <div class="stat-bar">
        <div class="stat-pill">
            <span class="stat-pill-value">{{ $stats['total'] }}</span>
            <span class="stat-pill-label">Total</span>
        </div>
        <div class="stat-pill">
            <span class="stat-pill-value">{{ $stats['finalizadas'] }}</span>
            <span class="stat-pill-label">Finalizadas</span>
        </div>
        <div class="stat-pill">
            <span class="stat-pill-value">{{ $stats['aprobadas'] }}</span>
            <span class="stat-pill-label">Aprobadas</span>
        </div>
        <div class="stat-pill">
            <span class="stat-pill-value">${{ number_format($stats['monto_total'], 2) }}</span>
            <span class="stat-pill-label">Monto Total</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $declaraciones->total() }} declaraciones encontradas</h3>

            <form method="GET" action="{{ route('admin.reportes') }}" class="report-filters" id="reporteForm">
                <input type="text" name="search" placeholder="Buscar contribuyente, NIT..."
                    value="{{ request('search') }}" class="form-control" style="width:200px;"
                    id="searchInput">

                <select name="estado" class="form-control" onchange="document.getElementById('reporteForm').submit()">
                    <option value="">Todos los estados</option>
                    <option value="aprobado"  {{ request('estado')=='aprobado'  ? 'selected':'' }}>Aprobado</option>
                    <option value="emision_recibos" {{ request('estado')=='emision_recibos' ? 'selected':'' }}>Emisión Recibos</option>
                    <option value="envio_recibos"   {{ request('estado')=='envio_recibos'   ? 'selected':'' }}>Envío Recibos</option>
                    <option value="finalizado" {{ request('estado')=='finalizado' ? 'selected':'' }}>Finalizado</option>
                    <option value="pendiente"  {{ request('estado')=='pendiente'  ? 'selected':'' }}>Pendiente</option>
                    <option value="en_revision" {{ request('estado')=='en_revision' ? 'selected':'' }}>En Revisión</option>
                    <option value="fiscalizacion" {{ request('estado')=='fiscalizacion' ? 'selected':'' }}>Fiscalización</option>
                    <option value="en_proceso" {{ request('estado')=='en_proceso' ? 'selected':'' }}>En Proceso</option>
                    <option value="observado"  {{ request('estado')=='observado'  ? 'selected':'' }}>Observado</option>
                    <option value="rechazado"  {{ request('estado')=='rechazado'  ? 'selected':'' }}>Rechazado</option>
                </select>

                <div style="display:flex;align-items:center;gap:2px;">
                    <button type="button" id="btnAnioMenos" class="btn btn-outline btn-sm"
                        style="padding:9px 12px;border-radius:8px 0 0 8px;">−</button>
                    <input type="number" name="anio" id="anioInput"
                        value="{{ $year }}"
                        min="2000" max="{{ date('Y')+1 }}"
                        placeholder="Año"
                        class="form-control"
                        style="width:80px;text-align:center;border-radius:0;border-left:none;border-right:none;"
                        onchange="document.getElementById('reporteForm').submit()">
                    <button type="button" id="btnAnioMas" class="btn btn-outline btn-sm"
                        style="padding:9px 12px;border-radius:0 8px 8px 0;">+</button>
                </div>

                @if(request()->anyFilled(['search','estado','anio']))
                    <a href="{{ route('admin.reportes') }}" class="btn btn-outline btn-sm">Limpiar</a>
                @endif
            </form>

            <button type="button" class="export-btn" id="openExportModal">📥 Descargar</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Contribuyente</th>
                        <th>NIT/DUI</th>
                        <th>Municipio</th>
                        <th>Año</th>
                        <th>Monto Activo</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Documento PDF</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($declaraciones as $d)
                    <tr>
                        <td style="font-family:monospace;font-size:0.85rem;">{{ $d->codigo_seguimiento }}</td>
                        <td>
                            <div style="font-weight:500;color:var(--text-primary);">{{ $d->nombre_contribuyente }}</div>
                            @if($d->razon_social && $d->razon_social !== $d->nombre_contribuyente)
                                <div class="text-muted" style="font-size:0.8rem;">{{ $d->razon_social }}</div>
                            @endif
                        </td>
                        <td class="text-muted">{{ $d->nit_dui }}</td>
                        <td class="text-muted">{{ $d->municipio_residencia_fiscal ?? '-' }}</td>
                        <td style="text-align:center;font-weight:600;">{{ $d->anio }}</td>
                        <td style="font-weight:600;color:var(--text-primary);">${{ number_format($d->monto_activo, 2) }}</td>
                        <td>
                            @php $estadoLabel = \App\Enums\EstadoSolicitud::tryFrom($d->estado)?->label() ?? ucfirst(str_replace('_', ' ', $d->estado)); @endphp
                            <span class="badge badge-{{ $d->estado }}">
                                {{ $estadoLabel }}
                            </span>
                        </td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $d->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.download', $d->id) }}"
                               target="_blank" class="pdf-btn"
                               title="Ver/Descargar PDF de la declaración">
                                📄 Ver PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="empty-state">No se encontraron declaraciones con los filtros seleccionados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mobile-cards-container">
            @forelse($declaraciones as $d)
            <div class="mobile-card">
                <div class="mobile-card-header">
                    <span class="mobile-card-title">{{ $d->nombre_contribuyente }}</span>
                    @php $estadoLabel = \App\Enums\EstadoSolicitud::tryFrom($d->estado)?->label() ?? ucfirst(str_replace('_', ' ', $d->estado)); @endphp
                    <span class="badge badge-{{ $d->estado }}">{{ $estadoLabel }}</span>
                </div>
                <div class="mobile-card-row">
                    <span class="mobile-card-label">Código</span>
                    <span class="mobile-card-value" style="font-family:monospace;font-size:0.8rem;">{{ $d->codigo_seguimiento }}</span>
                </div>
                <div class="mobile-card-row">
                    <span class="mobile-card-label">NIT/DUI</span>
                    <span class="mobile-card-value">{{ $d->nit_dui }}</span>
                </div>
                <div class="mobile-card-row">
                    <span class="mobile-card-label">Año / Monto</span>
                    <span class="mobile-card-value">{{ $d->anio }} — ${{ number_format($d->monto_activo,2) }}</span>
                </div>
                <div class="mobile-card-row">
                    <span class="mobile-card-label">Fecha</span>
                    <span class="mobile-card-value">{{ $d->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.download', $d->id) }}" target="_blank"
                       class="pdf-btn" style="width:100%;justify-content:center;">📄 Ver PDF</a>
                </div>
            </div>
            @empty
            <div class="empty-state">Sin declaraciones</div>
            @endforelse
        </div>

        @if($declaraciones->hasPages())
        <div style="padding:15px 20px;border-top:1px solid var(--border-color);">
            {{ $declaraciones->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    <dialog class="export-modal" id="exportModal" aria-labelledby="exportModalTitle">
        <form method="GET" action="{{ route('admin.export') }}">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <input type="hidden" name="estado" value="{{ request('estado') }}">
            <input type="hidden" name="anio" value="{{ $year }}">

            <h3 id="exportModalTitle">¿En qué formato prefieres descargar?</h3>
            <label for="exportFormat">Formato</label>
            <select name="formato" id="exportFormat" class="form-control">
                <option value="excel">Excel (.xlsx)</option>
                <option value="csv">CSV (.csv)</option>
            </select>
            <div class="export-modal-actions">
                <button type="button" class="btn btn-outline" id="closeExportModal">Cancelar</button>
                <button type="submit" class="export-btn">Descargar</button>
            </div>
        </form>
    </dialog>
</div>
@endsection

@push('scripts')
<script>
    const anioInput = document.getElementById('anioInput');
    document.getElementById('btnAnioMenos')?.addEventListener('click', () => {
        const v = parseInt(anioInput.value) || new Date().getFullYear();
        anioInput.value = Math.max(2000, v - 1);
        document.getElementById('reporteForm').submit();
    });
    document.getElementById('btnAnioMas')?.addEventListener('click', () => {
        const v = parseInt(anioInput.value) || new Date().getFullYear() - 1;
        anioInput.value = Math.min(new Date().getFullYear() + 1, v + 1);
        document.getElementById('reporteForm').submit();
    });

    let t;
    document.getElementById('searchInput')?.addEventListener('input', function() {
        clearTimeout(t);
        t = setTimeout(() => document.getElementById('reporteForm').submit(), 400);
    });

    const exportModal = document.getElementById('exportModal');
    document.getElementById('openExportModal')?.addEventListener('click', () => exportModal.showModal());
    document.getElementById('closeExportModal')?.addEventListener('click', () => exportModal.close());
    exportModal?.addEventListener('click', event => {
        if (event.target === exportModal) exportModal.close();
    });
</script>
@endpush
