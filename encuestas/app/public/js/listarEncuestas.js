function renderMisEncuestas(encuestas) {
  const container = document.getElementById('misEncuestas');

  if (!encuestas || encuestas.length === 0) {
    container.innerHTML = `<p>No tienes encuestas creadas aún.</p>`;
    return;
  }

  let html = `
    <style>
      .btn-negro {
        background-color: black;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: background-color 0.3s ease;
      }
      .btn-negro:hover {
        background-color: #333;
        color: #ddd;
      }
      table {
        width: 100%;
        max-width: 700px;
        border-collapse: collapse;
      }
      th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
      }
      th {
        background-color: #f5f5f5;
      }
    </style>
    <table>
      <thead>
        <tr>
          <th>Título</th>
          <th>Creada el</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
  `;

  encuestas.forEach(e => {
    const fecha = new Date(e.created_at);
    const fechaFormateada = fecha.toLocaleDateString('es-ES') + ' ' + fecha.toLocaleTimeString('es-ES', {hour: '2-digit', minute:'2-digit'});
    html += `
      <tr>
        <td>${e.titulo}</td>
        <td>${fechaFormateada}</td>
        <td><a class="btn-negro" href="/encuestas/encuestas.php?url=encuestas/resultadosEncuesta/${e.id}">Ver Resultados</a></td>
      </tr>
    `;
  });

  html += `</tbody></table>`;
  container.innerHTML = html;
}

function renderEncuestasOtros(encuestasOtros) {
  const container = document.getElementById('encuestasOtros');

  if (!encuestasOtros || encuestasOtros.length === 0) {
    container.innerHTML = `<p>No hay encuestas disponibles para responder.</p>`;
    return;
  }

  let html = `
    <style>
      /* Reutiliza las mismas clases para consistencia */
      .btn-negro {
        background-color: black;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: background-color 0.3s ease;
      }
      .btn-negro:hover {
        background-color: #333;
        color: #ddd;
      }
      table {
        width: 100%;
        max-width: 700px;
        border-collapse: collapse;
      }
      th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
      }
      th {
        background-color: #f5f5f5;
      }
    </style>
    <table>
      <thead>
        <tr>
          <th>Título</th>
          <th>Descripción</th>
          <th>Creador</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
  `;

  encuestasOtros.forEach(e => {
    html += `
      <tr>
        <td>${e.titulo}</td>
        <td>${e.descripcion ? e.descripcion.replace(/\n/g, '<br>') : ''}</td>
        <td>${e.creador}</td>
        <td><a class="btn-negro" href="/encuestas/encuestas.php?url=encuestas/responderEncuesta/${e.id}">Responder encuesta</a></td>
      </tr>
    `;
  });

  html += `</tbody></table>`;
  container.innerHTML = html;
}

