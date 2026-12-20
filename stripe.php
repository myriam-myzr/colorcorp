<?php

// Les clés sont fournies par l'environnement local, jamais incluses dans le dépôt.
// Ce projet pédagogique accepte uniquement les clés de test Stripe.
$cle_publique = getenv("COLORCORP_STRIPE_PUBLIC_KEY") ?: "";
$cle_secrete = getenv("COLORCORP_STRIPE_SECRET_KEY") ?: "";
$stripe = null;

if ($cle_secrete !== "") {
    if (strpos($cle_secrete, "sk_test_") !== 0) {
        throw new RuntimeException("Utilisez uniquement une clé Stripe de test.");
    }
    require_once(__DIR__ . "/vendor/autoload.php");
    $stripe = new \Stripe\StripeClient($cle_secrete);
}
