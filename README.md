# Laravel Simple Memo

タグで整理できるメモアプリです。Laravel 8 で作成したポートフォリオを Laravel 13 に更新し、PHP 8.4 と SQLite でローカル実行できるようにしました。

## ローカルで起動する

PHP 8.4、PDO SQLite、Composer 2 を使用します。MAMP、Docker、MySQL の起動は不要です。
以前の手順で PHP 8.0 に切り替えていた場合は、新しいターミナルを開き、`php -v` でバージョンを確認してください。

### 初期セットアップ・旧バージョンからの更新

リポジトリ直下で実行します。既存の `.env` とアプリキーは引き継ぎます。

```sh
composer install
test -f .env || cp .env.example .env
grep -q '^APP_KEY=$' .env && php artisan key:generate
test -f database/database.sqlite || touch database/database.sqlite
php artisan migrate
```

既存の SQLite を使う場合、今回の追加マイグレーションは API トークンの有効期限列と索引を追加します。`migrate:fresh` はデータが消えるため使用しないでください。

### 普段の起動

リポジトリ直下で実行します。停止は Ctrl+C です。

```sh
php artisan serve
```

[ユーザー登録](http://127.0.0.1:8000/register)でローカル用アカウントを作成します。
次回は[ログイン](http://127.0.0.1:8000/login)から利用できます。
本文を入力し、必要に応じてタグを付けて保存します。タグで絞り込み、メモを選択して編集・削除できます。

## 構成とデータ

- Laravel 13、Blade、Bootstrap 5。ビルド済みの CSS と JavaScript を同梱しています。再ビルドする場合は `npm ci` と `npm run dev` を実行します。
- 元の環境は MySQL です。ローカルの初期設定では SQLite を使用し、空の状態から始めます。
- メモとユーザー情報は `database/database.sqlite` に保存します。`.env`、DB、ログは Git 管理外です。
- ローカルでの確認専用です。初期設定ではメールをログに記録し、外部には送信しません。

## テスト

`php artisan test` で、登録・ログイン、メモの作成・編集・削除、タグの絞り込み、管理者によるユーザー管理、API 認証、パスワード再設定メール、問い合わせを確認します。テスト用のインメモリ SQLite を使います。
