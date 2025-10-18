<?php
// On démarre le code PHP

// On inclut automatiquement les fichiers nécessaires via Composer (bibliothèques, classes, etc.)
require_once "vendor/autoload.php";

// On importe les classes (outils) qu'on va utiliser depuis d'autres fichiers du projet
use App\config\Container;      // Classe qui fournit les services (comme une boîte à outils centrale)
use App\vues\EmployerVu;       // Classe qui gère l'affichage des employés
use App\vues\MenuVu;           // Classe qui affiche le menu à l'utilisateur
use App\vues\ServiceVu;        // Classe qui gère l'affichage et la saisie des services

// Fonction principale du programme : tout commence ici
function main() :void {
    try {
        // On récupère une seule instance du Container (boîte magique qui donne accès aux services)
        $container = Container::getInstance();

        // On crée un objet pour gérer les services, avec les outils nécessaires fournis par le container
        $serviceVu = new ServiceVu($container->getServicesService());

        // On crée un objet pour gérer les employés, avec les outils nécessaires fournis par le container
        $employerVu = new EmployerVu($container->getEmployerService());

        // Début d'une boucle qui tourne tant que l'utilisateur ne choisit pas de quitter
        do {
            // On affiche le menu et on récupère le choix de l'utilisateur (un chiffre)
            $choix = MenuVu::menu();

            // En fonction du chiffre entré par l'utilisateur, on fait une action différente
            switch ($choix) {
                case 1:
                    // Si choix = 1 → on demande à l'utilisateur de saisir un nouveau service
                    $serviceVu->saisiService();
                    break;

                case 2:
                    // Si choix = 2 → on affiche tous les services déjà enregistrés
                    $serviceVu->afficheService();
                    break;

                case 3:
                    // Si choix = 3 → fonction pas encore faite, on affiche juste un message temporaire
                    echo "en attente";
                    break;

                case 4:
                    // Si choix = 4 → on affiche tous les employés
                    $employerVu->afficheEmployer();
                    break;

                case 5:
                    // Si choix = 5 → on affiche un message d'au revoir et on quitte la boucle
                    echo "Au revoir!!!";
                    break;

                default:
                    // Si l'utilisateur entre un chiffre invalide → on affiche un message d'erreur
                    echo "Choix invalide";
                    break;
            }

        // La boucle continue tant que l'utilisateur ne choisit pas 5 (quitter)
        } while ($choix != 5);
    } catch (\Throwable $th) {
        // Si une erreur se produit n'importe où dans le bloc try, elle est attrapée ici
        // Et on affiche un message d'erreur avec les détails
        echo "erreur détectée: " . $th->getMessage();
    }
}

// On appelle la fonction main → cela lance le programme
main();
