<?php
namespace App\entity;
 class Service  
{
    private int $id;
    private string $libelle;
    private bool $has_manager;

        function getId():int  {
       return $this->id; 
    }
    function getLibelle() :string  {
       return $this->libelle; 
    }
    function setId(int $id) :void  {
       $this->id=$id; 
    }
    function setLibelle(string $libelle) :void {
        $this->libelle=$libelle; 
    }
        function getHasManager() :bool  {
       return $this->has_manager; 
    }
    function setHasManager(bool $has_manager) :void {
       $this->has_manager=$has_manager; 
    }
     public function __construct(int $id=0,string $libelle="",bool $has_manager = false) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->has_manager = $has_manager;
     }

         public function toString() : string {
        return "Service [id=" . $this->id . ", libelle=" . $this->libelle . ", has_manager=" .( $this->has_manager ?"OUI" :"NON" ) . "]\n";
    }

}