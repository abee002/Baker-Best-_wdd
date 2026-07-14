-- db.sql - Database and Schema Creation Script for Baker Best Bakery

-- 1. Create the database if it doesn't already exist
CREATE DATABASE IF NOT EXISTS `baker_best` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Switch to using the created database
USE `baker_best`;

-- 3. Drop tables if they exist (to ensure a fresh state)
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `menu_items`;

-- 4. Create menu_items table
CREATE TABLE `menu_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `category` ENUM('bread', 'pastry', 'cake', 'beverage') NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Create orders table
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_email` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `order_type` ENUM('pickup', 'delivery') NOT NULL,
  `pickup_delivery_time` DATETIME NOT NULL,
  `address` TEXT DEFAULT NULL,
  `special_notes` TEXT DEFAULT NULL,
  `order_items` TEXT NOT NULL, -- JSON string representing items ordered
  `total_price` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(20) DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Create messages table
CREATE TABLE `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Insert initial seed menu items
INSERT INTO `menu_items` (`name`, `description`, `price`, `category`, `image_url`, `is_featured`) VALUES
('Artisanal Sourdough Bread', 'Our signature wild-fermented sourdough. Crusty exterior with a soft, airy crumb and tangy flavour.', 5.50, 'bread', 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=600&q=80', 1),
('French Baguette', 'Classic crusty French baguette made using traditional poolish pre-ferment. Light and crispy.', 3.00, 'bread', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80', 0),
('Multigrain Harvest Loaf', 'Nutty, wholesome bread packed with organic sunflower seeds, flax seeds, oats, and millet.', 6.00, 'bread', 'https://images.unsplash.com/photo-1589415477580-acc211b5e52f?auto=format&fit=crop&w=600&q=80', 0),
('Butter Croissant', 'Flaky, buttery, layered pastry freshly baked and golden-brown. Made with 100% French butter.', 3.50, 'pastry', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80', 1),
('Almond Pain au Chocolat', 'Laminated yeast dough filled with rich dark chocolate sticks and finished with almond paste and sliced almonds.', 4.25, 'pastry', 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?auto=format&fit=crop&w=600&q=80', 0),
('Cinnamon Swirl Cruffin', 'A hybrid croissant-muffin rolled in aromatic Saigon cinnamon sugar and piped with vanilla custard.', 4.50, 'pastry', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80', 1),
('Raspberry Macaron Cake', 'Elegant cake with layers of crisp almond macaron, fresh raspberries, and velvety rose-water buttercream.', 28.00, 'cake', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80', 1),
('Classic Victoria Sponge', 'Traditional double-layered sponge cake filled with organic strawberry jam and luxurious clotted cream.', 22.00, 'cake', 'https://images.unsplash.com/photo-1535141192574-5d4897c13636?auto=format&fit=crop&w=600&q=80', 0),
('Rustic Apple Tart', 'Sweet shortcrust pastry filled with spiced orchard apples and baked to caramelized perfection.', 18.50, 'cake', 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=600&q=80', 0),
('Flat White Coffee', 'Double shot of locally-roasted espresso with velvety micro-foamed milk.', 3.80, 'beverage', 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80', 0),
('Organic Matcha Latte', 'Ceremonial grade Japanese green tea powder whisked with steamed oat milk.', 4.50, 'beverage', 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80', 0),
('Iced Earl Grey Tea', 'Refreshing cold-brewed Earl Grey tea infused with lavender syrup and a splash of lemon.', 3.50, 'beverage', 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80', 0);
