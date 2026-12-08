<?php

use App\Filters\PermissionFilter;
use App\Filters\RoleFilter;
use App\Controllers\Backend\RolePermissionController;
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

        config('Encryption')->key = 'unit-test-permission-encryption-key';
        helper('auth');
        session()->set([
            'role_slug'   => 'user',
            'permissions' => [encrypt_permission('aspirasi.view')],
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

    public function testPermissionIsEncryptedInSessionAndStillAuthorized(): void
    {
        $encryptedPermission = session('permissions')[0];

        $this->assertNotSame('aspirasi.view', $encryptedPermission);
        $this->assertSame('aspirasi.view', decrypt_permission($encryptedPermission));
        $this->assertTrue(has_permission('aspirasi.view'));
    }

    public function testRecruitmentApplicantPermissionsAreSeparateAndAvailableToRoleSettings(): void
    {
        $printPermission = 'rekrutmen.applications.print';
        $deletePermission = 'rekrutmen.applications.delete';
        session()->set('permissions', [encrypt_permission($printPermission)]);

        $this->assertTrue(has_permission($printPermission));
        $this->assertFalse(has_permission($deletePermission));
        $this->assertArrayHasKey($printPermission, RolePermissionController::PERMISSIONS);
        $this->assertArrayHasKey($deletePermission, RolePermissionController::PERMISSIONS);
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
