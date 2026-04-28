<?php
   class User{
     //déclaration des attributs
     //portée attrName [= defaultValue] 
     //portée =>[private,protected,public]
      private $login="user@mail.com";
      private $pwd="123@";
   
       // constructeur d'initialisation et par défaut
       public function __construct($l="default",$p="default"){
            $this->login=$l;
            $this->pwd=$p;
       }
      //ajouter la méthode Afficher
      //méthode d'instance : on doit une instance pour l utilise
       //$this =>va  être masquée par l'instance
      public function Afficher(){
           echo "Login : ".$this->login." - pwd : ".$this->pwd."";
      }
      public function __toString(){
        //retourne la version sring de $this
        return "login:".$this->login."-pwd:".$this->pwd;
      }

   }

   //instancier un objet de type user 
   $u=new User('u1@gmail.com','123456');//$u instance de la classe User 
   //via $u on peut appeler la méthode Affiche( méthode d'instance)
    //$u->Afficher();

    echo $u;
    //etap1 : invoke __toString to convert $u to str 

    //etap2 : display output of step1
   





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