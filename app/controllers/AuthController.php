<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::CUSTOMER_MODEL;

class AuthController
{
 // GET ?page=login : show the login form
 public function showLogin()
 {
  // Already logged in, no need to see the form
  #$_SESSION is a PHP superglobal array. 
  #It stores information associated with a user's session
  if (isset($_SESSION['customer'])) {
   header('Location: ?page=home'); #This sends an HTTP redirect to the browser.
   exit; #It is important after redirects because header() alone does not stop execution.
  }

  $this->renderForm();
 }

 // POST ?page=login : check the email and password
 public function login()
 {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';

  if ($email === '' || $password === '') {
    #It sends two arguments: 1:Error message.
        #2:Previously entered email.
        #send the email?
        #So the customer doesn't need to type it again.
   $this->renderForm('Please enter your email and password.', $email);
   return;
  }

  $customerModel = new CustomerModel();
  $customer = $customerModel->findByEmail($email);

  // Same message for a wrong email and a wrong password
  if (!$customer || !password_verify($password, $customer['password'])) {
   $this->renderForm('Incorrect email or password.', $email);
   return;
  }

  // Logged in: new session id, then remember who the customer is (never the password)
  session_regenerate_id(true);
  $_SESSION['customer'] = [
   'id' => $customer['id'],
   'name' => $customer['name'],
   'email' => $customer['email'],
  ];

  // Go to the home page
  header('Location: ?page=home');
  exit;
 }

 // GET ?page=signup : show the signup form
 public function showSignup()
 {
  if (isset($_SESSION['customer'])) {
   header('Location: ?page=home');
   exit;
  }

  $this->renderSignupForm();
 }

 // POST ?page=signup : validate, save the new customer, log them in
 public function signup()
 {
  $name = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  $old = ['name' => $name, 'phone' => $phone, 'email' => $email];

  // 1) Validate (the browser checks too, but the server must never trust the browser)
  $error = null;
  if ($name === '' || mb_strlen($name) > 255) {
   $error = 'Please enter your name.';
  } elseif (!preg_match('/^\+?[0-9 ]{7,15}$/', $phone)) {
   $error = 'Please enter a valid phone number (7 to 15 digits).';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
   $error = 'Please enter a valid email address.';
  } elseif (strlen($password) < 8) {
   $error = 'Password must be at least 8 characters.';
  } elseif ($password !== $confirm) {
   $error = 'Passwords do not match.';
  } elseif (empty($_POST['terms'])) {
   $error = 'Please agree to the Terms & Conditions.';
  }

  if ($error) {
   $this->renderSignupForm($error, $old);
   return;
  }

  // 2) Save. The password is stored as a hash, never as plain text
  $customerModel = new CustomerModel();

  try {
   $id = $customerModel->create($name, $phone, $email, password_hash($password, PASSWORD_DEFAULT));
  } catch (mysqli_sql_exception $e) {
   // 1062 = duplicate entry: the email is already registered
   if ($e->getCode() === 1062) {
    $this->renderSignupForm('An account with this email already exists.', $old);
    return;
   }
   throw $e;
  }

  // 3) Log the new customer in and go to the home page
  session_regenerate_id(true);
  $_SESSION['customer'] = ['id' => $id, 'name' => $name, 'email' => $email];

  header('Location: ?page=home');
  exit;
 }

 // ?page=logout
 public function logout()
 {
  session_destroy();

  header('Location: ?page=home');
  exit;
 }

 // Shows the login page, with an optional error message and the email the user typed
 private function renderForm($error = null, $oldEmail = '')
 {
  $content = dirname(__DIR__, 2) . Dir::LOGIN;
  require dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
 }

 // Shows the signup page, with an optional error message and the values the user typed
 private function renderSignupForm($error = null, $old = [])
 {
  $content = dirname(__DIR__, 2) . Dir::SIGNUP;
  require dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
 }
}
