<?php
/* ── Page-level defaults (override these in each page BEFORE including head.php) ── */
$page_title = $page_title ?? 'SLS Logistic – Trusted Logistics & Transportation Partner';
$page_description = $page_description ?? 'SLS Logistic is a premier logistics and transportation service provider in India, offering road transport, warehousing, 4PL solutions, and tech-enabled supply chain services.';
$page_keywords = $page_keywords ?? 'logistics, transportation, warehousing, 4PL, road transport, supply chain, India, SLS Logistic';

/* Absolute base URL – adjust if hosted on a real domain */
$base_url = $base_url ?? 'https://www.slslogistic.in';
$page_url = $page_url ?? $base_url . '/' . basename($_SERVER['PHP_SELF'] ?? 'index.php');
$page_image = $page_image ?? $base_url . '/img/og-banner.jpg';   /* 1200×630 recommended */
$page_canonical = $page_canonical ?? $page_url;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- ═══ Primary SEO ═══ -->
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
  <meta name="robots" content="index, follow">
  <meta name="author" content="SLS Logistic">
  <link rel="canonical" href="<?= htmlspecialchars($page_canonical) ?>">

  <!-- ═══ Open Graph (WhatsApp · LinkedIn · Facebook) ═══ -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="SLS Logistic">
  <meta property="og:url" content="<?= htmlspecialchars($page_url) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($page_image) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= htmlspecialchars($page_title) ?>">
  <meta property="og:locale" content="en_IN">

  <!-- ═══ Twitter / X Card ═══ -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($page_image) ?>">
  <meta name="twitter:image:alt" content="<?= htmlspecialchars($page_title) ?>">

  <link rel="icon" type="image/svg+xml" href="img/title-1.svg">

  <!-- Bootstrap 3 CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Splide (hero slider) CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

  <!-- Swiper CSS (about page carousel) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Project styles -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/demo.css">

  <!-- jQuery (required by Bootstrap 3) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <!-- Bootstrap 3 JS -->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <!-- Splide JS (hero slider) -->
  <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
</head>