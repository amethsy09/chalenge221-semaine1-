<?php
namespace App\services;

use App\repository\EmployerRepository;

class EmployerService
{

    public function __construct(private EmployerRepository $employerRepository) {
    }

    public function listerEmployers() {
        return $this->employerRepository->selectAllEmployer();
    }
}