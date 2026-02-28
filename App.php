<?php 
require_once __DIR__.'/services/ProduitService.php';
require_once __DIR__.'/services/CommandeService.php';
require_once __DIR__.'/views/CommandeView.php';
require_once __DIR__.'/entity/Produit.php';
require_once __DIR__.'/entity/Achat.php';
require_once __DIR__.'/entity/Commande.php';
class App {
    private function __construct() {
        // Initialize the application
    }

    public static function run() {
        do {
            $choice = self::menu();
            ProduitService::initializeSampleData(); // Initialize sample products
            switch ($choice) {
                case 1:
                    // Enregister commande
                     $produits = [];
                     ProduitService::getProduits($produits);
                    $commande = CommandeView::saisieCommande($produits);
                   if (CommandeService::addCommande($commande)) {
                        echo "Commande added successfully.\n";
                    } else {
                        echo "Failed to add commande. Maximum capacity reached.\n";
                    # code...
                   }
                    break;
                case 2:
                    // Afficher les commandes
                    $commandes = [];
                    CommandeService::getCommandes($commandes);
                    CommandeView::afficherCommandes($commandes);
                    break;
                case 3:
                    // Filter les commandes par etat
                    $etat = readline("Enter the state to filter by: ");
                    $filteredCommandes = [];
                    CommandeService::findCommandeByEtat($etat, $filteredCommandes);
                    if (empty($filteredCommandes)) {
                        echo "No commandes found with state '$etat'.\n";
                    } else {
                        CommandeView::afficherCommandes($filteredCommandes);
                    }
                    break;
                case 4:
                    echo "Exiting application.\n";
                    return;
            }
        } while (true);
    }
    public static function menu():string {
        // Display the menu
        echo "1-Enregister commmande\n";
        echo "2-Afficher les commandes\n";
         echo "3-Filter les commandes par etat\n";
        echo "4-Quitter\n";
        $choice = readline("Enter your choice: ");
        return $choice;
    }
}

App::run();