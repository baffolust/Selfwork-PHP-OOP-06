<!-- In questa versione ho modificato i metodi getMyCategory() sostituendo echo con return-->

<?php

abstract class Category{
    public abstract function getMyCategory();
}

class Attualita extends Category{
    public function getMyCategory(){
        return "Attualità";
    }
}

class Sport extends Category{
    public function getMyCategory(){
        return "Sport";
    }
}

class Gossip extends Category{
    public function getMyCategory(){
        return "Gossip";
    }
}

class Storia extends Category{
    public function getMyCategory(){
        return "Storia";
    }
}

