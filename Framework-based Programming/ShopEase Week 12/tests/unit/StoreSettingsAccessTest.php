<?php

use App\Filters\AuthFilter;
use App\Libraries\Autentikasi;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

/**
 * @internal
 */
final class StoreSettingsAccessTest extends CIUnitTestCase
{
    public function testAdminCanPassTheAdminAccessFilter(): void
    {
        $auth = $this->createMock(Autentikasi::class);
        $auth->method('user')->willReturn(['role' => 'admin']);
        Services::injectMock('autentikasi', $auth);

        $response = (new AuthFilter())->before(service('request'), ['admin']);

        $this->assertNull($response);
    }

    public function testCustomerIsDeniedByTheAdminAccessFilter(): void
    {
        $auth = $this->createMock(Autentikasi::class);
        $auth->method('user')->willReturn(['role' => 'customer']);
        Services::injectMock('autentikasi', $auth);

        $response = (new AuthFilter())->before(service('request'), ['admin']);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame(
            '403 - Anda tidak memiliki akses ke halaman ini.',
            $response->getBody()
        );
    }

    public function testOperatorCanPassTheWarehouseAccessFilter(): void
    {
        $auth = $this->createMock(Autentikasi::class);
        $auth->method('user')->willReturn(['role' => 'operator']);
        Services::injectMock('autentikasi', $auth);

        $response = (new AuthFilter())->before(service('request'), ['operator', 'admin']);

        $this->assertNull($response);
    }

    public function testCustomerIsDeniedByTheWarehouseAccessFilter(): void
    {
        $auth = $this->createMock(Autentikasi::class);
        $auth->method('user')->willReturn(['role' => 'customer']);
        Services::injectMock('autentikasi', $auth);

        $response = (new AuthFilter())->before(service('request'), ['operator', 'admin']);

        $this->assertSame(403, $response->getStatusCode());
    }
}
