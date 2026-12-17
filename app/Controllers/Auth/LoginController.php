<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;

class LoginController extends BaseController
{
    private array $portalLabels = [
        'admin'      => ['roles' => ['super_admin'], 'title' => 'Super Admin Dashboard', 'subtitle' => 'Complete ERP, Staff Monitoring & Platform Control'],
        'staff'      => ['roles' => ['staff', 'telecaller'], 'title' => 'Staff Dashboard', 'subtitle' => 'Tasks, Leads, Properties, Deals & Telecalling'],
        'partner'    => ['roles' => ['channel_partner'], 'title' => 'Channel Partner Dashboard', 'subtitle' => 'Referrals, Deals & Automated Commission Ledger'],
        'operations' => ['roles' => ['operations'], 'title' => 'Operations Dashboard', 'subtitle' => 'KYC, Agreements, Invoices, Inspections & Handover'],
        'portal'     => ['roles' => ['owner', 'tenant'], 'title' => 'Owner & Tenant Self-Service Portal', 'subtitle' => 'Properties, Rental Agreements, Dues & Maintenance'],
    ];

    public function index(?string $portal = null)
    {
        if ($user = current_user()) {
            return redirect()->to(base_url(ltrim($user['dashboard_route'] ?? '/admin/dashboard', '/')));
        }

        $portalInfo = ($portal && isset($this->portalLabels[$portal]))
            ? $this->portalLabels[$portal]
            : ['role' => null, 'title' => 'Enterprise Sign In', 'subtitle' => 'Centralized Real Estate ERP & CRM Platform'];

        return view('auth/login', [
            'portalKey'  => $portal,
            'portalInfo' => $portalInfo,
            'portals'    => $this->portalLabels,
        ]);
    }

