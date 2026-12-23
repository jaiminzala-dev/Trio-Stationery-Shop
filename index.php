<?php
require_once __DIR__.'/includes/functions.php';
$q=trim($_GET['q']??''); $category=trim($_GET['category']??'');
$sql='SELECT * FROM products WHERE is_active=1'; $args=[];
if($q!==''){$sql.=' AND (name LIKE ? OR description LIKE ?)';$args[]="%$q%";$args[]="%$q%";}
if($category!==''){$sql.=' AND category=?';$args[]=$category;}
$sql.=' ORDER BY created_at DESC, id DESC';
$stmt=db()->prepare($sql);$stmt->execute($args);$products=$stmt->fetchAll();
$cats=db()->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$pageTitle='Shop stationery and office supplies';require __DIR__.'/includes/header.php';
?>
<section class="hero"><div><span class="eyebrow">Welcome to Trio Stationery</span><h1>Make room for<br>great ideas.</h1><p>Discover everyday stationery, art supplies and office essentials — thoughtfully selected for study, work and creativity.</p><a class="btn" href="#products">Explore products</a></div><div class="hero-art">✏️ 📚 🎨</div></section>
<div class="section-head" id="products"><div><span class="eyebrow">Our collection</span><h2>Find your essentials</h2></div><span class="muted"><?= count($products) ?> products</span></div>
<form class="filters" method="get"><input style="max-width:260px" name="q" value="<?= e($q) ?>" placeholder="Search products..."><select style="max-width:220px" name="category"><option value="">All categories</option><?php foreach($cats as $c): ?><option value="<?= e($c) ?>" <?= $category===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach ?></select><button>Search</button><a class="btn dark" href="<?= url('index.php#products') ?>">Clear</a></form>
<div class="product-grid"><?php foreach($products as $p): ?><article class="product-card"><div class="product-art"><?php if(!empty($p['image_path'])&&is_file(__DIR__.'/'.$p['image_path'])): ?><img style="width:100%;height:100%;object-fit:contain" src="<?= e(url($p['image_path'])) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><?= e($p['icon'] ?: '✏️') ?><?php endif ?></div><h3><?= e($p['name']) ?></h3><p><?= e($p['description']) ?></p><div class="product-bottom"><span class="price"><?= money($p['price']) ?></span><form method="post" action="<?= url('cart.php') ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="add"><button <?= $p['stock_quantity']<1?'disabled':'' ?>>Add +</button></form></div></article><?php endforeach ?></div>
<?php if(!$products): ?><div class="panel empty"><h2>No products found</h2><p class="muted">Try another search or category.</p></div><?php endif ?>
<?php require __DIR__.'/includes/footer.php'; ?>
