<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

$todos = [];

$app->get('/api/todos', function (Request $request, Response $response) use (&$todos) {
    $response->getBody()->write(json_encode($todos));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/api/todos', function (Request $request, Response $response) use (&$todos) {
    $data = $request->getParsedBody();
    $todo = [
        'id' => uniqid(),
        'title' => $data['title'] ?? '',
        'completed' => false
    ];
    $todos[] = $todo;
    $response->getBody()->write(json_encode($todo));
    return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
});

$app->put('/api/todos/{id}', function (Request $request, Response $response, $args) use (&$todos) {
    $id = $args['id'];
    $data = $request->getParsedBody();
    foreach ($todos as &$todo) {
        if ($todo['id'] === $id) {
            $todo['completed'] = $data['completed'] ?? $todo['completed'];
        }
    }
    $response->getBody()->write(json_encode($todos));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->delete('/api/todos/{id}', function (Request $request, Response $response, $args) use (&$todos) {
    $id = $args['id'];
    global $todos;
    $todos = array_filter($todos, fn($t) => $t['id'] !== $id);
    return $response->withStatus(204);
});
