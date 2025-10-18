<?php
namespace App\repository;

use App\entity\Service ;
use PDO;
use PDOException;

 class ServiceRepository 
{
    private  $connexion;

    public function __construct() {
        $this->connexion=DBConnection::getConnection();
    }


    function selectAllService() {
               $services = [];
        $sql = "SELECT * FROM service";
        try {
            $st = $this->connexion->query($sql);
            $rs = $st->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rs as $row) {
                $t = new Service();
                $t->setId($row['id']);
                $t->setLibelle($row['libelle']);
                $t->setHasManager($row['has_manager']);
                $services[] = $t;
            }

        } catch (PDOException $e) {
            echo "Erreur lors du listing des types : " . $e->getMessage();
        }
        return $services; 
    }

        public function insertService($s) {
        $sql = "INSERT INTO service (libelle, has_manager) VALUES (?, 0)";
        try {
            $ps = $this->connexion->prepare($sql);
            $ps->execute([
                $s->getLibelle()
            ]);
            echo "Service inséré avec succès !\n";
        } catch (PDOException $e) {
            echo "Erreur lors de l'insertion du service : " . $e->getMessage();
        }
    }
    
}
