<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /** @return array{0:string,1:string}|null [nilai, tipe] */
    private function normalize(string $v): ?array
    {
        $v = trim($v);
        if (str_contains($v, '@')) {
            return filter_var($v, FILTER_VALIDATE_EMAIL) ? [strtolower($v), 'email'] : null;
        }
        $d = preg_replace('/[^0-9+]/', '', $v);
        $d = preg_replace('/^(\+62|62)/', '0', $d);
        return preg_match('/^08[0-9]{8,12}$/', $d) ? [$d, 'phone'] : null;
    }

    private function start(array $u)
    {
        session()->regenerate();
        session()->set('user', [
            'id'         => (int) $u['id'],
            'name'       => $u['name'],
            'identifier' => $u['identifier'],
        ]);

        $to = session()->get('redirect_after_login');
        session()->remove('redirect_after_login');

        return redirect()->to($to ?: '/');
    }

    public function login()
    {
        if (session()->get('user')) {
            return redirect()->to('/akun');
        }
        return view('auth/auth', ['mode' => 'login', 'title' => 'Masuk — Reloka']);
    }

    public function register()
    {
        if (session()->get('user')) {
            return redirect()->to('/akun');
        }
        return view('auth/auth', ['mode' => 'register', 'title' => 'Daftar — Reloka']);
    }

    public function attemptLogin()
    {
        $n    = $this->normalize((string) $this->request->getPost('identifier'));
        $pass = (string) $this->request->getPost('password');
        $err  = [];

        if (! $n) {
            $err['identifier'] = 'Masukkan email atau nomor WhatsApp yang valid';
        }
        if (strlen($pass) < 6) {
            $err['password'] = 'Kata sandi minimal 6 karakter';
        }

        $u = null;
        if (! $err) {
            $u = (new UserModel())->where('identifier', $n[0])->first();
            if (! $u || ! password_verify($pass, $u['password'])) {
                $err['form'] = 'Email/nomor atau kata sandi salah';
            }
        }

        if ($err) {
            return redirect()->to('/masuk')->withInput()->with('errors', $err);
        }
        return $this->start($u);
    }

    public function attemptRegister()
    {
        $n    = $this->normalize((string) $this->request->getPost('identifier'));
        $pass = (string) $this->request->getPost('password');
        $err  = [];

        if (! $n) {
            $err['identifier'] = 'Masukkan email atau nomor WhatsApp yang valid';
        }
        if (strlen($pass) < 6) {
            $err['password'] = 'Kata sandi minimal 6 karakter';
        }

        $users = new UserModel();
        if (! $err && $users->where('identifier', $n[0])->first()) {
            $err['form'] = 'Email/nomor ini sudah terdaftar. Silakan masuk.';
        }

        if ($err) {
            return redirect()->to('/daftar')->withInput()->with('errors', $err);
        }

        $name = $n[1] === 'email' ? ucfirst(strstr($n[0], '@', true)) : 'Pelanggan';
        $id   = $users->insert([
            'identifier' => $n[0],
            'type'       => $n[1],
            'name'       => $name,
            'password'   => password_hash($pass, PASSWORD_DEFAULT),
        ]);

        return $this->start($users->find($id));
    }

    public function logout()
    {
        session()->remove('user');
        session()->regenerate();
        return redirect()->to('/');
    }
}