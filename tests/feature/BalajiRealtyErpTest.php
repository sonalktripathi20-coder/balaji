<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class BalajiRealtyErpTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = true;
    protected $seed        = 'App\Database\Seeds\BalajiRealtySeeder';
    protected $seedOnce    = true;
    protected $refresh     = false;
    protected $namespace   = 'App';

    private function loginAs(string $email, string $password = 'Balaji@2026'): array
    {
        $session = service('session');
        $session->remove(['auth_user', 'auth_permissions', 'last_activity_ts']);

        $loginGet = $this->get('login');
        $loginGet->assertOK();
        $csrfName = csrf_token();
        $csrfVal  = csrf_hash();

        $res = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post('login', [
                $csrfName  => $csrfVal,
                'email'    => $email,
                'password' => $password,
            ]);
        $this->assertSame(200, $res->response()->getStatusCode(), "POST login failed for {$email}: " . $res->getJSON());
        $json = json_decode($res->getJSON(), true);
        $this->assertSame('success', $json['status'] ?? null, "Login failed for {$email}");
        $this->withHeaders([]);
        return [
            'json'    => $json,
            'session' => [
                'auth_user'        => $session->get('auth_user'),
                'auth_permissions' => $session->get('auth_permissions'),
                'last_activity_ts' => $session->get('last_activity_ts'),
            ],
        ];
    }

    public function testUnauthenticatedProtection(): void
    {
        $res = $this->get('admin/dashboard');
        $res->assertRedirect();
        $this->assertStringContainsString('/login', $res->getRedirectUrl());

        $ajax = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])->get('api/properties');
        $ajax->assertStatus(401);
    }

    public function testFourDashboardsAndSelfServicePortalIsolation(): void
    {
        $cases = [
            ['admin@balajirealty.com', '/admin/dashboard', null],
            ['staff@balajirealty.com', '/staff/dashboard', 'admin/settings'],
            ['telecaller@balajirealty.com', '/staff/dashboard', 'masters'],
            ['operations@balajirealty.com', '/operations/dashboard', 'admin/users'],
            ['partner@balajirealty.com', '/partner/dashboard', 'invoices'],
            ['owner@balajirealty.com', '/portal', 'leads'],
            ['tenant@balajirealty.com', '/portal', 'customers'],
        ];

        foreach ($cases as [$email, $expectedDash, $forbiddenUri]) {
            $loginData = $this->loginAs($email);
            $json = $loginData['json'];
            $sess = $loginData['session'];
            $this->assertStringContainsString($expectedDash, $json['data']['redirect'] ?? '');

            $dashRes = $this->withSession($sess)->get(ltrim($expectedDash, '/'));
            $this->assertSame(200, $dashRes->response()->getStatusCode(), "Dashboard {$expectedDash} failed for {$email}");

            if ($forbiddenUri !== null) {
                $forbRes = $this->withSession($sess)->get($forbiddenUri);
                $forbRes->assertStatus(403);
            }
        }
    }

    public function testDynamicSuperAdminUserPermissionsControl(): void
    {
        $db = \Config\Database::connect('tests');
        $staffUser = $db->table('users')->where('email', 'staff@balajirealty.com')->get()->getRowArray();
        $invViewPerm = $db->table('permissions')->where('slug', 'invoices.view')->get()->getRowArray();
        $staffRolePerms = array_column($db->table('role_permissions')->where('role_id', $staffUser['role_id'])->get()->getResultArray(), 'permission_id');

        // 1. Initially Staff cannot access /invoices (403)
        $staffSess = $this->loginAs('staff@balajirealty.com')['session'];
        $this->withSession($staffSess)->get('invoices')->assertStatus(403);
        $this->withSession($staffSess)->get('staff/telecalling')->assertStatus(403);

        // 2. Telecaller-role Staff CAN access /staff/telecalling
        $teleSess = $this->loginAs('telecaller@balajirealty.com')['session'];
        $this->withSession($teleSess)->get('staff/telecalling')->assertOK();

        // 3. Super Admin dynamically enables invoices.view for Rajesh Sharma (staff@balajirealty.com)
        $adminSess = $this->loginAs('admin@balajirealty.com')['session'];
        $csrfName = csrf_token();
        $csrfVal  = csrf_hash();
        $newPerms = array_merge($staffRolePerms, [$invViewPerm['id']]);
        $saveRes = $this->withSession($adminSess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/admin/user-permissions/save', [
                $csrfName        => $csrfVal,
                'user_id'        => $staffUser['id'],
                'permission_ids' => $newPerms,
            ]);
        $saveRes->assertOK();

        // 4. Immediately, Staff can access /invoices!
        $this->withSession($staffSess)->withHeaders([])->get('invoices')->assertOK();

        // 5. Super Admin revokes invoices.view -> Staff is blocked again (403)
        $revokeRes = $this->withSession($adminSess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/admin/user-permissions/save', [
                $csrfName        => $csrfVal,
                'user_id'        => $staffUser['id'],
                'permission_ids' => $staffRolePerms,
            ]);
        $revokeRes->assertOK();
        $this->withSession($staffSess)->withHeaders([])->get('invoices')->assertStatus(403);
    }

    public function testCoreAndEnhancedModulesLoad(): void
    {
        $sess = $this->loginAs('admin@balajirealty.com')['session'];

        $routes = [
            'masters', 'properties', 'properties/view/1', 'properties/map',
            'property/qr/qr-brp-001-bandra', 'customers', 'customers/view/1',
            'leads', 'leads/kanban', 'consent/consent-ld-003',
            'deals', 'deals/kanban', 'agreements', 'invoices', 'expenses', 'tasks',
            'inspections', 'maintenance', 'staff/telecalling', 'partner/portal', 'reports',
            'admin/users', 'admin/settings', 'admin/audit', 'admin/profit-loss', 'admin/scorecard',
            'smart/matcher', 'chat', 'portal',
        ];

        foreach ($routes as $r) {
            $res = $this->withSession($sess)->get($r);
            $this->assertSame(200, $res->response()->getStatusCode(), "Route {$r} failed with " . $res->response()->getStatusCode());
        }
    }

    public function testDealPipelineCommissionAutomationExportsAndChatbot(): void
    {
        $sess = $this->loginAs('admin@balajirealty.com')['session'];
        $csrfName = csrf_token();
        $csrfVal  = csrf_hash();

        // 1. Dependent locations dropdown
        $dep = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])->get('api/masters/dependent?type=locations&parent_id=1');
        $dep->assertOK();
        $this->assertNotEmpty(json_decode($dep->getJSON(), true)['data'] ?? []);

        // 2. Duplicate lead detection
        $dup = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])->get('api/leads/check-duplicate?mobile=9820554444');
        $dup->assertOK();
        $this->assertNotEmpty(json_decode($dup->getJSON(), true)['data']['duplicates'] ?? []);

        // 3. Deal conflict prevention on Property 3 (already Deal Successful DL-2026-001)
        $conflict = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/deals/save', [
                $csrfName     => $csrfVal,
                'property_id' => 3,
                'customer_id' => 6,
                'deal_type'   => 'Sale',
                'stage'       => 'Negotiation',
                'deal_amount' => 50000000,
            ]);
        $conflict->assertStatus(409);

        // 4. Visual Deal Pipeline move + Automated Commission Calculator (no duplicates)
        $moveRes = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/deals/4/move-stage', [
                $csrfName => $csrfVal,
                'stage'   => 'Successful',
                'notes'   => 'Loan disbursed & sale deed executed',
            ]);
        $moveRes->assertOK();
        $db = \Config\Database::connect('tests');
        $hist = $db->table('deal_stage_histories')->where(['deal_id' => 4, 'new_stage' => 'Successful'])->get()->getRowArray();
        $this->assertNotEmpty($hist);

        // 5. Backend invoice calculation (10000 + 18% GST = 11800)
        $inv = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/invoices/save', [
                $csrfName         => $csrfVal,
                'category'        => 'Service Invoice',
                'customer_id'     => 3,
                'tax_id'          => 1,
                'discount_amount' => 0,
                'late_fee_amount' => 0,
                'item_desc'       => ['Advisory Verification Fee'],
                'item_qty'        => [1],
                'item_rate'       => [10000],
            ]);
        $inv->assertStatus(201);
        $invId = (int) json_decode($inv->getJSON(), true)['data']['id'];
        $row = $db->table('invoices')->where('id', $invId)->get()->getRowArray();
        $this->assertEquals(11800.00, (float) $row['total_amount']);

        // 6. PDF & XLSX Exports
        $this->assertStringStartsWith('%PDF-', $this->withSession($sess)->withHeaders([])->get('invoices/pdf/1')->response()->getBody());
        $this->assertStringStartsWith('%PDF-', $this->withSession($sess)->withHeaders([])->get('payments/receipt/1')->response()->getBody());
        $this->assertStringStartsWith('%PDF-', $this->withSession($sess)->withHeaders([])->get('agreements/pdf/1')->response()->getBody());
        $this->assertStringStartsWith('%PDF-', $this->withSession($sess)->withHeaders([])->get('reports/export/pdf/profit_loss')->response()->getBody());
        $this->assertStringStartsWith('PK', $this->withSession($sess)->withHeaders([])->get('reports/export/excel/profit_loss')->response()->getBody());

        // 7. Smart Automation, Matcher & Public Chatbot
        $autoRes = $this->withSession($sess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/smart/run-automation', [$csrfName => $csrfVal]);
        $autoRes->assertOK();

        $bot = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/smart/chatbot', [$csrfName => $csrfVal, 'query' => 'properties in Bandra West']);
        $bot->assertOK();
        $botReply = json_decode($bot->getJSON(), true)['data']['reply'] ?? '';
        $this->assertStringContainsString('Demo Mode', $botReply);
        $this->assertStringContainsString('BRP-2026-001', $botReply);
    }

    public function testStaffCanAddPropertyAndAdminAssignsWorkToStaff(): void
    {
        $staffSess = $this->loginAs('staff@balajirealty.com')['session'];
        $csrfName = csrf_token();
        $csrfVal  = csrf_hash();

        $staffProp = $this->withSession($staffSess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post('api/properties/save', [
                $csrfName           => $csrfVal,
                'title'             => 'Staff Registered 2 BHK Bandra',
                'service_category'  => 'Rent',
                'status'            => 'Available',
                'expected_rent'     => 95000,
                'carpet_area'       => 890,
            ]);
        $staffProp->assertOK();
        $propId = (int) json_decode($staffProp->getJSON(), true)['data']['id'];
        $this->assertGreaterThan(0, $propId);

        $forbAssign = $this->withSession($staffSess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post("api/properties/{$propId}/assign-staff", [$csrfName => $csrfVal, 'assigned_staff_id' => 8]);
        $forbAssign->assertStatus(403);

        $adminSess = $this->loginAs('admin@balajirealty.com')['session'];
        $csrfVal   = csrf_hash();
        $assignRes = $this->withSession($adminSess)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'X-CSRF-TOKEN' => $csrfVal])
            ->post("api/properties/{$propId}/assign-staff", [
                $csrfName           => $csrfVal,
                'assigned_staff_id' => 2,
                'work_title'        => 'Verify keys and schedule buyer visit',
                'priority'          => 'High',
            ]);
        $assignRes->assertOK();

        $db = \Config\Database::connect('tests');
        $taskRow = $db->table('tasks')->where(['property_id' => $propId, 'assigned_to' => 2])->get()->getRowArray();
        $this->assertNotEmpty($taskRow);
    }
}
