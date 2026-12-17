<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_returns_plain_text_ok_without_touching_the_database(): void
    {
        config()->set('database.default', 'no-configurada');

        $response = $this->get('/health');

        $response->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSeeText('OK');
    }
}
