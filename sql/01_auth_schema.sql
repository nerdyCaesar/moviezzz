-- Authentication structure for the database
-- Based on the ERD provided by Professor.


-- Roles of users (Admin, User, etc..)
CREATE TABLE roles (
    role_id INT(11) NOT NULL AUTO_INCREMENT,
    role_type VARCHAR(255) NOT NULL,
    PRIMARY KEY (role_id)
) ENGINE=InnoDB;


-- User information
CREATE TABLE contacts (
    contact_id INT(11) NOT NULL AUTO_INCREMENT,
    last_name VARCHAR(255) NOT NULL,
    first_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(255) NOT NULL,
    street_1 VARCHAR(255) NULL,
    street_2 VARCHAR(255) NULL,
    city VARCHAR(255) NULL,
    state_code VARCHAR(255) NULL,
    post_code INT(5) NULL,
    updated TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (contact_id)
) ENGINE=InnoDB;

-- Account's connection to a contact and a role
CREATE TABLE users (
    user_id INT(11) NOT NULL AUTO_INCREMENT,
    role_id INT(11) NOT NULL,
    contact_id INT(11) NOT NULL,
    creation_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id)
        REFERENCES roles (role_id),

    CONSTRAINT fk_users_contact
        FOREIGN KEY (contact_id)
        REFERENCES contacts (contact_id)
) ENGINE=InnoDB;


-- Login credential for users, including salted password (hashed password with salt)
CREATE TABLE credentials (
    username VARCHAR(255) NOT NULL,
    user_id INT(11) NOT NULL,
    password_salted VARCHAR(255) NOT NULL,
    PRIMARY KEY (username),

    CONSTRAINT fk_credentials_user
        FOREIGN KEY (user_id)
        REFERENCES users (user_id)
) ENGINE=InnoDB;