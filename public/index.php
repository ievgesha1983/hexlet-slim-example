<?php

require __DIR__ . '/../vendor/autoload.php';

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;

$container = new Container();
$container->set('renderer', function() {
    return new PhpRenderer(__DIR__ . '/../templates');
});

$app = AppFactory::createFromContainer($container);
$app->addErrorMiddleware(true, true, true);

$app->get('/', function ($request, $response) {
    $response->write('Welcome to Slima!');

    return $response;

    // Благодаря пакету slim/http этот же код можно записать короче
    // return $response->write('Welcome to Slim!');
});

$app->get('/users', function ($request, $response) {
    return $response->write('GET Users');
});

$app->get('/users/{id}', function ($request, $response, array $args) {
    $params = ['id' => $args['id'], 'nickname' => 'user-' . $args['id']];
    return $this->get('renderer')->render($response, 'users/show.phtml', $params);
});

$app->post('/users' , function ($request, $response) {
    $response->getBody()->write('Ghbdtn!');
    return $response->withStatus(302);
});

$app->get('/courses/{id}', function ($request, $response, array $args) {
    $courseId = $args['id'];
    return $response->write('GET Course id: ' . $courseId);
});

$courses = [
    ['id' => 1, 'name' => 'Course 1'],
    ['id' => 2, 'name' => 'Course 2'],
];

$app->get('/courses', function ($request, $response) use ($courses) {
    $params = [
        'courses' => $courses
    ];

    return $this->get('renderer')->render($response, 'courses/index.phtml', $params);
});

$app->run();
