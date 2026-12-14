<?php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

Flight::set('flight.views.path', $config['views_path']);

Flight::register('db', PDO::class, [$config['db_dsn'], $config['db_user'], $config['db_password']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

require __DIR__ . '/../app/config/routes.php';

Flight::start();
