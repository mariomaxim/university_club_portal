# Tech Innovators Club - University Club Portal

HTML, CSS, native JavaScript and PHP. No frameworks, no database.

## Run it
    php -S localhost:8000
Open http://localhost:8000 (XAMPP: copy the folder into htdocs).

Admin: admin.php, password `admin123` (change it in includes/functions.php).

## Pages (12)
Home, About, News, News Details, Events, Event Details, Members, Activities,
Register, FAQ, Contact, Admin.

## Structure
- includes/functions.php : data reading/saving and helpers
- includes/seed.php      : sample data
- includes/header.php, footer.php : shared layout and menu
- css/style.css          : design and responsive rules
- js/main.js             : mobile menu, search, validation, delete confirm
- data/                  : saved content (must be writable)

## How it works (for the discussion)
1. A page includes header.php, then calls load_data() and loops over the result.
2. Forms send POST to PHP, which validates, then add_record() saves the data.
3. JavaScript validates first for speed; PHP validates again for safety.
4. e() escapes output to stop XSS; the admin forms use a token against CSRF.

## Practice changes
- Change colors: the variables at the top of style.css.
- Add a menu link: the $menu array in header.php.
- Add a "phone" field to registration: add the input, read it with post(), add it to add_record().
