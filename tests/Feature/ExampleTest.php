<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $compiledPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'peminjaman-views-' . uniqid('', true);

        if (! is_dir($compiledPath)) {
            mkdir($compiledPath, 0777, true);
        }

        config(['view.compiled' => $compiledPath]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
