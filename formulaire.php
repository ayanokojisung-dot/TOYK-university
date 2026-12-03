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

    if ($nom === "" || $prenom === "") {
        $erreur = "Veuillez renseigner votre nom et votre prénom.";
    } elseif (!preg_match('/^[A-Z]{4}[0-9]{8}$/', $id_permanent)) {
        $erreur = "Format invalide. L'ID permanent doit contenir 4 lettres suivies de 8 chiffres, par exemple KOUK30072005.";
    } else {
        header("Location: index.html");
        exit;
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
            --vert: #2b4f41;
            --vert-fonce: #1b3329;
            --vert-clair: #e4eadb;
            --lime: #cce079;
            --lime-fonce: #b9d05a;
            --ink: #16251e;
            --muted: #5f6f66;
            --line: #cfd8cc;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", system-ui, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: var(--vert-fonce);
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
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }

        /* Panneau gauche vert avec liseré lime */
        .cote {
            background: linear-gradient(160deg, var(--vert), var(--vert-fonce));
            color: #fff;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 6px solid var(--lime);
        }
        .cote h2 { font-size: 1.8rem; line-height: 1.2; margin-bottom: 1rem; }
        .cote p { opacity: .9; line-height: 1.5; }

        /* Formulaire */
        .formulaire { padding: 2.5rem 2rem; }
        .formulaire h1 { font-size: 1.5rem; color: var(--vert); margin-bottom: 1.5rem; }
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
            outline: 2px solid var(--vert);
            outline-offset: 1px;
            border-color: var(--vert);
            box-shadow: 0 0 0 3px rgba(43, 79, 65, .25);
        }
        input:user-invalid {
            border-color: var(--lime);
        }

        button[type="submit"] {
            width: 100%;
            min-height: 48px;
            padding: .85rem;
            margin-top: .4rem;
            font: inherit;
            font-weight: 700;
            color: var(--vert-fonce);
            background: var(--lime);
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        button[type="submit"]:hover { background: var(--lime-fonce); }
        button[type="submit"]:focus-visible { outline: 3px solid var(--vert); outline-offset: 2px; }

        .alerte {
            margin-top: 1rem;
            padding: .85rem 1rem;
            border-radius: 8px;
            font-size: .92rem;
            line-height: 1.45;
        }
        .alerte.erreur {
            background: #fef2f2;
            color: #7f1d1d;
            border: 1px solid #fecaca;
        }
        .alerte.succes {
            background: var(--vert-clair);
            color: var(--vert-fonce);
            border: 1px solid var(--line);
        }

        /* Mobile : le panneau passe au-dessus */
        @media (max-width: 700px) {
            .page { grid-template-columns: 1fr; }
            .cote { border-right: 0; border-bottom: 6px solid var(--lime); padding: 1.5rem; }
            .cote h2 { font-size: 1.4rem; }
        }

        /* Modale de succès */
        .succes:not(.alerte) {
            position: fixed;
            inset: 0;
            z-index: 10;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: rgba(14, 28, 22, .8);
            opacity: 0;
            visibility: hidden;
            transition: opacity .3s, visibility .3s;
        }
        .succes:not(.alerte).visible {
            opacity: 1;
            visibility: visible;
        }
        .succes-boite {
            background: #fff;
            border-radius: 14px;
            padding: 2rem 2.2rem;
            max-width: 380px;
            width: 100%;
            text-align: center;
            border-top: 6px solid var(--lime);
            transform: scale(.9);
            transition: transform .35s cubic-bezier(.2, 1.2, .3, 1);
        }
        .succes:not(.alerte).visible .succes-boite { transform: scale(1); }
        .succes-icone { width: 76px; height: 76px; margin-bottom: 1rem; }
        .succes-icone circle { fill: var(--vert); }
        .succes-icone path {
            fill: none;
            stroke: #fff;
            stroke-width: 5;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 48;
            stroke-dashoffset: 0;
        }
        .succes:not(.alerte).visible .succes-icone path { animation: trace .5s .3s ease-out backwards; }
        @keyframes trace { from { stroke-dashoffset: 48; } }
        .succes-boite h2 { color: var(--vert); font-size: 1.4rem; margin-bottom: .4rem; }
        .succes-boite p { color: var(--muted); font-size: .95rem; line-height: 1.45; }
        .succes-barre { height: 5px; background: var(--vert-clair); border-radius: 3px; margin-top: 1.2rem; overflow: hidden; }
        .succes-barre span {
            display: block;
            height: 100%;
            width: 100%;
            background: var(--vert);
            transform: scaleX(0);
            transform-origin: left;
        }
        .succes:not(.alerte).visible .succes-barre span { animation: remplir 2.5s linear forwards; }
        @keyframes remplir { to { transform: scaleX(1); } }
        .succes-boite a {
            display: inline-block;
            margin-top: .8rem;
            font-size: .9rem;
            color: var(--vert);
            font-weight: 600;
            text-decoration: none;
        }
        .succes-boite a:hover { color: var(--vert-fonce); text-decoration: underline; }
        .succes-boite a:focus-visible { outline: 3px solid var(--vert); outline-offset: 2px; border-radius: 4px; }

        @media (prefers-reduced-motion: reduce) {
            .succes:not(.alerte),
            .succes-boite { transition: none; }
            .succes:not(.alerte).visible .succes-icone path { animation: none; }
            .succes:not(.alerte).visible .succes-barre span {
                animation: none;
                transform: scaleX(1);
            }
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
                <input type="text" id="id_permanent" name="id_permanent" aria-describedby="id-hint" required pattern="[A-Za-z]{4}[0-9]{8}" maxlength="12" placeholder="KOUK30072005" autocorrect="off" autocapitalize="characters" spellcheck="false" value="<?= htmlspecialchars($id_permanent) ?>"><br><br>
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

<div class="succes" id="succes" role="status" aria-live="polite">
    <div class="succes-boite">
        <svg class="succes-icone" viewBox="0 0 80 80" aria-hidden="true">
            <circle cx="40" cy="40" r="38"/>
            <path d="M24 41 l11 11 l21 -23"/>
        </svg>
        <h2>Connexion réussie !</h2>
        <p>Bienvenue <strong id="succes-prenom"></strong>. Vous allez être redirigé vers la page d'informations.</p>
        <div class="succes-barre"><span></span></div>
        <a href="index.html" id="succes-lien">Y aller maintenant</a>
    </div>
</div>

<script>
(function () {
    "use strict";

    var CONFIG = {
        carte: ".page",
        bouton: "button[type=submit]",
        cascade: [".formulaire h1", ".formulaire form > *"],
        couleurs: ["#2b4f41", "#5f8a74", "#cce079", "#e3f0a8", "#2b4f41"],
        epaisseurBordure: 3,
        dureeTour: 6000,
        delaiDebutCascade: 300,
        pasCascade: 80,
        intervalleReflet: 3500,
        panneau: ".cote",
        bulles: [
            { taille: 120, haut: "-30px", droite: "-30px", duree: 9000, decalage: 0 },
            { taille: 70, bas: "40px", gauche: "20px", duree: 7000, decalage: -2000 },
            { taille: 40, bas: "-10px", droite: "40px", duree: 11000, decalage: -5000 }
        ]
    };

    var reduit = window.matchMedia &&
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduit) return;

    function pret(fn) {
        if (document.readyState !== "loading") fn();
        else document.addEventListener("DOMContentLoaded", fn);
    }

    function entreeCarte(carte) {
        carte.animate(
            [
                { opacity: 0, transform: "translateY(24px) scale(.97)" },
                { opacity: 1, transform: "none" }
            ],
            { duration: 700, easing: "cubic-bezier(.2,.8,.2,1)", fill: "backwards" }
        );
    }

    function bordureRotative(carte) {
        var fond = getComputedStyle(carte).backgroundColor;
        if (fond === "rgba(0, 0, 0, 0)" || fond === "transparent") fond = "#fff";

        carte.style.border = CONFIG.epaisseurBordure + "px solid transparent";
        carte.style.backgroundClip = "padding-box, border-box";
        carte.style.backgroundOrigin = "padding-box, border-box";

        var degrade = "conic-gradient(from var(--angle, 0deg), " +
            CONFIG.couleurs.join(", ") + ")";
        carte.style.background =
            "linear-gradient(" + fond + ", " + fond + ") padding-box, " +
            degrade + " border-box";

        var debut = null;
        function tourner(t) {
            if (debut === null) debut = t;
            var angle = ((t - debut) / CONFIG.dureeTour) * 360 % 360;
            carte.style.setProperty("--angle", angle.toFixed(1) + "deg");
            requestAnimationFrame(tourner);
        }
        requestAnimationFrame(tourner);
    }

    function cascade() {
        var elements = [];
        CONFIG.cascade.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (elements.indexOf(el) === -1) elements.push(el);
            });
        });
        elements.forEach(function (el, i) {
            el.animate(
                [
                    { opacity: 0, transform: "translateX(-16px)" },
                    { opacity: 1, transform: "none" }
                ],
                {
                    duration: 500,
                    delay: CONFIG.delaiDebutCascade + i * CONFIG.pasCascade,
                    easing: "ease-out",
                    fill: "backwards"
                }
            );
        });
    }

    function refletBouton(bouton) {
        bouton.style.position = "relative";
        bouton.style.overflow = "hidden";

        var reflet = document.createElement("span");
        reflet.setAttribute("aria-hidden", "true");
        reflet.style.cssText =
            "position:absolute;top:0;left:0;width:50%;height:100%;" +
            "pointer-events:none;" +
            "background:linear-gradient(100deg,transparent,rgba(255,255,255,.45),transparent);";
        bouton.appendChild(reflet);

        reflet.animate(
            [
                { transform: "translateX(-160%) skewX(-20deg)", offset: 0 },
                { transform: "translateX(-160%) skewX(-20deg)", offset: 0.55 },
                { transform: "translateX(280%) skewX(-20deg)", offset: 1 }
            ],
            {
                duration: CONFIG.intervalleReflet,
                iterations: Infinity,
                easing: "ease-in-out"
            }
        );
    }

    function bullesFlottantes(panneau) {
        if (getComputedStyle(panneau).position === "static") {
            panneau.style.position = "relative";
        }
        panneau.style.overflow = "hidden";

        Array.prototype.forEach.call(panneau.children, function (el) {
            el.style.position = el.style.position || "relative";
            el.style.zIndex = "1";
        });

        CONFIG.bulles.forEach(function (b) {
            var bulle = document.createElement("span");
            bulle.setAttribute("aria-hidden", "true");
            bulle.style.cssText =
                "position:absolute;border-radius:50%;pointer-events:none;z-index:0;" +
                "width:" + b.taille + "px;height:" + b.taille + "px;" +
                "background:rgba(255,255,255,.14);" +
                "border:2px solid rgba(204,224,121,.85);";
            ["haut:top", "bas:bottom", "gauche:left", "droite:right"].forEach(function (c) {
                var paire = c.split(":");
                if (b[paire[0]]) bulle.style[paire[1]] = b[paire[0]];
            });
            panneau.insertBefore(bulle, panneau.firstChild);

            bulle.animate(
                [
                    { transform: "translateY(0) rotate(0deg)" },
                    { transform: "translateY(-22px) rotate(15deg)" },
                    { transform: "translateY(0) rotate(0deg)" }
                ],
                {
                    duration: b.duree,
                    delay: b.decalage,
                    iterations: Infinity,
                    easing: "ease-in-out"
                }
            );
        });
    }

    pret(function () {
        var carte = document.querySelector(CONFIG.carte);
        if (carte) {
            entreeCarte(carte);
            bordureRotative(carte);
        }
        var panneau = document.querySelector(CONFIG.panneau);
        if (panneau) bullesFlottantes(panneau);
        cascade();
        document.querySelectorAll(CONFIG.bouton).forEach(refletBouton);
    });
})();
</script>
<script>
(function () {
    "use strict";

    var PAGE_SUIVANTE = "index.html";
    var DELAI = 2500;

    var form = document.querySelector(".formulaire form");
    var nomInput = document.getElementById("nom");
    var prenomInput = document.getElementById("prenom");
    var idInput = document.getElementById("id_permanent");
    var succes = document.getElementById("succes");
    var succesPrenom = document.getElementById("succes-prenom");
    var succesLien = document.getElementById("succes-lien");

    [nomInput, prenomInput].forEach(function (input) {
        input.addEventListener("input", function () {
            input.setCustomValidity("");
        });
    });

    form.addEventListener("submit", function (e) {
        var nom = nomInput.value.trim();
        var prenom = prenomInput.value.trim();
        idInput.value = idInput.value.trim().toUpperCase();

        if (nom === "") {
            e.preventDefault();
            nomInput.setCustomValidity("Veuillez renseigner votre nom.");
            nomInput.reportValidity();
            return;
        }
        if (prenom === "") {
            e.preventDefault();
            prenomInput.setCustomValidity("Veuillez renseigner votre prénom.");
            prenomInput.reportValidity();
            return;
        }

        e.preventDefault();
        localStorage.setItem("inscrit", "oui");
        succesPrenom.textContent = prenom;
        succesLien.href = PAGE_SUIVANTE;
        this.querySelector("button[type=submit]").disabled = true;
        succes.classList.add("visible");
        setTimeout(function () {
            window.location.href = PAGE_SUIVANTE;
        }, DELAI);
    });
})();
</script>
</body>
</html>