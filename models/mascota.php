<?php

class mascota
{
    private $pdo;

    public $id_mascota;
    public $nombre;
    public $edad;
    public $raza;
    public $tipo_mascota;


    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function listar()
    {
        $sql = "SELECT id_mascota, nombre, edad, raza, id_tipo
            FROM mascota
            ORDER BY id_mascota";

        return $this->pdo->query($sql)->fetchAll();
    }


    public function guardar()
    {
        $sql = "INSERT INTO mascota(nombre, edad, raza, id_tipo)
            VALUES (:nombre, :edad, :raza, :id_tipo)";


        $stmt = $this->pdo->prepare($sql);


        return $stmt->execute([
            ':nombre' => $this->nombre,
            ':edad' => $this->edad,
            ':raza' => $this->raza,
            ':id_tipo' => $this->tipo_mascota
        ]);
    }

    public function buscarporid(int $id_mascota)
    {
        $sql = "SELECT id_mascota, nombre, edad, raza, id_tipo
        FROM mascota
        WHERE id_mascota = :id_mascota";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_mascota' => $id_mascota
        ]);

        return $stmt->fetch();
    }


    public function actualizar()
    {
        $sql = "UPDATE mascota 
                SET nombre = :nombre, 
                    edad = :edad, 
                    raza = :raza, 
                    tipo_mascota = :tipo_mascota 
                WHERE id_mascota = :id_mascota";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_mascota' => $this->id_mascota,
            ':nombre' => $this->nombre,
            ':edad' => $this->edad,
            ':raza' => $this->raza,
            ':tipo_mascota' => $this->tipo_mascota
        ]);
    }

    public function eliminar()
    {
        $sql = "DELETE FROM mascota
                WHERE id_mascota = :id_mascota";

        $stmt = $this->pdo->prepare($sql);


        $stmt->execute([
            ':id_mascota' => $this->id_mascota
        ]);

        return $stmt->rowCount() > 0;
    }
}
