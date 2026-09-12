# coachtech-flea-market

## 環境構築

### Dockerビルド

1. リポジトリをクローン

```bash
git clone git@github.com:Aya-i225/coachtech-flea-market.git
```

2. プロジェクトディレクトリへ移動

```bash
cd coachtech-flea-market
```

3. Docker Desktopアプリを立ち上げる

4. Dockerコンテナを作成・起動

```bash
docker-compose up -d --build
```

> MacのM1・M2チップなどで、
> `no matching manifest for linux/arm64/v8 in the manifest list entries`
> のメッセージが表示されビルドできない場合があります。
> その場合は、docker-compose.ymlファイルのmysqlサービスに
> `platform: linux/x86_64` を追加してください。

```yaml
mysql:
  platform: linux/x86_64
  image: mysql:8.0.26
```

---

### Laravel環境構築

1. PHPコンテナに入る

```bash
docker-compose exec php bash
```

2. Composerパッケージをインストール

```bash
composer install
```

3. `.env.example` ファイルをコピーして `.env` ファイルを作成

```bash
cp .env.example .env
```

4. `.env` のデータベース設定を以下のように変更

```text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```

5. アプリケーションキーを作成

```bash
php artisan key:generate
```

6. マイグレーションを実行

```bash
php artisan migrate
```

7. シーディングを実行

```bash
php artisan db:seed
```

8. ストレージのシンボリックリンクを作成

```bash
php artisan storage:link
```

---

## メール認証

メール認証にはMailHogを使用しています。

`.env` を以下のように設定してください。

```text
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=test@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

MailHogは以下のURLから確認できます。

```text
http://localhost:8025
```

---

## Stripe

商品購入時の決済にはStripeを使用しています。

Stripeのテスト環境で取得した公開可能キーとシークレットキーを
`.env` に設定してください。

```text
STRIPE_KEY=pk_test_xxxxxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxxxxx
```

> `pk_test_...` と `sk_test_...` には、ご自身のStripeテストキーを設定してください。
> シークレットキーはGitHub等へ公開しないでください。

Stripeの設定後、設定キャッシュをクリアしてください。

```bash
php artisan config:clear
```

---

## 使用技術（実行環境）

- PHP 8.1.34
- Laravel 8.83.29
- MySQL 8.0.26
- Stripe
- MailHog

---

## テーブル設計

![テーブル仕様書1](table_1.png)

![テーブル仕様書2](table_2.png)

![テーブル仕様書3](table_3.png)

---

## ER図

![ER図](er.png)

---

## URL

- 開発環境：http://localhost/
- phpMyAdmin：http://localhost:8080/
- MailHog：http://localhost:8025/
