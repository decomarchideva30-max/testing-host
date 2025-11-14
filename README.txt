Kue Balok - XAMPP Project

1. Copy the folder 'kue_balok' to C:\xampp\htdocs\ or /opt/lampp/htdocs/
2. Start Apache and MySQL in XAMPP.
3. Import the SQL file located at config/db_init.sql into phpMyAdmin.
4. Run create_admin.php once (http://localhost/kue_balok/create_admin.php) to create default admin (admin/admin123).
5. Admin login: http://localhost/kue_balok/admin/login.php
6. Public site: http://localhost/kue_balok/

Notes:
- Default DB credentials in config/config.php assume root with no password.
- All images from your uploaded zip were copied into assets/img/ and inserted into products table in the SQL file.
