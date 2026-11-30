<?php
require_once 'includes/data.php';

$modeleDemande = isset($_GET['modele']) ? strtolower(trim($_GET['modele'])) : 'bike5';

if (array_key_exists($modeleDemande, $modeles)) {
    $cleActive = $modeleDemande;
} else {
    $cleActive = 'bike5';
}

$veloCourant = $modeles[$cleActive];

include 'includes/header.php';
?>

<section class="page-produit" aria-labelledby="produit-titre">
    <div class="container produit-grid">
        <div class="produit-image-grand">
            <img
                src="asset/image/<?php echo htmlspecialchars($veloCourant['image'], ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($veloCourant['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                width="900"
                height="650"
            >
        </div>

        <div class="produit-infos">
            <p class="eyebrow"><?php echo htmlspecialchars($veloCourant['categorie'], ENT_QUOTES, 'UTF-8'); ?></p>
            <h1 id="produit-titre"><?php echo htmlspecialchars($veloCourant['nom'], ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="prix-produit"><?php echo htmlspecialchars($veloCourant['prix'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="description-produit">
                <?php echo htmlspecialchars($veloCourant['description'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <button type="button" class="btn btn-fonce btn-large">Commander maintenant</button>
        </div>
    </div>
</section>

<section class="caracteristiques-section" aria-labelledby="specs-titre">
    <div class="container">
        <h2 id="specs-titre">Caractéristiques techniques</h2>

        <table class="tableau-specs-complet">
            <tbody>
                <?php foreach ($veloCourant['specs'] as $libelle => $valeur): ?>
                    <tr>
                        <th scope="row"><?php echo htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8'); ?></th>
                        <td><?php echo htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="similaires-section" aria-labelledby="similaires-titre">
    <div class="container">
        <h2 id="similaires-titre">Produits similaires</h2>

        <div class="cartes-grid">
            <?php foreach ($modeles as $slug => $velo): ?>
                <?php if ($slug === $cleActive) continue; ?>
                <article class="carte-velo">
                    <img
                        src="asset/image/<?php echo htmlspecialchars($velo['image'], ENT_QUOTES, 'UTF-8'); ?>"
                        alt="Miniature du vélo <?php echo htmlspecialchars($velo['nom'], ENT_QUOTES, 'UTF-8'); ?>"
                        loading="lazy"
                    >
                    <div class="carte-contenu">
                        <h3><?php echo htmlspecialchars($velo['nom'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="carte-prix"><?php echo htmlspecialchars($velo['prix'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a href="produit.php?modele=<?php echo urlencode($slug); ?>" class="lien-action">Voir le modèle &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>