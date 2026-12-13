<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('user')) {
            return;
        }

        $isGet = strtolower($request->getMethod()) === 'get';

        if (($arguments[0] ?? '') === 'member') {
            session()->set('redirect_after_login', $isGet ? current_url() : site_url('akun'));
            return redirect()->to('/masuk')->with('info', 'Masuk dulu untuk membuka halaman ini.');
        }

        session()->set('redirect_after_login', $isGet ? current_url() : site_url('checkout'));

        return redirect()->to('/akun')
            ->with('info', 'Masuk atau daftar dulu untuk melanjutkan pembelian.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}