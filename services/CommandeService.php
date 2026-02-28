<?php 
require_once dirname(__DIR__) . '/entity/Commande.php';
class CommandeService {
    private static array $commandes = [];
    private static int $nbreCommande = 0;

    private function __construct() {
        // Initialize the service
    }

    public static function addCommande(Commande $commande): bool {
        if (self::$nbreCommande >= 100) {
            return false; // Maximum capacity reached
        }
         self::$nbreCommande++;
        self::$commandes[self::$nbreCommande] = $commande;
        return true;
       
    }

    public  static function getCommandes(array &$commandes): void {
        $commandes = self::$commandes;
    }

    public static function findCommandeById(int $id): ?Commande {
        foreach (self::$commandes as $commande) {
            if ($commande->getId() === $id) {
                return $commande;
            }
        }
        return null;
    }

    public static function findCommandeByEtat(string $etat, array &$result): void {
        $result = [];
        foreach (self::$commandes as $commande) {
            if ($commande->getEtat() === $etat) {
                $result[] = $commande;
            }
        }

    }


}