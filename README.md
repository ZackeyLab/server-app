# Template App Laravel

ZackeyLabにおけるLaravelアプリケーションの開発・運用テンプレート。

## コンテナ構成

### Dockerfile構成内容

|項目|設定|
|:-|:-|
|PHP|8.5|
|Webサーバー|Apache|
|Composer|2系|
|Node.js|24系|
|HTTPポート|80|
|Viteポート|5173|
|作業ディレクトリ|/var/www/html|
|公開ディレクトリ|/var/www/html/public|

### Docker Compose構成内容

|項目|設定|
|:-|:-|
|サービス名|app|
|バインドIPアドレス|BIND_IP|
|公開ポート番号|APP_PORT|
|マウント方式|バインドマウント|
|環境変数ファイル|.env|
|再起動ポリシー|RESTART_POLICY|

## 環境構築

Docker及びDocker Composeが導入されていることを前提とする。

### 1. 環境変数ファイルの作成

```bash
cp .env.example .env
```

使用する環境に合わせて `.env` を編集する。

|設定項目|開発環境|本番環境|
|:-|:-|:-|
|BIND_IP|127.0.0.1|0.0.0.0|
|RESTART_POLICY|no|unless-stopped|
|APP_ENV|local|production|
|APP_DEBUG|true|false|
|APP_URL|ローカルURL|公開URL|
|LOG_LEVEL|debug|error|

データベースの接続情報及び初期管理者アカウントを設定する。
メールを使用する場合は、メールの接続情報も設定する。

### 2. データベースの作成

DatabaseServerに接続し、`DB_DATABASE` に指定したデータベースを作成する。

### 3. コンテナのビルド・起動

```bash
docker compose up -d --build
```

### 4. PHP依存パッケージのインストール

開発環境：

```bash
docker compose exec app composer install
```

本番環境：

```bash
docker compose exec app composer install --no-dev --optimize-autoloader
```

### 5. アプリケーションキーの生成

```bash
docker compose exec app php artisan key:generate --force
docker compose up -d --force-recreate
```

※ 初回構築時のみ実行する。

### 6. 書き込み権限の設定

```bash
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec app chmod -R ug+rwX storage bootstrap/cache
```

### 7. フロントエンドのビルド

```bash
docker compose exec app npm ci
docker compose exec app npm run build
```

### 8. データベースの初期化

```bash
docker compose exec app php artisan migrate --seed --force
```

### 9. アプリケーションの最適化（本番環境のみ）

```bash
docker compose exec --user www-data app php artisan optimize
```

### 10. 動作確認

ブラウザから `APP_URL` に設定したURLへアクセスし、
初期管理者アカウントでログインする。

## 起動・停止

|操作|コマンド|
|:-|:-|
|起動|`docker compose up -d`|
|停止|`docker compose stop`|
|再起動|`docker compose restart`|
|再作成|`docker compose up -d --force-recreate`|
|再ビルド|`docker compose up -d --build`|
|停止・削除|`docker compose down`|
|稼働状態の確認|`docker compose ps`|
|ログの確認|`docker compose logs -f app`|
|コンテナ内への接続|`docker compose exec app bash`|