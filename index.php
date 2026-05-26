<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/controllers/AccountsController.php';
require_once __DIR__ . '/controllers/TransactionController.php';
require_once __DIR__ . '/controllers/BalanceController.php';
require_once __DIR__ . '/controllers/BalanceConversionController.php';

$app = AppFactory::create();

// Accounts
$app->get('/accounts', [AccountsController::class, 'index']);
$app->get('/accounts/{account_id:[0-9]+}', [AccountsController::class, 'show']);

// Transactions
$app->get('/accounts/{account_id:[0-9]+}/transactions', [TransactionController::class, 'index']);
$app->get('/accounts/{account_id:[0-9]+}/transactions/{id:[0-9]+}', [TransactionController::class, 'show']);
$app->post('/accounts/{account_id:[0-9]+}/deposits', [TransactionController::class, 'createDeposit']);
$app->post('/accounts/{account_id:[0-9]+}/withdrawals', [TransactionController::class, 'createWithdrawal']);
$app->put('/accounts/{account_id:[0-9]+}/transactions/{id:[0-9]+}', [TransactionController::class, 'update']);
$app->delete('/accounts/{account_id:[0-9]+}/transactions/{id:[0-9]+}', [TransactionController::class, 'delete']);

// Balance
$app->get('/accounts/{account_id:[0-9]+}/balance', [BalanceController::class, 'index']);

// Balance conversion
$app->get('/accounts/{account_id:[0-9]+}/balance/convert/fiat', [BalanceConversionController::class, 'convertToFiat']);
$app->get('/accounts/{account_id:[0-9]+}/balance/convert/crypto', [BalanceConversionController::class, 'convertToCrypto']);

// 404
$app->any('/{routes:.+}', function (Request $request, Response $response) {
    $response->getBody()->write('404 - Not Found');
    return $response->withStatus(404);
});

$app->run();

