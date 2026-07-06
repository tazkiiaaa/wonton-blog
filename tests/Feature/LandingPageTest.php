<?php

test('landing page returns a successful response and contains key text', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Wonton Chili Oil');
    $response->assertSee('Menu');
});

test('landing page displays menus configured in controller', function () {
    $response = $this->get('/');
    $response->assertSee('Wonton Basah Chili Oil (Original)');
    $response->assertSee('Wonton Basah Kuah Sup');
});
