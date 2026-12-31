# ServerApp

ZackeyLabのサーバー、Dockerコンテナ、共通ユーザーを一元管理するWebアプリケーションです。

## 主な機能

- サーバーの登録・編集・削除
- サーバーの接続状態の確認
- システム情報の表示
- CPU・メモリ・ストレージ使用率の表示
- ネットワーク通信速度の表示
- Dockerコンテナの稼働状況の確認
- Docker Composeプロジェクト単位でのコンテナ表示
- ダッシュボードの自動更新
- 共通ユーザーの管理
- プロフィールの管理
- 管理者認証

## システム構成

- **ServerApp**：サーバー・共通ユーザー管理
- **ServerManager**：サーバー情報取得API
- **DatabaseServer**：データベース管理
- **StorageServer**：プロフィール画像などのファイル管理

ServerManagerとのHTTP通信により、各サーバーの稼働状況やリソース情報を取得します。

共通ユーザー情報はDatabaseServerに保存し、
プロフィール画像はStorageServerに保存します。
他のアプリケーションからもこれらの情報を参照できます。

## ポート

| サービス | ポート |
| --- | --- |
| ServerApp | 8000 |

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

## 注意事項

- DatabaseServer、StorageServer、ServerManagerが別途必要です。
- 対象のデータベースを事前に作成してください。
- 対象のストレージバケットを事前に作成してください。
- ServerManagerと共通のAPIキーを設定してください。
- 本番環境では認証情報を適切に管理してください。