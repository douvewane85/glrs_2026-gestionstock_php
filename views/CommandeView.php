<?php 
require_once dirname(__DIR__) . '/entity/Commande.php';
require_once dirname(__DIR__) . '/entity/Achat.php';
class CommandeView {

    private function __construct() {
        // Initialize the service
    }

public static function saisieCommande(array $produits): Commande {
    $commande = new Commande();
    do{
    //Add Achat
      $achat = new Achat();
      foreach ($produits as $index => $produit) {
        echo "Index : " . ($index+1) . ", ID: {$produit->getId()}, Name: {$produit->getName()}, Price: {$produit->getPrice()}\n";
      }
        $index = readline("Enter the index of the product to add to the order (or 'done' to finish): ");
        $produit = $produits[$index] ;
        //Assigner le produit à l'achat
        //ManyToOne : Achat (*) <-> Produit (1)
        $achat->setProduct($produit);
        //OneToMany : Produit (1) <-> Achat (*)
        $produit->addAchat($achat);

        $quantity = (int) readline("Enter the quantity for the selected product: ");
        $achat->setQuantity($quantity);

        //Ajouter un achat à la commande
        //OneToMany : Commande (1) <-> Achat (*)
        $commande->addAchat($achat);
        //ManyToOne : Achat (*) <-> Commande (1)
        $achat->setCommande($commande);

     $rep=readline("Do you want to add another product? (yes/no): ");
     if(strtolower($rep) !== 'yes'){
        break;
     }
    }while(true);

    $commande->setEtat("En cours");

    return $commande;
    }

    public static function afficherCommande(Commande $commande): void {
        echo "Commande ID: {$commande->getId()}, Date: {$commande->getDate()}, Etat: {$commande->getEtat()}\n";
        echo "Achats:\n";
        foreach ($commande->getAchats() as $achat) {
            $produit = $achat->getProduct();
            echo "- Produit: {$produit->getName()}, Quantity: {$achat->getQuantity()}, Prix Achat: {$achat->getPrixAchat()}\n";
        }
    }

    public static function afficherCommandes(array $commandes): void {
        foreach ($commandes as $commande) {
            self::afficherCommande($commande);
            echo "-------------------------\n";
        }
    }
       
 


}