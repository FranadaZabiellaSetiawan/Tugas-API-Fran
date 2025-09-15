<?php
namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\MMember;
use App\Models\MLogin;

class LoginController extends ResourceController
{
    protected $format = 'json';
    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $model = new MMember();
        $member = $model->where('email', $email)->first();
        if(!$member){
            return $this->fail( 'Email tidak ditemukan', 404);
        }
            if(!password_verify($password, $member['password'])){
                return $this->fail('Password tidak valid', 401);
            }
            $login = new MLogin();
            $auth_key = $this->Randomstring();
            $login->save([
                'member_id' => $member['id'],
                'auth_key' => $auth_key
            ]);
            $data = [
                'token' => $auth_key,
                'user' => [
                'id' => $member['id'],
                'email' => $member['email'],
            ]
                ];
                return $this->respond($data);
        }

        private function Randomstring($length = 100)
        {
            $karakter = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $panjang_karakter = strlen($karakter);
            $str= '';
            for ($i = 0; $i < $length; $i++) {
                $str .= $karakter[rand(0, $panjang_karakter - 1)];
            }
            return $str;
        }
    }