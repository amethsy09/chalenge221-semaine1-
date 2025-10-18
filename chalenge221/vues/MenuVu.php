<?php
namespace App\vues;
class MenuVu
{
    public static function menu() {
    echo "===============Menu================\n";
    echo "1: Enregistrer un service\n";
    echo "2: Lister tout  les services\n";
    echo "3: creer un employe\n";
    echo "4: Lister tout les employes\n";
    echo "5: Quitter\n";
    echo "Veuillez faire votre choix : ";
    $choix = trim(fgets(STDIN));
    return (int)$choix;
}
}