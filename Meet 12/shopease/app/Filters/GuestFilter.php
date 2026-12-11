<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('user_id')) return redirect()->to(session()->get('role') === 'pembeli' ? '/katalog' : '/admin/dashboard');
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
