# Blog MVC – PHP OOP

Projecte de blog desenvolupat amb PHP 8 utilitzant Programació Orientada a Objectes i arquitectura MVC (Model–View–Controller).

## 🚀 Tecnologies utilitzades
- PHP 8+
- MySQL / MariaDB
- PDO
- Bootstrap 5
- JavaScript
- Apache (XAMPP)
- Composer (autoload PSR-4)

## 📁 Estructura del projecte
- `public/` → punt d’entrada i fitxers públics
- `src/` → lògica MVC (Controllers, Models, Middleware, Services)
- `config/` → configuració
- `database/` → migracions i seeders
- `storage/` → logs
- `vendor/` → dependències Composer

## ⚙️ Instal·lació
1. Clonar o copiar el projecte dins `htdocs/projecte`
2. Iniciar Apache i MySQL amb XAMPP
3. Crear base de dades `blog_mvc`
4. Importar `database/migrations/001_init.sql`
5. Configurar credencials a `config/database.php`
6. Instal·lar dependències:
   ```bash
   composer install

Executar seeder:

php database/seeders/seed.php


Accedir a:

http://localhost/projecte

👤 Usuaris de prova

admin@blog.com
 / Admin123!

john@blog.com
 / User123!

✨ Funcionalitats

Autenticació d’usuaris

CRUD complet de posts

Slugs SEO friendly

Perfil d’usuari amb avatar

Estadístiques d’usuari

Middleware d’autenticació i autorització

Protecció CSRF

Paginació i cerca

Errors 403 i 404 personalitzats