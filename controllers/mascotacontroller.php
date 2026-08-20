<?php

class mascotacontroller
{

    private $model;


    public function __construct(mascota $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $mascotas = $this->model->listar();

        require_once __DIR__ . '/../views/mascotas/index.php';
    }


    public function crear()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT);
            $raza = trim($_POST['raza'] ?? '');
            $tipo_mascota = trim($_POST['tipo_mascota'] ?? '');

            if (
                $edad === false || $edad === null || $edad <= 0
                || $nombre === '' || $raza === '' || $tipo_mascota === ''
            ) {

                $error = 'Todos los campos son obligatorios.';


                require __DIR__ . '/../views/mascotas/crear.php';
                return; 
            }

            try {

                $this->model->nombre =  $nombre;
                $this->model->edad = (int) $edad;
                $this->model->raza =  $raza;
                $this->model->tipo_mascota =  $tipo_mascota;

                if ($this->model->guardar()) {
                    header('location: index.php?ok=1');
                    exit;
                }


                $error = 'no se pudo guardar la mascota';
                require_once __DIR__ . '/../views/mascotas/crear.php';
            } catch (PDOException $e) {
                $error = ' error al guardar. ';
                require_once __DIR__ . '/../views/mascotas/crear.php';
            }

            return;
        }

        require __DIR__ . '/../views/mascotas/crear.php';
    }



    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        }


        if ($id === false || $id === null) {
            header('location: index.php?error=1');
        }


        $id = (int) $id;
        $mascotas = $this->model->buscarporid($id);

        if (!$mascotas) {
            header('Location: index.php?error=1');
            exit;
        }



        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $nombre = trim($_POST['nombres'] ?? '');
            $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT);
            $raza = trim($_POST['raza'] ?? '');
            $tipo_mascota = trim($_POST['tipo_mascota'] ?? '');

            if (
                $id === false || $id === null || $id <= 0 ||
                $nombre === '' ||
                $edad === false || $edad === null || $edad <= 0 ||
                $raza === '' ||
                $tipo_mascota === ''

            ) {
                $error = 'Todos los campos son obligatorios.';

                require __DIR__ . '/../views/mascotas/editar.php';
                return;
            }

            try {
                $this->model->id_mascota = $id;
                $this->model->nombre = $nombre;
                $this->model->edad = $edad;
                $this->model->raza = $raza;
                $this->model->tipo_mascota = $tipo_mascota;

                if ($this->model->actualizar()) {
                    header('Location: index.php?ok=1');
                    exit;
                }

                $error = 'No se pudo actualizar el mascotas.';
                require __DIR__ . '/../views/mascotas/editar.php';
            } catch (PDOException $e) {
                $error = 'Error al actualizar el mascotas.';
                require __DIR__ . '/../views/mascotas/editar.php';
            }

            return;
        }

        require __DIR__ . '/../views/mascotas/editar.php';
    }



    public function eliminar()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('location: index.php');
            exit;
        }


        $id_mascota = filter_input(INPUT_POST, 'id_mascota', FILTER_VALIDATE_INT);

        if ($id_mascota === false || $id_mascota === null) {
            header('location: index.php?error=1');
            exit;
        }


        try {
            // Asigna el ID al modelo
            $this->model->id_mascota = (int) $id_mascota;

            if ($this->model->eliminar()) {
                header('location: index.php?ok=1'); // Borrado exitoso
            } else {
                header('location: index.php?error=1'); // Error al borrar
            }

            exit;
        } catch (PDOException $e) {
            header('location: index.php?error=1');
            exit;
        }
    }
}
