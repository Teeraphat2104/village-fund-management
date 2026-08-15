<?php

test('the application shows welcome page when not authenticated', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('กองทุนหมู่บ้าน');
});
