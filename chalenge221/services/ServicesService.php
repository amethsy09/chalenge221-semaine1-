<?php
namespace App\services;

use App\repository\ServiceRepository;

class ServicesService
{

    public function __construct(private ServiceRepository $serviceRepository) {
    }

    public function listerServices() {
        return $this->serviceRepository->selectAllService();
    }
    public function ajouterServices($s) {
         $this->serviceRepository->insertService($s);
    }
}