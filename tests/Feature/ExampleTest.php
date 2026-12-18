<?php

test('the home page redirects to the dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect('/dashboard');
});

test('the maintenance page can be rendered', function () {
    $this->get(route('maintenance'))
        ->assertOk()
        ->assertSee('Pemeliharaan Sistem Terjadwal');
});
