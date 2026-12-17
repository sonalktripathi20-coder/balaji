<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $db;
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db      = \Config\Database::connect();
        $this->session = service('session');
    }

    protected function jsonSuccess($data = [], string $message = 'Operation completed successfully.', int $status = 200): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'status'   => 'success',
            'message'  => $message,
            'data'     => $data,
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }

    protected function jsonError(string $message = 'Validation or processing error.', int $status = 422, array $errors = []): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'status'   => 'error',
            'message'  => $message,
            'errors'   => $errors,
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }

    protected function denyAccess(string $message = 'You do not have permission to access this resource.')
    {
        if ($this->request->isAJAX()) {
            return $this->jsonError($message, 403);
        }
        return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => $message]));
    }

    protected function requirePermission(string $slug): bool
    {
        if (! has_permission($slug)) {
            return false;
        }
        return true;
    }

    protected function currentUserId(): int
    {
        return (int) (session('auth_user.id') ?? 0);
    }

    protected function currentRole(): string
    {
        return (string) (session('auth_user.role_slug') ?? '');
    }

    protected function getLinkedChannelPartnerId(): ?int
    {
        $row = $this->db->table('channel_partners')->where('user_id', $this->currentUserId())->get()->getRowArray();
        return $row ? (int) $row['id'] : null;
    }

    protected function getLinkedOwnerId(): ?int
    {
        $row = $this->db->table('owners')->where('user_id', $this->currentUserId())->get()->getRowArray();
        return $row ? (int) $row['id'] : null;
    }

    protected function getLinkedTenantId(): ?int
    {
        $row = $this->db->table('tenants')->where('user_id', $this->currentUserId())->get()->getRowArray();
        return $row ? (int) $row['id'] : null;
    }

    protected function renderView(string $view, array $data = []): string
    {
        $user = current_user();
        $unreadCount = 0;
        $recentNotifications = [];
        if ($user) {
            $unreadCount = $this->db->table('notifications')
                ->where('user_id', $user['id'])
                ->where('is_read', 0)
                ->countAllResults();
            $recentNotifications = $this->db->table('notifications')
                ->where('user_id', $user['id'])
                ->orderBy('id', 'DESC')
                ->limit(6)
                ->get()->getResultArray();
        }
        $data['authUser']            = $user;
        $data['unreadNotifications'] = $unreadCount;
        $data['headerNotifications'] = $recentNotifications;
        $data['companyName']         = get_setting('company_name', 'Balaji Realty');
        $data['financialYear']       = get_setting('financial_year', '2026-27');

        return view($view, $data);
    }
}
