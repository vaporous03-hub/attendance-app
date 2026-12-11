# 勤怠管理アプリ-attendance
 このリポジトリは、ユーザーの勤怠打刻・一覧確認・修正申請および管理者の勤怠管理・申請承認を行う Laravel 10 アプリケーションです。

## 動作環境
- Docker
- Docker Compose
※ Windowsの場合はWSL2の利用を推奨します。

 Apple Silicon (M1/M2) Mac をお使いの方は、`sail up -d` 実行時にプラットフォームエラーが発生する場合があります。その場合は compose.yaml の該当サービスに `platform: linux/amd64` を追加してください。

## 環境構築手順
1. **リポジトリをクローン**
    ```bash
   git clone <このリポジトリのURL>
   cd attendance-app
   ```

2. **.envファイルの準備**

    `.env.example `をコピーして `.env` を作成します。
    ```
    cp .env.example .env
    ```
    `.env` ファイル内の以下のDB接続情報・メールを確認・設定します。デフォルトではLaravel Sailの標準設定になっています。
    ```bash
    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=sail
    DB_PASSWORD=password

    MAIL_MAILER=smtp
    MAIL_HOST=mailpit
    MAIL_PORT=1025
    ```
3. **提供 Blade / CSS の移入と `vite.config.js` 設定**
   提供リポジトリ（`https://github.com/coachtech-prepared-file/Preparedblade-mockcase-Attendance`）の `basic` ブランチ（応用着手時は `advanced` ブランチ）から `resources/` を本プロジェクトの `resources/` に上書きコピーし、`vite.config.js` を以下の内容に置き換えます。

    ```bash
    import { defineConfig } from 'vite';
    import laravel from 'laravel-vite-plugin';

    export default defineConfig({
    plugins: [
        laravel({
        input: [
            'resources/js/app.js',
            'resources/css/sanitize.css',
            'resources/css/common.css',
            'resources/css/auth/verify-email.css',
            'resources/css/user/register.css',
            'resources/css/user/user-login.css',
            'resources/css/user/attendance-register.css',
            'resources/css/user/user-attendance-list.css',
            'resources/css/user/user-detail.css',
            'resources/css/user/user-application-list.css',
            'resources/css/admin/admin-login.css',
            'resources/css/admin/admin-attendance-list.css',
            'resources/css/admin/admin-detail.css',
            'resources/css/admin/admin-application-list.css',
            'resources/css/admin/admin-application-detail.css',
            'resources/css/admin/staff-list.css',
            'resources/css/admin/staff-attendance-list.css',
            'resources/css/reports/index.css', // ※ 応用（マイ勤怠レポート）用。基本のみの場合はこの行を除いてよい。
        ],
        refresh: true,
        }),
    ],
    });
    ```
    ### サプライチェーン攻撃対策
        指定技術スタック外のパッケージは追加しません（laravel-lang/* 等）。
            日本語化は lang/ へメッセージファイルを手動配置して対応します。
            
4. **Composer依存パッケージのインストール**

    プロジェクトの初回セットアップ時は、`vendor` ディレクトリが存在しないため `sail` コマンドを使用できません。 以下のDockerコマンドを実行して、コンテナ内で `composer install` を実行します。

    ```bash
    docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer install
    ```
5. **Laravel Sailを導入（mysql, mailpit）**

    ```
    docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php82-composer:latest \
    php artisan sail:install --with=mysql,mailpit --php=8.2
    ```

    Apple Silicon(M1/M2/M3/M4等)の場合は compose.yaml の mysql に「platform: 'linux/amd64'」を追記。

6. **Laravel Sailの起動**

    以下のコマンドでDockerコンテナを起動します。
    ```
    ./vendor/bin/sail up -d
    ```
7. **アプリケーションキーの生成**

    ` ./vendor/bin/sail artisan key:generate`

8. **データベースのマイグレーションと初期データ投入**

    以下のコマンドでテーブルを作成し、ダミーデータを投入します。
    `./vendor/bin/sail artisan migrate --seed`

9. **フロントエンドのビルド**
    ```
    ./vendor/bin/sail npm install
    ./vendor/bin/sail npm run dev
    ```
    `npm run dev` は開発中は起動したままにしてください。
    

    ### エイリアスの設定（推奨）

    毎回` ./vendor/bin/sail `と入力するのは手間なので、エイリアスを設定すると便利です。

        ` alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'`

10. **アプリケーションへのアクセス**

    ブラウザで http://localhost にアクセスします。

## 開発環境URL
アプリケーション: http://localhost 

phpMyAdmin: http://localhost:8080

Mailpit: http://localhost:8025

## ログイン情報（シーダー投入時）
- 一般ユーザー: user1@example.com / password

- 管理者ユーザー: user3@example.com / password
（※ 実際の Seeder 定義に合わせてメールアドレス・パスワードをご確認ください）

## テスト実行
`sail artisan test`

## API エンドポイント一覧
| メソッド | パス | 概要 | 認証（基本） |
|---|---|---|---|
| GET | /api/v1/attendance-records | 勤怠一覧を取得する | 不要 |
| GET | /api/v1/attendance-records/{attendanceRecord}| 勤怠詳細を取得する| 不要 |
| POST |/api/v1/attendance-records | 勤怠を新規登録する | auth:sanctum 必須 |
| PUT |/api/v1/attendance-records/{attendanceRecord} | 勤怠を更新する | Sanctum 必須・本人/管理者 |
| DELETE | /api/v1/attendance-records/{attendanceRecord}| 勤怠を削除する | Sanctum 必須・本人/管理者）|

認証不要の公開APIです。全エンドポイントは `/api/v1` プレフィックス配下に定義されています。

## 機能一覧
- 登録認証機能、ログイン認証機能（登録、ログイン、ログアウト）
- 勤怠打刻機能（日時取得、出勤、休憩、退勤）
- 勤怠のCRUD（申請、登録、一覧、詳細、更新、削除）

## 勤怠管理アプリの公開API（POST /api/v1/attendance-records）

### 使用技術
- PHP: 8.2
- Laravel: 10.x
- MySQL: 8.4
- Docker / Laravel Sail: 開発環境コンテナ化
- Vite: フロントエンドビルド
- Laravel Fortify: 認証機能
- phpMyAdmin / Mailpit

## ER図

```mermaid
erDiagram
    users ||--o{ attendance_records : "has many"
    users ||--o{ applications : "submits"
    attendance_records ||--o{ breaks : "has many"
    attendance_records ||--o{ applications : "has many"
    applications ||--o{ proposal_breaks : "has many"

    users {
        bigint id PK
        varchar(255) name
        varchar(255) email UK
        timestamp email_verified_at
        varchar(255) password
        varchar(255) role
        varchar(100) remember_token
        timestamp created_at
        timestamp updated_at
    }

    attendance_records {
        bigint id PK
        bigint user_id FK
        date date 
        time clock_in
        time clock_out
        varchar(255) comment
        varchar(255) total_time
        varchar(255) total_break_time
        timestamp created_at
        timestamp updated_at
    }

    breaks {
        bigint id PK
        bigint attendance_record_id FK
        time break_in
        time break_out
        timestamp created_at
        timestamp updated_at
    }

    applications {
        bigint id PK
        bigint attendance_record_id FK
        bigint user_id FK
        varchar(255) approval_status
        date application_date
        date new_date
        time new_clock_in
        time new_clock_out
        varchar(255) comment
        timestamp created_at
        timestamp updated_at
    }

    proposal_breaks {
        bigint id PK
        bigint application_id FK
        time break_in
        time break_out
        timestamp created_at
        timestamp updated_at
    }

```
## 作成者
遠山　弘乃# attendance-app
