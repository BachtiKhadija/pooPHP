<?php  
/*
1.Crée une classe Produit avec les attributs privés
	  nom 
     prix 
2.Définir la méthode afficherProduit()
3.Ajoute une méthode :calculerTVA() (ex: prix * 0.2) Rend prix privé
4. Ajouter deux constructeurs : par défaut et d'initialisation
5.définir la méthoes toString 
6. Créer un tableau produits
7. ajouter dans le tableau produits 6 instances de type Produit 
     3 instances crées en utilisant le constructeur par défaut 
     3 instances en utilisant le constructeur d'initialisation
8 . afficher la liste des produits dans une table HTML : avec les boutons d'actions : edit , delete et show*/
$showProduit = null;
$editIndex = -1;
$deleteIndex=-1;

$produits=[];
class Produit{
    //q1. définir les attributs privés
    private $nom;
    private $prix;
    
    //définir les constructeurs
    public function __construct($n="default",$p=1){
        $this->nom=$n;
        $this->prix=$p;
    }
    //définir les getters 
    public function getNom(){

    return $this->nom;
    }
    public function getPrix(){

    return $this->prix;
    }

    //les seters 
    public function setNom($n){

    $this->nom=$n;
    }
    public function setPrix($p){

    $this->prix=$p;
    }
    
    //définir la méthode afficherProduit
    public function afficherProduit(){
        echo "nom : ".$this->nom." - prix : ".$this->prix;
    }
    //définir la méthode CalculerTVA
    public function CalculerTVA(){
        return $this->prix*0.2;
    }
    //redefinir toString 
    public function __toString(){
      return "nom : ".$this->nom." - prix : ".$this->prix;

    }

}


/*$p=new Produit("pomme","15");
$p->afficherProduit();
echo "<br/>le taux TVA est : ".$p->CalculerTVA()."<br/>";
echo $p;*/ 
$produits=[];
for($i=0;$i<6;$i++){
    if($i<3){
        $p=new Produit("produit".($i+1),random_int(10,100));
         $produits[]=$p;
        }
    else{
        $p=new Produit();
         array_push($produits,$p);
    }


}



//gérer les clic
if(isset($_GET['delete'])){
    $deleteIndex=$_GET['delete'];
   unset($produits[$deleteIndex]);
    $produits=array_values($produits);
    
    
}
if(isset($_GET['show'])){
    $index = $_GET['show'];
    if(isset($produits[$index])){
        $showProduit = $produits[$index];
    }
}

if(isset($_GET['edit'])){
    $editIndex = $_GET['edit'];
}
if(isset($_POST['update'])){
    $index = $_POST['index'];
    $produits[$index]->setNom($_POST['nom']);
    $produits[$index]->setPrix($_POST['prix']);
    $editIndex = -1;
}







?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
     <div class="container p-4 my-3">
        <div class="my-3">
            <?php if($editIndex != -1): ?>
                <form method="POST" class="mb-3">
                    <input type="hidden" name="index" value="<?= $editIndex ?>">
                    <input type="text" name="nom" value="<?= $produits[$editIndex]->getNom() ?>" class="form-control mb-2">
                    <input type="number" name="prix" value="<?= $produits[$editIndex]->getPrix() ?>" class="form-control mb-2">
                    <button type="submit" name="update" class="btn btn-primary">Modifier</button>
                </form>
            <?php endif; ?>
        </div>
        <form action=""></form>
        <hr>
        <table class="mt-4 table table-striped">
         <thead><tr><th>Nom</th><th>Prix</th><th>Actions</th></tr></thead>
         <tbody>
            <?php   
              if(!empty($produits)):
                 foreach($produits as $i=>$p):
                  echo "<tr><td>".$p->getNom()."</td><td>".$p->getPrix()."</td>
                  <td><a class='btn btn-danger btn-sm' href='?delete=$i'>Delete</a>
<a class='btn btn-warning btn-sm' href='?edit=$i'>Edit</a>
<a class='btn btn-info btn-sm' href='?show=$i'>Show</a></td></tr>";

                 endforeach;


              endif;


             ?>
         </tbody>


        </table>
     </div>
  



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>