<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * DEPLOYMENT.md: post-deploy smoke tests and the e2e web server wait on /up.
 */
class HealthCheckTest extends TestCase
{
    public function test_health_endpoint_responds_without_authentication(): void
    {
        $this->get('/up')->assertOk();
    }
}
