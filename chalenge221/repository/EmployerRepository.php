<?php

namespace App\repository;

use App\entity\Employer;
use App\entity\Service;
use App\entity\TypeEmployer;
use PDO;
use PDOException;

class EmployerRepository
{
    private  $connexion;

    public function __construct()
    {
        $this->connexion = DBConnection::getConnection();
    }


    function selectAllEmployer()
    {
        $employes = [];
        $sql = "SELECT e.*,s.id AS id_service,s.libelle AS nom,s.has_manager,te.id As id_te,te.libelle AS type FROM employer e 
        JOIN service s on s.id=e.service_id 
        JOIN type_employer te on te.id=e.type_employer_id";
        try {
            $st = $this->connexion->query($sql);
            $rs = $st->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rs as $row) {
                $t = new Employer();
                $t->setId($row['id']);
                $t->setNom($row['nom']);
                $t->setTel($row['tel']);
                $t->setSalaire($row['salaire']);

                $s  = new Service();
                $s->setId($row['id_service']);
                $s->setLibelle($row['nom']);
                $t->setService($s);

                $te = new TypeEmployer();
                $te->setId($row['id_te']);
                $te->setLibelle($row['type']);
                $t->setTypeEmployer($te);

                $employes[] = $t;
            }
        } catch (PDOException $e) {
            echo "Erreur lors de la liste des employes : " . $e->getMessage();
        }
        return $employes;
    }
}
