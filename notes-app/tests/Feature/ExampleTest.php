<?php

it('shows the home page with the application name', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Notes App');
});
