# API / Rutes del sistema

## 🌐 Rutes públiques
- GET `/` → Home
- GET `/posts` → Llistat de posts
- GET `/posts/{slug}` → Post individual
- GET `/author/{id}` → Posts per autor
- GET `/search?q=` → Cerca de posts

## 🔐 Autenticació
- GET `/login`
- POST `/login`
- GET `/register`
- POST `/register`
- POST `/logout`

## 📝 Posts (usuari autenticat)
- GET `/my-posts`
- GET `/my-posts/create`
- POST `/my-posts`
- GET `/my-posts/{id}/edit`
- POST `/my-posts/{id}/update`
- POST `/my-posts/{id}/delete`
- POST `/my-posts/{id}/publish`

## 👤 Perfil
- GET `/profile`
- GET `/profile/edit`
- POST `/profile/update`
- POST `/profile/avatar`

## ❌ Errors
- 403 → No autoritzat
- 404 → Ruta no trobada