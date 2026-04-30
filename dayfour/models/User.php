<?php
namespace App\Models;
use App\Config\Database;
use App\Config\ErrorHandler;
use PDOException;
use Exception;

class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $name;
    public $email;
    public $password;
    public $phone;
    public $address;
    public $gender;
    public $skills;
    public $country;
    public $birth_date;

    public function __construct() {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
        } catch (Exception $e) {
            ErrorHandler::getInstance()->addError('database', $e->getMessage());
        }
    }

    // Validation methods
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function validatePhone($phone) {
        return preg_match('/^[0-9]{11}$/', str_replace('-', '', $phone));
    }

    public function validateRequired($value, $fieldName) {
        if (empty(trim($value))) {
            ErrorHandler::getInstance()->addError($fieldName, "$fieldName is required.");
            return false;
        }
        return true;
    }

    public function validate() {
        $isValid = true;

        if (!$this->validateRequired($this->name, 'Name')) {
            $isValid = false;
        }

        if (!$this->validateRequired($this->email, 'Email')) {
            $isValid = false;
        } elseif (!$this->validateEmail($this->email)) {
            ErrorHandler::getInstance()->addError('email', 'Invalid email format.');
            $isValid = false;
        }

        if (!$this->validateRequired($this->password, 'Password')) {
            $isValid = false;
        } elseif (strlen($this->password) < 6) {
            ErrorHandler::getInstance()->addError('password', 'Password must be at least 6 characters.');
            $isValid = false;
        }

        if (!$this->validateRequired($this->phone, 'Phone')) {
            $isValid = false;
        } elseif (!$this->validatePhone($this->phone)) {
            ErrorHandler::getInstance()->addError('phone', 'Phone must be 11 digits.');
            $isValid = false;
        }

        if (!$this->validateRequired($this->address, 'Address')) {
            $isValid = false;
        }

        if (!$this->validateRequired($this->gender, 'Gender')) {
            $isValid = false;
        }

        if (!$this->validateRequired($this->country, 'Country')) {
            $isValid = false;
        }

        if (!$this->validateRequired($this->birth_date, 'Birth Date')) {
            $isValid = false;
        }

        return $isValid;
    }

    public function create() {
        if (!$this->validate()) {
            return false;
        }

        try {
            // Check if email already exists
            $checkQuery = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(":email", $this->email);
            $checkStmt->execute();
            
            if ($checkStmt->rowCount() > 0) {
                ErrorHandler::getInstance()->addError('email', 'Email already exists.');
                return false;
            }

            $query = "INSERT INTO " . $this->table_name . " 
                      SET name=:name, email=:email, password=:password, phone=:phone, 
                          address=:address, gender=:gender, skills=:skills, 
                          country=:country, birth_date=:birth_date";

            $stmt = $this->conn->prepare($query);

            // Sanitize data
            $this->name = htmlspecialchars(strip_tags($this->name));
            $this->email = htmlspecialchars(strip_tags($this->email));
            $this->password = password_hash($this->password, PASSWORD_DEFAULT);
            $this->phone = htmlspecialchars(strip_tags($this->phone));
            $this->address = htmlspecialchars(strip_tags($this->address));
            $this->gender = htmlspecialchars(strip_tags($this->gender));
            $this->skills = htmlspecialchars(strip_tags($this->skills));
            $this->country = htmlspecialchars(strip_tags($this->country));
            $this->birth_date = htmlspecialchars(strip_tags($this->birth_date));

            // Bind values
            $stmt->bindParam(":name", $this->name);
            $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":password", $this->password);
            $stmt->bindParam(":phone", $this->phone);
            $stmt->bindParam(":address", $this->address);
            $stmt->bindParam(":gender", $this->gender);
            $stmt->bindParam(":skills", $this->skills);
            $stmt->bindParam(":country", $this->country);
            $stmt->bindParam(":birth_date", $this->birth_date);

            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            error_log("Create User Error: " . $e->getMessage());
            ErrorHandler::getInstance()->addError('database', 'Failed to create user. Please try again.');
            return false;
        }
    }

    public function readAll() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch(PDOException $e) {
            error_log("Read All Users Error: " . $e->getMessage());
            ErrorHandler::getInstance()->addError('database', 'Failed to retrieve users.');
            return false;
        }
    }

    public function readOne() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$this->id]);

            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if($row) {
                $this->name = $row['name'];
                $this->email = $row['email'];
                $this->password = $row['password'];
                $this->phone = $row['phone'];
                $this->address = $row['address'];
                $this->gender = $row['gender'];
                $this->skills = $row['skills'];
                $this->country = $row['country'];
                $this->birth_date = $row['birth_date'];
                return true;
            }
            
            ErrorHandler::getInstance()->addError('user', 'User not found.');
            return false;
        } catch(PDOException $e) {
            error_log("Read User Error: " . $e->getMessage());
            ErrorHandler::getInstance()->addError('database', 'Failed to retrieve user.');
            return false;
        }
    }

    public function update() {
        if (!$this->validate()) {
            return false;
        }

        try {
            // Check if email already exists for another user
            $checkQuery = "SELECT id FROM " . $this->table_name . " WHERE email = :email AND id != :id LIMIT 1";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(":email", $this->email);
            $checkStmt->bindParam(":id", $this->id);
            $checkStmt->execute();
            
            if ($checkStmt->rowCount() > 0) {
                ErrorHandler::getInstance()->addError('email', 'Email already exists for another user.');
                return false;
            }

            $query = "UPDATE " . $this->table_name . "
                      SET name = :name, email = :email, password = :password, phone = :phone,
                          address = :address, gender = :gender, skills = :skills,
                          country = :country, birth_date = :birth_date
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            // Sanitize data
            $this->name = htmlspecialchars(strip_tags($this->name));
            $this->email = htmlspecialchars(strip_tags($this->email));
            $this->password = htmlspecialchars(strip_tags($this->password));
            $this->phone = htmlspecialchars(strip_tags($this->phone));
            $this->address = htmlspecialchars(strip_tags($this->address));
            $this->gender = htmlspecialchars(strip_tags($this->gender));
            $this->skills = htmlspecialchars(strip_tags($this->skills));
            $this->country = htmlspecialchars(strip_tags($this->country));
            $this->birth_date = htmlspecialchars(strip_tags($this->birth_date));
            $this->id = htmlspecialchars(strip_tags($this->id));

            // Bind values
            $stmt->bindParam(':name', $this->name);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':password', $this->password);
            $stmt->bindParam(':phone', $this->phone);
            $stmt->bindParam(':address', $this->address);
            $stmt->bindParam(':gender', $this->gender);
            $stmt->bindParam(':skills', $this->skills);
            $stmt->bindParam(':country', $this->country);
            $stmt->bindParam(':birth_date', $this->birth_date);
            $stmt->bindParam(':id', $this->id);

            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            error_log("Update User Error: " . $e->getMessage());
            ErrorHandler::getInstance()->addError('database', 'Failed to update user. Please try again.');
            return false;
        }
    }

    public function delete() {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->id);

            if($stmt->execute()) {
                if($stmt->rowCount() > 0) {
                    return true;
                } else {
                    ErrorHandler::getInstance()->addError('user', 'User not found or already deleted.');
                    return false;
                }
            }
            return false;
        } catch(PDOException $e) {
            error_log("Delete User Error: " . $e->getMessage());
            ErrorHandler::getInstance()->addError('database', 'Failed to delete user. Please try again.');
            return false;
        }
    }
}