    public function authenticate()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];
        if (! $this->validate($rules)) {
            if ($this->request->isAJAX()) {
                return $this->jsonError('Please enter a valid email and password.', 422, $this->validator->getErrors());
            }
            return redirect()->back()->withInput()->with('error', 'Please enter a valid email and password.');
        }

        $email       = strtolower(trim((string) $this->request->getPost('email')));
        $password    = (string) $this->request->getPost('password');
        $portalKey   = trim((string) $this->request->getPost('portal_key'));
        $ip          = $this->request->getIPAddress();
        $ua          = substr((string) $this->request->getUserAgent(), 0, 250);
        $maxAttempts = (int) get_setting('max_login_attempts', 5);
        $lockMins    = (int) get_setting('lockout_minutes', 15);

        $user = $this->db->table('users u')
            ->select('u.*, r.slug as role_slug, r.name as role_name, r.dashboard_route')
            ->join('roles r', 'r.id = u.role_id')
            ->where('LOWER(u.email)', $email)
            ->where('u.deleted_at', null)
            ->get()->getRowArray();

        if (! $user) {
            $this->logLogin($email, null, null, 'Failed', $ip, $ua, 'Account not found');
            return $this->loginFail('Invalid email address or password.');
        }

        if (! $user['is_active']) {
            $this->logLogin($email, (int) $user['id'], $user['role_slug'], 'Failed', $ip, $ua, 'Account inactive');
            return $this->loginFail('Your account is deactivated. Contact Super Admin.', 403);
        }

        if (! empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            $this->logLogin($email, (int) $user['id'], $user['role_slug'], 'Locked', $ip, $ua, 'Account temporarily locked');
            return $this->loginFail('Account temporarily locked due to repeated failed attempts. Try again later.', 429);
        }

        if ($portalKey && isset($this->portalLabels[$portalKey])) {
            $expectedRoles = $this->portalLabels[$portalKey]['roles'] ?? [];
            if (! in_array($user['role_slug'], $expectedRoles, true) && $user['role_slug'] !== 'super_admin') {
                $this->logLogin($email, (int) $user['id'], $user['role_slug'], 'Failed', $ip, $ua, "Portal mismatch ({$portalKey})");
                return $this->loginFail('This account does not belong to the selected portal. Use the matching portal or general login.', 403);
            }
        }

        if (! password_verify($password, $user['password_hash'])) {
            $attempts = ((int) $user['failed_login_attempts']) + 1;
            $update = ['failed_login_attempts' => $attempts];
            if ($attempts >= $maxAttempts) {
                $update['locked_until'] = date('Y-m-d H:i:s', strtotime("+{$lockMins} minutes"));
            }
            $this->db->table('users')->where('id', $user['id'])->update($update);
            $this->logLogin($email, (int) $user['id'], $user['role_slug'], $attempts >= $maxAttempts ? 'Locked' : 'Failed', $ip, $ua, 'Invalid password');
            return $this->loginFail('Invalid email address or password.');
        }

        // Successful authentication
        $this->db->table('users')->where('id', $user['id'])->update([
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'last_login_at'         => date('Y-m-d H:i:s'),
            'last_login_ip'         => $ip,
        ]);

        // Load effective permissions (role_permissions merged with user_permissions overrides)
        $rolePerms = $this->db->table('role_permissions rp')
            ->select('p.id, p.slug')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->where('rp.role_id', $user['role_id'])
            ->get()->getResultArray();
        $permSet = [];
        foreach ($rolePerms as $rp) {
            $permSet[(int) $rp['id']] = $rp['slug'];
        }
        $userOverrides = $this->db->table('user_permissions up')
            ->select('p.id, p.slug, up.allowed')
            ->join('permissions p', 'p.id = up.permission_id')
            ->where('up.user_id', $user['id'])
            ->get()->getResultArray();
        foreach ($userOverrides as $uo) {
            if ((int) $uo['allowed'] === 1) {
                $permSet[(int) $uo['id']] = $uo['slug'];
            } else {
                unset($permSet[(int) $uo['id']]);
            }
        }

        $this->session->regenerate();
        $this->session->set([
            'auth_user' => [
                'id'              => (int) $user['id'],
                'user_code'       => $user['user_code'],
                'full_name'       => $user['full_name'],
                'email'           => $user['email'],
                'mobile'          => $user['mobile'],
                'role_id'         => (int) $user['role_id'],
                'role_slug'       => $user['role_slug'],
                'role_name'       => $user['role_name'],
                'dashboard_route' => $user['dashboard_route'],
            ],
            'auth_permissions' => array_values($permSet),
            'last_activity_ts' => time(),
        ]);

        $this->logLogin($email, (int) $user['id'], $user['role_slug'], 'Success', $ip, $ua, null);
        log_audit('LOGIN', 'auth', 'user', (int) $user['id'], "User {$user['full_name']} ({$user['role_name']}) logged in");

        $redirectUrl = base_url(ltrim($user['dashboard_route'], '/'));
        if ($this->request->isAJAX()) {
            return $this->jsonSuccess(['redirect' => $redirectUrl], 'Login successful. Redirecting...');
        }
        return redirect()->to($redirectUrl);
    }

    public function logout()
    {
        if ($user = current_user()) {
            log_audit('LOGOUT', 'auth', 'user', (int) $user['id'], "User {$user['full_name']} signed out");
        }
        $this->session->destroy();
        return redirect()->to(base_url('login'))->with('success', 'You have been signed out safely.');
    }

    private function loginFail(string $message, int $code = 401)
    {
        if ($this->request->isAJAX()) {
            return $this->jsonError($message, $code);
        }
        return redirect()->back()->withInput()->with('error', $message);
    }

    private function logLogin(string $email, ?int $userId, ?string $roleSlug, string $status, string $ip, string $ua, ?string $reason): void
    {
        $this->db->table('login_histories')->insert([
            'user_id'        => $userId,
            'email'          => $email,
            'role_slug'      => $roleSlug,
            'status'         => $status,
            'ip_address'     => $ip,
            'user_agent'     => $ua,
            'failure_reason' => $reason,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }
}
