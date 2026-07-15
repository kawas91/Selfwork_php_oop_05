<?php

// Category
// -- Attualita'
// -- Sport
// -- Gossip
// -- Storia

abstract class Category
{
    abstract public function getMyCategory();
}

class Attualita extends Category
{
    public function getMyCategory()
    {
        echo "La mia categoria è Attualità";
    }
}

class Sport extends Category
{
    public function getMyCategory()
    {
        echo "La mia categoria è Sport";
    }
}

class Gossip extends Category
{
    public function getMyCategory()
    {
        echo "La mia categoria è Gossip";
    }
}

class Storia extends Category
{
    public function getMyCategory()
    {
        echo "La mia categoria è Storia";
    }
}

$rivista = new Attualita();

// print_r($panda);

$rivista->getMyCategory();
