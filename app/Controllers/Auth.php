<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('usuario_id')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function entrar()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $usuario = model(UsuarioModel::class)->porEmail($email);

        if (! $usuario || ! password_verify($password, $usuario['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Correo o contraseña incorrectos.');
        }

        session()->regenerate();
        session()->set([
            'usuario_id' => (int) $usuario['id'],
            'nombre'     => $usuario['nombre'],
            'rol'        => $usuario['rol'],
        ]);

        return redirect()->to('/');
    }

    public function salir()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
