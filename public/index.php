<?php
require_once __DIR__ . '/../config/db.php';

session_start();
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_me'])) {
    $token = $_COOKIE['remember_me'];
    $hashed = hash('sha256', $token);

    $stmt = $db->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt->bind_param("s", $hashed);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role_name']
        ];
    }
}

$basePath = '/individual_pj/public';
if (strpos($_SERVER['REQUEST_URI'], $basePath) === 0) {
    $requestUri = substr($_SERVER['REQUEST_URI'], strlen($basePath));
}

$uri = trim(parse_url($requestUri, PHP_URL_PATH), '/');

if ($uri === '') {
    header('Location: /individual_pj/public/shop/home/index');
    exit;
}

/* if (preg_match('/\.(png|jpg|jpeg|gif|svg|webp)$/', $uri)) {
    return false;
} */

$segments = $uri === '' ? [] : explode('/', $uri);
$module = $segments[0] ?? 'Shop';
$page = $segments[1] ?? 'Home';
$action = $segments[2] ?? 'index';
$param = $segments[3] ?? null;

function render($viewPath, $data = [], $debug = false)
{
    extract($data);

    // Show debug info if requested
    if ($debug) {
        echo '<pre style="background:#eee;color:#333;padding:10px;">';
        foreach ($data as $key => $value) {
            echo "$key = ";
            var_dump($value);
            echo "\n";
        }
        echo '</pre>';
    }

    include __DIR__ . '/../resources/layouts/header.php';
    include $viewPath;
    include __DIR__ . '/../resources/layouts/footer.php';
}

$controllerName = ucfirst($module) . ucfirst($page) . 'Controller';
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

#print_r($controllerFile . "\n");

if (!file_exists($controllerFile)) {
    http_response_code(404);
    exit("Controller not foundddd");
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    exit("Action not found");
}

$result = $controller->$action($param);

if (is_string($result)) {
    echo $result;
} else if (is_array($result)) {
    header('Content-Type: application/json');
    echo json_encode($result);
}
// If the action does not return anything, assume it has handled the response itself