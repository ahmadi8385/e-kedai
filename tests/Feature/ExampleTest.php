<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The app opens on the private staff sign-in page.
     */
    public function test_the_root_route_redirects_to_sign_in(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
