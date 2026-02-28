<?php 
require_once dirname(__DIR__) . '/entity/Achat.php';
class Produit {
    private int $id;
    private string $name;
    private float $price;
    private int  $quantity;
    private static int $counter = 1;

    //  Proprietes de relation ou navigation
       private array $achats;
    public function __construct(int|null $id=null, ?string $name=null, float $price=0, int $quantity=0) {
        $this->id = $id ?? self::$counter++;
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function getId(): int {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getPrice(): float {
        return $this->price;
    }
    public function getQuantity(): int {
        return $this->quantity;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }
    public function setName(string $name): void {
        $this->name = $name;
    }
    public function setPrice(float $price): void {
        $this->price = $price;
    }
    public function setQuantity(int $quantity): void {
        $this->quantity = $quantity;
    }

    public function decreaseQuantity(int $qte): void {
        if ($qte > $this->quantity) {
            throw new Exception("Not enough quantity available");
        }
        $this->quantity -= $qte;
    }

    public function __toString()
    {
        return "Produit{id=$this->id, name='$this->name', price=$this->price, quantity=$this->quantity}";
    }

    public function getAchats(): array {
        return $this->achats;
    }
    
    public function addAchat(Achat $achat): void {
        $this->achats[] = $achat;
    }
    public function removeAchat(Achat $achatToRemove): void {
         $achats = [];
        foreach ($this->achats as $achat) {
           if ($achat->getId() !== $achatToRemove->getId()) {
            $achats[] = $achat;
           }
        }
        $this->achats = $achats;
    }
}