<?php

use CodeIgniter\Commands\Utilities\Publish;

if (!function_exists('send_email')) {
    function send_email($to, $subject, $message)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        // $email->setCC('xamaca1826@gufutu.com');
        $email->setFrom('itsupport@gighz.net', 'GigHz');
        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            return true;
        } else {
            return $email->printDebugger(['headers']);
        }
    }
}

if (!function_exists('password_email')) {
    function password_email($to, $subject, $message)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        // $email->setCC('xamaca1826@gufutu.com');
        $email->setFrom('itsupport@gighz.net', 'GigHz');
        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            return true;
        } else {
            return $email->printDebugger(['headers']);
        }
    }
}


