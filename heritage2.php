<?php  
 abstract class Form
 {
    
    public $color;
    public function __construct($couleur){
       
        $this->color=$couleur;
    }
    public abstract function CalculerSurface();
    public abstract function CalculerPerimetre();
    public abstract function CalculerVolume();

    public function __toString(){
        return "color : $this->color";
    }
 }

 //$f=new Form([10,12],"blue"); une classe abstraite est non instanciable
 //echo $f;
 class Carre extends Form{
    public $a;
    public function __construct($a,$color){
        parent::__construct($color);
        $this->a=$a;
       
    }
  public  function CalculerSurface(){
           return pi()*pow($this->a,2);
  }  
    public  function CalculerPerimetre(){
           return $this->a*4;
  }
  public  function CalculerVolume(){
           return pow($this->a,3);
  }
     public function __toString(){
        return "Cote : $this->a |".parent::__toString();
    }
 }


 $t=new Carre(12,'blue');
 echo $t;






?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>