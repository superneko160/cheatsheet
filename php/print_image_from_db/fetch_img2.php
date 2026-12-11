<?php
// fetch_img1と比べて教科書っぽい書き方（FETCH＿BOUND）でimg要素を使った表示
require_once './DbManager.php';

try {
    $db = getDb();
    // SQL準備
    $stt = $db->prepare('SELECT * FROM photo WHERE id = ?');
    // お試しでidが 1 のデータを割り当て
    $stt->bindValue(1, 1);
    // SQL実行
    $stt->execute();

    $stt->bindColumn('type', $type, PDO::PARAM_STR);
    $stt->bindColumn('data', $data, PDO::PARAM_LOB);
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
    <?php if ($stt->fetch(PDO::FETCH_BOUND)): ?>
        <!-- つなげるとsrc="data:image/png;base64,xxxxx"みたいな表示になる -->
        <img src="data:<?=$type?>; base64,<?=base64_encode($data)?>">
    <?php endif; ?>
</body>
</html>
