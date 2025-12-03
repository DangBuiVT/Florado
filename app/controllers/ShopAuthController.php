<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/Auth.php';

class ShopAuthController
{
    public function signup()
    {
        $errs = [];
        $values = [];
        $success = false;

        $locationModel = new Auth($GLOBALS['db']);
        $cities = $locationModel->getCities();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header("Content-Type: application/json");

            $values = $_POST;

            // Retrieve POST data
            $fname      = $values['first-name'] ?? '';
            $lname      = $values['last-name'] ?? '';
            $email      = $values['email'] ?? '';
            $city       = $values['city'] ?? '';
            $ward       = $values['ward'] ?? '';
            $address    = $values['address'] ?? '';
            $pw         = $values['password'] ?? '';
            $confirm_pw = $values['confirm-password'] ?? ''; // <--- NEW: Retrieve confirm password

            // --- Validation ---
            if (empty($fname)) $errs['fname'] = 'First name is required';
            elseif (!preg_match('/^[a-zA-Z\s]+$/', $fname)) $errs['fname'] = 'Names must only contain letters and spaces';

            if (empty($lname)) $errs['lname'] = 'Last name is required';
            elseif (!preg_match('/^[a-zA-Z\s]+$/', $lname)) $errs['lname'] = 'Names must only contain letters and spaces';

            if (empty($email)) $errs['email'] = 'Email is required';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errs['email'] = 'Email must be valid';
            // NOTE: You should also check if the email already exists in the database here

            if (empty($city)) $errs['city'] = 'City is required';
            if (empty($ward)) $errs['ward'] = 'Ward is required';
            if (empty($address)) $errs['address'] = 'Address is required';

            // --- IMPROVED PASSWORD VALIDATION ---
            if (empty($pw)) {
                $errs['pw'] = 'Password is required';
            } elseif (strlen($pw) < 8) {
                // Replaced insecure regex with a minimum length check (RECOMMENDED MINIMUM)
                $errs['pw'] = 'Password must be at least 8 characters long';
            }

            // --- NEW: Password Confirmation Check ---
            if (empty($confirm_pw)) {
                $errs['confirm_pw'] = 'Please confirm your password';
            } elseif ($pw !== $confirm_pw) {
                $errs['confirm_pw'] = 'Passwords do not match';
            }

            // --- Return errors if any ---
            if (!empty($errs)) {
                echo json_encode([
                    'success' => false,
                    'errors'  => $errs,
                    'values'  => $values
                ]);
                exit;
            }

            // --- All good, hash password and create user ---
            $emailEnd = substr($email, -13);
            $startPositionAt = strpos($emailEnd, '@');
            $ifAdminEmail = substr($emailEnd, $startPositionAt + 1) === 'florado.com';
            // CRITICAL: HASH THE PASSWORD BEFORE SAVING!
            $hashed_pw = password_hash($pw, PASSWORD_DEFAULT);

            $auth = new Auth($GLOBALS['db']);
            $auth->signup([
                'first_name' => $fname,
                'last_name'  => $lname,
                'email'      => $email,
                'city'       => $city,
                'ward'       => $ward,
                'address'    => $address,
                'password_hash'   => $hashed_pw, // <--- Use the HASHED password
                'role'       => $ifAdminEmail ? 2 : 1  // <--- NEW: Assign role based on email
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Signup successful! You can now log in.'
            ]);
            exit;
        }

        return render(__DIR__ . '/../../resources/views/auth/signup.php', [
            'errs' => $errs,
            'values' => $values,
            'cities' => $cities
        ]);
    }

    public function login()
    {
        $email = $pw = '';
        $errs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // --- Syntax/Validation Errors ---
            if (empty($_POST['email'])) {
                $errs['email'] = 'An email is required';
            } else {
                $email = $_POST['email'];
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errs['email'] = 'Email must be a valid email address';
                }
            }

            if (empty($_POST['password'])) {
                $errs['pw'] = 'Field \'Password\' is empty';
            } else {
                $pw = $_POST['password'];
            }

            // 1. Syntax errors (validation)
            if (!empty($errs)) {
                echo json_encode([
                    'success' => false,
                    'state'   => 'validation_error',
                    'errors'  => $errs
                ]);
                exit;
            }

            // 2. Wrong email/password
            $authModel = new Auth($GLOBALS['db']);
            $user = $authModel->login($email, $pw);
            if (!$user) {
                $errs['pw'] = 'Incorrect email or password';
                echo json_encode([
                    'success' => false,
                    'state'   => 'auth_error',
                    'errors'  => $errs
                ]);
                exit;
            }

            // 3. Success
            #var_dump($user);
            #session_start();
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role_name']  // <--- NEW: Store user role in session
            ];

            if (isset($_POST['remember_me'])) {
                // Set session cookie to last for 30 days
                $token = bin2hex(random_bytes(32));
                $authModel = new Auth($GLOBALS['db']);
                $hashedToken = hash('sha256', $token);
                $authModel->setRememberMeToken($user['id'], $hashedToken);

                setcookie('remember_me', $hashedToken, time() + 86400 * 30, "/", "", false, true); // HttpOnly cookie
            }

            #var_dump($_SESSION['user']);

            echo json_encode([
                'success' => true,
                'state'   => 'success',
                'role'    => $user['role_name'],
                'message' => 'Login successful!'
            ]);
            exit;
        }

        $viewData = [
            'errs' => $errs
        ];

        return render(__DIR__ . '/../../resources/views/auth/login.php', $viewData);
    }

    public function logout()
    {
        # session_start();
        // Unset all of the session variables.
        $userId = $_SESSION['user']['id'] ?? null;
        $_SESSION = [];

        // If it's desired to kill the session, also delete the session cookie.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Finally, destroy the session.


        // Also clear the remember me cookie

        session_destroy();
        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, "/", "", true, true);
        }
        $authModel = new Auth($GLOBALS['db']);


        $authModel->clearRememberMeToken($userId);


        // Redirect to login page or home page after logout
        header("Location: /individual_pj/public/shop/home/index");
        exit;
    }
}
