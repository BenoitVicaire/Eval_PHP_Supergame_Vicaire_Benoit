<?php 
include_once __DIR__ . '/../utils/utils.php';
include_once __DIR__ . '/../model/model_players.php';
include_once __DIR__ . '/../view/header.php';
include_once __DIR__ . '/../view/view_home.php';
include_once __DIR__ . '/../view/footer.php';
class HomeController{
    //ATTRIBUTS
    private string $title = 'Accueil SuperGame';
    private string $message = '';
    private ModelPlayer $model;
    private Header $header;
    private ViewHome $view_home;
    private Footer $footer ;

    //CONSTRUCTEUR
    public function __construct(){
        $this->model = new ModelPlayer(new PDO('mysql:host=localhost;dbname=supergame','root','root',array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)));

        $this->header = new Header();
        $this->view_home = new ViewHome();
        $this->footer = new Footer();
    }

    //GETTER ET SETTER
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }

    public function getMessage(): string { return $this->message; }
    public function setMessage(string $message): self { $this->message = $message; return $this; }

    public function getModel(): ModelPlayer { return $this->model; }
    public function setModel(ModelPlayer $model): self { $this->model = $model; return $this; }

    public function getHeader(): Header { return $this->header; }
    public function setHeader(Header $header): self { $this->header = $header; return $this; }

    public function getHome(): ViewHome { return $this->view_home; }
    public function setHome(ViewHome $viewHome): self { $this->view_home = $viewHome; return $this; }

    public function getFooter(): Footer { return $this->footer; }
    public function setFooter(Footer $footer): self { $this->footer = $footer; return $this; }

    //METHODS
    //Enregistrement d'un nouveau joueur
    public function signUp(){
        if(isset($_POST['submitSignUp'])){
            //Verification des champs vides
            if(!empty($_POST['pseudoSignUp']) && !empty($_POST['emailSignUp']) && !empty($_POST['passwordSignUp']) && !empty($_POST['scoreSignUp'])){
                //verification du format des données
                if(filter_var($_POST['emailSignUp'], FILTER_VALIDATE_EMAIL)){
                    if(filter_var($_POST['scoreSignUp'], FILTER_VALIDATE_INT)){
                        //netoyage des données
                        $pseudo= sanitize($_POST['pseudoSignUp']);
                        $email= sanitize($_POST['emailSignUp']);
                        $password= sanitize($_POST['passwordSignUp']);
                        $score= sanitize($_POST['scoreSignUp']);

                        //hachage password
                        $password = password_hash($password, PASSWORD_DEFAULT);

                        $player = $this->getModel();
                        $player->setPseudo($pseudo)
                                ->setPassword($password)
                                ->setEmail($email)
                                ->setScore($score);
                        $data = $player->getPlayerByMail();

                        //verif data
                        if(empty($data)){
                            $data=$player->addPlayer();
                            $this->setMessage($data);
                        }else{
                            $this->setMessage('Pseudo ou Email Indisponible');
                        }
                                

                    }else{
                        $this->setMessage("Format du score invalide (nombre attendu)");
                    }
                }else{
                    $this->setMessage("Format de l'email invalide");
                }
            }else{
                $this->setMessage("L'un des champs est vide");
            } 
        }
    }
}

?>