function renderResultados(data, esAutor, idEncuesta) {
    const container = document.getElementById('resultados-container');
    container.innerHTML = '';

    const totalP = document.createElement('p');
    totalP.innerHTML = `<strong>Total de respuestas recibidas:</strong> ${data.total_respuestas}`;
    container.appendChild(totalP);

    if (data.total_respuestas === 0) {
        container.innerHTML += '<p>Aún no hay respuestas para esta encuesta.</p>';
        return;
    }

    Object.entries(data.desglose).forEach(([idPregunta, datosPregunta]) => {
        const preguntaDiv = document.createElement('div');
        preguntaDiv.classList.add('mb-4');

        const h3 = document.createElement('h3');
        h3.textContent = datosPregunta.texto_pregunta;
        preguntaDiv.appendChild(h3);

        const table = document.createElement('table');
        table.classList.add('table', 'table-bordered');

        const thead = document.createElement('thead');
        thead.innerHTML = `
            <tr>
                <th>Respuesta</th>
                <th>Total</th>
                <th>Porcentaje</th>
            </tr>
        `;
        table.appendChild(thead);

        const tbody = document.createElement('tbody');
        const totalPorPregunta = Object.values(datosPregunta.respuestas).reduce((a, b) => a + b, 0);

        Object.entries(datosPregunta.respuestas).forEach(([valorRespuesta, total]) => {
            const porcentaje = totalPorPregunta > 0 ? ((total / totalPorPregunta) * 100).toFixed(2) : 0;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${valorRespuesta}</td>
                <td>${total}</td>
                <td>${porcentaje}%</td>
            `;
            tbody.appendChild(tr);
        });

        table.appendChild(tbody);
        preguntaDiv.appendChild(table);
        container.appendChild(preguntaDiv);
    });

    if (esAutor) {
        const form = document.createElement('form');
        form.action = "encuestas.php?url=encuestas/eliminar";
        form.method = "POST";
        form.onsubmit = () => confirm('¿Seguro que deseas eliminar esta encuesta? Esta acción no se puede deshacer.');

        form.innerHTML = `
            <input type="hidden" name="id_encuesta" value="${idEncuesta}">
            <button type="submit" class="btn btn-danger">Eliminar encuesta</button>
        `;

        container.appendChild(form);
    }
}
