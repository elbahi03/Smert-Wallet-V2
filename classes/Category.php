<?php

declare(strict_types=1);

// creation de class categories :
class categories
{

    // funtion de constructeur :
    public function __construct(
        private string $name,
        private ?string $description = null,
    ) {
        if (trim($name) === "") {
            throw new InvalidArgumentException('Votre name est vide.');
        }

        $this->name = $name;
        $this->description = $description;
    }

    // function de affichage
    public function __toString()
    {
        return 'categorie {this->name},  : {this->description}';
    }

    // function de prend valur nom :
    public function getName() :String
    {
        return $this->name;
    }

    // function de prend valeur email :
    public function getDescription() :String
    {
        return $this->description;
    }

    // function de modification de valeur nom :
    public function setName(String $new_name)
    {
        if (trim($new_name) === "") {
            throw new InvalidArgumentException('Votre name est vide.');
        } else {
            $this->name = $new_name;
        }
    }

    // function de modification de valeur email :
    public function setDescription(String $new_description){
            $this->description = $new_description;
    }

    // affiche le data de objet User :
    public function getData()
    {
        return [
            "name" => $this->name,
            "description" => $this->description
        ];
    }
}
