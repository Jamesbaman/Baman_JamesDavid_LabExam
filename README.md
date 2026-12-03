# groove - Login & Registration System (PHP)

[Figma Design](https://www.figma.com/design/Ev9em0BbSXT04W3lsIN6Tn/Untitled?node-id=3-2&t=lzKn97hO0yEYCx7q-1)
## Run it
1. Install PHP 8+ (or XAMPP and put this folder in `htdocs`).
2. In this folder run: `php -S localhost:8000`
3. Open http://localhost:8000

## Features
- Login and Registration pages that link to each other
- Server-side validation (required, email format, password rules, confirm match, duplicate email) plus light JS validation
- Passwords hashed with `password_hash`, CSRF token, output escaped, session regenerated on login
- Users saved to `data/users.json` (no database needed)
- Dashboard shown after login, with logout

## Screen recording
Check `demo.mp4` for the short demo of the website.
