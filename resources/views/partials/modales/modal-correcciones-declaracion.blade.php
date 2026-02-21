{{-- =========================================================
     Partial: modal-correcciones-declaracion.blade.php
     Uso: @include('partials.modales.modal-correcciones-declaracion')
     ========================================================= --}}
<div id="correccionesModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Historial de Correcciones #<span id="correccionesId"></span></h3>
            <button class="modal-close" onclick="closeCorreccionesModal()">×</button>
        </div>
        <div class="modal-body">
            <div id="correccionesContent">
                <!-- Se llena con JS -->
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeCorreccionesModal()">Cerrar</button>
        </div>
    </div>
</div>
