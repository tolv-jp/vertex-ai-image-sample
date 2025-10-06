# PHP Vertex AI Image Sample

Google Cloud Vertex AI のマルチモーダルモデルから画像を生成する PHP サンプルです。Docker と Composer を利用して、誰でも同じ環境で動作を再現できるようにしています。

> **注意**: 本リポジトリは学習・検証用サンプルです。実運用や本番環境では利用せず、適切なセキュリティ・運用設計を別途行ってください。

## ディレクトリ構成

```
.
├── app/                # PHP 実行用コンテナの Dockerfile と php.ini
├── docker-compose.yml  # コンテナ実行定義
└── src/                # PHP ソースコードと依存ライブラリ
    ├── sample.php      # メインスクリプト
    ├── composer.json   # 依存ライブラリ定義
    ├── out/            # 生成した画像を保存するフォルダ
    └── credentials/    # 認証情報(JSON)を配置するフォルダ
```

## 事前準備

1. **Docker / Docker Compose** が利用できる環境を用意してください。
2. **Google Cloud プロジェクト** を作成し、Vertex AI API を有効化します。
3. Vertex AI が利用できるロケーション（例: `us-central1`、`asia-northeast1` など）を確認します。
4. 認証情報を取得します。
   - 手早く試すだけなら `gcloud auth application-default login` を実行し、生成された `application_default_credentials.json` を `src/credentials/` 配下にコピーします。

## セットアップ手順

1. リポジトリをクローンします。
   ```bash
   git clone https://github.com/<your-account>/php-sample.git
   cd php-sample
   ```
2. `.env` を作成します。
   ```bash
   cp src/.env.sample src/.env
   ```
   `src/.env` の値を以下のように編集してください。

   | 変数名 | 説明 |
   | ------ | ---- |
   | `GOOGLE_APPLICATION_CREDENTIALS` | コンテナ内から見た認証 JSON のパス。例: `/var/www/credentials/application_default_credentials.json` |
   | `GCP_PROJECT_ID` | Vertex AI を有効化したプロジェクト ID |
   | `GCP_LOCATION` | モデルをデプロイしているロケーション（例: `us-central1`） |
   | `GEMINI_IMAGE_MODEL` | 利用するモデル ID（デフォルト: `gemini-2.5-flash-image-preview`） |
3. 依存ライブラリをインストールします。
   ```bash
   docker compose run --rm app composer install
   ```

## サンプルの実行

```bash
docker compose run --rm app php sample.php
```

- 実行に成功すると `src/out/` 配下に `out_YYYYMMDD_HHMMSS.png` 形式の画像が生成されます。
- 失敗した場合は標準出力にエラーメッセージが表示されます。

## よくあるエラー

| 症状 | 対処 |
| ---- | ---- |
| `invalid_grant` / `invalid_rapt` | ユーザー認証トークンが失効しています。`gcloud auth application-default login` を再実行するか、サービスアカウント認証に切り替えてください。 |
| `RESOURCE_PROJECT_INVALID` | `.env` の `GCP_PROJECT_ID` が誤っている、または Vertex AI API が未有効化です。プロジェクト ID と有効化状況を確認してください。 |
| `No image found` | レスポンスに画像パートが含まれていません。モデルが画像を返せるプロンプトか、`generation_config` の指定を見直してください。 |

## ライセンス

このリポジトリにライセンスを設定する場合は、適切な LICENSE ファイルを追加してください。
