<?php

test('the root url redirects to the registration form', function () {
    $response = $this->get('/');

    $response->assertRedirectToRoute('students.create');
});
