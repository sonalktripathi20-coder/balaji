<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if ($user = current_user()) {
            return redirect()->to(base_url(ltrim($user['dashboard_route'] ?? 'admin/dashboard', '/')));
        }
        return redirect()->to(base_url('login'));
    }
}
