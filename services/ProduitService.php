<?php 
require_once dirname(__DIR__) . '/entity/Produit.php';
class ProduitService {
    private static  array $produits = [];
    private static int $nbreProduit = 0;

    private function __construct() {
        // Initialize the service
    }

    public static function addProduit(Produit $produit): bool {
        if (self::$nbreProduit >= 100) {
            return false; // Maximum capacity reached
        }
         self::$nbreProduit++;
        self::$produits[self::$nbreProduit] = $produit;
        return true;
       
    }

    public  static function getProduits(array &$produits): void {
        $produits = self::$produits;
    }

    public static function findProduitById(int $id): ?Produit {
        foreach (self::$produits as $produit) {
            if ($produit->getId() === $id) {
                return $produit;
            }
        }
        return null;
    }

    public static function initializeSampleData(): void {
        self::addProduit(new Produit(null, "Laptop", 999.99, 10));
        self::addProduit(new Produit(null, "Smartphone", 499.99, 20));
        self::addProduit(new Produit(null, "Headphones", 199.99, 15));
    }

}