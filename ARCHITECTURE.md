# Arquitectura del projecte

## 🧱 Patró MVC
- Model: accés a dades (PDO)
- View: presentació (PHP + Bootstrap)
- Controller: lògica d’aplicació

## 🛣 Router
Router personalitzat amb suport per:
- GET / POST
- Paràmetres dinàmics
- Middleware per ruta

## 🔐 Middleware
- AuthMiddleware → rutes protegides
- GuestMiddleware → login/register
- OwnerMiddleware → només autor del post

## 📦 Autoloading
- PSR-4 via Composer
- Namespace principal: `App\`

## 🧰 Services
- ValidationService
- AuthService
- FileUploadService

## 🧩 Utils
- Session
- Flash
- Helpers
