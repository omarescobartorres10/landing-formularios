@extends('layouts.admin')

@section('title', 'Trámites - Dashboard Administrativo')

@push('styles')
<style>
    /* Specific styles for Tramites Dashboard */
    .page-header {
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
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

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--primary-blue);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-action:hover {
        background: var(--primary-navy);
        transform: translateY(-2px);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 20px;
    }

    .card {
        background: var(--bg-secondary);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid var(--border-color);
    }

    .card-title {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 600;
    }

    .card-body { padding: 25px; }

    /* Stats Row */
    .stats-row {
        grid-column: span 12;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: var(--bg-secondary);
        padding: 25px;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        display: block;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
    }

    .stat-card.total::before { background: var(--primary-blue); }
    .stat-card.pendiente::before { background: #f59e0b; }
    .stat-card.en_proceso::before { background: #3b82f6; }
    .stat-card.observado::before { background: #f97316; }
    .stat-card.finalizado::before { background: #10b981; }
    .stat-card.hoy::before { background: #8b5cf6; }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 5px;
        overflow-wrap: break-word;
        line-height: 1.1;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }

    /* Charts */
    .chart-card { grid-column: span 4; }
    .chart-container { position: relative; height: 280px; }

    @media (max-width: 1200px) { .chart-card { grid-column: span 6; } }
    @media (max-width: 768px) { .chart-card { grid-column: span 12; } }

    /* Generic List Item */
    .list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .list-item:last-child { border-bottom: none; }

    .list-name {
        font-weight: 500;
        color: var(--text-primary);
        font-size: 0.9rem;
    }

    .list-stats { text-align: right; }
    .list-count { font-weight: 600; color: var(--text-primary); }
    .list-sub { font-size: 0.8rem; color: var(--text-secondary); }

    /* Recent Activity */
    .recent-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .recent-item:last-child { border-bottom: none; }

    .recent-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-blue);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .recent-info { flex: 1; min-width: 0; }

    .recent-name {
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recent-meta { font-size: 0.8rem; color: var(--text-secondary); }

    .recent-status {
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }
    
    /* Badges */
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-pendiente { background: #fef3c7; color: #92400e; }
    .badge-en_proceso { background: #dbeafe; color: #1e40af; }
    .badge-aprobado { background: #dcfce7; color: #166534; }
    .badge-observado { background: #fff7ed; color: #9a3412; }
    .badge-rechazado { background: #fef2f2; color: #991b1b; }
    .badge-finalizado { background: #f0fdf4; color: #14532d; border: 1px solid #86efac; }
    .badge-emision_recibos { background: #fef3c7; color: #854d0e; }
    .badge-envio_recibos { background: #cffafe; color: #155e75; }
    .badge-subsanado { background: #e0e7ff; color: #3730a3; }
    
    [data-theme="dark"] .badge-pendiente { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-en_proceso { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-aprobado { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    [data-theme="dark"] .badge-observado { background: rgba(249, 115, 22, 0.2); color: #fb923c; }
    [data-theme="dark"] .badge-rechazado { background: rgba(239, 68, 68, 0.2); color: #f87171; }
    [data-theme="dark"] .badge-finalizado { background: rgba(34, 197, 94, 0.2); color: #86efac; }
    [data-theme="dark"] .badge-emision_recibos { background: rgba(245, 158, 11, 0.2); color: #fde68a; }
    [data-theme="dark"] .badge-envio_recibos { background: rgba(6, 182, 212, 0.2); color: #67e8f9; }
    [data-theme="dark"] .badge-subsanado { background: rgba(99, 102, 241, 0.2); color: #a5b4fc; }
    
    /* Type Badges Small */
    .type-badge-sm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        font-size: 0.7rem;
        margin-right: 5px;
    }
    .type-catastro { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .type-licencia { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .type-permiso { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }

    [data-theme="dark"] .type-catastro { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border-color: rgba(245, 158, 11, 0.3); }
    [data-theme="dark"] .type-licencia { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
    [data-theme="dark"] .type-permiso { background: rgba(139, 92, 246, 0.2); color: #a78bfa; border-color: rgba(139, 92, 246, 0.3); }

    @media (max-width: 1200px) {
        .chart-card { grid-column: span 6; }
        .stat-value { font-size: 1.6rem; }
    }

    @media (max-width: 992px) {
        .chart-card { grid-column: span 12; }
        .card[style*="span 6"] { grid-column: span 12 !important; }
        .stats-row { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
        .container { padding: 15px; }
        .page-title { font-size: 1.4rem; }
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .stat-card { padding: 18px; }
        .stat-value { font-size: 1.4rem; }
        .stat-label { font-size: 0.75rem; }
        .chart-container { height: 220px; }
        .card-body { padding: 15px; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        .btn-action { width: 100%; justify-content: center; }
    }

    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr; }
        .page-title { font-size: 1.2rem; }
        .stat-value { font-size: 1.6rem; }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Dashboard Trámites</h1>
                <p class="page-subtitle">Resumen y estadísticas de trámites municipales</p>
            </div>
            <a href="{{ route('admin.tramites') }}" class="btn-action">
                Ver Listado Completo <span>→</span>
            </a>
        </div>

        <div class="dashboard-grid">
            <!-- Stats Row -->
            <div class="stats-row">
                <a href="{{ route('admin.tramites') }}" class="stat-card total">
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Trámites</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'pendiente']) }}" class="stat-card pendiente">
                    <div class="stat-value">{{ $stats['pendientes'] }}</div>
                    <div class="stat-label">Pendientes</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'en_proceso']) }}" class="stat-card en_proceso">
                    <div class="stat-value">{{ $stats['en_proceso'] }}</div>
                    <div class="stat-label">En Proceso</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'observado']) }}" class="stat-card observado">
                    <div class="stat-value">{{ $stats['observados'] }}</div>
                    <div class="stat-label">Observados</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'finalizado']) }}" class="stat-card finalizado">
                    <div class="stat-value">{{ $stats['finalizados'] }}</div>
                    <div class="stat-label">Finalizados</div>
                </a>
                <div class="stat-card hoy">
                    <div class="stat-value">{{ $stats['hoy'] }}</div>
                    <div class="stat-label">Solicitudes Hoy</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Estado de Trámites</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="estadosChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Solicitudes por Mes</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="mensualChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Más Solicitados</h3>
                </div>
                <div class="card-body">
                    @forelse($porTipo as $t)
                        @php
                            $catClass = match(true) {
                                str_starts_with($t->tipo, 'acta_') || str_starts_with($t->tipo, 'constancia_') => 'catastro',
                                str_starts_with($t->tipo, 'licencia_') => 'licencia',
                                default => 'permiso',
                            };
                            $nombre = $tipos[$t->tipo] ?? $t->tipo;
                        @endphp
                        <div class="list-item">
                            <span class="list-name">
                                <span class="type-badge-sm type-{{$catClass}}"></span>
                                {{ Str::limit($nombre, 30) }}
                            </span>
                            <div class="list-stats">
                                <div class="list-count">{{ $t->total }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="text-align: center; color: var(--text-secondary); padding: 20px;">
                            <p>No hay datos disponibles</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card" style="grid-column: span 12;">
                <div class="card-header">
                    <h3 class="card-title">Actividad Reciente</h3>
                </div>
                <div class="card-body">
                    @forelse($recientes as $rec)
                        <div class="recent-item">
                            <div class="recent-avatar">
                                {{ strtoupper(substr($rec->nombre_solicitante, 0, 1)) }}
                            </div>
                            <div class="recent-info">
                                <div class="recent-name">
                                    {{ $rec->nombre_solicitante }}
                                </div>
                                <div class="recent-meta">
                                    {{ $tipos[$rec->tipo] ?? $rec->tipo }} · {{ $rec->distrito }}
                                    <span style="margin: 0 5px;">•</span>
                                    {{ $rec->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div class="recent-status">
                                <span class="badge badge-{{ $rec->estado }}">{{ ucfirst(str_replace('_', ' ', $rec->estado)) }}</span>
                                <a href="{{ route('admin.tramites') }}?buscar={{ $rec->codigo_seguimiento }}" class="btn-sm" style="color: var(--primary-blue); text-decoration: none; font-size: 0.8rem; margin-top: 4px;">Ver detalle</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                            <p>No hay actividad reciente</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Chart Data
        const chartEstadosData = {
            labels: {!! json_encode($chartEstados['labels']) !!},
            data: {!! json_encode($chartEstados['data']) !!},
            colors: {!! json_encode($chartEstados['colors']) !!}
        };

        const chartMensualData = {
            labels: {!! json_encode($porMes) !!}.map(d => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'][d.mes - 1] + ' ' + d.anio),
            data: {!! json_encode($porMes) !!}.map(d => d.total)
        };

        // Chart Instances
        let estadosChart, mensualChart;

        function initCharts() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? '#334155' : '#e5e7eb';

            // Estados Chart
            const ctxEstados = document.getElementById('estadosChart').getContext('2d');
            if (estadosChart) estadosChart.destroy();
            
            estadosChart = new Chart(ctxEstados, {
                type: 'doughnut',
                data: {
                    labels: chartEstadosData.labels,
                    datasets: [{
                        data: chartEstadosData.data,
                        backgroundColor: chartEstadosData.colors,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: { color: textColor }
                        }
                    }
                }
            });

            // Mensual Chart
            const ctxMensual = document.getElementById('mensualChart').getContext('2d');
            if (mensualChart) mensualChart.destroy();

            mensualChart = new Chart(ctxMensual, {
                type: 'bar',
                data: {
                    labels: chartMensualData.labels.length ? chartMensualData.labels : ['Sin datos'],
                    datasets: [{
                        label: 'Solicitudes',
                        data: chartMensualData.data.length ? chartMensualData.data : [0],
                        backgroundColor: '#195fd3',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false } 
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            ticks: { 
                                stepSize: 1,
                                color: textColor
                            },
                            grid: { color: gridColor }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { color: textColor }
                        }
                    }
                }
            });
        }

        // Initialize charts
        initCharts();

        // Listen for theme changes from layout
        window.addEventListener('themeChanged', () => {
             initCharts();
        });
    </script>
@endpush
