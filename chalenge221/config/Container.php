<?php
namespace App\config;

use App\repository\EmployerRepository;
use App\repository\ServiceRepository;
use App\services\EmployerService;
use App\services\ServicesService;

class Container
{
    private static  ?self $instance=null;
    private   ServiceRepository $serviceRepository ;
    private   EmployerRepository $employerRepository;
    private   ServicesService $servicesService;
    private   EmployerService $employerService;

    private function __construct() {
      $this->serviceRepository=new ServiceRepository();
      $this->employerRepository=new EmployerRepository();
      $this->servicesService=new ServicesService($this->serviceRepository);
      $this->employerService=new EmployerService($this->employerRepository);

    }
     
 public static   function getInstance() : Container {
     if (self::$instance==null) {
        self::$instance=new self();
     } 
     return self::$instance;  
    }

 public  function getServiceRepository() : ServiceRepository {
     return $this->serviceRepository;  
    }
    
    public  function getServicesService() : ServicesService { 
      return $this->servicesService;  
    }
    public  function getEmployerRepository() : EmployerRepository {
        return $this->employerRepository;  
       }
           public  function getEmployerService() : EmployerService { 
      return $this->employerService;  
    }

}