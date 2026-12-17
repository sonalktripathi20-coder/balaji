<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authResult = (new AuthFilter())->before($request);
        if ($authResult !== null) {
            return $authResult;
        }

        if (is_super_admin()) {
            return null;
        }

        if (! empty($arguments)) {
            $allowed = false;
            foreach ($arguments as $arg) {
                foreach (explode('|', (string) $arg) as $permSlug) {
                    if (has_permission(trim($permSlug))) {
                        $allowed = true;
                        break 2;
                    }
                }
            }
            if (! $allowed) {
                if ($request->isAJAX()) {
                    return service('response')->setStatusCode(403)->setJSON([
                        'status'  => 'error',
                        'message' => 'Access Denied: You do not have permission for this module or action.',
                    ]);
                }
                return service('response')->setStatusCode(403)->setBody(
                    view('errors/html/error_403', ['message' => 'Access Denied: This feature is disabled or not permitted for your account.'])
                );
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
