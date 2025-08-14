<?php include 'app/views/layouts/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel de Encuestas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h1 class="mb-4">Panel de Encuestas</h1>

  <section class="mb-4">
    <h2>Crear nueva encuesta</h2>
    <a href="/encuestas/encuestas.php?url=encuestas/crearEncuesta" class="btn btn-primary">Crear Encuesta</a>
  </section>

  <hr>

  <section class="mb-4">
    <h2>Mis Encuestas</h2>
    <div id="misEncuestas" class="list-group"></div>
  </section>

  <hr>

  <section>
    <h2>Encuestas disponibles para responder</h2>
    <div id="encuestasOtros" class="list-group"></div>
  </section>
</div>

<script>
  const encuestas = <?php echo json_encode($encuestas, JSON_UNESCAPED_UNICODE); ?>;
  const encuestasOtros = <?php echo json_encode($encuestasOtros, JSON_UNESCAPED_UNICODE); ?>;
</script>

<script src="/../encuestas/app/public/js/listarEncuestas.js"></script>
<script>
  renderMisEncuestas(encuestas);
  renderEncuestasOtros(encuestasOtros);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'app/views/layouts/footer.php'; ?>

