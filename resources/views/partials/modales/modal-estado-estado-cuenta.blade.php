{{-- =========================================================
     Partial: modal-estado-estado-cuenta.blade.php
     Uso: @include('partials.modales.modal-estado-estado-cuenta')
     ========================================================= --}}
<div class="modal" id="statusModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Actualizar Estado</h3>
            <button class="modal-close" onclick="closeStatusModal()">×</button>
        </div>
        <form id="statusForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="modal-body">
                <div class="form-group">
                    <label for="modalEstado">Nuevo Estado</label>
                    <select name="estado" id="modalEstado" class="form-control" required>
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
                    <label for="modalObservaciones">Observaciones (Opcional)</label>
                    <textarea name="observaciones" id="modalObservaciones" class="form-control"
                        placeholder="Añadir notas o motivos..."></textarea>
                </div>
                <div class="form-group">
                    <label for="modalArchivo">Adjuntar Archivo (PDF, opcional)</label>
                    <input type="file" name="archivo_adjunto" id="modalArchivo" class="form-control" accept="application/pdf">
                    <p class="text-muted" style="font-size:0.8rem;margin-top:5px;">Para estados de cuenta generados o comprobantes.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
