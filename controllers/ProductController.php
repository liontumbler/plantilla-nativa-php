<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    // Listar
    public function index()
    {
        return $this->product->getAll();
    }

    // Consultar
    public function show($id)
    {
        return $this->product->getById($id);
    }

    // Validar información
    private function validate($data)
    {
        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $precio = $data['precio'] ?? null;
        $activo = $data['activo'] ?? null;

        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre es obligatorio');
        }

        if (mb_strlen($nombre) > 255) {
            throw new InvalidArgumentException('El nombre no puede superar 255 caracteres');
        }

        if (!is_numeric($precio) || !is_finite((float) $precio) || $precio < 0) {
            throw new InvalidArgumentException('El precio debe ser un número válido mayor o igual a cero');
        }

        if (!is_bool($activo) && !in_array($activo, [0, 1, '0', '1'], true)) {
            throw new InvalidArgumentException('El estado activo debe ser verdadero o falso');
        }

        return [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'activo' => (bool) $activo ? 1 : 0
        ];
    }

    // Crear
    public function store($data)
    {
        $data = $this->validate($data);

        return $this->product->create($data);
    }

    // Actualizar
    public function update($id, $data)
    {
        if (!$this->show($id)) {
            throw new InvalidArgumentException('Producto no encontrado');
        }

        $data = $this->validate($data);

        return $this->product->update($id, $data);
    }

    // Eliminar
    public function destroy($id)
    {
        if (!$this->show($id)) {
            throw new InvalidArgumentException('Producto no encontrado');
        }

        return $this->product->delete($id);
    }
}