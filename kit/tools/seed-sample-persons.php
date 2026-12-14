<?php
/**
 * リードに担当者（人）と会社を紐づける。
 * 紐づけないとかんばんのカードが「Unknown」になり、誰に連絡するのか分からない。
 */
use Illuminate\Support\Facades\DB;

// 担当者: SEED_USER_EMAIL があればその人、無ければ一番最初に作った利用者
$seedEmail = getenv('SEED_USER_EMAIL');
$userId = $seedEmail
    ? DB::table('users')->where('email', $seedEmail)->value('id')
    : DB::table('users')->orderBy('id')->value('id');
$now = now();

// タイトルの会社名 => [担当者名, 役職, 電話, メール]
$map = [
    '株式会社なごや工業'   => ['中村 翔',   '製造部',   '052-000-1001', 'nakamura@example.co.jp'],
    'ほくぶ産業株式会社'   => ['小林 彩',   '経営企画', '052-000-1002', 'kobayashi@example.co.jp'],
    'みどりケアサービス'   => ['加藤 誠',   '施設長',   '052-000-1003', 'kato@example.co.jp'],
    'さくら物流株式会社'   => ['鈴木 大輔', '代表取締役', '0568-00-1004', 'suzuki@example.co.jp'],
    'あおい建設株式会社'   => ['佐藤 美和', '総務課長', '052-000-1005', 'sato@example.co.jp'],
    'しらかわ食品株式会社' => ['高橋 由美', '購買',     '0586-00-1006', 'takahashi@example.co.jp'],
];

$linked = 0;
foreach (DB::table('leads')->get() as $lead) {
    foreach ($map as $company => [$person, $title, $tel, $mail]) {
        if (!str_contains($lead->title, $company)) { continue; }

        $orgId = DB::table('organizations')->where('name', $company)->value('id');
        if (!$orgId) {
            $orgId = DB::table('organizations')->insertGetId([
                'name' => $company, 'address' => json_encode(['country' => 'JP', 'state' => '愛知県'], JSON_UNESCAPED_UNICODE),
                'user_id' => $userId, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        $personId = DB::table('persons')->where('name', $person)->value('id');
        if (!$personId) {
            $personId = DB::table('persons')->insertGetId([
                'name' => $person, 'job_title' => $title, 'organization_id' => $orgId, 'user_id' => $userId,
                'emails' => json_encode([['value' => $mail, 'label' => 'work']], JSON_UNESCAPED_UNICODE),
                'contact_numbers' => json_encode([['value' => $tel, 'label' => 'work']], JSON_UNESCAPED_UNICODE),
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        if ($lead->person_id != $personId) {
            DB::table('leads')->where('id', $lead->id)->update(['person_id' => $personId]);
            $linked++;
        }
    }
}
echo "紐づけ: {$linked}件 / 会社", DB::table('organizations')->count(), "件 / 人", DB::table('persons')->count(), "件\n";
