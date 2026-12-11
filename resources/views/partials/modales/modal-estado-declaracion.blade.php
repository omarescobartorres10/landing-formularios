{{-- =========================================================
     Partial: modal-estado-declaracion.blade.php
     Uso: @include('partials.modales.modal-estado-declaracion')
     ========================================================= --}}
<div id="statusModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Actualizar Estado #<span id="statusId"></span></h3>
            <button class="modal-close" onclick="closeStatusModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="statusForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="estadoSelect">Nuevo Estado</label>
                    <select name="estado" id="estadoSelect" class="form-control" required onchange="toggleArchivoField()">
                        <option value="pendiente">Pendiente</option>
                        <option value="en_revision">En Revisión</option>
                        <option value="fiscalizacion">Fiscalización</option>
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

                <div class="form-group" id="archivoField" style="display: none;">
                    <label for="archivo_adjunto">Adjuntar Archivo (PDF)
                        <span style="font-weight:normal;font-size:0.8em;color:var(--text-secondary);">— Opcional para Recibos/Resoluciones</span>
                    </label>
                    <input type="file" name="archivo_adjunto" id="archivo_adjunto" class="form-control" accept="application/pdf">
                    <p class="text-muted" style="font-size:0.8rem;margin-top:5px;">Máximo 5MB.</p>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones / Motivo</label>
                    <textarea name="observaciones" id="observaciones" class="form-control"
                        placeholder="Especifique detalles, correcciones necesarias o motivos..."></textarea>
                </div>

                <div class="modal-footer" style="padding:0;border:none;">
                    <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
