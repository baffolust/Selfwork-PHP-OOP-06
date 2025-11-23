<!--
Selfwork PHP OOP 6
Crea un nuovo file chiamato index.php e, importando la classe appena creata, crea una classe Post con i seguenti attributi:
Titolo
Categoria
Tag

Crea delle istanze di classe Post, iniettando la dipendenze Categoria all’interno dell’attributo dedicato. Crea anche dei metodi per visualizzare gli articoli completi.
-->$_COOKIE
<?php

require "./category.php";

class Post{

    public $title;
    public $category;
    public $tag;

    public function __construct($_title, Category $_category, $_tag){
        $this->title = $_title;
        $this->tag = $_tag;
        $this->category = $_category;
    }

    public function showPost(){
        echo "Titolo: $this->title \n";
        echo "Categoria: " . $this->category->getMyCategory() . " \n";
        echo "Titolo: $this->tag";
    }
}

$post1 = new Post("Classifica di serie A", new Sport, "Fiorentina-Juve");
$post2 = new Post("Serie TV in uscita", new Attualita, "Stranger Things");