<?php 
require_once dirname(__DIR__) . '/entity/Produit.php';
require_once dirname(__DIR__) . '/entity/Commande.php';
class Achat{
    private int $id;
    private int $quantity;
    private float $prixAchat;

    //Proprietes de relation ou navigation
    private Produit $product;
    private Commande $commande;

    private static int $counter = 1;

    public function __construct(int|null $id=null, ?Produit $product=null, ?Commande $commande=null, int $quantity=0) {
        $this->id = $id ?? self::$counter++;
        if ($product) {
            $this->setProduct($product);
        }
        if ($commande) {
            $this->setCommande($commande);
        }
        $this->quantity = $quantity;
        $this->prixAchat = $product ? $product->getPrice() : 0;
    }

    public function getId(): int {
        return $this->id;
    }
   
   

  
    public function getQuantity(): int {
        return $this->quantity;
    }
    public function getPrixAchat(): float {
        return $this->prixAchat;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }
   
    public function setQuantity(int $quantity): void {
        $this->quantity = $quantity;
    }
    public function setPrixAchat(float $prixAchat): void {
        $this->prixAchat = $prixAchat;
    }
    public function __toString()
    {
        return "Achat{id=$this->id, product={$this->product}, quantity=$this->quantity, prixAchat=$this->prixAchat}";
    }

    public function calculateTotal(): float {
        return $this->quantity * $this->prixAchat;
    }
    public function getCommande(): Commande {
        return $this->commande;
    }
    public function setCommande(Commande $commande): void {
        $this->commande = $commande;
    
    }
    

    /**
     * Get the value of product
     */
    public function getProduct(): Produit
    {
        return $this->product;
    }

    /**
     * Set the value of product
     */
    public function setProduct(Produit $product): self
    {
        $this->product = $product;

        return $this;
    }
}