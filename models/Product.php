<?php

require_once __DIR__ . '/../config/database.php';

class Product
{
    private $conn;
    private $table = 'products';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Listar productos
    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Consultar producto por ID
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch() ?: null;
    }

    // Crear producto
    public function create($data)
    {
        if ($this->conn->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql') {

            $sql = "INSERT INTO {$this->table}
                    (nombre, descripcion, precio, activo)
                    VALUES (:nombre, :descripcion, :precio, :activo)
                    RETURNING id";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'],
                ':precio' => $data['precio'],
                ':activo' => $data['activo']
            ]);

            $id = $stmt->fetchColumn();

        } else {

            $sql = "INSERT INTO {$this->table}
                    (nombre, descripcion, precio, activo)
                    VALUES (:nombre, :descripcion, :precio, :activo)";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'],
                ':precio' => $data['precio'],
                ':activo' => $data['activo']
            ]);

            $id = $this->conn->lastInsertId();
        }

        return $this->getById($id);
    }

    // Actualizar producto
    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    activo = :activo
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id,
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':precio' => $data['precio'],
            ':activo' => $data['activo']
        ]);

        return $this->getById($id);
    }

    // Eliminar producto
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}