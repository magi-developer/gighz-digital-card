<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function auth()
    {
        $db = db_connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $db->table('digital_user')
            ->where('username', $username)
            ->get()
            ->getRow();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'logged_in' => true
            ]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Login successful'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid username or password'
        ]);
    }

    public function registerUser()
    {
        return view('auth/register');
    }

    public function storeUser()
    {
        if ($this->request->isAJAX()) {

            $username = $this->request->getPost('username');
            $email    = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            // Server-side validation (IMPORTANT)
            if (!$username || !$email || !$password) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'All fields are required'
                ]);
            }

            $db = db_connect();

            // Check email already exists
            $check = $db->table('users')
                ->where('email', $email)
                ->get()
                ->getRow();

            if ($check) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Email already registered'
                ]);
            }

            $data = [
                'username' => $username,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            $db->table('users')->insert($data);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Registration successful'
            ]);
        }
    }


    // log out
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    public function resetPassword(){
        return view("auth/reset_password");
    }


    public function sendOtp()
    {
        $db = \Config\Database::connect(); // Using db_connect logic
        $email = $this->request->getPost('email');

        // Check user exists using Query Builder
        $user = $db->table('users')->getWhere(['email' => $email])->getRow();

        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Email not found.']);
        }

        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime('+15 minutes'));

        // Update using db_connect instance
        $db->table('users')->where('id', $user->id)->update([
            'reset_otp'  => $otp,
            'otp_expiry' => $expiry
        ]);

        // Email Service
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('GigHz Reset OTP');
        $emailService->setMessage("Your secure OTP is: <b>$otp</b>");

        if ($emailService->send()) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'OTP sent!']);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Mail error.']);
    }

    public function verifyAndReset()
    {
        $db = \Config\Database::connect();
        $email = $this->request->getPost('target_email');
        $otp = $this->request->getPost('otp');
        $newPass = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);

        // Verify OTP and Expiry
        $builder = $db->table('users');
        $builder->where('email', $email);
        $builder->where('reset_otp', $otp);
        $builder->where('otp_expiry >=', date("Y-m-d H:i:s"));

        $user = $builder->get()->getRow();

        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid OTP or expired.']);
        }

        // Update Password and Clear OTP
        $db->table('users')->where('id', $user->id)->update([
            'password'   => $newPass,
            'reset_otp'  => null,
            'otp_expiry' => null
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Password updated successfully!']);
    }
}
