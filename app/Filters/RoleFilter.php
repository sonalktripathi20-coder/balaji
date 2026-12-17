<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authResult = (new AuthFilter())->before($request);
        if ($authResult !== null) {
            return $authResult;
        }

        $user = session()->get('auth_user');
        $roleSlug = $user['role_slug'] ?? '';
        if ($roleSlug === 'super_admin') {
            return null;
        }

        if (! empty($arguments) && ! in_array($roleSlug, $arguments, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON([
                    'status'  => 'error',
                    'message' => 'Access Denied: Insufficient role privileges.',
                ]);
            }
            return service('response')->setStatusCode(403)->setBody(
                view('errors/html/error_403', ['message' => 'You are not authorized to access this portal or module.'])
            );
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
