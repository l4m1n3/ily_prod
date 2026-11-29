<?php
    $wa = preg_replace('/\D/', '', config('services.whatsapp.number'));
    $waDisplay = '+' . substr($wa, 0, 3) . ' ' . trim(chunk_split(substr($wa, 3), 2, ' '));
    $waLink = fn (string $text) => 'https://wa.me/' . $wa . '?text=' . rawurlencode($text);

    $services = [
        ['🌹', 'Fleurs & bouquets', 'Roses, lys, tulipes, orchidées : des fleurs fraîches composées à la main pour chaque émotion.'],
        ['💐', 'Confections sur mesure', 'Bouquets de mariage, d’anniversaire, de naissance ou de Saint-Valentin, pensés selon vos envies.'],
        ['🎀', 'Décoration d’événements', 'Salles de mariage, baptêmes, anniversaires, voitures de cortège : une mise en scène élégante.'],
        ['🎈', 'Location de matériel', 'Tapis rouges, arches de ballons géantes et accessoires pour sublimer vos réceptions.'],
        ['🎁', 'Coffrets cadeaux', 'Chocolats, peluches, cartes et vases pour accompagner vos fleurs avec une attention en plus.'],
        ['🚚', 'Livraison', 'Nous livrons vos commandes à domicile ou sur le lieu de votre événement, à l’heure convenue.'],
    ];

    $occasions = ['Mariage', 'Anniversaire', 'Naissance / Baptême', 'Saint-Valentin', 'Événement d’entreprise', 'Deuil', 'Autre'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ilyken Services — Fleurs, confections & décoration à Niamey</title>
    <meta name="description" content="Ilyken Services : fleurs fraîches, bouquets sur mesure, décoration de mariages et d’événements, location de matériel et livraison. Contactez-nous sur WhatsApp.">
    <meta property="og:title" content="Ilyken Services">
    <meta property="og:description" content="Fleurs, confections et décoration d’événements. Commandez sur WhatsApp.">
    <meta property="og:image" content="<?php echo e(asset('logo.jpeg')); ?>">
    <link rel="icon" href="<?php echo e(asset('logo.jpeg')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette de l'application (layouts/app) */
            --violet: #6B46C1;
            --violet-dark: #4C1D95;
            --violet-deep: #2D0F5E;
            --violet-hover: #5A3AA6;
            --violet-soft: #9F7AEA;
            --violet-light: #EEEDFE;
            --ink: #1F1637;
            --muted: #6B6482;
            --bg: #f4f2fc;
            --white: #FFFFFF;
            --wa: #25D366;
            --wa-dark: #128C7E;
            --radius: 18px;
            --shadow: 0 18px 40px -18px rgba(75, 29, 149, .35);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
            background: var(--bg);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3 { font-family: 'Playfair Display', Georgia, serif; line-height: 1.2; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1120px, 100% - 2.5rem); margin-inline: auto; }

        /* ── Boutons ───────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
            padding: .85rem 1.6rem; border-radius: 999px; font-weight: 600; font-size: .98rem;
            border: 2px solid transparent; cursor: pointer; transition: transform .15s, box-shadow .15s, background .15s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-wa { background: var(--wa); color: #fff; box-shadow: 0 10px 24px -10px rgba(37, 211, 102, .7); }
        .btn-wa:hover { background: var(--wa-dark); }
        .btn-outline { border-color: var(--violet); color: var(--violet); background: transparent; }
        .btn-outline:hover { background: var(--violet); border-color: var(--violet); color: #fff; }
        .wa-icon { width: 20px; height: 20px; flex-shrink: 0; }

        /* ── Navigation ────────────────────────── */
        header {
            position: sticky; top: 0; z-index: 50;
            background: rgba(244, 242, 252, .9); backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(107, 70, 193, .15);
        }
        .nav { display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .nav-logo img { height: 56px; width: auto; display: block; }
        .nav-links { display: flex; align-items: center; gap: 1.8rem; font-weight: 500; font-size: .95rem; }
        .nav-links a:not(.btn):hover { color: var(--violet); }
        .nav-links .staff { color: var(--muted); font-size: .85rem; }
        @media (max-width: 760px) { .nav-links a:not(.btn) { display: none; } .nav-links .btn { padding: .6rem 1.1rem; } }

        /* ── Hero ──────────────────────────────── */
        .hero {
            position: relative; overflow: hidden;
            padding: 5.5rem 0 6rem;
            background:
                radial-gradient(circle at 85% 20%, rgba(159, 122, 234, .35), transparent 45%),
                radial-gradient(circle at 10% 90%, rgba(107, 70, 193, .15), transparent 40%);
        }
        .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 3rem; align-items: center; }
        .eyebrow {
            display: inline-block; font-size: .8rem; letter-spacing: .18em; text-transform: uppercase;
            color: var(--violet); font-weight: 600; margin-bottom: 1rem;
        }
        .hero h1 { font-size: clamp(2.3rem, 5vw, 3.6rem); margin-bottom: 1.2rem; }
        .hero h1 em { color: var(--violet); font-style: italic; }
        .hero p { font-size: 1.1rem; color: var(--muted); max-width: 34rem; margin-bottom: 2rem; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 1rem; }
        .hero-visual {
            background: var(--white); border-radius: 32px; padding: 2rem;
            box-shadow: var(--shadow); border: 1px solid rgba(107, 70, 193, .2);
        }
        .hero-visual img { width: 100%; height: auto; display: block; }
        @media (max-width: 860px) {
            .hero { padding: 3.5rem 0 4rem; }
            .hero-grid { grid-template-columns: 1fr; }
            .hero-visual { max-width: 340px; margin-inline: auto; order: -1; padding: 1.2rem; }
        }

        /* ── Sections ──────────────────────────── */
        section { padding: 5rem 0; }
        .section-head { text-align: center; max-width: 40rem; margin: 0 auto 3rem; }
        .section-head h2 { font-size: clamp(1.8rem, 3.5vw, 2.5rem); margin-bottom: .8rem; }
        .section-head p { color: var(--muted); }
        .ornament { color: var(--violet-soft); font-size: 1.2rem; letter-spacing: .5em; margin-bottom: .6rem; }

        .services { background: var(--white); }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .card {
            background: var(--bg); border-radius: var(--radius); padding: 2rem 1.8rem;
            border: 1px solid rgba(107, 70, 193, .15); transition: transform .2s, box-shadow .2s;
            display: flex; flex-direction: column;
        }
        .card:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
        .card-icon {
            width: 56px; height: 56px; border-radius: 16px; background: var(--violet-light);
            display: grid; place-items: center; font-size: 1.7rem; margin-bottom: 1.2rem;
        }
        .card h3 { font-size: 1.3rem; margin-bottom: .5rem; }
        .card p { color: var(--muted); font-size: .96rem; flex: 1; }
        .card-link { margin-top: 1.2rem; font-weight: 600; font-size: .9rem; color: var(--violet); display: inline-flex; gap: .4rem; align-items: center; }
        .card-link:hover { text-decoration: underline; }

        /* ── Étapes ────────────────────────────── */
        .steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; counter-reset: step; }
        .step { text-align: center; padding: 0 1rem; }
        .step-num {
            width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 1rem;
            display: grid; place-items: center; font-family: 'Playfair Display', serif; font-size: 1.4rem;
            color: #fff; background: linear-gradient(135deg, var(--violet-soft), var(--violet));
        }
        .step h3 { font-size: 1.15rem; margin-bottom: .4rem; }
        .step p { color: var(--muted); font-size: .95rem; }

        /* ── Contact WhatsApp ──────────────────── */
        .contact { background: linear-gradient(160deg, var(--violet) 0%, var(--violet-dark) 100%); color: #fff; }
        .contact .eyebrow { color: #D6CBFB; }
        .contact .section-head p { color: rgba(255, 255, 255, .78); }
        .contact-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 3rem; align-items: start; }
        .contact-info h3 { font-size: 1.6rem; margin-bottom: 1rem; color: #fff; }
        .contact-info p { color: rgba(255, 255, 255, .78); margin-bottom: 1.5rem; }
        .info-list { list-style: none; display: grid; gap: 1rem; margin-bottom: 2rem; }
        .info-list li { display: flex; gap: .9rem; align-items: center; }
        .info-list .ico {
            width: 42px; height: 42px; border-radius: 12px; background: rgba(255, 255, 255, .14);
            display: grid; place-items: center; flex-shrink: 0;
        }
        .info-list small { display: block; color: rgba(255, 255, 255, .55); font-size: .78rem; text-transform: uppercase; letter-spacing: .08em; }

        .wa-form {
            background: var(--white); color: var(--ink); border-radius: 24px; padding: 2.2rem;
            box-shadow: 0 30px 60px -25px rgba(45, 15, 94, .6);
        }
        .wa-form h3 { font-size: 1.4rem; margin-bottom: .3rem; }
        .wa-form .hint { color: var(--muted); font-size: .9rem; margin-bottom: 1.5rem; }
        .field { margin-bottom: 1.1rem; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 520px) { .field-row { grid-template-columns: 1fr; } }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; }
        input, select, textarea {
            width: 100%; font: inherit; font-size: .95rem; color: var(--ink);
            padding: .75rem .9rem; border-radius: 12px; border: 1.5px solid #DDD6F3; background: var(--bg);
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--violet); box-shadow: 0 0 0 3px rgba(107, 70, 193, .15); }
        textarea { resize: vertical; min-height: 110px; }
        .wa-form .btn { width: 100%; margin-top: .4rem; font-size: 1rem; padding: 1rem; }
        .error { color: #B42318; font-size: .82rem; margin-top: .3rem; display: none; }
        .field.invalid input { border-color: #B42318; }
        .field.invalid .error { display: block; }
        @media (max-width: 860px) { .contact-grid { grid-template-columns: 1fr; } }

        /* ── Footer ────────────────────────────── */
        footer { background: var(--violet-deep); color: rgba(255, 255, 255, .6); padding: 2rem 0; font-size: .88rem; }
        .footer-inner { display: flex; flex-wrap: wrap; gap: 1rem; justify-content: space-between; align-items: center; }
        footer a:hover { color: #fff; }

        /* ── Bouton WhatsApp flottant ──────────── */
        .wa-float {
            position: fixed; right: 1.4rem; bottom: 1.4rem; z-index: 60;
            width: 60px; height: 60px; border-radius: 50%; background: var(--wa);
            display: grid; place-items: center; color: #fff;
            box-shadow: 0 12px 28px -8px rgba(18, 140, 126, .7);
            animation: pulse 2.4s infinite;
        }
        .wa-float svg { width: 32px; height: 32px; }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, .5); }
            70% { box-shadow: 0 0 0 16px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        @media (prefers-reduced-motion: reduce) { .wa-float { animation: none; } * { scroll-behavior: auto; } }
    </style>
</head>
<body>

<?php
    $waSvg = '<svg class="wa-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.31l-.34-.2-3.57.94.95-3.48-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.23-9.43 9.44-9.43a9.38 9.38 0 0 1 9.43 9.44c0 5.2-4.24 9.43-9.44 9.43zm8.03-17.46A11.3 11.3 0 0 0 12.05.7C5.8.7.7 5.79.7 12.05c0 2 .52 3.95 1.52 5.67L.6 23.6l6.03-1.58a11.3 11.3 0 0 0 5.42 1.38h.01c6.26 0 11.35-5.09 11.35-11.35 0-3.03-1.18-5.88-3.33-8.02z"/></svg>';
?>

<header>
    <div class="container nav">
        <a href="<?php echo e(route('home')); ?>" class="nav-logo" aria-label="Ilyken Services — accueil">
            <img src="<?php echo e(asset('logo.jpeg')); ?>" alt="Ilyken Services">
        </a>
        <nav class="nav-links">
            <a href="#services">Services</a>
            <a href="#fonctionnement">Comment commander</a>
            <a href="#contact">Contact</a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="staff">Mon espace</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="staff">Espace équipe</a>
            <?php endif; ?>
            <a href="<?php echo e($waLink('Bonjour Ilyken Services, je souhaite avoir des informations.')); ?>" target="_blank" rel="noopener" class="btn btn-wa">
                <?php echo $waSvg; ?> WhatsApp
            </a>
        </nav>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Fleurs · Confections · Événements</span>
                <h1>Chaque moment mérite <em>sa touche d’élégance</em></h1>
                <p>
                    Ilyken Services compose vos bouquets, décore vos mariages et vos réceptions, et livre vos attentions
                    là où elles comptent. Dites-nous ce que vous imaginez, nous nous occupons du reste.
                </p>
                <div class="hero-actions">
                    <a href="#contact" class="btn btn-wa"><?php echo $waSvg; ?> Commander sur WhatsApp</a>
                    <a href="#services" class="btn btn-outline">Découvrir nos services</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="<?php echo e(asset('logo.jpeg')); ?>" alt="Logo Ilyken Services">
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-head">
                <div class="ornament">✦ ✦ ✦</div>
                <h2>Nos services</h2>
                <p>Du simple bouquet à la décoration complète de votre événement, une équipe attentionnée à votre écoute.</p>
            </div>
            <div class="cards">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="card">
                        <div class="card-icon" aria-hidden="true"><?php echo e($icon); ?></div>
                        <h3><?php echo e($title); ?></h3>
                        <p><?php echo e($text); ?></p>
                        <a class="card-link" target="_blank" rel="noopener"
                           href="<?php echo e($waLink("Bonjour Ilyken Services, je suis intéressé(e) par : {$title}.")); ?>">
                            Demander un devis →
                        </a>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Fonctionnement -->
    <section id="fonctionnement">
        <div class="container">
            <div class="section-head">
                <div class="ornament">✦ ✦ ✦</div>
                <h2>Commander en 3 étapes</h2>
                <p>Simple, rapide, directement depuis votre téléphone.</p>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <h3>Écrivez-nous</h3>
                    <p>Décrivez votre besoin sur WhatsApp : occasion, date, budget, couleurs préférées.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <h3>Recevez une proposition</h3>
                    <p>Nous vous envoyons des idées, des photos et un devis adapté.</p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <h3>On s’occupe de tout</h3>
                    <p>Préparation, livraison ou installation sur place, le jour J.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact WhatsApp -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <span class="eyebrow">Contact</span>
                    <h3>Parlons de votre projet</h3>
                    <p>Remplissez le formulaire : votre message s’ouvre directement dans WhatsApp, prêt à être envoyé.
                       Vous pouvez aussi nous écrire ou nous appeler directement.</p>
                    <ul class="info-list">
                        <li>
                            <span class="ico" aria-hidden="true">💬</span>
                            <span><small>WhatsApp</small>
                                <a href="<?php echo e($waLink('Bonjour Ilyken Services !')); ?>" target="_blank" rel="noopener"><?php echo e($waDisplay); ?></a></span>
                        </li>
                        <li>
                            <span class="ico" aria-hidden="true">📞</span>
                            <span><small>Téléphone</small><a href="tel:+<?php echo e($wa); ?>"><?php echo e($waDisplay); ?></a></span>
                        </li>
                        <li>
                            <span class="ico" aria-hidden="true">📍</span>
                            <span><small>Où nous trouver</small>Niamey, Niger</span>
                        </li>
                    </ul>
                </div>

                <form class="wa-form" id="waForm" novalidate>
                    <h3>Envoyer une demande</h3>
                    <p class="hint">Les champs marqués * sont obligatoires.</p>

                    <div class="field-row">
                        <div class="field" data-required>
                            <label for="name">Votre nom *</label>
                            <input id="name" name="name" autocomplete="name" placeholder="Ex : Aïchatou Moussa">
                            <div class="error">Merci d’indiquer votre nom.</div>
                        </div>
                        <div class="field">
                            <label for="occasion">Occasion</label>
                            <select id="occasion" name="occasion">
                                <option value="">Choisir…</option>
                                <?php $__currentLoopData = $occasions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option><?php echo e($o); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="service">Service souhaité</label>
                            <select id="service" name="service">
                                <option value="">Choisir…</option>
                                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [, $title]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option><?php echo e($title); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="date">Date souhaitée</label>
                            <input id="date" name="date" type="date">
                        </div>
                    </div>

                    <div class="field" data-required>
                        <label for="message">Votre message *</label>
                        <textarea id="message" name="message" placeholder="Décrivez votre besoin : nombre de fleurs, couleurs, lieu, budget…"></textarea>
                        <div class="error">Merci de décrire votre demande.</div>
                    </div>

                    <button type="submit" class="btn btn-wa"><?php echo $waSvg; ?> Envoyer sur WhatsApp</button>
                </form>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-inner">
        <span>© <?php echo e(date('Y')); ?> Ilyken Services — Niamey, Niger</span>
        <span>
            <a href="#services">Services</a> ·
            <a href="#contact">Contact</a> ·
            <a href="<?php echo e(route('login')); ?>">Espace équipe</a>
        </span>
    </div>
</footer>

<a href="<?php echo e($waLink('Bonjour Ilyken Services, je souhaite avoir des informations.')); ?>"
   class="wa-float" target="_blank" rel="noopener" aria-label="Nous écrire sur WhatsApp"><?php echo $waSvg; ?></a>

<script>
    (function () {
        const number = <?php echo json_encode($wa, 15, 512) ?>;
        const form = document.getElementById('waForm');
        const dateInput = document.getElementById('date');
        dateInput.min = new Date().toISOString().split('T')[0];

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            let ok = true;
            form.querySelectorAll('[data-required]').forEach(function (field) {
                const input = field.querySelector('input, textarea');
                const empty = !input.value.trim();
                field.classList.toggle('invalid', empty);
                if (empty && ok) { input.focus(); ok = false; }
            });
            if (!ok) return;

            const v = (id) => document.getElementById(id).value.trim();
            const lines = ['Bonjour Ilyken Services 🌹', '', '*Nom :* ' + v('name')];
            if (v('occasion')) lines.push('*Occasion :* ' + v('occasion'));
            if (v('service'))  lines.push('*Service :* ' + v('service'));
            if (v('date')) {
                const d = new Date(v('date') + 'T00:00:00');
                lines.push('*Date souhaitée :* ' + d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));
            }
            lines.push('', v('message'));

            window.open('https://wa.me/' + number + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
        });

        form.querySelectorAll('[data-required] input, [data-required] textarea').forEach(function (input) {
            input.addEventListener('input', () => input.closest('.field').classList.remove('invalid'));
        });
    })();
</script>
<?php echo $__env->make('partials.keep-scroll', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH /Users/bkassoua/projets/ily_prod/resources/views/landing.blade.php ENDPATH**/ ?>