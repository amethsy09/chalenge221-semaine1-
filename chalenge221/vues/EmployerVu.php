<?php
namespace App\vues;

use App\services\EmployerService;

class EmployerVu
{
    public function __construct(private EmployerService $employerService) {
    }

    public function afficheEmployer() : void {
        echo "====La liste des employer====\n";
        $employes = $this->employerService->listerEmployers();
        if (empty($employes)) {
            echo "Aucun Employer disponibles pour le moment.";
            return;
        }
        foreach ($employes as  $value) {
            echo $value->toString();
        }

    }
}