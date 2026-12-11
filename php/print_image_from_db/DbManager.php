<?php
/**
 * DB接続
 * @return PDO DBのインスタンス
 */
function getDb(): PDO {
    $dsn = 'mysql:dbname=selfphp;host=localhost;charset=utf8';
    $db_user = 'root'; // DBのユーザ
    $db_password = '';  // DBのパスワード

    try {
        // PDOクラスのインスタンス化
        $db = new PDO($dsn, $db_user, $db_password);

        // エラーモードを例外モードに設定
        $db->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        // DBから画像を取得するための設定
        $db->setAttribute(
            PDO::ATTR_STRINGIFY_FETCHES,
            true
        );

        return $db;
    } catch (Exception $e) {
        throw new Exception($e->getMessage());
    }
}
