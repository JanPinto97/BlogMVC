# Seguretat del sistema

## 🔐 Autenticació
- Passwords amb `password_hash()` (bcrypt)
- Sessions regenerades després de login

## 🛡️ CSRF
- Token CSRF en tots els formularis POST
- Validació obligatòria al controller

## 🧪 SQL Injection
- PDO amb prepared statements
- Cap consulta concatenada

## 🔎 XSS
- Escapat d’HTML amb `Helpers::e()`
- Sanitització de contingut abans de mostrar

## 📂 Uploads
- Validació MIME real (finfo)
- Límits de mida (2MB)
- Noms aleatoris
- Guardats a `public/uploads`

## 🚧 Autorització
- OwnerMiddleware per editar/esborrar posts
- Rutes protegides amb AuthMiddleware

## 🧾 Headers de seguretat
- X-Frame-Options
- X-Content-Type-Options
- Referrer-Policy
