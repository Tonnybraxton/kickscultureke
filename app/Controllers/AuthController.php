<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if ($this->request->getMethod() === 'post') {
            $userModel = new UserModel();
            $login    = $this->request->getPost('login');
            $password = $this->request->getPost('password');

            $user = $userModel->findByLogin($login);

            if ($user && password_verify($password, $user['password_hash'])) {
                session()->set([
                    'user_id'     => $user['id'],
                    'username'    => $user['username'],
                    'email'       => $user['email'],
                    'role'        => $user['role'],
                    'seller_tier' => $user['seller_tier'],
                ]);
                return redirect()->to('dashboard');
            }

            session()->setFlashdata('error', 'Invalid email/username or password');
            return redirect()->to('auth/login');
        }

        return view('auth/login', [
            'title' => 'Login | KicksCultureKE',
        ]);
    }

    public function register()
    {
        if ($this->request->getMethod() === 'post') {
            $userModel = new UserModel();

            $rules = [
                'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
                'email'            => 'required|valid_email|is_unique[users.email]',
                'phone'            => 'required|min_length[9]|max_length[9]',
                'password'         => 'required|min_length[8]',
                'password_confirm' => 'required|matches[password]',
            ];

            if (!$this->validate($rules)) {
                return view('auth/register', [
                    'title'      => 'Join | KicksCultureKE',
                    'validation' => $this->validator,
                ]);
            }

            $phone = '254' . ltrim($this->request->getPost('phone'), '0');

            $userId = $userModel->insert([
                'username'      => $this->request->getPost('username'),
                'email'         => $this->request->getPost('email'),
                'phone'         => $phone,
                'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'          => $this->request->getPost('role') ?? 'buyer',
                'county_id'     => $this->request->getPost('county_id'),
                'mpesa_number'  => $phone,
            ]);

            session()->set([
                'user_id'     => $userId,
                'username'    => $this->request->getPost('username'),
                'email'       => $this->request->getPost('email'),
                'role'        => $this->request->getPost('role') ?? 'buyer',
                'seller_tier' => 'fresh',
            ]);

            session()->setFlashdata('success', 'Welcome to KicksCultureKE! Your account is ready.');
            return redirect()->to('dashboard');
        }

        return view('auth/register', [
            'title' => 'Join | KicksCultureKE',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
