#!/usr/bin/env bash
# Krayin に「デモ用の一般ユーザー」を作る。
#
# 管理者のIDとパスワードを外部に渡すと、設定も全データも触れてしまう。
# 権限を絞ったロールを作り、そちらを配る。
#
# 使い方（Krayinのルートで）:
#   ./create-demo-user.sh demo@example.com 配るパスワード
set -uo pipefail
MAIL="${1:-}"; PW="${2:-}"
if [ -z "$MAIL" ] || [ -z "$PW" ]; then
  echo "使い方: $0 <メールアドレス> <パスワード>" >&2; exit 1
fi
[ -f artisan ] || { echo "Krayinのルート（artisan がある場所）で実行してください" >&2; exit 1; }
PHP=$(command -v php || ls /usr/local/bin/php8.3 2>/dev/null | head -1)
[ -z "$PHP" ] && { echo "php が見つかりません" >&2; exit 1; }

cat > /tmp/_krayin_demo.php <<'PHP'
<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
$mail = getenv('KR_MAIL'); $pw = getenv('KR_PW');
$role = DB::table('roles')->where('name', 'デモ閲覧')->first();
if (!$role) {
    $roleId = DB::table('roles')->insertGetId([
        'name' => 'デモ閲覧', 'description' => 'デモ用。設定とユーザー管理には入れない',
        'permission_type' => 'custom',
        'permissions' => json_encode(['leads','quotes','contacts','activities','products','mail'], JSON_UNESCAPED_UNICODE),
        'created_at' => now(), 'updated_at' => now(),
    ]);
} else { $roleId = $role->id; }
$u = DB::table('users')->where('email', $mail)->first();
if ($u) {
    DB::table('users')->where('id', $u->id)->update(['password' => Hash::make($pw), 'role_id' => $roleId, 'status' => 1]);
    echo "既存ユーザーを更新: {$mail}\n";
} else {
    DB::table('users')->insert([
        'name' => 'デモユーザー', 'email' => $mail, 'password' => Hash::make($pw),
        'role_id' => $roleId, 'status' => 1, 'created_at' => now(), 'updated_at' => now(),
    ]);
    echo "作成しました: {$mail}\n";
}
echo "ロール=デモ閲覧 / 管理者ではありません\n";
PHP
KR_MAIL="$MAIL" KR_PW="$PW" "$PHP" artisan tinker --execute="require '/tmp/_krayin_demo.php';" 2>&1 | tail -3
rm -f /tmp/_krayin_demo.php
echo "ログイン画面: <サイトURL>/admin/login"
