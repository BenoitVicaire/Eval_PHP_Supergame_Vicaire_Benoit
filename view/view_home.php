<!-- VIEW DE LA PAGE D'ACCUEIL -->

<?php 
class ViewHome {
    private string $message ='';
    private array $players = [];

    public function __construct(string $message ='',array $players =[]){
        $this->message = $message;
        $this->players = $players;
    }

    public function setMessage(string $message): self {
        $this->message = $message;
        return $this;
    }

    public function setPlayers(array $players): self{
        $this->players = $players;
        return $this;
    }
    public function render(){
        ?>

        <!-- Formulaire d'inscription --> 
        <section>
            <h2>Inscription d'un nouveau Joueur</h2>
            <form action="" method=POST>
                <label for="pseudoSignUp">Votre Pseudo</label>
                <input type="text" name="pseudoSignUp" id="pseudoSignUp">

                <label for="emailSignUp">Votre Email</label>
                <input type="email" name="emailSignUp" id="emailSignUp">

                <label for="passwordSignUp">Votre Mot de Passe</label>
                <input type="password" name="passwordSignUp" id="passwordSignUp">

                <label for="scoreSignUp">Votre Score</label>
                <input type="number" name="scoreSignUp" id="scoreSignUp">

                <input type="submit" value="Enregistrer le joueur" name="submitSignUp">
            </form>

            <?php if(!empty($this->message)): ?>
                <div class="message"><?=$this->message ?></div>
                <?php endif; ?>

        <section id="playerList">

    <!-- Liste des joueurs --> 
    <h2>Liste des joueurs</h2>
    <?php if (!empty($this->players)): ?>
        <?php foreach($this->players as $p): ?>
            <div class="card">
                <p><span class="name"><strong><?= htmlspecialchars($p['pseudo'], ENT_QUOTES) ?></strong></span></p> 
                <p><?= htmlspecialchars($p['score'], ENT_QUOTES) ?></p>
                <p><?= htmlspecialchars($p['email'], ENT_QUOTES) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun joueur enregistré.</p>
    <?php endif; ?>
</section>
<?php
    }
}

?>
