{{-- =========================================================
     Partial: modal-detalle-estado-cuenta.blade.php
     Uso: @include('partials.modales.modal-detalle-estado-cuenta')
     ========================================================= --}}
<div class="modal" id="detailModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detalle de Solicitud <span id="modalDetailId"></span></h3>
            <button class="modal-close" onclick="closeDetailModal()">×</button>
        </div>
        <div class="modal-body" id="detailModalBody">
            <div style="text-align: center; color: var(--text-secondary);">Cargando...</div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeDetailModal()">Cerrar</button>
        </div>
    </div>
</div>
