<?php

require_once('class.php');

class Post{
    private $title;
    private $category;
    private $tag;
    
    public function __construct($titolo, Categoria $categoria, $tag)
    {
        $this->title = $titolo;
        $this->category = $categoria;
        $this->tag = $tag;
    }
    
    public function getTitle(){
        return $this->title;
    }
    
    public function getCatgory(){
        return $this->category->getMyCategory();
    }
    
    public function getTag(){
        return $this->tag;
    }
    
}

$post = new Post("Titolo", new Attualità(), "tag 1");
$post1 = new Post("Titolo numero 2", new Gossip(), "tag 2");

echo $post -> getCatgory();
echo $post1 -> getTitle();