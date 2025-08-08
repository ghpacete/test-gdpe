# Doctor Portfolio (PHP MVC)

A lightweight PHP MVC personal portfolio site for a General Medicine doctor.

## Features
- Home, About, Services, Contact pages
- Simple router and controllers
- File-based storage for contact messages (`storage/messages.jsonl`)
- Minimal, modern CSS

## Requirements
- PHP 8.1+ (recommended) with built-in server

## Run locally
```bash
# from project root
php -S 0.0.0.0:8080 -t public
```
Visit http://localhost:8080

## Structure
```
Core/            # Router, View
app/
  Controllers/   # PagesController, ContactController
  Models/        # ContactMessage (file-based)
  Views/         # layouts + page templates
public/          # index.php (front controller), assets
storage/         # messages.jsonl (created at runtime)
```

## Notes
- For production, place behind a real web server (nginx/Apache) with `public/` as document root.
- Sanitize and secure as needed; this is a minimal demo.