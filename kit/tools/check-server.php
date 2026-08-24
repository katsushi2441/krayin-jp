<?php
/**
 * Krayin CRM（Laravel 12）が動く環境かを確認する。
 *
 * 使い方: このファイルをサーバーへ置き、ブラウザで開く。結果をAIに渡す。
 * 確認したら「必ず削除」すること（サーバーの構成を外に晒すファイル）。
 */
header('Content-Type: text/plain; charset=UTF-8');

echo "==== Krayin CRM 動作要件チェック ====\n\n";
echo "PHP     : ", PHP_VERSION, version_compare(PHP_VERSION, '8.2', '>=') ? "  → OK\n" : "  → NG（Laravel 12 は 8.2 以上が必要）\n";

$required = array('pdo_mysql', 'mbstring', 'json', 'gd', 'openssl', 'curl', 'fileinfo', 'tokenizer', 'ctype', 'bcmath', 'xml', 'intl');
$optional = array('imap' => 'メール受信を使うときだけ必要', 'zip' => 'アップグレード時にあると楽');

echo "\n-- 必須の拡張 --\n";
$missing = array();
foreach ($required as $e) {
    $ok = extension_loaded($e);
    if (!$ok) { $missing[] = $e; }
    echo '  ', str_pad($e, 12), $ok ? "OK\n" : "なし ← 要対応\n";
}
echo "\n-- 任意の拡張 --\n";
foreach ($optional as $e => $why) {
    echo '  ', str_pad($e, 12), extension_loaded($e) ? 'OK' : 'なし', "  （{$why}）\n";
}

echo "\n-- 設定値 --\n";
printf("  memory_limit        : %s%s\n", ini_get('memory_limit'),
    (int)ini_get('memory_limit') >= 256 || ini_get('memory_limit') === '-1' ? '  → OK' : '  → 256M以上が望ましい');
printf("  max_execution_time  : %s%s\n", ini_get('max_execution_time'),
    (int)ini_get('max_execution_time') >= 60 || (int)ini_get('max_execution_time') === 0 ? '  → OK' : '  → 60以上が望ましい');
printf("  upload_max_filesize : %s\n", ini_get('upload_max_filesize'));
printf("  post_max_size       : %s\n", ini_get('post_max_size'));
printf("  exec()              : %s\n", function_exists('exec') ? 'あり' : '禁止（インストールは可能。バックアップ系の一部が使えません）');

echo "\n-- 書き込み --\n";
$dir = __DIR__;
printf("  このディレクトリ    : %s\n", is_writable($dir) ? '書き込み可' : '書き込み不可 ← 権限を確認');
printf("  空き容量            : %s\n", ($f = @disk_free_space($dir)) ? round($f / 1024 / 1024) . 'MB' : '取得できません');

echo "\n==== 判定 ====\n";
if (version_compare(PHP_VERSION, '8.2', '<')) {
    echo "NG: PHPが古すぎます。サーバーの設定でPHPのバージョンを上げてください。\n";
    echo "    共有サーバーでは .htaccess の AddHandler の書き方でバージョンが変わることがあります。\n";
} elseif ($missing) {
    echo "NG: 拡張が足りません → ", implode(', ', $missing), "\n";
} else {
    echo "OK: Krayin CRM を設置できます。\n";
}
echo "\n※ このファイルは確認が終わったら必ず削除してください。\n";
