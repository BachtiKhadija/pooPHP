<?php
session_start();
//classe Produit
class Produit {
    public $nom;
    public $prix;
    // constructeur
    public function __construct($n="default",$p=1) {
        $this->nom = $n;
        $this->prix = $p;
    }
    // getters
    public function getNom() {
        return $this->nom;
    }
    public function getPrix() {
        return $this->prix;
    }
    // setters (edit)
    public function setNom($n) {
        $this->nom = $n;
    }
    public function setPrix($p) {
        $this->prix = $p;
    }
    // afficher
    public function afficherProduit() {
        return "Nom : $this->nom - Prix : $this->prix";
    }
    // TVA
    public function calculerTVA() {
        return $this->prix*0.2;
    }
    // toString
    public function __toString() {
        return $this->afficherProduit();
    }
}
//remplir la liste de produits

$produits=$_SESSION["produits"]??[];

if (count($produits)==0) {
    for ($i = 0; $i < 6; $i++) {
        if ($i < 3) {
            $produits[] = new Produit("Produit".($i + 1), random_int(10, 100));
        } else {
            array_push($produits,new Produit());
        }
    }

    $_SESSION['produits'] = $produits;
}


// Action DELETE
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($produits[$index]);
    $produits=array_values($produits);
   $_SESSION['produits'] = $produits;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
// SHOW
$showProduit = null;
if (isset($_GET['show'])) {
    $index = $_GET['show'];
    if (isset($produits[$index])) {
        $showProduit = $produits[$index];
    }
}
// EDIT (affichage formulaire)
$editIndex = -1;
if (isset($_GET['edit'])) {
    $editIndex = $_GET['edit'];
}
// UPDATE
if (isset($_POST['update'])) {//if($_SERVER['REQUEST_METHOD']=='POST')
    $index = $_POST['index'];
    $produits[$index]->setNom($_POST['nom']);
    $produits[$index]->setPrix($_POST['prix']);
   $_SESSION['produits'] = $produits;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-4">Liste des Produits</h2>

    <!-- SHOW -->
    <?php if (!is_null($showProduit)): ?>
        <div class="alert alert-info">
            <strong>Détails du produit :</strong><br>
            Nom : <?= $showProduit->getNom() ?><br>
            Prix : <?= $showProduit->getPrix() ?><br>
            TVA : <?= $showProduit->calculerTVA() ?>
        </div>
    <?php endif; ?>
    <!-- EDIT -->
    <?php if($editIndex != -1):?>
        <div class="card mb-3">
            <div class="card-header">Modifier Produit</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="index" value="<?= $editIndex ?>">
                    <input type="text" name="nom"
                           value="<?=$produits[$editIndex]->getNom() ?>"
                           class="form-control mb-2" required>
                    <input type="number" name="prix"
                           value="<?= $produits[$editIndex]->getPrix() ?>"
                           class="form-control mb-2" required>
                    <button type="submit" name="update" class="btn btn-success">
                        Enregistrer
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- TABLE -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>

        <?php foreach ($produits as $i => $p): ?>
            <tr>
                <td><?= $p->getNom() ?></td>
                <td><?= $p->prix ?></td>
                <td>
                    <a class="btn btn-info btn-sm" href="?show=<?= $i ?>">Show</a>
                    <a class="btn btn-warning btn-sm" href="?edit=<?= $i ?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="?delete=<?= $i ?>"
                       >
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>