# A. 設置の検証

```
このディレクトリは Krayin CRM（Laravel）のインストール先です。次を確認して結果だけ報告してください。

1) .env の APP_URL / APP_LOCALE / APP_CURRENCY の値
2) ルートに index.php があり、その中で SCRIPT_NAME を固定しているか
3) .htaccess の RewriteBase と、RewriteCond の %{DOCUMENT_ROOT}/<サブディレクトリ>/public/$1 の行が、実際のURLのサブディレクトリと一致しているか
   （index.php の SCRIPT_NAME も含めた3か所が同じ名前になっているか。1つでも違うと404や真っ白な画面になります）
4) storage/ と bootstrap/cache/ が書き込み可能か
5) DBの core_config テーブルで locale が ja になっているか
6) packages/Webkul/Admin/src/Resources/lang/ja/app.php が存在するか

問題があれば、修正するコマンドを提示してください。実行はまだしないでください。
```
