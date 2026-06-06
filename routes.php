<?php
$router->get('/users', function() use ($controller) {
    $controller->index();
})

->get('/users/create', function() use ($controller) {
    $controller->create();
})

->post('/users/store', function() use ($controller) {
    $controller->store();
})

->get('/users/edit', function() use ($controller) {
    $controller->edit();
})

->post('/users/update', function() use ($controller) {
    $controller->update();
})

->get('/users/delete', function() use ($controller) {
    $controller->delete();
});
?>