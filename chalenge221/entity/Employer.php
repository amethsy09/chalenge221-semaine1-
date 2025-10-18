<?php
namespace App\entity;

 class Employer  
{
    private int $id;
    private string $nom;
    private string $tel;
    private float $salaire;
    private ?Service $service;
    private ?TypeEmployer $typeEmployer;
    
            function getId():int  {
       return $this->id; 
    }
    function setId(int $id) :void  {
       $this->id=$id; 
    }
    function getNom() :string  {
       return $this->nom; 
    }
    function setNom(string $nom) :void {
        $this->nom=$nom; 
    }
        function getTel() :string  {
       return $this->tel; 
    }
    function setTel(string $tel) :void {
       $this->tel=$tel; 
    }
        function getSalaire() :float  {
       return $this->salaire; 
    }
    function setSalaire(string $salaire) :void {
       $this->salaire=$salaire; 
    }
        function getService() :Service  {
       return $this->service; 
    }
    function setService(?Service $service) :void {
       $this->service=$service; 
    }
        function getTypeEmployer() :TypeEmployer  {
       return $this->typeEmployer; 
    }
    function setTypeEmployer(?TypeEmployer $typeEmployer) :void {
       $this->typeEmployer=$typeEmployer; 
    }
     public function __construct(int $id=0,string $nom="",string $tel="" ,float $salaire=0,?Service $service=null,?TypeEmployer $typeEmployer=null  ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->tel = $tel;
        $this->salaire = $salaire;
        $this->service = $service;
        $this->typeEmployer = $typeEmployer;
     }

         public function toString() {
        return "Personne [id=" . $this->id . ", nom=" . $this->nom . ", tel=" . $this->tel . ", salaire=" . $this->salaire . ", service=" . $this->service->getLibelle() . ", typeEmployer=" . $this->typeEmployer->getLibelle() . "]\n";
    }

    
}
