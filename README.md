# ServerApp

ServerManagerと連携し、複数のサーバーの稼働状況やリソース情報を一元管理するWebアプリケーションです。

## 主な機能

- サーバーの登録・編集・削除
- サーバーの接続状態の確認
- CPU・メモリ・ストレージ使用率の表示
- Dockerコンテナの稼働状況の確認
- Docker Composeプロジェクト単位でのコンテナ表示
- ホーム（稼働状況確認画面）は1秒間隔での自動更新
- ユーザー認証（adminのみログイン可能）

## システム構成

ServerAppから各サーバー上のServerManagerへHTTP通信を行い、リソース情報を取得します。

- **ServerApp**：管理画面
- **ServerManager**：サーバー情報取得API
- **DatabaseServer**：データベース

## 起動方法

環境変数ファイルを作成し、必要な設定を行います。

```bash
cp .env.example .env
```

コンテナを起動します。

```bash
docker compose up -d --build
```

アプリケーションの暗号化キーを生成します（初回のみ）。

```bash
docker compose exec app php artisan key:generate
```

マイグレーションとシーディングを実行します。

```bash
docker compose exec app php artisan migrate --seed
```

## アクセス

```text
http://localhost:8000
```

※ 本番環境では、設定したIPアドレスまたはドメインからアクセスしてください。

## 注意事項

- DatabaseServerおよびServerManagerが別途必要です。
- DatabaseServerに対象のデータベースを事前に作成してください。
- ServerAppとServerManagerで共通のAPIキーを設定してください。
- 本番環境では環境変数や認証情報を適切に設定してください。