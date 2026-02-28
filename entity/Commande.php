<?php 
require_once dirname(__DIR__) . '/entity/Achat.php';
class Commande{
    private int $id;
    private string $date;
    private string $etat;

    private static int $counter = 1;
      //Proprietes de relation ou navigation
      private array $achats;
    public function __construct(int|null $id=null, ?string $date=null, array $achats=[], string $etat='en cours') {
        $this->id = $id ?? self::$counter++;
        $this->date = $date ?? date('Y-m-d');
        $this->achats = $achats;
        $this->etat = $etat;

    }

    public function getId(): int {
        return $this->id;
    }
    public function getDate(): string {
        return $this->date;
    }
    public function getAchats(): array {
        return $this->achats;
    }
    public function getEtat(): string {
        return $this->etat;
    }
    public function setId(int $id): void {
        $this->id = $id;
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
    
    public function setDate(string $date): void {
        $this->date = $date;
    }
    public function setEtat(string $etat): void {
        $this->etat = $etat;
    }

    public function calculateTotal(): float {
        $total = 0;
        foreach ($this->achats as $achat) {
            $total += $achat->calculateTotal();
        }
        return $total;
    }

    public function __toString()
    {
        return "Commande{id=$this->id, etat='$this->etat', total={$this->calculateTotal()}}";
    }
}