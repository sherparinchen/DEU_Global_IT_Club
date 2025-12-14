# DEU Global IT Club - PHP + MySQL (XAMPP)

## What this is
A simple, professional-looking website (Facebook-like UI inspiration) built with PHP, MySQL, Bootstrap, and vanilla JS.
Includes admin panel, login system with roles (admin/member), events, members, gallery, contact form.
Students: Rinchen Sherpa, Mehedi Aashik, Beda Joshi, Tanvir Faisal

## How to run locally (XAMPP)
1. Put the `deu_global_it_club` folder inside `htdocs` (e.g., `C:\xampp\htdocs\deu_global_it_club`).
2. Start Apache and MySQL from XAMPP Control Panel.
3. Create the database:
   - Open phpMyAdmin -> Import -> choose `db.sql` included.
   - Or run the SQL in `db.sql`.
4. Update DB credentials if needed in `config.php` (default: root / no password).
5. Visit `http://localhost/deu_global_it_club/` in your browser.
6. Admin login page: `http://localhost/deu_global_it_club/admin/login.php`
   - Default admin username: `deu`
   - Default admin password: `deu123`

## Notes
- All passwords are hashed (PHP `password_hash`).
- Code includes comments to guide you.
- This is a compact demo and not hardened for production.
