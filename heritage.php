<?php
 class Employe{
    protected $matricule;
    private $salaire;

    public function __construct($m,$s){
        $this->matricule=$m;
        $this->salaire=$s;
    }

    public function Afficher(){
        return "matricule : $this->matricule | salaire : $this->salaire";
    }
    public function __toString(){
        return "matricule : $this->matricule | salaire : $this->salaire";
    }
 }

 //définir la classe Manager
 class Manager extends Employe{
    public $prime;

    public function __construct($m,$s,$p){
        parent::__construct($m,$s);
        $this->prime=$p;
    }
    public function getMatricule(){
        return $this->matricule;
    }

    public function Afficher(){
        return parent::Afficher()."| prime : $this->prime";
    }
    public function __toString(){
       return parent::__toString()."| prime : $this->prime";
    }
 }

 $m=new Manager(1200,12000,2000);
echo $m."<br/>";
echo $m->getMatricule();

echo $m->matricule;

?>