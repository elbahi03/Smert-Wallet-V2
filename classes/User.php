<?php
declare(strict_types=1);

// creation de class User :
class User {

    // funtion de constructeur :
    public function __construct(
        private readonly int $id,
        private string $name,
        private string $email,
        private string $password
    ) {
        if ( $id <= 0 ) {
            throw new InvalidArgumentException('Votre id est invalide.');
        }
        if (trim($name) === "") {
            throw new InvalidArgumentException('Votre name est vide.');
        }
        if (trim($email) === "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Virifier votre email.');
        }
        if (mb_strlen($password) < 8) {
            throw new InvalidArgumentException('Virifier votre mot de passe');
        }

        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    // function de affichage
    public function __toString() {
        return 'votre nom :{this->name}, votre email : {this->email}';
    }

    // function de get id :
    public function getId(): int {
        return $this->id;
    }

    // function de prend valur nom :
    public function getName(): String {
        return $this->name;
    }

    // function de prend valeur email :
    public function getEmail(): String {
        return $this->email;
    }

    // function de modification de valeur nom :
    public function setName(String $new_name): bool {
        if (trim($new_name) === "") {
            throw new InvalidArgumentException('Votre name est vide.');
        } else {
            $this->name = $new_name;
            return true;
        }
    }
    // function de modification de valeur email :
    public function setEmail(String $new_email): bool {
        if (trim($new_email) === "" && !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Votre novelle email.');
        } else {
            $this->email = $new_email;
            return true;
        }
    }
    // function de modification de valeur mots de passe :
    public function setPassword(String $old_password, String $new_password): bool {
        if ($this->password === $old_password) {
            if (mb_strlen($new_password) < 8) {
                throw new InvalidArgumentException('Virifier votre nouvelle mot de passe');
            } else {
                $this->password = $new_password;
                return true ;
            }
        } else {
            throw new InvalidArgumentException('Virifier votre mot de passe');
        }
    }
    
    // affiche le data de objet User :
    public function getData() {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email
        ];
    }
}
