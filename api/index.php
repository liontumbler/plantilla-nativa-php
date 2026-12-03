
<?php

require_once __DIR__ . '/../controllers/ProductController.php';

// Respuesta JSON
header('Content-Type: application/json; charset=utf-8');

// Permitir solicitudes OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {

    $controller = new ProductController();

    $method = $_SERVER['REQUEST_METHOD'];

    // Obtener la ruta solicitada
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Obtener el directorio donde se encuentra api/index.php
    $scriptDir = str_replace(
        '\\',
        '/',
        dirname($_SERVER['SCRIPT_NAME'])
    );

    // Obtener la carpeta raíz del proyecto
    $basePath = rtrim(dirname($scriptDir), '/');

    // Eliminar la carpeta del proyecto de la URL
    $path = substr($uri, strlen($basePath));

    // Eliminar /api del comienzo
    $path = preg_replace('#^/api#', '', $path);

    // Normalizar la ruta
    $path = '/' . trim($path, '/');

    // Obtener el ID si existe
    $id = null;

    if (preg_match('#^/products/(\d+)/?$#', $path, $matches)) {
        $id = $matches[1];
    }

    // Validar la ruta
    if (!preg_match('#^/products(?:/\d+)?/?$#', $path)) {

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Endpoint no encontrado',
            'path_recibido' => $path
        ]);

        exit;
    }

    switch ($method) {

        // GET /api/products
        // GET /api/products/1
        case 'GET':

            if ($id !== null) {

                $result = $controller->show($id);

                if (!$result) {
                    http_response_code(404);

                    echo json_encode([
                        'success' => false,
                        'message' => 'Producto no encontrado'
                    ]);

                    exit;
                }

            } else {

                $result = $controller->index();

            }

            echo json_encode([
                'success' => true,
                'data' => $result
            ]);

            break;

        // POST /api/products
        case 'POST':

            if ($id !== null) {
                http_response_code(405);

                echo json_encode([
                    'success' => false,
                    'message' => 'Método no permitido'
                ]);

                exit;
            }

            $data = json_decode(file_get_contents('php://input'), true);

            if (!is_array($data)) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'JSON inválido'
                ]);

                exit;
            }

            $result = $controller->store($data);

            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Producto creado correctamente',
                'data' => $result
            ]);

            break;

        // PUT /api/products/1
        case 'PUT':

            if ($id === null) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Debes indicar el ID del producto'
                ]);

                exit;
            }

            $data = json_decode(file_get_contents('php://input'), true);

            if (!is_array($data)) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'JSON inválido'
                ]);

                exit;
            }

            $result = $controller->update($id, $data);

            echo json_encode([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
                'data' => $result
            ]);

            break;

        // DELETE /api/products/1
        case 'DELETE':

            if ($id === null) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Debes indicar el ID del producto'
                ]);

                exit;
            }

            $controller->destroy($id);

            echo json_encode([
                'success' => true,
                'message' => 'Producto eliminado correctamente'
            ]);

            break;

        default:

            header('Allow: GET, POST, PUT, DELETE, OPTIONS');

            http_response_code(405);

            echo json_encode([
                'success' => false,
                'message' => 'Método HTTP no permitido'
            ]);

            break;
    }

} catch (InvalidArgumentException $e) {

    http_response_code(422);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    // echo json_encode([
    //     'success' => false,
    //     'message' => 'Error interno del servidor'
    // ]);

    echo json_encode([
        'success' => false,
        'message' => 'Error interno del servidor',
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);

}
