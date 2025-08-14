<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Encuesta.php';




class EncuestasController
{
    private $model;

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: encuestas/encuestas.php?url=auth/login');
            exit;
        }
        $this->model = new Encuesta($_SESSION['user_id']);
    }

    public function index()
    {
        header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
        exit;
    }

    public function propiasEncuestas()
    {
        $encuestas = $this->model->listarEncuestasPropias();
        $encuestasOtros = $this->model->listarEncuestasOtros();
        require __DIR__ . '/../views/encuestas/listaPropia.php';
    }

    public function crearEncuesta()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $preguntas = $_POST['preguntas'] ?? [];

            if (empty(trim($titulo))) {
                $error = "El título es obligatorio.";
                require __DIR__ . '/../views/encuestas/crearEncuesta.php';
                return;
            }
            if (count($preguntas) === 0) {
                $error = "Debe agregar al menos una pregunta.";
                require __DIR__ . '/../views/encuestas/crearEncuesta.php';
                return;
            }

            $exito = $this->model->crearEncuesta($titulo, $descripcion, $preguntas);
            if ($exito) {
                header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
                exit;
            } else {
                $error = "Error al crear la encuesta.";
                require __DIR__ . '/../views/encuestas/crearEncuesta.php';
            }
        } else {
            require __DIR__ . '/../views/encuestas/crearEncuesta.php';
        }
    }

    public function resultadosEncuesta($idEncuesta = null)
    {
        if (!$idEncuesta || !is_numeric($idEncuesta)) {
            header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
            exit;
        }

        try {
            $resultados = $this->model->obtenerResultados((int)$idEncuesta);
            $esAutor = $this->model->esAutorEncuesta((int)$idEncuesta);
            require __DIR__ . '/../views/encuestas/resultados.php';
        } catch (Exception $e) {
            $error = $e->getMessage();
            require __DIR__ . '/../views/error.php';
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idEncuesta = $_POST['id_encuesta'] ?? null;
            if (!$idEncuesta || !is_numeric($idEncuesta)) {
                header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
                exit;
            }

            $exito = $this->model->eliminarEncuesta((int)$idEncuesta);
            if ($exito) {
                $_SESSION['mensaje'] = "Encuesta eliminada correctamente.";
            } else {
                $_SESSION['error'] = "No se pudo eliminar la encuesta (puede tener respuestas o no ser tuya).";
            }
            header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
            exit;
        }
    }

    public function responderEncuesta($idEncuesta = null)
    {
        if (!$idEncuesta || !is_numeric($idEncuesta)) {
            header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $respuestas = $_POST['respuestas'] ?? [];

            if (count($respuestas) === 0) {
                $error = "Debe responder todas las preguntas.";
                $preguntas = $this->model->obtenerPreguntas((int)$idEncuesta);
                require __DIR__ . '/../views/encuestas/responderEncuesta.php';
                return;
            }

            $exito = $this->model->responderEncuesta((int)$idEncuesta, $respuestas);
            if ($exito) {
                $_SESSION['mensaje'] = "Gracias por responder la encuesta.";
                header('Location: encuestas/encuestas.php?url=encuestas/propiasEncuestas');
                exit;
            } else {
                $error = "Error al guardar sus respuestas o ya ha respondido esta encuesta.";
                $preguntas = $this->model->obtenerPreguntas((int)$idEncuesta);
                require __DIR__ . '/../views/encuestas/responderEncuesta.php';
                return;
            }
        } else {
            $preguntas = $this->model->obtenerPreguntas((int)$idEncuesta);
            require __DIR__ . '/../views/encuestas/responderEncuesta.php';
        }
    }
}
