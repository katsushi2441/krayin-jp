<?php
/**
 * Krayin デモにサンプルのリードを入れる。
 *
 * 空のかんばんを見せても何も伝わらない。営業の1週間が見えるように、
 * 段階の違うリードを並べる。金額は円で入れる（既定は$表示なので設定も直す）。
 *
 * 使い方（Krayinのルートで）: php artisan tinker --execute="require 'tools/seed-sample-leads.php';"
 * 何度流しても増えない（同じ題名があれば作らない）。
 */
use Illuminate\Support\Facades\DB;

// 担当者: SEED_USER_EMAIL があればその人、無ければ一番最初に作った利用者
$seedEmail = getenv('SEED_USER_EMAIL');
$userId = $seedEmail
    ? DB::table('users')->where('email', $seedEmail)->value('id')
    : DB::table('users')->orderBy('id')->value('id');
if (!$userId) { echo "担当者にする利用者が見つかりません（SEED_USER_EMAIL を確かめてください）\n"; return; }

// 表示通貨を円にする。$0.00 のままだと日本の会社には読めない
foreach ([
    'general.general.currency_settings.currency' => 'JPY',
    'general.general.locale_settings.locale'     => 'ja',
] as $code => $value) {
    $row = DB::table('core_config')->where('code', $code)->first();
    $row ? DB::table('core_config')->where('id', $row->id)->update(['value' => $value])
         : DB::table('core_config')->insert(['code' => $code, 'value' => $value,
             'created_at' => now(), 'updated_at' => now()]);
}

$now = now();
$rows = [
    // 題名, 説明, 段階, 見込み金額, 取得元, 種別, 何日後に接触
    ['株式会社なごや工業／工程管理の相談', '資料請求フォームから。工程をExcelで管理していて属人化が課題。まず現状を聞く。', 1,  800000, 3, 1, 1],
    ['ほくぶ産業株式会社／基幹の入れ替え',   '勉強会で名刺交換。既存パッケージの保守終了が来年。年内に方針を決めたい意向。', 2, 2500000, 5, 1, 3],
    ['みどりケアサービス／訪問記録の電子化', '訪問記録が紙。ヘルパーがスマホで入力できる形にしたい。デモを見せる約束。',   3, 1200000, 4, 1, 5],
    ['さくら物流株式会社／配車と勤怠',       '見積提出済み。役員会が来週。金額より運用が回るかを気にしている。',             4, 1800000, 4, 2, 2],
    ['あおい建設株式会社／工事写真の整理',   '受注。今月着手。現場5名から始めて、様子を見て全社へ広げる。',                 5,  900000, 5, 2, 14],
    ['しらかわ食品株式会社／受発注のFAX廃止', '失注。先方の予算が付かず今期は見送り。来期にあらためて相談したいとのこと。',   6,  600000, 1, 1, 90],
];

$made = 0;
foreach ($rows as [$title, $desc, $stage, $amount, $source, $type, $days]) {
    if (DB::table('leads')->where('title', $title)->exists()) { continue; }
    DB::table('leads')->insert([
        'title'                     => $title,
        'description'               => $desc,
        'lead_value'                => $amount,
        'status'                    => 1,
        'lead_pipeline_id'          => 1,
        'lead_pipeline_stage_id'    => $stage,
        'lead_source_id'            => $source,
        'lead_type_id'              => $type,
        'user_id'                   => $userId,
        'expected_close_date'       => $now->copy()->addDays($days * 3)->toDateString(),
        'created_at'                => $now->copy()->subDays($days),
        'updated_at'                => $now,
    ]);
    $made++;
}
echo "リードを{$made}件作成（合計 ", DB::table('leads')->count(), "件）\n";
echo "通貨=", DB::table('core_config')->where('code','general.general.currency_settings.currency')->value('value'), "\n";
