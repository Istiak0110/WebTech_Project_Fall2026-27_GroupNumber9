<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "studybuddy";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("Database Connection failed " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    // Is this student ID or email already registered?
    public function userExist($studentID, $email)
    {
        $sql = "SELECT id FROM users WHERE student_id = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $studentID, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $studentID, $email, $phone, $program, $semester, $password, $attachmentPath = null)
    {
        // Only the hash is saved, never the real password.
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        // attachment_path is NULL when no file is uploaded.
        $sql = "INSERT INTO users (name, student_id, email, phone, program, semester, password, attachment_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssiss", $name, $studentID, $email, $phone, $program, $semester, $hashpassword, $attachmentPath);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($studentID, $password)
    {
        $sql = "SELECT id, name, student_id, password FROM users WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $studentID);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return null;
    }

    // Everything the dashboard shows. The password is not selected.
    public function getUser($studentID)
    {
        $sql = "SELECT name, student_id, email, phone, program, semester, attachment_path FROM users WHERE student_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $studentID);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;
    }
}
?>
