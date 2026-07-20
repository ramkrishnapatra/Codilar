<?php
require_once 'db.php';

class UserRegistration {

    private $db;
    private $name;
    private $email;
    private $phone;
    private $password;

    public function __construct($name, $email, $phone, $password) {
        global $conn;

        $this->db = $conn;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->password = $password;
    }

    public function registerUser() {

        $sql = "INSERT INTO register (name, email, phone, password, dt)
                VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)";

        $statement = $this->db->prepare($sql);

        $statement->bind_param(
            "ssss",
            $this->name,
            $this->email,
            $this->phone,
            $this->password
        );

        if ($statement->execute()) {
            $statement->close();
            return true;
        }

        $statement->close();
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);

    if (!$email) {
        die("Invalid Email");
    }

    $user = new UserRegistration($name, $email, $phone, $password);

    if ($user->registerUser()) {
        echo "Registration Successful";
    } else {
        echo "Registration Failed";
    }
}
?>