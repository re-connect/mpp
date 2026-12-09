<?php

namespace App\Tests\Smoke;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * After a form login, Symfony redirects to the "target path" stored in session when access was denied.
 * Calls made by the React client must not be stored there, otherwise users land on raw JSON (e.g. /api/dropdowns).
 */
class LoginRedirectionFunctionalTest extends WebTestCase
{
    private const TARGET_PATH_SESSION_KEY = '_security.main.target_path';

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->ensureKernelShutdown();
        $this->client = self::createClient();
    }

    public function testFrontendApiCallIsNotStoredAsTargetPath(): void
    {
        $this->client->xmlHttpRequest('GET', '/api/dropdowns');

        $this->assertResponseRedirects('/login');
        $this->assertNull($this->client->getRequest()->getSession()->get(self::TARGET_PATH_SESSION_KEY));
    }

    public function testDirectPageAccessIsStillStoredAsTargetPath(): void
    {
        $this->client->request('GET', '/admin');

        $this->assertResponseRedirects('/login');
        $this->assertStringEndsWith('/admin', (string) $this->client->getRequest()->getSession()->get(self::TARGET_PATH_SESSION_KEY));
    }
}
