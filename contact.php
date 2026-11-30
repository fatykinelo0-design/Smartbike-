<?php
$errors = [];
$success = false;

$nom = '';
$email = '';
$sujet = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sujet = isset($_POST['sujet']) ? trim($_POST['sujet']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($nom) || mb_strlen($nom) < 2) {
        $errors[] = "Veuillez renseigner un nom valide (au moins 2 caractères).";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Veuillez renseigner une adresse e-mail valide.";
    }

    $sujetsAutorises = ['information', 'sav', 'partenariat'];
    if (empty($sujet) || !in_array($sujet, $sujetsAutorises, true)) {
        $errors[] = "Veuillez choisir un sujet valide.";
    }

    if (empty($message) || mb_strlen($message) < 10) {
        $errors[] = "Votre message doit contenir au moins 10 caractères.";
    }

    if (empty($errors)) {
        $dossierData = __DIR__ . '/data';
        if (!is_dir($dossierData)) {
            mkdir($dossierData, 0755, true);
        }

        $fichierCsv = $dossierData . '/messages.csv';
        $ligne = [date('Y-m-d H:i:s'), $nom, $email, $sujet, $message];

        $handle = fopen($fichierCsv, 'a');
        if ($handle !== false) {
            fputcsv($handle, $ligne, ';');
            fclose($handle);
            $success = true;

            $nom = '';
            $email = '';
            $sujet = '';
            $message = '';
        } else {
            $errors[] = "Impossible d'enregistrer le message pour le moment.";
        }
    }
}

include 'includes/header.php';
?>

<section class="contact-section" aria-labelledby="contact-titre">
    <div class="container contact-grid">
        <div class="contact-intro">
            <span class="eyebrow">Formulaire de contact</span>
            <h1 id="contact-titre">On fait un bout de chemin ?</h1>
            <p>Un conseil, une question sur un modèle ou besoin d'un coup de main ? L'équipe Smartbike est à votre écoute.</p>
        </div>

        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success" role="alert">
                    <p><strong>Merci !</strong> Votre message a bien été envoyé et enregistré.</p>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <p><strong>Des erreurs sont survenues :</strong></p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="post" class="formulaire-contact">
                <div class="champ-groupe">
                    <label for="nom">Nom *</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        required
                        minlength="2"
                        placeholder="Votre nom"
                        value="<?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?>"
                    >
                </div>

                <div class="champ-groupe">
                    <label for="email">E-mail *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="nom@exemple.fr"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    >
                </div>

                <div class="champ-groupe">
                    <label for="sujet">Sujet *</label>
                    <select id="sujet" name="sujet" required>
                        <option value="">Choisissez une option</option>
                        <option value="information" <?php echo ($sujet === 'information') ? 'selected' : ''; ?>>Information</option>
                        <option value="sav" <?php echo ($sujet === 'sav') ? 'selected' : ''; ?>>SAV</option>
                        <option value="partenariat" <?php echo ($sujet === 'partenariat') ? 'selected' : ''; ?>>Partenariat</option>
                    </select>
                </div>

                <div class="champ-groupe">
                    <label for="message">Message *</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        required
                        minlength="10"
                        placeholder="Entrez votre message (min. 10 caractères)..."
                    ><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <button type="submit" class="btn btn-fonce">Envoyer</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>