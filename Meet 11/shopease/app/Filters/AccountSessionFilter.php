<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AccountSessionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId = $session->get('user_id');
        if (!$userId) {
            return;
        }

        $user = (new UserModel())->select('role, is_active, auth_version')->find((int) $userId);
        if (!$user || (int) $user['is_active'] !== 1 || (int) $user['auth_version'] !== $session->get('auth_version')) {
            $session->remove(['user_id', 'nama', 'username', 'email', 'role', 'auth_version', 'cart', 'checkout_token', 'redirect_after_login']);
            $session->regenerate(true);
            return;
        }

        $session->set('role', $user['role']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
