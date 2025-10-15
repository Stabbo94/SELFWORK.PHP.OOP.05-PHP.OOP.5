<?php

// Abstract
abstract class Categoria{
    
    abstract public function getMyCategory();
}

// Classi figlie

class Attualità extends Categoria{
    
    public function getMyCategory()
    {
        return "Attualità";
    }
}

class Sport extends Categoria{
    
    public function getMyCategory()
    {
        return "Sport";
    }
}

class Gossip extends Categoria{
    
    public function getMyCategory()
    {
        return "Gossip";
    }
}

class Storia extends Categoria{
    
    public function getMyCategory()
    {
        return "Storia";
    }
}

$attualità = new Attualità();


$gossip = new Gossip();

