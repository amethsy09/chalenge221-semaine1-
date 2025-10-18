<?php
namespace App\vues;

use App\entity\Service;
use App\services\ServicesService;

class ServiceVu
{
    public function __construct(private ServicesService $servicesService) {
    }

    public function afficheService() : void {
        echo "====La liste des services====\n";
        $services = $this->servicesService->listerServices();
        if (empty($services)) {
            echo "Aucun Services disponibles pour le moment.";
            return;
        }
        foreach ($services as  $value) {
            echo $value->toString();
    }  
}

public  function  saisiService() {
   echo "Ajout service" ;
 $libelle=readline("Veuillez saisir un service");
 $service = new Service(0,$libelle);
 $this->servicesService->ajouterServices($service);
}
}