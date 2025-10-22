<?php


abstract class category{
    abstract public function getmycategory();
}

class attualita extends category{
    public function getmycategory(){
        return "attualita \n";
    }
}
class sport extends category{
    public function getmycategory(){
        return "sport \n";
    }
}
class gossip extends category{
    public function getmycategory(){
       return "gossip \n";
} }
class storia extends category{
    public function getmycategory(){
        return "storia \n";
    }
}

$sport = new sport();
echo $sport->getmycategory();

