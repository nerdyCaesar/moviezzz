# moviezzz
This is the project for CS 235- Web and Database Development

## Local setup
<!-- for the team -->
1. Install XAMPP and start Apache and MySQL.
2. Clone this repository into htdocs/moviezzz.
3. Create an empty database named moviezzz using utf8mb4_unicode_ci.
4. Import sql/01_auth_schema.sql once.
5. Import sql/02_auth_seed.sql once.
6. Copy app/config.example.php to app/config.local.php.
7. Set your local database credentials in config.local.php.
8. Open http://localhost/moviezzz/public/.

## Current milestone

Database connection and professor's Part 1 authentication schema.
Login system works as well as logout system. 
Reviews can be added, edited and deleted.
Favorites can be added and removed.
Registration requires all fields to be filled.
Rating can be given to the movie
Searchbar with title, genre, duration and rating filters

## My features - Piyush
- bootstrap and the default database settings plus connection   for the base version
- index, movie and registration features
- CSS for the website
- set up the database

## My features - Nich
- Light/Dark mode
- Admin Login vs User Login

  o TO MAKE AN ACCOUNT ADMIN USE THE FOLLOWING SQL AND REPLACE THE USERNAME WITH YOUR OWN

    UPDATE users u
    JOIN credentials c ON c.user_id = u.user_id
    SET u.role_id = 2
    WHERE c.username = 'admin';

## Next on the list
- Loading Screen
- Forgot Password (optional)

## Collaboration

Me developing the baseline and then the features followed in different branches then merged together.
Never commit app/config.local.php. this is strictly for local settings.
Document and commit database changes as SQL scripts.
Pulling code does not automatically update a local database.
