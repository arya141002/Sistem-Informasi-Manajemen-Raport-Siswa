<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function __construct(){
        $this->session = session();
    }
    public function index()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $user = $this->user->get($username);
        if($user){
            if(password_verify($password, $user['password'])){
                $this->session->set([
                    'user_id'   => $user['id'],
                    'username'  => $user['username'],
                    'role_id'   => $user['role_id'],
                    'logged_in' => true,
                ]);
                return $this->response->setJSON(['status' => 'success', 'message' => 'Login berhasil.'])->setStatusCode(ResponseInterface::HTTP_OK);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Password salah'])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
            }
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Username tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }
    }

    public function store()
    {
        $data = [
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
            'role_id'  => $this->request->getVar('role_id'),
        ];
        $save = $this->user->store($data['username'], $data['password'], $data['role_id']);
        if($save){
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registrasi berhasil. Silakan login.'])->setStatusCode(ResponseInterface::HTTP_CREATED);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Registrasi gagal. Silakan coba lagi.'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }

    public function logout(){
        $this->session->destroy();
        return redirect()->to('/');
    }
}
