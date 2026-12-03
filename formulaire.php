<?php
$nom = "";
$prenom = "";
$id_permanent = "";
$message = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $id_permanent = trim($_POST["id_permanent"] ?? "");

    $id_permanent = strtoupper($id_permanent);

    if (!preg_match('/^[A-Z]{4}[0-9]{8}$/', $id_permanent)) {
        $erreur = "Format invalide. L'ID permanent doit contenir 4 lettres suivies de 8 chiffres, par exemple KOUK30072005.";
    } else {
        $message = "Succès ! Nom : " . htmlspecialchars($nom) .
            " - Prénom : " . htmlspecialchars($prenom) .
            " - ID Permanent : " . htmlspecialchars($id_permanent) .
            " - Vous êtes enregistré.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page de connexion</title>
    <style>
        :root {
            --bleu: #1e3a8a;
            --bleu-fonce: #0b1736;
            --bleu-clair: #d6dcee;
            --rouge: #7b1e2b;
            --rouge-fonce: #5a1420;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #cbd5e1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", system-ui, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: var(--bleu-clair);
            color: var(--ink);
        }

        .page {
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(11, 23, 54, .3);
        }

        /* Panneau gauche bleu avec liseré rouge */
        .cote {
            background: linear-gradient(160deg, var(--bleu), var(--bleu-fonce));
            color: #fff;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 6px solid var(--rouge);
        }
        .cote h2 { font-size: 1.8rem; line-height: 1.2; margin-bottom: 1rem; }
        .cote p { opacity: .9; line-height: 1.5; }

        /* Formulaire */
        .formulaire { padding: 2.5rem 2rem; }
        .formulaire h1 { font-size: 1.5rem; color: var(--bleu); margin-bottom: 1.5rem; }
        .champ { margin-bottom: 1rem; }
        label { display: block; font-size: .9rem; font-weight: 600; margin-bottom: .3rem; }
        .hint { display: block; font-size: .8rem; color: var(--muted); margin-bottom: .35rem; }
        input {
            width: 100%;
            padding: .7rem .85rem;
            min-height: 48px;
            font: inherit;
            font-size: max(1rem, 1em);
            border: 1.5px solid var(--line);
            border-radius: 8px;
        }
        input:focus-visible {
            outline: 2px solid var(--bleu);
            outline-offset: 1px;
            border-color: var(--bleu);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, .2);
        }
        input:user-invalid {
            border-color: var(--rouge);
        }

        button[type="submit"] {
            width: 100%;
            min-height: 48px;
            padding: .85rem;
            margin-top: .4rem;
            font: inherit;
            font-weight: 700;
            color: #fff;
            background: var(--rouge);
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        button[type="submit"]:hover { background: var(--rouge-fonce); }
        button[type="submit"]:focus-visible { outline: 3px solid var(--bleu); outline-offset: 2px; }

        .alerte {
            margin-top: 1rem;
            padding: .85rem 1rem;
            border-radius: 8px;
            font-size: .92rem;
            line-height: 1.45;
        }
        .alerte.erreur {
            background: #fdf2f4;
            color: var(--rouge-fonce);
            border: 1px solid #f5c2c7;
        }
        .alerte.succes {
            background: #eef2ff;
            color: var(--bleu-fonce);
            border: 1px solid #c7d2fe;
        }

        /* Mobile : le panneau passe au-dessus */
        @media (max-width: 700px) {
            .page { grid-template-columns: 1fr; }
            .cote { border-right: 0; border-bottom: 6px solid var(--rouge); padding: 1.5rem; }
            .cote h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

<div class="page">
    <aside class="cote">
        <h2>Université TOYK</h2>
        <p>Identifiez-vous avec votre nom, votre prénom et votre ID permanent pour accéder à votre espace.</p>
    </aside>

    <main class="formulaire">
        <h1>Page de connexion</h1>
        <form action="#" method="POST">
            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" autocomplete="family-name" required value="<?= htmlspecialchars($nom) ?>">
            </div>

            <div class="champ">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" autocomplete="given-name" required value="<?= htmlspecialchars($prenom) ?>">
            </div>

            <div class="champ">
                <label for="id_permanent">ID Permanent</label>
                <span id="id-hint" class="hint">4 lettres suivies de 8 chiffres (ex. KOUK30072005).</span>
                <input type="text" id="id_permanent" name="id_permanent" aria-describedby="id-hint" required pattern="[A-Za-z]{4}[0-9]{8}" maxlength="12" placeholder="KOUK30072005" autocorrect="off" autocapitalize="characters" spellcheck="false" value="<?= htmlspecialchars($id_permanent) ?>">
            </div>

            <button type="submit">Envoyer</button>

            <?php if ($erreur !== ""): ?>
                <p class="alerte erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>
            <?php if ($message !== ""): ?>
                <p class="alerte succes" role="status"><?= $message ?></p>
            <?php endif; ?>
        </form>
    </main>
</div>

</body>
</html>