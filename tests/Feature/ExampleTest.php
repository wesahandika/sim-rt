<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_login_screen_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
