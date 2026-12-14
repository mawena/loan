@extends('legal.layout')
@section('titre', 'Politique de confidentialité')
@section('description', "Les données que Loan collecte, pourquoi, combien de temps, et comment exercer vos droits.")
@section('corps')
<h1>Politique de confidentialité</h1>
<p class="date">Dernière mise à jour : 14 décembre 2026</p>
<p>Loan est un simulateur de crédit en FCFA. Cette page explique ce que le service enregistre, et pourquoi.</p>
<h2>Données collectées</h2>
<ul>
    <li><strong>Sans compte :</strong> les paramètres et le résultat de vos simulations, ainsi que votre adresse IP, uniquement pour appliquer la limite quotidienne et limiter les abus.</li>
    <li><strong>Avec un compte :</strong> votre nom, votre adresse e-mail, votre mot de passe (stocké chiffré, jamais en clair), l'historique de vos simulations et les liens de partage que vous créez.</li>
    <li><strong>Connexion via Portier :</strong> si vous l'utilisez, nous recevons votre adresse e-mail vérifiée et votre nom depuis Portier, le service de connexion de Mawena.</li>
</ul>
<p>Nous ne vendons ni ne cédons aucune donnée, et nous n'affichons aucune publicité.</p>
<h2>Cookies et stockage local</h2>
<p>Loan n'utilise que des cookies essentiels au fonctionnement : le cookie de session et le jeton de protection des formulaires. Votre thème (clair ou sombre) est gardé dans votre navigateur. Aucun cookie de suivi ni de publicité : il n'y a donc pas de bandeau à valider.</p>
<h2 id="audience">Mesure d'audience</h2>
<p>Nous mesurons la fréquentation avec Umami, hébergé sur nos serveurs. Il n'utilise aucun cookie, ne vous suit pas d'un site à l'autre et respecte l'option « Do Not Track » de votre navigateur.</p>
<h2>Prestataire tiers : Google Fonts</h2>
<p>La police Public Sans est chargée depuis Google Fonts : votre navigateur contacte donc les serveurs de Google, qui reçoivent votre adresse IP. Aucune autre donnée n'est envoyée.</p>
<h2>Durée de conservation</h2>
<ul>
    <li>Votre compte et vos simulations : tant que votre compte existe. Vous pouvez supprimer vos simulations depuis « Mes simulations ».</li>
    <li>Sauvegardes chiffrées de la base : 30 jours, puis effacées.</li>
</ul>
<h2>Vos droits</h2>
<p>Vous pouvez demander l'accès à vos données, leur correction ou la suppression de votre compte en écrivant à <a href="mailto:charles.gamligo@mawena.cloud">charles.gamligo@mawena.cloud</a>. Nous répondons sous 30 jours.</p>
<h2>Hébergement</h2>
<p>Les données sont hébergées chez Contabo (Allemagne) ; les sauvegardes chez Hetzner (Allemagne). Détails dans les <a href="/mentions-legales">mentions légales</a>.</p>
@endsection
