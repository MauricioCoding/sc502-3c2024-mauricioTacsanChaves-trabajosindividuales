document.addEventListener('DOMContentLoaded', () => {
  const preguntas = [];
  document.querySelectorAll('#preguntasData .pregunta').forEach(elem => {
    preguntas.push({
      id: elem.dataset.id,
      texto_pregunta: elem.dataset.texto
    });
  });

  const container = document.getElementById('preguntasContainer');

  preguntas.forEach(pregunta => {
    const divPregunta = document.createElement('div');
    divPregunta.className = 'mb-3 p-3 border rounded';

    const label = document.createElement('label');
    label.className = 'form-label fw-bold';
    label.textContent = pregunta.texto_pregunta;
    divPregunta.appendChild(label);

    const radiosDiv = document.createElement('div');
    radiosDiv.className = 'mt-2';

    for (let i = 1; i <= 5; i++) {
      const radioWrapper = document.createElement('div');
      radioWrapper.className = 'form-check form-check-inline';

      const input = document.createElement('input');
      input.className = 'form-check-input';
      input.type = 'radio';
      input.name = `respuestas[${pregunta.id}]`;
      input.id = `pregunta${pregunta.id}_${i}`;
      input.value = i;
      input.required = true;

      const labelRadio = document.createElement('label');
      labelRadio.className = 'form-check-label';
      labelRadio.htmlFor = input.id;
      labelRadio.textContent = i;

      radioWrapper.appendChild(input);
      radioWrapper.appendChild(labelRadio);
      radiosDiv.appendChild(radioWrapper);
    }

    divPregunta.appendChild(radiosDiv);
    container.appendChild(divPregunta);
  });
});
