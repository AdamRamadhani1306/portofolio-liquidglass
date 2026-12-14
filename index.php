<?php require 'inc.php'; $s=settings($db); $ex=items($db,'experience'); $pr=items($db,'project');
function lines($t){ return array_filter(array_map('trim',explode("\n",(string)$t))); } ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($s['hero_name'])?> — <?=e($s['hero_role'])?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<nav class="glass"><b>ADAM.</b><div><a href="#work">Work</a><a href="#experience">Experience</a><a href="#about">About</a><a href="#contact">Contact</a></div></nav>
<main class="wrap">
<section><div class="glass hero"><div><span class="tag glass"><?=e($s['hero_tag'])?></span>
<h1><?=e($s['hero_name'])?></h1><p class="role"><?=e($s['hero_role'])?></p><p class="sub"><?=e($s['hero_sub'])?></p>
<a class="btn p" href="#work">Lihat karya →</a><a class="btn" href="#contact">Hubungi saya ↗</a></div>
<img src="<?=e($s['portrait'])?>" alt="<?=e($s['hero_name'])?>"></div></section>
<section id="about"><h2>Tentang saya</h2><div class="grid">
<div class="glass card"><h3>Sekarang</h3><p><?=e($s['about'])?></p></div>
<div class="glass card"><h3>Studi</h3><p><?=e($s['study'])?></p></div>
<div class="glass card"><h3>Fokus</h3><div class="chips"><?php foreach(explode(',',$s['focus']) as $f) echo '<span>'.e(trim($f)).'</span>'; ?></div></div></div></section>
<section id="experience"><h2>Pengalaman</h2><div class="grid"><?php foreach($ex as $x): ?>
<div class="glass card"><h3><?=e($x['title'])?></h3><p><?=e($x['subtitle'])?></p><span class="per"><?=e($x['period'])?></span>
<ul><?php foreach(lines($x['body']) as $l) echo '<li>'.e($l).'</li>'; ?></ul></div><?php endforeach; ?></div></section>
<section id="work"><h2>Karya terpilih</h2><div class="grid"><?php foreach($pr as $p): ?>
<div class="glass card"><?php if($p['image']): ?><img src="<?=e($p['image'])?>" alt="" loading="lazy"><?php endif; ?>
<h3><?=e($p['title'])?></h3><p><?=e($p['body'])?></p>
<div class="chips"><?php foreach(explode(',',$p['tags']) as $t) if(trim($t)) echo '<span>'.e(trim($t)).'</span>'; ?></div>
<?php if($p['link']): ?><a class="btn" href="<?=e($p['link'])?>" target="_blank" rel="noopener">Buka ↗</a><?php endif; ?></div><?php endforeach; ?></div></section>
<section><h2>Toolbox</h2><div class="grid"><?php foreach(lines($s['toolbox']) as $l): [$c,$t]=array_pad(explode(':',$l,2),2,''); ?>
<div class="glass card"><h3><?=e($c)?></h3><div class="chips"><?php foreach(explode(',',$t) as $i) echo '<span>'.e(trim($i)).'</span>'; ?></div></div><?php endforeach; ?></div></section>
<section id="contact"><h2>Let's build something.</h2>
<a class="btn p" href="<?=e($s['linkedin'])?>" target="_blank" rel="noopener">LinkedIn</a>
<a class="btn" href="<?=e($s['instagram'])?>" target="_blank" rel="noopener">Instagram</a>
<a class="btn" href="<?=e($s['facebook'])?>" target="_blank" rel="noopener">Facebook</a></section></main>
<footer>© <?=date('Y')?> <?=e($s['hero_name'])?></footer></body></html>
