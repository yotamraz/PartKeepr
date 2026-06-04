<?php
use Symfony\Component\HttpFoundation\Request;

$loader = require __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../app/AppKernel.php';

if (!file_exists(__DIR__.'/../app/config/parameters.php')) {
    echo 'Unable to load parameters.php - please run setup to generate a parameters.php file.';
    exit;
}
$kernel = new AppKernel('prod', false);
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
