{{-- =========================================================
     Partial: modal-detalle-declaracion.blade.php
     Uso: @include('partials.modales.modal-detalle-declaracion')
     ========================================================= --}}
<div class="modal" id="detailModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detalle de Declaración <span id="detailId"></span></h3>
            <button class="modal-close" onclick="closeDetailModal()">×</button>
        </div>
        <div class="modal-body">
            <div id="declaracionDetails">
                <!-- Se llena con JS -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeDetailModal()">Cerrar</button>
        </div>
    </div>
</div>
