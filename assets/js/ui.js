// assets/js/ui.js

function showLoader(text = "Cargando...") {
    const $el = $("#globalLoader");
    if ($el.length) {
        $el.find(".loader-text").text(text);
        return;
    }
    $("body").append(`
    <div id="globalLoader" class="position-fixed w-100 h-100 d-flex align-items-center justify-content-center" 
         style="top:0; left:0; background:rgba(255,255,255,0.6); z-index:9999;">
      <div class="text-center">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div class="fw-semibold text-primary loader-text">${text}</div>
      </div>
    </div>
  `);
}

function hideLoader() {
    const $el = $("#globalLoader");
    if (!$el.length) return;
    $el.fadeOut(200, function () { $(this).remove(); });
    // Fallback por si algún tema de estilos interrumpe el fade:
    setTimeout(() => { $("#globalLoader").remove(); }, 300);
}


function showToast(message, type = "info") {
    const colorMap = {
        info: "#005bd3",
        success: "#008060",
        danger: "#d82c0d",
        warning: "#f49342",
    };
    const color = colorMap[type] || colorMap.info;

    const toast = $(`
    <div class="position-fixed top-0 end-0 m-3 p-3 rounded shadow text-white"
         style="background:${color}; z-index:99999; min-width:220px;">
      ${message}
    </div>
  `);

    $("body").append(toast);
    setTimeout(() => toast.fadeOut(400, () => toast.remove()), 2500);
}

function showToast2(message, isError = false) {
    // Asume que tienes una función global showToast (ej. usando Polaris Toast)
    // Si no tienes una, usa console.log o un alert temporal.
    if (typeof window.showToast === 'function') {
        window.showToast(message, isError ? 'error' : 'success');
    } else {
        console.log(LOG, isError ? 'ERROR: ' : 'SUCCESS: ', message);
    }
}

// assets/js/ui.js

function showSkeletonTable(selector, rows = 5, cols = 5) {
    const tbody = $(selector).find("tbody");
    tbody.empty();
    for (let i = 0; i < rows; i++) {
        let cells = "";
        for (let j = 0; j < cols; j++) {
            cells += `<td><div class="skeleton-line" style="height:14px;width:80%;"></div></td>`;
        }
        tbody.append(`<tr>${cells}</tr>`);
    }
}

function showToast2(message, type = "info") {
    const colorMap = {
        info: "#005bd3",
        success: "#008060",
        danger: "#d72c0d",
        warning: "#f49342",
    };

    const toast = $(`
    <div class="Polaris-Toast position-fixed top-0 end-0 m-3 p-3 shadow text-white rounded" 
         style="background:${colorMap[type]}; min-width:260px; z-index:99999;">
        ${message}
    </div>
  `);

    $("body").append(toast);
    setTimeout(() => toast.fadeOut(400, () => toast.remove()), 3000);
}

/* Estilos para skeleton (puedes moverlos al CSS si prefieres) */
$("<style>")
    .prop("type", "text/css")
    .html(`
  .skeleton-line {
    display: inline-block;
    background: linear-gradient(90deg, #eee 25%, #f5f5f5 37%, #eee 63%);
    background-size: 400% 100%;
    animation: shimmer 1.4s ease infinite;
    border-radius: 4px;
  }
  @keyframes shimmer {
    0% { background-position: -468px 0; }
    100% { background-position: 468px 0; }
  }
`)
    .appendTo("head");
