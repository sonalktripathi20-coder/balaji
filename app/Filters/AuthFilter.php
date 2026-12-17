<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $user = $session->get('auth_user');

        if (! $user || empty($user['id'])) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'message' => 'Session expired or unauthorized. Please sign in.',
                ]);
            }
            return redirect()->to(base_url('login'))->with('error', 'Please sign in to access Balaji Realty ERP.');
        }

        // Enforce idle session timeout from system_settings
        $timeoutMins = (int) get_setting('session_timeout_minutes', 120);
        $lastActive  = (int) ($session->get('last_activity_ts') ?? time());
        if ((time() - $lastActive) > ($timeoutMins * 60)) {
            $session->destroy();
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'message' => 'Session timed out due to inactivity.',
                ]);
            }
            return redirect()->to(base_url('login'))->with('error', 'Your session timed out due to inactivity.');
        }

        // Refresh active status and last_activity_ts
        $db = \Config\Database::connect();
        $fresh = $db->table('users')->select('is_active, deleted_at')->where('id', $user['id'])->get()->getRowArray();
        if (! $fresh || ! $fresh['is_active'] || $fresh['deleted_at'] !== null) {
            $session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Account has been deactivated.');
        }

        $session->set('last_activity_ts', time());
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
