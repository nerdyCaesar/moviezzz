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
Registration and login alonside other features are still pending.

## Collaboration

Me developing the baseline and then the features followed in different branches then merged together.
Never commit app/config.local.php. this is strictly for local settings.
Document and commit database changes as SQL scripts.
Pulling code does not automatically update a local database.