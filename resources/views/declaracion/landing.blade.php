<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('img/icon.png') }}" type="image/x-icon">
    <title>Servicios en Línea - Alcaldía La Paz Este</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/landing.css') }}">
</head>
<body>
    <div class="bg-animation">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <div class="page-wrapper">
        <header class="header">
            <img src="{{ asset('lpe-blanco.png') }}" alt="Alcaldía La Paz Este" class="logo">
            <h1>Servicios en Línea</h1>
            <p>Realice sus trámites municipales de forma rápida y segura desde cualquier lugar</p>
        </header>

        <div class="services">
            {{-- 1. Declaraciones --}}
            <div class="service-card dropdown-card">
                <div class="service-icon icon-blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                </div>
                <div class="service-title">Declaraciones</div>
                <div class="service-desc">Declaración de impuestos municipales sobre activos</div>
                <div class="dropdown-items">
                    <a href="{{ route('declaracion.create') }}" class="dropdown-item">
                        <span class="item-num">1</span> Declaración de Impuestos
                    </a>
                    <a href="{{ route('declaracion.correccion') }}" class="dropdown-item">
                        <span class="item-num">2</span> Corrección de declaraciones
                    </a>
                </div>
            </div>

            {{-- 2. Estado de Cuenta --}}
            <a href="{{ route('estados-cuenta.create') }}" class="service-card">
                <div class="service-icon icon-emerald">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="service-title">Estado de Cuenta</div>
                <div class="service-desc">Solicite su estado de cuenta de empresa o inmueble</div>
                <div class="service-arrow"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
            </a>

            {{-- 3. Acta Catastral --}}
            <a href="{{ route('tramites.create') }}?tipo=acta_catastral" class="service-card">
                <div class="service-icon icon-amber">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
                </div>
                <div class="service-title">Acta Catastral</div>
                <div class="service-desc">Solicite su acta catastral para trámites de inmuebles</div>
                <div class="service-arrow"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
            </a>

            {{-- 4. Constancia de No Jurisdicción --}}
            <a href="{{ route('tramites.create') }}?tipo=constancia_no_jurisdiccion" class="service-card">
                <div class="service-icon icon-purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="service-title">Constancia de No Jurisdicción</div>
                <div class="service-desc">Obtenga su constancia de no jurisdicción para inmuebles</div>
                <div class="service-arrow"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
            </a>

            {{-- 5. Licencias y Permisos (Dropdown) --}}
            <div class="service-card dropdown-card">
                <div class="service-icon icon-rose">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9c1.5 0 2.91.37 4.15 1.02"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 4L12 14.01l-3-3"/></svg>
                </div>
                <div class="service-title">Licencias y Permisos</div>
                <div class="service-desc">Licencias de funcionamiento, bebidas alcohólicas, tragamonedas, vallas publicitarias y más</div>
                <div class="dropdown-items">
                    <a href="{{ route('tramites.create') }}?tipo=licencia_funcionamiento" class="dropdown-item">
                        <span class="item-num">1</span> Licencia de Funcionamiento
                    </a>
                    <a href="{{ route('tramites.create') }}?tipo=licencia_bebidas" class="dropdown-item">
                        <span class="item-num">2</span> Venta de Bebidas Alcohólicas
                    </a>
                    <a href="{{ route('tramites.create') }}?tipo=licencia_tragamonedas" class="dropdown-item">
                        <span class="item-num">3</span> Máquinas Tragamonedas
                    </a>
                    <a href="{{ route('tramites.create') }}?tipo=permiso_vallas" class="dropdown-item">
                        <span class="item-num">4</span> Vallas Publicitarias
                    </a>
                    <a href="{{ route('tramites.create') }}?tipo=permiso_postes" class="dropdown-item">
                        <span class="item-num">5</span> Postes y Fibra Óptica
                    </a>
                </div>
            </div>

            {{-- 6. Consultar Seguimiento --}}
            <a href="{{ route('seguimiento.index') }}" class="service-card">
                <div class="service-icon icon-teal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="service-title">Consultar Seguimiento</div>
                <div class="service-desc">Consulte el estado de su declaración, trámite o estado de cuenta</div>
                <div class="service-arrow"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
            </a>

            {{-- 7. Subir Comprobante de Pago --}}
            <a href="{{ route('comprobante-pago.index') }}" class="service-card">
                <div class="service-icon icon-lime">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                </div>
                <div class="service-title">Subir Comprobante de Pago</div>
                <div class="service-desc">Adjunte su comprobante de pago una vez aprobado su trámite</div>
                <div class="service-arrow"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
            </a>
        </div>

        <footer class="footer">© {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados</footer>
    </div>
</body>
</html>
