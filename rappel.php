<?php 
class Produit{
    private $nom;
    private $prix;
    public function __construct($n="default",$p=100){
        $this->nom=$n;
        $this->prix=$p;
    }
   //set
  public function setNom($n){
    $this->nom=$n;
   } 
  
    public function __toString(){
        return "nom : ".$this->nom." | Prix : ".$this->prix;
    }
   /* public function __call($method,$args){
         return "méthode non définie !!!!";

    }*/

}

$produits=[];

for($i=0;$i<6;$i++){
   $produits[]=new Produit("produit".($i+1),random_int(10,100));
}

foreach($produits as $p):
  echo $p."<br/>";
  //etape 1 ! $p.toString()  => ch 
  // etape 2 : echo ch
endforeach;
$produits[0]->setNom("newNom");

//$tva=$produits[0].calculTva();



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