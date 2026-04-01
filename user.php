<?php
class User {
    private $name;
    private $email;
    protected $username;
    protected $password;
    
    public function __construct($name,$email,$username,$password) {
        $this->name = $name;
        $this->email = $email;
        $this->username = $username;
        $this->password = $password;
    }
    public function getName() {
        return $this->name;
    }
    public function getEmail() {
        return $this->email;
    }
}

class Auth extends User {
    use SessionManager;
    
    public function validate($inputUser,$inputPass) {
        if ($this->username===$inputUser && $this->password===$inputPass) {
            $this->saveSession($this->getName(),$this->getEmail());
            return true;
        }
        return false;
    }
}

trait SessionManager {
    public function saveSession($name,$email) {
        session_start();
        $_SESSION['nama'] = $name;
        $_SESSION['email'] = $email;
    }
}
?>