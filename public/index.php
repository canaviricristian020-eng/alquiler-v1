
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/PropertyController.php';   
require_once __DIR__ . '/../app/Controllers/TenantController.php'; 
require_once __DIR__ . '/../app/Controllers/ContractController.php';
require_once __DIR__ . '/../app/Controllers/ChargeController.php';
require_once __DIR__ . '/../app/Controllers/PaymentController.php';
require_once __DIR__ . '/../app/Controllers/DebtController.php';

Auth::start();

$authController = new AuthController($pdo);

$route = $_GET['route'] ?? 'login';

// Rutas del sistema
switch ($route) {

    case 'login':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    
case 'dashboard':
    if (!Auth::check()) {
        header('Location: index.php?route=login');
        exit;
    }

    require __DIR__ . '/../app/Views/layout.php';
    break;

case 'dashboard-content':
    if (!Auth::check()) {
        header('Location: index.php?route=login');
        exit;
    }

    // Total de locales
    $stmt = $pdo->query("
        SELECT COUNT(*) FROM properties
    ");
    $totalProperties = $stmt->fetchColumn();

    // Locales ocupados
    $stmt = $pdo->query("
        SELECT COUNT(*) FROM properties
        WHERE status = 'occupied'
    ");
    $occupiedProperties = $stmt->fetchColumn();

    // Locales disponibles
    $stmt = $pdo->query("
        SELECT COUNT(*) FROM properties
        WHERE status = 'available'
    ");
    $availableProperties = $stmt->fetchColumn();

    // Cobros confirmados del mes actual
    $stmt = $pdo->query("
        SELECT COALESCE(SUM(amount), 0)
        FROM payments
        WHERE status = 'confirmed'
          AND YEAR(payment_date) = YEAR(CURDATE())
          AND MONTH(payment_date) = MONTH(CURDATE())
    ");
    $monthlyCollected = $stmt->fetchColumn();

    require __DIR__ . '/../app/Views/dashboard/home.php';
    break;
    require __DIR__ . '/../app/Views/dashboard/home.php';
    break;
    case 'properties':
        $propertyController = new PropertyController($pdo);
        $propertyController->index();
        break;

    case 'properties-store':
        $propertyController = new PropertyController($pdo);
        $propertyController->store();
        break;

    case 'properties-deactivate':
        $propertyController = new PropertyController($pdo);
        $propertyController->deactivate();
        break;
case 'properties-edit':
    $propertyController = new PropertyController($pdo);
    $propertyController->edit();
    break;

case 'properties-update':
    $propertyController = new PropertyController($pdo);
    $propertyController->update();
    break;

case 'properties-inactive':
    $propertyController = new PropertyController($pdo);
    $propertyController->inactive();
    break;

case 'properties-activate':
    $propertyController = new PropertyController($pdo);
    $propertyController->activate();
    break;


case 'tenants':
    $tenantController = new TenantController($pdo);
    $tenantController->index();
    break;

case 'tenants-store':
    $tenantController = new TenantController($pdo);
    $tenantController->store();
    break;

    default:
        http_response_code(404);
        echo 'Página no encontrada.';
        break;
        case 'tenants-edit':
    $tenantController = new TenantController($pdo);
    $tenantController->edit();
    break;

case 'tenants-update':
    $tenantController = new TenantController($pdo);
    $tenantController->update();
    break;

case 'tenants-deactivate':
    $tenantController = new TenantController($pdo);
    $tenantController->deactivate();
    break;

case 'tenants-inactive':
    $tenantController = new TenantController($pdo);
    $tenantController->inactive();
    break;

case 'tenants-activate':
    $tenantController = new TenantController($pdo);
    $tenantController->activate();
    break;

case 'contracts':
    $contractController = new ContractController($pdo);
    $contractController->index();
    break;

case 'contracts-store':
    $contractController = new ContractController($pdo);
    $contractController->store();
    break;

case 'contracts-finish':
    $contractController = new ContractController($pdo);
    $contractController->finish();
    break;

case 'contracts-cancel':
    $contractController = new ContractController($pdo);
    $contractController->cancel();
    break;
    
case 'charges':
    $chargeController = new ChargeController($pdo);
    $chargeController->index();
    break;

case 'charges-generate':
    $chargeController = new ChargeController($pdo);
    $chargeController->generate();
    break;

case 'payments':
    $paymentController = new PaymentController($pdo);
    $paymentController->index();
    break;

case 'payments-create':
    $paymentController = new PaymentController($pdo);
    $paymentController->create();
    break;

case 'payments-store':
    $paymentController = new PaymentController($pdo);
    $paymentController->store();
    break;
case 'debts':
    $debtController = new DebtController($pdo);
    $debtController->index();
    break;
    case 'reports':
    require_once __DIR__ . '/../app/Controllers/ReportController.php';
    $controller = new ReportController($pdo);
    $controller->index();
    break;
}
