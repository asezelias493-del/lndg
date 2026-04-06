<?php
include '../config.php';
if($_SESSION['role']!=2)exit;
$cost = $pdo->query("SELECT base_cost FROM configs WHERE id=1")->fetchColumn();
$my = $pdo->prepare("SELECT sale_price FROM users WHERE id=?")->execute([$_SESSION['uid']]);
$my = $my->fetchColumn() ?: 0;
?>
<h1>设置售价（必须大于成本：<?=$cost?> 元）</h1>
<form method="post">
售价：<input name="price" value="<?=$my?>"><br>
<button>保存</button>
</form>
<?php
if($_POST){
    $price = $_POST['price'];
    if($price < $cost) exit("不能低于成本价");
    $pdo->prepare("UPDATE users SET sale_price=? WHERE id=?")->execute([$price,$_SESSION['uid']]);
    echo "<script>alert('保存成功');location.href='price.php'</script>";
}
?>