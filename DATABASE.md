# Base de dades – Blog MVC

## 📌 Taula `users`
- id (PK)
- name
- email (únic)
- password (bcrypt)
- avatar
- bio
- last_login_at
- created_at
- updated_at

## 📌 Taula `posts`
- id (PK)
- title
- slug (únic)
- content
- excerpt
- author_id (FK → users.id)
- status (draft / published)
- views_count
- published_at
- created_at
- updated_at

## 🔗 Relacions
- 1 usuari → N posts
- Esborra en cascada (`ON DELETE CASCADE`)

## 📈 Índexs
- email (users)
- slug (posts)
- author_id
- FULLTEXT (title, content)