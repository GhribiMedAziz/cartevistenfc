# Guide de déploiement sur VPS (Ubuntu + Nginx + PHP 8.3 + MySQL + HTTPS)

## 1. Préparation du serveur (Ubuntu 24.04 / 22.04)

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server unzip git curl certbot python3-certbot-nginx

# PHP 8.3 & extensions requises par Laravel + QRCode + GD + ZIP
sudo apt install -y php8.3-fpm php8.3-mysql php8.3-gd php8.3-zip php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-bcmath php8.3-intl
```

Installer **Composer** et **Node.js 20+** (pour compiler Tailwind/Vite).

---

## 2. Base de données MySQL

```sql
CREATE DATABASE cartevistenfc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'carteviste_user'@'localhost' IDENTIFIED BY 'MOT_DE_PASSE_FORT_ICI';
GRANT ALL PRIVILEGES ON cartevistenfc.* TO 'carteviste_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 3. Déploiement de l'application

```bash
cd /var/www
git clone <URL_DU_DEPOT> cartevistenfc
cd cartevistenfc

composer install --no-dev --optimize-autoloader
npm ci && npm run build

cp .env.example .env
php artisan key:generate
```

Éditer `.env` pour la production :

```dotenv
APP_NAME="CarteVisiteNFC"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cartes.votre-domaine.tn
APP_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cartevistenfc
DB_USERNAME=carteviste_user
DB_PASSWORD=MOT_DE_PASSE_FORT_ICI
```

Initialiser la base, les permissions et le cache :

```bash
php artisan migrate --force
# Optionnel uniquement pour une démo initiale :
# php artisan db:seed --class=MhirsiDemoSeeder --force

php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache

sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 4. Configuration Nginx (`/etc/nginx/sites-available/cartevistenfc`)

```nginx
server {
    listen 80;
    server_name cartes.votre-domaine.tn;
    root /var/www/cartevistenfc/public;

    index index.php;
    charset utf-8;
    client_max_body_size 10M;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Activer le site et activer **HTTPS** :

```bash
sudo ln -s /etc/nginx/sites-available/cartevistenfc /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d cartes.votre-domaine.tn
```

---

## 5. Sauvegardes automatiques quotidiennes

Créer `/usr/local/bin/backup-carteviste.sh` :

```bash
#!/bin/bash
DATE=$(date +%F)
BACKUP_DIR="/var/backups/cartevistenfc"
mkdir -p "$BACKUP_DIR"

mysqldump -u carteviste_user -p'MOT_DE_PASSE_FORT_ICI' cartevistenfc | gzip > "$BACKUP_DIR/db-$DATE.sql.gz"
tar -czf "$BACKUP_DIR/media-$DATE.tar.gz" -C /var/www/cartevistenfc/storage/app/public .

# Conserver 14 jours d'historique
find "$BACKUP_DIR" -type f -mtime +14 -delete
```

Planifier via `sudo crontab -e` (tous les jours à 03h00) :

```cron
0 3 * * * /usr/local/bin/backup-carteviste.sh
```
