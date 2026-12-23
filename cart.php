<?php
require_once __DIR__.'/includes/functions.php'; verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['product_id']??0);$action=$_POST['action']??'';
 if($action==='add'){$s=db()->prepare('SELECT id,stock_quantity FROM products WHERE id=? AND is_active=1');$s->execute([$id]);$p=$s->fetch();if($p&&$p['stock_quantity']>0){$_SESSION['cart'][$id]=min((int)($_SESSION['cart'][$id]??0)+1,(int)$p['stock_quantity']);flash('Product added to cart.');}else flash('This product is currently unavailable.','error');}
 if($action==='update'){foreach($_POST['qty']??[] as $pid=>$qty){$pid=(int)$pid;$qty=max(0,min(99,(int)$qty));if($qty===0)unset($_SESSION['cart'][$pid]);else $_SESSION['cart'][$pid]=$qty;}flash('Cart updated.');}
 if($action==='remove'){unset($_SESSION['cart'][$id]);flash('Item removed.');}
 redirect('cart.php');
}
$items=[];$total=0;
if(!empty($_SESSION['cart'])){$ids=array_keys($_SESSION['cart']);$in=implode(',',array_fill(0,count($ids),'?'));$s=db()->prepare("SELECT * FROM products WHERE id IN ($in) AND is_active=1");$s->execute($ids);foreach($s as $p){$qty=min((int)$_SESSION['cart'][$p['id']],(int)$p['stock_quantity']);$p['qty']=$qty;$p['line']=$qty*(float)$p['price'];$total+=$p['line'];$items[]=$p;}}
$pageTitle='Your cart';require __DIR__.'/includes/header.php';?>
<h1>Your shopping cart</h1><section class="panel"><?php if(!$items): ?><div class="empty"><h2>Your cart is empty</h2><p class="muted">Add a few useful things to get started.</p><a class="btn" href="<?= url('index.php') ?>">Browse products</a></div><?php else: ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><?php foreach($items as $p): ?><div class="cart-row"><div><b><?= e($p['name']) ?></b><div class="muted"><?= money($p['price']) ?> each</div></div><input type="number" min="0" max="<?= (int)$p['stock_quantity'] ?>" name="qty[<?= (int)$p['id'] ?>]" value="<?= $p['qty'] ?>"><b><?= money($p['line']) ?></b><button class="btn danger" form="remove-<?= (int)$p['id'] ?>">Remove</button></div><?php endforeach ?><p class="right"><button class="btn dark">Update cart</button></p></form><?php foreach($items as $p): ?><form id="remove-<?= (int)$p['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"></form><?php endforeach ?>
<div class="right"><h2>Total: <?= money($total) ?></h2><a class="btn" href="<?= url('checkout.php') ?>">Proceed to checkout</a></div><?php endif ?></section>
<?php require __DIR__.'/includes/footer.php'; ?>
