<?php
require_once './DbManager.php';

try  {
    $db = getDb();
    // SQL準備
    $stt = $db->prepare('SELECT * FROM photo WHERE id = ?');
    // お試しでidが 1 のデータを割り当て
    $stt->bindValue(1, 1);
    // SQL実行
    $stt->execute();

    // データ取得（連想配列の形式）
    $row = $stt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    throw new Exception($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>img要素でDBに入った画像表示</title>
</head>
<body>
    <div>
        <!-- 取得した画像を表示 -->
        <!-- つなげるとsrc="data:image/png;base64,xxxxx"みたいな表示になる -->
        <img src="data:<?=$row['type'] ?>;base64,<?=base64_encode($row['data'])?>">
    </div>
</body>
</html>
