<?php

class AuthController
{
    public function login(): void
    {
        if (Auth::check()) {
            redirect(url('dashboard'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
                setFlash('danger', 'Sesi formulir tidak valid. Silakan coba lagi.');
                redirect(url('login'));
            }

            if (Auth::attempt($username, $password)) {
                setFlash('success', 'Selamat datang kembali di CampRent Dashboard!');
                redirect(url('dashboard'));
            } else {
                setFlash('danger', 'Username atau password salah.');
                redirect(url('login'));
            }
        }

        renderView('auth/login', ['pageTitle' => 'Login - CampRent'], false);
    }

    public function logout(): void
    {
        Auth::logout();
        redirect(url('login'));
    }
}
