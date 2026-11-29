<?php

use App\Filters\PermissionFilter;
use App\Filters\RoleFilter;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PermissionFilterTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        session()->set([
            'role_slug'   => 'user',
            'permissions' => ['aspirasi.view'],
        ]);
    }

    protected function tearDown(): void
    {
        session()->remove(['role_slug', 'permissions']);

        parent::tearDown();
    }

    public function testAllowsAnAssignedRolePermission(): void
    {
        $request = $this->createMock(RequestInterface::class);

        $result = (new PermissionFilter())->before($request, ['aspirasi.view']);

        $this->assertNull($result);
    }

    public function testReturns403WhenPermissionIsNotAssigned(): void
    {
        $request = $this->createMock(IncomingRequest::class);
        $request->method('isAJAX')->willReturn(false);

        $response = (new PermissionFilter())->before($request, ['aspirasi.manage']);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringContainsString('ERROR 403', $response->getBody());
    }

    public function testReturns403WhenRoleIsNotAllowed(): void
    {
        $request = $this->createMock(IncomingRequest::class);
        $request->method('isAJAX')->willReturn(false);

        $response = (new RoleFilter())->before($request, ['super-admin']);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringContainsString('ERROR 403', $response->getBody());
    }
}
