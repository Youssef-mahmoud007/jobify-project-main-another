<?php
require_once 'DbController.php';

class AuthController
{
    private $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = DbController::getInstance('jobify');
    }

    public function register($name, $email, $password)
    {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            $this->db->insert(
                'users',
                ['name', 'email', 'password'],
                [$name, $email, $hashedPassword]
            );

            $results = $this->db->select("users", "email = '$email'");
            if ($results && count($results) > 0) {
                $user = $results[0];
                $userId = $user['user_id'];
                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function login($email, $password)
    {

        $query = "SELECT * FROM Users WHERE email = '$email'";
        $result = $this->db->query($query);
        if ($result && count($result) > 0) {
            $user = $result[0];

            if ((password_verify($password, $user['password'])) || ($password == $user['password'])) {
                $_SESSION['user_data'] = $user;
            
                if ($user['role'] == 'student') {

                    $studentData = $this->db->select(
                        "Students",
                        "student_id = {$user['user_id']}"
                    );
                
                    if ($studentData && count($studentData) > 0) {
                        $user['major'] = $studentData[0]['major'];
                        $user['gpa']   = $studentData[0]['gpa'];
                    }
                
                    $_SESSION['user_data'] = $user;
                
                    header("Location: /jobify-project-main-another/Views/Student/studentdashboard.php");
                } elseif ($user['role'] == 'university_admin') {
                    header("Location: /jobify-project-main-another/Views/Admin/admindashboard.php");
                } elseif ($user['role'] == 'recruiter') {
                    header("Location: /jobify-project-main-another/Views/Recruiter/recruiterdashboard.php");
                }
            
                exit();
            }
        }
        // if ($result) {
        //     if ($password == $result['password']) {
        //         $_SESSION['user_data'] = $result;
        //         return $result;
        //     }   
        // }
        return false;
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: ../../Views/Authentication/login.php");
    }
}
