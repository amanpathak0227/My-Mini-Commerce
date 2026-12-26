<?php
require 'config.php'; if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;} check_csrf();
$action=$_POST['action']??''; $id=(int)($_POST['id']??0);
if($action==='add'){$q=$pdo->prepare('SELECT stock FROM products WHERE id=? AND active=1');$q->execute([$id]);$p=$q->fetch();if($p&&(int)$p['stock']>0){$qty=max(1,(int)($_POST['quantity']??1));$_SESSION['cart'][$id]=min((int)$p['stock'],($_SESSION['cart'][$id]??0)+$qty);}}
if($action==='update'){foreach($_POST['qty']??[] as $pid=>$qty){$pid=(int)$pid;$qty=(int)$qty;if($qty<1){unset($_SESSION['cart'][$pid]);continue;}$q=$pdo->prepare('SELECT stock FROM products WHERE id=?');$q->execute([$pid]);$stock=(int)$q->fetchColumn();if($stock)$_SESSION['cart'][$pid]=min($qty,$stock);else unset($_SESSION['cart'][$pid]);}}
if($action==='remove')unset($_SESSION['cart'][$id]); header('Location: cart.php');
