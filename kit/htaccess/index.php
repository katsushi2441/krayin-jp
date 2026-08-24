<?php
/**
 * 共有レンタルサーバーのサブディレクトリで Laravel を動かすための入口。
 *
 * 書き換えで public/index.php を直接呼ぶと SCRIPT_NAME が
 * /krayin/public/index.php になり、Laravel がベースパスを
 * /krayin/public と誤認して全ルートが404になる（実測）。
 * ここを入口にすると SCRIPT_NAME が /krayin/index.php になり正しく解決される。
 */
$_SERVER['SCRIPT_NAME'] = '/krayin/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
require __DIR__ . '/public/index.php';
