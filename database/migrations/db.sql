-- Create missing tables for orders, cart, and categories
CREATE TABLE IF NOT EXISTS orders(
	id int(10) auto_increment primary key,
    first_name varchar(200),
    last_name varchar(200),
    state varchar(200),
    adress text,
    city varchar(200),
    zip_code varchar(20),
    phone int(30),
    email varchar(200),
    price varchar(20),
    user_id int(10),
    status varchar(200) default 'Processing',
    created_at timestamp default current_timestamp,
    updated_at timestamp default current_timestamp
);

CREATE TABLE IF NOT EXISTS cart (
	id int auto_increment primary KEY,
    pro_id int(10) unsigned NOT NULL,
    name varchar(200) NOT null,
    image varchar(200),
    price varchar(20),
    user_id int(10),
    created_at timestamp default current_timestamp,
    updated_at timestamp default current_timestamp
);

CREATE TABLE IF NOT EXISTS categories (
	id int auto_increment primary key,
    category_name varchar(200) not null,
    created_at timestamp default current_timestamp,
    updated_at timestamp default current_timestamp
);

-- Insert sample data
INSERT INTO products (name, image, price, description) VALUES
('Appla No Cap Tho', 'drink-5.jpg', 8.95, 'A creamy latte topped with soft microfoam hearts, smooth and sweet with a rich espresso base.');

INSERT INTO products (name, image, price, description) VALUES
('Dark Roast Origin', 'bg_1.jpg', 10.50, 'Bold hand-selected beans with deep chocolate aromatics, roasted to perfection for an intense and earthy cup.');

INSERT INTO products (name, image, price, description) VALUES
('Classic Cappuccino', 'bg_2.jpg', 7.90, 'A warm cappuccino with rich espresso notes, thick velvety foam, and a dusting of cocoa on top.');

INSERT INTO products (name, image, price, description) VALUES
('Velvet Latte', 'drink-3.jpg', 8.40, 'A silky latte served in a dark ceramic mug, featuring refined foam art and a perfectly balanced espresso body.');


INSERT INTO categories (category_name,created_at,updated_at)
VALUES ("modern","2025-09-09","2025-09-09"), ("Old","2025-09-09","2025-09-09"), ("New jearsy","2022-01-02","2022-01-02"),("SOMETHING","2026-01-03","2026-01-03");
