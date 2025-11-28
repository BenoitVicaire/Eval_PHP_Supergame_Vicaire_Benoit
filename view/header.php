<?php
class Header {
    //ATTRIBUT
    private string $title = '';
    private string $style = '';

    //CONSTRUCTEUR
    public function __construct(){}

    //GETTER ET SETTER
    public function getTitle():string{
        return $this->title;
    }

    public function setTitle(string $newTitle):Header{
        $this->title=$newTitle;
        return $this;
    }

    public function getStyle():string{
        return $this->style;
    }

    public function setStyle(string $newStyle):Header{
        $this->style=$newStyle;
        return $this;
    }

    //METHODE
    public function renderHeader():string{
        

        return "<!DOCTYPE html>
                <html lang='en'>
                <head>
                    

                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>".$this->getTitle()."</title>
                    ".($this->style ? "<link rel='stylesheet' href='" . htmlspecialchars($this->style, ENT_QUOTES) . "'>" : "") . "
                    
                </head>
                <body>
                    <header>
                        <nav></nav>
                    </header>
                    <main>";
    }
}
?>


                
                
        

 