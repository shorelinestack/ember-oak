<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ember &amp; Oak | Wood-fired steakhouse</title>
<?php wp_head(); ?><link rel="stylesheet" href="<?=esc_url(get_stylesheet_uri())?>"></head>
<body><header><nav><b>Ember <i>&amp;</i> Oak</b><a href="#menu">Menu</a><a href="#reserve">Reservations</a></nav>
<div class="hero"><small>Wood-fired steakhouse · New Jersey</small><h1>Fire. Flavor.<br><i>Tradition.</i></h1>
<a class="cta" href="#menu">Explore dinner ↓</a></div></header>
<main id="menu"><small>From the hearth</small><h2>Dinner menu</h2>
<div class="filters"><button aria-pressed="true">All</button><button>Starters</button><button>Mains</button><button>Desserts</button></div>
<div class="dishes">
<?php foreach(get_posts(['post_type'=>'ember_dish','numberposts'=>-1,'order'=>'ASC','orderby'=>'ID']) as $dish): ?>
<article data-course="<?=esc_attr(get_post_meta($dish->ID,'course',true))?>"><b><?=esc_html($dish->post_title)?></b><span>$<?=esc_html(get_post_meta($dish->ID,'price',true))?></span><p><?=esc_html(wp_strip_all_tags($dish->post_content))?></p></article>
<?php endforeach; ?></div></main>
<section id="reserve"><small>Daily · 5–10 PM Eastern</small><h2>A table by the fire</h2>
<p>Fictional restaurant demo. No real reservations are made.</p>
<?php if(isset($_GET['reserved'])): ?><p role="status">Demo reservation saved. Thank you!</p><?php endif; ?>
<form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
<?php wp_nonce_field('ember_table'); ?><input type="hidden" name="action" value="ember_reserve">
<input aria-label="Dinner date" type="date" name="day" min="<?=esc_attr(wp_date('Y-m-d',time()+86400))?>" required>
<select name="hour" aria-label="Time"><?php foreach(range(5,9) as $hour) echo "<option value='$hour'>$hour PM</option>"; ?></select>
<select name="party" aria-label="Guests"><?php foreach(range(1,6) as $n) echo "<option value='$n'>Party of $n</option>"; ?></select>
<button class="cta">Try a reservation</button></form></section>
<script>
const filters=document.querySelectorAll('.filters button')
filters.forEach(button=>button.onclick=()=>{
 filters.forEach(other=>other.setAttribute('aria-pressed',other===button))
 document.querySelectorAll('[data-course]').forEach(dish=>dish.hidden=button.textContent!=='All'&&dish.dataset.course!==button.textContent)
})
</script><?php wp_footer(); ?></body></html>
