function agregarPregunta() {
  const cont = document.getElementById('preguntas-container');
  const input = document.createElement('input');
  input.type = 'text';
  input.name = 'preguntas[]';
  input.placeholder = 'Escribe una pregunta';
  input.required = true;
  cont.appendChild(document.createElement('br'));
  cont.appendChild(input);
}
