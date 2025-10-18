<?php
namespace App\entity;

 class TypeEmployer  
{
    private int $id;
    private string $libelle;

    function getId():int  {
       return $this->id; 
    }
    function getLibelle() :string {
       return $this->libelle; 
    }
    function setId(int $id) :void {
       $this->id=$id; 
    }
    function setLibelle(string $libelle) :void  {
       $this->libelle=$libelle; 
    }
     public function __construct(int $id =0,string $libelle="" ) {
        $this->id = $id;
        $this->libelle = $libelle;
     }

     public function __toString() {
        return "Personne [id=" . $this->id . ", libelle=" . $this->libelle . "]";
    }

}