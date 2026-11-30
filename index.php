<?php include 'includes/header.php'; ?>

<section class="hero" aria-labelledby="hero-titre">
    <div class="container hero-grid">
        <div class="hero-texte">
            <p class="eyebrow">Nouveau modèle • Bike5</p>
            <h1 id="hero-titre">La ville.<br>À votre rythme.</h1>
            <p class="hero-lead">L'électrique qui transforme vos trajets en moments de liberté.</p>
            <a href="produit.php?modele=bike5" class="btn btn-clair">Découvrir le Bike5 &rarr;</a>
        </div>

        <div class="hero-visuel">
            <img src="asset/image/bike5.jpeg" alt="Vélo électrique Smartbike Bike5 rouge bordeaux" width="800" height="600">
            <span class="prix-badge">À partir de 2 400 €</span>
        </div>
    </div>
</section>

<section class="gamme" aria-labelledby="gamme-titre">
    <div class="container">
        <div class="section-entete">
            <h2 id="gamme-titre">À chacun son mouvement.</h2>
            <p>Quatre modèles. Une même envie de liberté.</p>
        </div>

        <div class="cartes-grid">
            <article class="carte-velo">
                <img src="asset/image/bike5.jpeg" alt="Vélo électrique Bike5 bordeaux" loading="lazy">
                <div class="carte-contenu">
                    <span class="carte-tag">Le nouveau modèle</span>
                    <div class="carte-haut">
                        <h3>Bike5</h3>
                        <span class="carte-prix">2 400 €</span>
                    </div>
                    <p>L'électrique qui transforme vos trajets en moments de liberté.</p>
                    <a href="produit.php?modele=bike5" class="lien-action">Voir le modèle &rarr;</a>
                </div>
            </article>

            <article class="carte-velo">
                <img src="asset/image/bikeone.jpeg" alt="Vélo électrique BikeOne bleu" loading="lazy">
                <div class="carte-contenu">
                    <span class="carte-tag">Le quotidien revisité</span>
                    <div class="carte-haut">
                        <h3>BikeOne</h3>
                        <span class="carte-prix">2 290 €</span>
                    </div>
                    <p>La ville en toute liberté au quotidien.</p>
                    <a href="produit.php?modele=bikeone" class="lien-action">Voir le modèle &rarr;</a>
                </div>
            </article>

            <article class="carte-velo">
                <img src="asset/image/bike22.jpeg" alt="Vélo électrique Bike22 vert" loading="lazy">
                <div class="carte-contenu">
                    <span class="carte-tag">L'esprit d'aventure</span>
                    <div class="carte-haut">
                        <h3>Bike22</h3>
                        <span class="carte-prix">1 400 €</span>
                    </div>
                    <p>Pour suivre votre propre voie, sur route ou sur chemin.</p>
                    <a href="produit.php?modele=bike22" class="lien-action">Voir le modèle &rarr;</a>
                </div>
            </article>

            <article class="carte-velo">
                <img src="asset/image/bikefirst.jpeg" alt="Vélo électrique BikeFirst beige" loading="lazy">
                <div class="carte-contenu">
                    <span class="carte-tag">Le début de l'histoire</span>
                    <div class="carte-haut">
                        <h3>BikeFirst</h3>
                        <span class="carte-prix">640 €</span>
                    </div>
                    <p>L'essentiel, tout simplement.</p>
                    <a href="produit.php?modele=bikefirst" class="lien-action">Voir le modèle &rarr;</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="focus-produit" aria-labelledby="focus-titre">
    <div class="container focus-grid">
        <div class="focus-texte">
            <p class="eyebrow">Focus sur le Bike5</p>
            <h2 id="focus-titre">Tout ce qu'il faut.<br>Rien de superflu.</h2>
            <p>Une silhouette épurée, une assistance discrète et le plaisir de choisir la ville, jour après jour.</p>
            <a href="produit.php?modele=bike5" class="btn btn-fonce">Voir la fiche du Bike5 &rarr;</a>
        </div>

        <div class="focus-tableau">
            <table class="tableau-specs">
                <tbody>
                    <tr>
                        <th scope="row">Assistance</th>
                        <td>Électrique</td>
                    </tr>
                    <tr>
                        <th scope="row">Batterie</th>
                        <td>Intégrée au cadre</td>
                    </tr>
                    <tr>
                        <th scope="row">Usage</th>
                        <td>Trajets urbains</td>
                    </tr>
                    <tr>
                        <th scope="row">Coloris présenté</th>
                        <td>Rouge bordeaux</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="esprit-marque" aria-labelledby="esprit-titre">
    <div class="container esprit-grid">
        <div class="esprit-image">
            <img src="asset/image/atelier.jpeg" alt="Technicien réglant un vélo dans l'atelier Smartbike" loading="lazy">
        </div>
        <div class="esprit-texte">
            <p class="eyebrow">L'esprit Smartbike</p>
            <h2 id="esprit-titre">Bien pensé.<br>Pour aller plus loin.</h2>
            <p>Rendre les déplacements plus simples, plus agréables et plus libres. C'est l'idée qui nous fait avancer, du premier croquis au dernier réglage.</p>
            <a href="about.php" class="btn btn-clair">À propos de Smartbike &rarr;</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>