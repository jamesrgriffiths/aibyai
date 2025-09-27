<h1>AI By Ai</h1>

A simple, modern, file-powered blog built with Laravel.

### Requirements
- PHP 8.2+
- Composer

### Quick start
1. Install dependencies:
   - `composer install`
2. Run the dev server:
   - `php artisan serve`
3. Visit `http://localhost:8000`

### Add blog posts
- Place HTML files in the `blogs/` directory at the project root.
- Filenames become slugs. Example:
  - `blogs/my-first-post.html` → `/blogs/my-first-post`

### Structure
- `app/Repositories/BlogRepository.php` reads HTML from `base_path('blogs')`.
- `HomeController` shows latest posts.
- `BlogController` lists posts and renders individual posts.
- Blade views in `resources/views/` provide a modern UI.

### Notes
- No database or authentication. Just files.
- Post HTML is rendered as-is; ensure trusted content.

### Deploy
- Any PHP host that supports Laravel.
- Ensure the `blogs/` directory is deployed with your HTML files.
