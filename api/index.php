<?php
// Añade esto para depuración

/**
 * API Principal - Nova Entregas
 * 
 * Punto de entrada para la API RESTful
 */

// Habilitar CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Si es una solicitud OPTIONS, terminar aquí (pre-flight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Incluir archivos de configuración
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Incluir el autoloader
require_once __DIR__ . '/autoload.php';

// Obtener la ruta solicitada
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);

// Eliminar elementos vacíos y ajustar según la estructura de la URL
$uri = array_values(array_filter($uri));

// Determinar el controlador y la acción basado en la estructura real de la URL
$appIndex = array_search('app-nova-entregas', $uri);
$apiIndex = array_search('api', $uri);

if ($apiIndex !== false && isset($uri[$apiIndex + 1])) {
    $controller = $uri[$apiIndex + 1];
    $action = isset($uri[$apiIndex + 2]) ? $uri[$apiIndex + 2] : '';
    $id = isset($uri[$apiIndex + 3]) ? $uri[$apiIndex + 3] : null;
} else {
    $controller = '';
    $action = '';
    $id = null;
}

// Para depuración
// echo "Controller: $controller, Action: $action, ID: $id"; exit;

// Inicializar la respuesta
$response = [
    'status' => 'error',
    'message' => 'Endpoint no encontrado',
    'data' => null
];

// Enrutar la solicitud al controlador apropiado
try {
    // Rutas públicas (no requieren autenticación)
    if ($controller === 'auth' || $controller === 'entregas' || $controller === 'orders') {
        if ($controller === 'auth') {
            require_once __DIR__ . '/controllers/AuthController.php';
            $authController = new AuthController();
            
            switch ($action) {
                case 'login':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $authController->login();
                    }
                    break;
                
                case 'register':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $authController->register();
                    }
                    break;
                
                case 'forgot-password':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $authController->forgotPassword();
                    }
                    break;
                
                case 'reset-password':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $authController->resetPassword();
                    }
                    break;
                
                case 'verify':
                    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                        $response = $authController->verify();
                    }
                    break;
            }
        } else if ($controller === 'entregas' || $controller === 'orders') {
            require_once __DIR__ . '/controllers/OrderController.php';
            $orderController = new OrderController();
            
            switch ($action) {
                case '':
                    echo 'entregas';
                    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                        $response = $orderController->getAll();
                    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $orderController->create();
                    }
                    break;
                    
                case 'upload-photo':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $orderController->uploadPhoto();
                    }
                    break;
                    
                default:
                    if (is_numeric($action)) {
                        $id = $action;
                        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                            $response = $orderController->getById($id);
                        } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
                            $response = $orderController->update($id);
                        } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                            $response = $orderController->delete($id);
                        }
                    }
                    break;
            }
        }
    } 
    // Rutas protegidas (requieren autenticación)
    else {
        require_once __DIR__ . '/utils/AuthMiddleware.php';
        $user = AuthMiddleware::isAuthenticated();
        
        if (!$user) {
            $response = [
                'status' => 'error',
                'message' => 'No autorizado. Inicie sesión para acceder.',
                'data' => null
            ];
            http_response_code(401);
        } else {
            switch ($controller) {
                case 'orders':
                case 'entregas':
                    require_once __DIR__ . '/controllers/OrderController.php';
                    $orderController = new OrderController();
                    
                    switch ($action) {
                        case '':
                            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                                $response = $orderController->getAll();
                            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                $response = $orderController->create();
                            }
                            break;
                            
                        case 'upload-photo':
                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                $response = $orderController->uploadPhoto();
                            }
                            break;
                            
                        default:
                            if (is_numeric($action)) {
                                $id = $action;
                                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                                    $response = $orderController->getById($id);
                                } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
                                    $response = $orderController->update($id);
                                } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                                    $response = $orderController->delete($id);
                                }
                            }
                            break;
                    }
                    break;
                    
                case 'clients':
                case 'clientes':
                    // require_once __DIR__ . '/controllers/ClientController.php';
                    // $clientController = new ClientController();
                    
                    // switch ($action) {
                    //     case '':
                    //         if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    //             $response = $clientController->getAll();
                    //         } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    //             $response = $clientController->create();
                    //         }
                    //         break;
                            
                    //     default:
                    //         if (is_numeric($action)) {
                    //             $id = $action;
                    //             if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    //                 $response = $clientController->getById($id);
                    //             } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
                    //                 $response = $clientController->update($id);
                    //             } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                    //                 $response = $clientController->delete($id);
                    //             }
                    //         }
                    //         break;
                    // }
                    // break;
                    
                case 'auth':
                    require_once __DIR__ . '/controllers/AuthController.php';
                    $authController = new AuthController();
                    
                    if ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
                        $response = $authController->logout();
                    }
                    break;
            }
        }
    }
    // Añadir la ruta para cambiar contraseña
    if ($controller === 'auth' && $action === 'change-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        $response = $authController->changePassword();
    }
} catch (Exception $e) {
    $response = [
        'status' => 'error',
        'message' => $e->getMessage(),
        'data' => null
    ];
}

// Enviar la respuesta
echo json_encode($response);
exit;

// Solución alternativa más simple
if (strpos($_SERVER['REQUEST_URI'], '/app-nova-entregas/api/entregas') !== false) {
    require_once __DIR__ . '/controllers/OrderController.php';
    $orderController = new OrderController();
    $response = $orderController->getAll();
    echo json_encode($response);
    exit;
}