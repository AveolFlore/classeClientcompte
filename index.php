<?php

//  CLASSE CLIENT
class Client {
    private string $nom;
    private string $prenom;
    private string $email;
    private array  $comptes = [];

    public function __construct(string $nom, string $prenom, string $email) {
        $this->nom    = $nom;
        $this->prenom = $prenom;
        $this->email  = $email;
    }

    public function getNom(): string    { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getEmail(): string  { return $this->email; }
    public function setNom(string $v): void    { $this->nom = $v; }
    public function setPrenom(string $v): void { $this->prenom = $v; }
    public function setEmail(string $v): void  { $this->email = $v; }

    public function ajouterCompte(CompteBancaire $c): void { $this->comptes[] = $c; }

    public function afficherComptes(): void {
        echo "Comptes de {$this->prenom} {$this->nom} :\n";
        foreach ($this->comptes as $c) echo "  - " . $c->afficher() . "\n";
    }

    public function afficher(): string {
        return "{$this->prenom} {$this->nom} ({$this->email})";
    }
}

//  CLASSE COMPTE BANCAIRE (parent)
class CompteBancaire {
    private string $numero;
    private float  $solde;
    private Client $client;

    public function __construct(string $numero, float $solde, Client $client) {
        $this->numero = $numero;
        $this->solde  = $solde;
        $this->client = $client;
    }

    public function getNumero(): string  { return $this->numero; }
    public function getSolde(): float    { return $this->solde; }
    public function getClient(): Client  { return $this->client; }

    protected function setSolde(float $solde): void { $this->solde = $solde; }

    public function deposer(float $montant): string {
        if ($montant <= 0) return " Montant invalide.";
        $this->solde += $montant;
        return " Dépôt {$montant} €. Solde: {$this->solde} €";
    }

    public function retirer(float $montant): string {
        if ($montant <= 0)          return " Montant invalide.";
        if ($montant > $this->solde) return " Solde insuffisant: {$this->solde} €";
        $this->solde -= $montant;
        return " Retrait {$montant} €. Solde: {$this->solde} €";
    }

    public function afficher(): string {
        return "Compte {$this->numero} | Solde: {$this->solde} €";
    }
}

//  COMPTE COURANT (hérite)
class CompteCourant extends CompteBancaire {
    private float $decouvertMax;

    public function __construct(string $num, float $solde, Client $client, float $decouvert = 500.0) {
        parent::__construct($num, $solde, $client);
        $this->decouvertMax = $decouvert;
    }

    public function retirer(float $montant): string {
        if ($montant <= 0) return " Montant invalide.";
        if (($this->getSolde() - $montant) < -$this->decouvertMax)
            return " Découvert max ({$this->decouvertMax} €) dépassé.";
        $this->setSolde($this->getSolde() - $montant);
        return " Retrait {$montant} €. Solde: {$this->getSolde()} €";
    }
}

//  COMPTE EPARGNE (hérite)
class CompteEpargne extends CompteBancaire {
    public function retirer(float $montant): string {
        if ($montant <= 0) return " Montant invalide.";
        if ($montant > $this->getSolde())
            return " Épargne: solde négatif interdit. Solde: {$this->getSolde()} €";
        $this->setSolde($this->getSolde() - $montant);
        return " Retrait {$montant} €. Solde: {$this->getSolde()} €";
    }
}


//  TESTS

$alice   = new Client("Dupont", "Alice", "alice@mail.com");
$courant = new CompteCourant("FR001", 200.0, $alice, 500.0);
$epargne = new CompteEpargne("FR002", 800.0, $alice);

$alice->ajouterCompte($courant);
$alice->ajouterCompte($epargne);
$alice->afficherComptes();

echo $courant->deposer(300)  . "\n"; 
echo $courant->retirer(600)  . "\n"; 
echo $courant->retirer(500)  . "\n"; 

echo $epargne->retirer(200)  . "\n"; 
echo $epargne->retirer(9999) . "\n"; 