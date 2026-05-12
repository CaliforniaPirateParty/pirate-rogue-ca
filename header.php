<?php
/**
 * Custom Header - California Pirate Party
 * @package Pirate Rogue CA
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="container-all">

<!-- ANNOUNCEMENT BAR -->
<div class="announcement">
  &#9888; Your ISP sold your browsing history 12 times this year. We're the only party trying to stop it.
  <a href="<?php echo esc_url(home_url('/#manifesto')); ?>">Read our platform &rarr;</a>
</div>

<!-- NAV -->
<nav class="capirates-nav">
  <div class="nav-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">
      <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/logo-capirates.jpg'); ?>" alt="<?php bloginfo('name'); ?>">
      capirates://
    </a>
    <ul class="nav-links" id="nav-links">
      <li><a href="<?php echo esc_url(home_url('/#manifesto')); ?>">/platform</a></li>
      <li><a href="<?php echo esc_url(home_url('/#news')); ?>">/news</a></li>
      <li><a href="<?php echo esc_url(home_url('/#action')); ?>">/action</a></li>
      <li><a href="<?php echo esc_url(home_url('/about/')); ?>">/about</a></li>
      <li><a href="<?php echo esc_url(home_url('/shop/')); ?>">/shop</a></li>
    </ul>
    <button class="mobile-nav-toggle" id="mobile-nav-toggle" aria-label="Toggle menu">&#9776;</button>
    <div class="nav-right">
      <a href="<?php echo esc_url(home_url('/join/')); ?>" class="btn-wire">join</a>
      <a href="<?php echo esc_url(home_url('/#donate')); ?>" class="btn-red">donate</a>
    </div>
  </div>
</nav>

<main>
