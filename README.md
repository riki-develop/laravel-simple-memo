# Laravel Simple Memo

タグで整理できるメモアプリ。Laravel 8 で作成したポートフォリオを手元で再現するためのリポジトリです。

## ローカルで起動する

PHP、PDO SQLite、Composer 2 が必要です。既存の依存関係は PHP 8.4 に対応していません。
MAMP の PHP 8.0.8 を使う場合は、ターミナルを開くたびに次の設定で PHP を切り替えます。

```sh
export PATH="/Applications/MAMP/bin/php/php8.0.8/bin:$PATH"
```

初回のみ、リポジトリ直下で実行します。既存の .env やアプリキーは上書きしません。

```sh
composer install
test -f .env || cp .env.example .env
grep -q '^APP_KEY=$' .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

起動するには次のコマンドを実行します。停止は Ctrl+C です。

```sh
php artisan serve --host=127.0.0.1 --port=8000
```

[ユーザー登録](http://127.0.0.1:8000/register)でローカル用アカウントを作成します。
次回は[ログイン](http://127.0.0.1:8000/login)から利用できます。
本文を入力し、必要に応じてタグを付けて保存します。タグで絞り込み、メモを選択して編集・削除できます。

## 構成とデータ

- Laravel 8、Blade、Bootstrap 5。ビルド済みの CSS と JavaScript を同梱しています。再ビルドする場合は npm ci と npm run dev を実行します。
- 元の環境は MySQL です。ローカルの初期設定では SQLite を使用し、空の状態から始めます。
- メモとユーザー情報は database/database.sqlite に保存します。終了後に必要に応じてバックアップしてください。.env、DB、ログは Git 管理外です。
- メールはログに記録し、外部には送信しません。古い依存関係を含むため、ローカルでの確認専用です。

## テスト

`php vendor/bin/phpunit` で、登録・ログイン、メモの作成・編集・削除、タグの絞り込みを確認します。テスト用のインメモリ SQLite を使います。
