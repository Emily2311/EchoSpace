<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function cadastro()
    {
        return view('auth/cadastro');
    }

    public function salvarCadastro()
    {
        $usuarioModel = new UsuarioModel();

        $senha = $this->request->getPost('senha');
        $confirmarSenha = $this->request->getPost('confirmar_senha');

        // Verifica se as senhas coincidem
        if ($senha !== $confirmarSenha) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'As senhas não coincidem.');
        }

        $dados = [
            'nome'  => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ];

        // Salva usuário
        if (!$usuarioModel->save($dados)) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar usuário.');
        }

        return redirect()->to('/login')
            ->with('success', 'Cadastro realizado com sucesso.');
    }

    public function autenticar()
    {
        $usuarioModel = new UsuarioModel();

        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $usuario = $usuarioModel->where('email', $email)->first();

        // Verifica login
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {

            return redirect()->back()
                ->with('error', 'E-mail ou senha inválidos.');
        }

        // Cria sessão
        session()->set([
            'usuario_id'   => $usuario['id'],
            'usuario_nome' => $usuario['nome'],
            'logado'       => true,
        ]);

        // Mensagem de sucesso
        return redirect()->to('/feed')
            ->with('success', 'Bem-vindo, ' . $usuario['nome'] . '!');
    }

    public function logout()
    {
        // Remove sessão
        session()->remove([
            'usuario_id',
            'usuario_nome',
            'logado'
        ]);

        // Mensagem logout
        return redirect()->to('/login')
            ->with('success', 'Você saiu da sua conta!');
    }
}