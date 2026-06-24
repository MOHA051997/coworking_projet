<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Espace Coworking Fès</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* Styles de base & variables */
    :root {
      --main: #38E;
      --bg-light: #f7f9fa;
      --text-dark: #2c3e50;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:sans-serif; color:var(--text-dark); line-height:1.6; }

    /* Hero (full-screen avec image) */
    header {
      display: grid;
      place-items: center;
      height:90vh;
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('coworking.png') center/cover no-repeat;
        
    }
    nav {
      position:absolute; top:0; width:100%;
      display:flex; justify-content:space-between; align-items:center;
      padding:1rem 2rem;
    }
    .logo { color:#fff; font-size:1.5rem; font-weight:bold; }
    nav ul { list-style:none; display:flex; gap:1rem; }
    nav a {
      color:#fff; text-decoration:none; padding:0.5rem 0.8rem;
      transition: background 0.3s;
    }
    nav a:hover { background:rgba(255,255,255,0.2); border-radius:4px; }
    nav a.cta {
      background: var(--main); border-radius:5px;
    }
    .hero__content {
      text-align:center; color:#fff;
      text-shadow:1px 1px 4px rgba(0,0,0,0.6);
    }
    .hero__content h1 { font-size:3rem; margin-bottom:1rem; }
    .hero__content p { font-size:1.2rem; margin-bottom:2rem; }
    .hero__content a.button {
      background: var(--main); color:#fff;
      padding:0.75rem 1.5rem; border-radius:5px;
      font-size:1.1rem; text-decoration:none;
      transition: background 0.3s;
    }
    .hero__content a.button:hover,
    .hero__content a.button:focus {
      background:#2a6cd6;
      outline:3px solid #fff;
    }

    /* Conteneur principal en Grid */
    .container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap:2rem;
      max-width:1000px;
      margin:2rem auto;
      padding:0 1rem;
    }
    #about {
      grid-column: 1 / -1; /* s’étend sur 2 colonnes */
    }
    section h2 {
      font-size:2rem;
      color:var(--text-dark);
      border-bottom:3px solid var(--main);
      display:inline-block;
      margin-bottom:1rem;
    }
    .founders {
      grid-column: 1 / -1;
      display:flex; flex-wrap:wrap; gap:1rem;
    }
    .founder {
      flex:1 1 calc(50% - 1rem);
      background: var(--bg-light);
      padding:1rem; border-radius:8px;
      box-shadow:0 2px 5px rgba(0,0,0,0.1);
      text-align:center;
    }
    .founder strong { display:block; margin-bottom:0.5rem; }
    ul { list-style:disc inside; }
    iframe {
      width:100%; height:300px; border:0; border-radius:8px;
    }

    /* Footer */
    footer {
      background:var(--text-dark); color:#fff;
      text-align:center; padding:1rem;
      font-size:0.9rem;
    }

    /* Responsive */
    @media (max-width:768px) {
      .container { grid-template-columns: 1fr; }
      .founder { flex:1 1 100%; }
      .hero__content h1 { font-size:2.2rem; }
    }
  </style>
</head>
<body>

<header>
  <nav>
    <div class="logo">Coworking </div>
    <ul>
      <li><a href="home.php">home</a></li>
      <li><a href="pricing.php">pricing</a></li>
      <li><a href="contact.php">Contact</a></li>
       <li><a href="about.php">about</a></li>
    </ul>
  </nav>
  <div class="hero__content" id="home">
    <h1>Travaillez Mieux Ensemble</h1>
    <p>Un espace dynamique pour créatifs, étudiants & freelances à Fès</p>
    <a href="#membership" class="button">Voir les formules</a>
  </div>
</header>

<div class="container">
  <section id="about">
    <h2>À propos</h2>
    <p>O'work est un espace calme et agréable, dédié à la recherche et à l'entrepreneuriat : fibre optique, café, thé & eau en libre-service, casiers, chauffage, climatisation, terrasse, imprimante, accès 24h/24, salles de réunion & événementielle, parking voiture/vélo :contentReference[oaicite:1]{index=1}.</p>
  </section>

  <section id="location">
    <h2>📍 Localisation</h2>
    <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3309.123456789012!2d-4.995000!3d34.035000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd9f8b1a2c5d6b79%3A0xabcdef1234567890!2sRue%20Moulay%20Slimane%2C%20F%C3%A8s!5e0!3m2!1sar!2sma!4v1650000000000!5m2!1sar!2sma"
  width="100%"
  height="300"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
    <p>Adresse : Rue Moulay Slimane, centre-ville de Fès </p>
  </section>

  <div class="founders">
    <h2>Les fondateurs</h2>
    <div class="founder"><strong>Ayoub Elassri</strong>Co-fondateur & Community Manager</div>
    <div class="founder"><strong>Mohamed Khalifi</strong>Co-fondateur & Operations</div>
    <div class="founder"><strong>Mohamed Rodi</strong>Co-fondateur & Tech Support</div>
    <div class="founder"><strong>Driss Elhajioui</strong>Co-fondateur & Events</div>
  </div>

  <section id="facilities">
    <h2>Équipements</h2>
    <ul>
      <li>Wifi & fibre optique 24/7</li>
      <li>Café, thé & eau</li>
      <li>Terrasse & espace détente</li>
      <li>Casier personnel, chauffage & climatisation</li>
      <li>Salle de réunion & événementielle</li>
      <li>Bureaux assis-debout, imprimante, accès 24h/24</li>
      <li>Parking voiture/vélo</li>
    </ul>
  </section>

  <section id="pricing">
    <h2>Tarifs indicatifs</h2>
    <ul>
      <li>Poste nomade (journée) : 25 MAD/jour</li>
      <li>Poste nomade (mensuel) : 480 €/mois (~5 200 MAD)</li>
      <li>Poste dédié : 1 690 €/mois (~18 500 MAD)</li>
      <li>Bureau privé : 1 790 €/mois (~19 600 MAD)</li>
    </ul>
  </section>

  <section id="membership">
    <h2>Rejoignez-ous</h2>
    <p>Envie d'un abonnement, d'une visite ou d'un essai ? Contactez-nous !</p>
    <p><a href="contact.php" class="button">Contactez-nous</a></p>
  </section>

  <section id="contact">
    <h2>Contact</h2>
     <p><strong>📍 Address:</strong> 123 Work Lane, Suite 400, Fes city</p>
      <p><strong>📞 Phone:</strong> +2125645337894</p>
      <p><strong>📧 Email:</strong> hello@yourcowork.com</p>
  </section>
</div>

<footer>
  <p>© 2025 Espace Coworking Fès • Tous droits réservés</p>
</footer>
