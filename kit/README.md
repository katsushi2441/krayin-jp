# Krayin CRM 日本語導入キット

共有レンタルサーバー（VPSなし）に、**Krayin CRM** を日本語で立てるためのキットです。
手順書と、本番で動いている設定ファイル、日本語ファイル一式（2,392キー）が入っています。

作: 株式会社エクスブリッジ（名古屋市瑞穂区） https://exbridge.jp/

## 使い方

**このフォルダごと Claude Code や Codex に渡して、`AI-START-HERE.md` を読ませてください。**

## 入っているもの

| ファイル | 中身 |
| --- | --- |
| `AI-START-HERE.md` | AIエージェントへの指示。最初にこれを読ませる |
| `01-構築手順書.md` | 本体。前提の確認から日本語化・かんばん運用・落とし穴まで |
| `ja/` | **日本語ファイル一式（2,392キー）**。当社が全訳したもの |
| `htaccess/subdirectory.htaccess` | **本番で動いている実物**（サブディレクトリに置く場合） |
| `htaccess/index.php` | ルートに置く入口。これが無いとLaravelが全ルート404になる |
| `htaccess/public.htaccess` | public/ 用。Options を外してある |
| `tools/check-server.php` | いまのサーバーで動くかを判定する。使ったら削除 |
| `tools/create-demo-user.sh` | 権限を絞った利用者を作る。管理者を配らないため |
| `tools/seed-sample-leads.php` | かんばんの動きを確認するためのサンプル6件 |
| `tools/seed-sample-persons.php` | サンプルに担当者と会社を紐づける |

## 動作を確認した環境

| 項目 | 値 |
| --- | --- |
| Krayin CRM | Laravel 12.58 系 |
| PHP | 8.3.33 |
| MySQL | 8.4.8 |
| 設置先 | 共有レンタルサーバーのサブディレクトリ |

実際に動いているものはこちらで触れます（ログイン情報も公開しています）。
https://proto.exbridge.jp/#krayin

## 日本語ファイルについて

当社が全2,392キーを翻訳し、本家へプルリクエストを提出して**2026年9月1日に取り込まれました**。
それより前の版の Krayin を使う場合や、取り込み後に当社が直した訳を使う場合は、このキットの `ja/` を入れてください。

## ライセンスについて

- **Krayin CRM 本体は MIT ライセンス**です（Copyright 2010-2025, Webkul Software）。
  商用利用・改変・再配布が自由で、EspoCRM のような制約はありません。本体はこのキットに
  含まれていません（公式から無料で取得します）。
- **このキット**（手順書・設定ファイル・ツール・日本語ファイル）は購入者の自由な利用・改変を
  認めます。再配布はご遠慮ください。

## サポートについて

個別のご質問・不具合対応はお約束できません。無料のAI相談窓口があります。
https://kurage.exbridge.jp/chat.php?ref=krayinkit

構築ごと任せたい場合は、カスタマイズして御社のサーバーへ導入するところまで承ります（110,000円税込〜）。
https://kurage.exbridge.jp/vibe-oss.html?ref=krayinkit
