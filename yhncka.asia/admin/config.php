<?php
include '../config.php';
if($_SESSION['role']!=9)exit;
$c = $pdo->query("SELECT * FROM configs WHERE id=1")->fetch();
?>
<h1>系统设置</h1>
<form method="post">
成本底价：<input name="base_cost" value="<?=$c['base_cost']?>"><br>
单次卡价格：<input name="single_card" value="<?=$c['single_card']?>"><br>
会员价格：<input name="vip_price" value="<?=$c['vip_price']?>"><br>
<button>保存</button>
</form>
<?php
if($_POST){
    $pdo->prepare("UPDATE configs SET base_cost=?,single_card=?,vip_price=? WHERE id=1")
    ->execute([$_POST['base_cost'],$_POST['single_card'],$_POST['vip_price']]);
    echo "<script>alert('保存成功');location.href='config.php'</script>";
}
?>