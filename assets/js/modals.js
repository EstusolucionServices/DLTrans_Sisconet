// assets/js/modals.js


/**
 * Muestra un modal con contenido dinámico (sin botones de confirmación).
 * @param {string} title Título del modal.
 * @param {string} content Contenido HTML a mostrar.
 */
function showContentModal({ title = "Información", content = "" }) {
    const modalId = "dynamicContentModal";
    if ($(`#${modalId}`).length) $(`#${modalId}`).remove(); // Eliminar si ya existe

    const modal = $(`
        <div class="modal fade" id="${modalId}" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow border-0">
              <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">${title}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">${content}</div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
    `);

    $("body").append(modal);
    const bsModal = new bootstrap.Modal(`#${modalId}`);
    bsModal.show();
}

function showConfirmModal({ title = "Confirmar", message = "¿Estás seguro?", onConfirm = null }) {
    const modalId = "dynamicConfirmModal";
    if ($(`#${modalId}`).length) $(`#${modalId}`).remove();

    const modal = $(`
    <div class="modal fade" id="${modalId}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow border-0">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">${title}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">${message}</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button id="confirmActionBtn" type="button" class="btn btn-primary">Confirmar</button>
          </div>
        </div>
      </div>
    </div>
  `);

    $("body").append(modal);
    const bsModal = new bootstrap.Modal(`#${modalId}`);
    bsModal.show();

    $(document).on("click", "#confirmActionBtn", function () {
        bsModal.hide();
        if (typeof onConfirm === "function") onConfirm();
    });
}
