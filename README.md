# FashionablyLate(お問い合わせフォーム)

## 環境構築
**Dockerビルド**

1.
```text
 git clone git@github.com:miki803/mogitate.git
 ```
2. DockerDesktopアプリを立ち上げる
3. 
```text
docker-compose up -d --build
```

**Laravel環境構築**
1. 
```text
docker-compose exec php bash
```
2.
```text
 composer install
 ```
3. 「.env.example」ファイルを 「.env」ファイルに命名を変更。
または、新しく.envファイルを作成
'cp .env.example .env'

4. .envに以下の環境変数を追加
``` text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
5. アプリケーションキーの作成
``` bash
php artisan key:generate
```

6. マイグレーションの実行
``` bash
php artisan migrate
```

7. シーディングの実行
``` bash
php artisan db:seed
```

## 使用技術(実行環境)
- PHP8.3.0
- Laravel8.83.27
- MySQL8.0.26

エラーが発生する場合は、以下のコマンドを実行しもう一度コマンドを実行してください
```
sudo chmod -R 777 *
```
ER図
/home/miki/qestest/mogitate/mogitate/src/er.dio