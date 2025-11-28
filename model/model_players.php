<?php
//MODEL POUR LA CLASS MODELPLAYER
class ModelPlayer {
    //ATTRIBUTS
    private ?int $id_user;
    private ?string $pseudo;
    private ?string $email;
    private ?int $score;
    private ?string $password;
    private ?PDO $bdd;

    //CONSTRUCTEUR
    public function __construct(?PDO $bdd){
        $this->bdd = $bdd;
    }

    //GETTER ET SETTER
    public function getBDD():?PDO{
        return $this->bdd;
    }
  
    public function setBDD(?PDO $newBdd):ModelPlayer{
        $this->bdd = $newBdd;
        return $this;
    }
    
    public function getIdUser(): ?int { return $this->id_user; }
    public function setIdUser(?int $id_user): self { $this->id_user = $id_user; return $this; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(?string $pseudo): self { $this->pseudo = $pseudo; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): self { $this->email = $email; return $this; }

    public function getScore(): ?int { return $this->score; }
    public function setScore(?int $score): self { $this->score = $score; return $this; }
    
    public function getPassword(): ?string { return $this->password; }
    public function setPassword(?string $password): self { $this->password = $password; return $this; }
    
    //METHOD
    // addPlayer() est la méthode pour enregistrer un joueur avec son pseudo, son email, son score et son mot de passe en BDD
    public function addPlayer():string{
        try{
            $req = $this->getBDD()->prepare("INSERT INTO players (pseudo, email, score, psswrd) VALUES(?,?,?,?)");

            $pseudo = $this->getPseudo();
            $email = $this->getEmail();
            $score = $this->getScore();
            $password = $this->getPassword();

            $req->bindParam(1,$pseudo,PDO::PARAM_STR);
            $req->bindParam(2,$email,PDO::PARAM_STR);
            $req->bindParam(3,$score,PDO::PARAM_STR);
            $req->bindParam(4,$password,PDO::PARAM_STR);

            $req->execute();

            $data = $req->fetchAll();

            $message = " Le compte de $pseudo a bien été créer";
            return $message;
        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //getPlayers() est la méthode pour récupérer toute la liste des joueurs avec leurs données depuis la BDD.
    public function getPlayers():array{
        try{
            $req = $this->getBDD()->prepare('SELECT p.pseudo, p.email, p.score, p.psswrd, p.id FROM players p ');

            $req->execute();

            $data = $req->fetchAll();
            return $data;
        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
    //getPlayerByMail() est la méthode pour récupérer les données d’un joueur unique que l’on cherche grâce à son email.
    public function getPlayerByMail():array{
        try{
            $req = $this->getBDD()->prepare('SELECT p.pseudo, p.email, p.score, p.psswrd, p.id FROM players p WHERE p.email = ? LIMIT 1');

            $email = $this->getEmail();

            $req->bindParam(1,$email,PDO::PARAM_STR);

            $req->execute();

            $data = $req->fetch();
            return $data ?: [];
        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
}
?>