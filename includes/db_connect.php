<?php
// db_connect.php - Database connection module for Baker Best Bakery

// Database configuration (Change as needed for your MySQL server environment)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'baker_best');

// Toggle to permit SQLite fallback if MySQL is down or not set up
define('DB_FALLBACK_SQLITE', true);
define('SQLITE_FILE', __DIR__ . '/../database.sqlite');

$pdo = null;
$db_type = 'none';
$db_error = '';

try {
    // 1. First, attempt connection to MySQL server
    // We try to connect to the specific database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 2 // 2 seconds timeout for fast fallback
    ];
    if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
        $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES utf8mb4";
    }
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    $db_type = 'mysql';
} catch (PDOException $e) {
    $db_error = $e->getMessage();
    
    // 2. Fall back to SQLite if enabled
    if (DB_FALLBACK_SQLITE) {
        try {
            $sqlite_dsn = "sqlite:" . SQLITE_FILE;
            $pdo = new PDO($sqlite_dsn);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $db_type = 'sqlite';
            
            // Check if tables exist. If menu_items is missing, we need to initialize SQLite
            $tableCheck = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='menu_items'")->fetch();
            if (!$tableCheck) {
                initialize_sqlite_db($pdo);
            }
        } catch (PDOException $se) {
            $db_error .= " | SQLite fallback error: " . $se->getMessage();
        }
    }
}

// Check database state
function db_is_connected() {
    global $pdo;
    return $pdo !== null;
}

// Function to seed and initialize the SQLite database
function initialize_sqlite_db($db) {
    // Create menu_items table
    $db->exec("CREATE TABLE IF NOT EXISTS menu_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT NOT NULL,
        price REAL NOT NULL,
        category TEXT CHECK(category IN ('bread', 'pastry', 'cake', 'beverage')) NOT NULL,
        image_url TEXT NOT NULL,
        is_featured INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create orders table
    $db->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_name TEXT NOT NULL,
        customer_email TEXT NOT NULL,
        customer_phone TEXT NOT NULL,
        order_type TEXT CHECK(order_type IN ('pickup', 'delivery')) NOT NULL,
        pickup_delivery_time TEXT NOT NULL,
        address TEXT,
        special_notes TEXT,
        order_items TEXT NOT NULL,
        total_price REAL NOT NULL,
        status TEXT DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create messages table
    $db->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        subject TEXT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Default Seed Items
    $items = [
        ['Artisanal Sourdough Bread', 'Our signature wild-fermented sourdough. Crusty exterior with a soft, airy crumb and tangy flavour.', 5.50, 'bread', 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=600&q=80', 1],
        ['French Baguette', 'Classic crusty French baguette made using traditional poolish pre-ferment. Light and crispy.', 3.00, 'bread', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80', 0],
        ['Multigrain Harvest Loaf', 'Nutty, wholesome bread packed with organic sunflower seeds, flax seeds, oats, and millet.', 6.00, 'bread', 'https://images.unsplash.com/photo-1589415477580-acc211b5e52f?auto=format&fit=crop&w=600&q=80', 0],
        ['Butter Croissant', 'Flaky, buttery, layered pastry freshly baked and golden-brown. Made with 100% French butter.', 3.50, 'pastry', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80', 1],
        ['Almond Pain au Chocolat', 'Laminated yeast dough filled with rich dark chocolate sticks and finished with almond paste and sliced almonds.', 4.25, 'pastry', 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?auto=format&fit=crop&w=600&q=80', 0],
        ['Cinnamon Swirl Cruffin', 'A hybrid croissant-muffin rolled in aromatic Saigon cinnamon sugar and piped with vanilla custard.', 4.50, 'pastry', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80', 1],
        ['Raspberry Macaron Cake', 'Elegant cake with layers of crisp almond macaron, fresh raspberries, and velvety rose-water buttercream.', 28.00, 'cake', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80', 1],
        ['Classic Victoria Sponge', 'Traditional double-layered sponge cake filled with organic strawberry jam and luxurious clotted cream.', 22.00, 'cake', 'https://images.unsplash.com/photo-1535141192574-5d4897c13636?auto=format&fit=crop&w=600&q=80', 0],
        ['Rustic Apple Tart', 'Sweet shortcrust pastry filled with spiced orchard apples and baked to caramelized perfection.', 18.50, 'cake', 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=600&q=80', 0],
        ['Flat White Coffee', 'Double shot of locally-roasted espresso with velvety micro-foamed milk.', 3.80, 'beverage', 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80', 0],
        ['Organic Matcha Latte', 'Ceremonial grade Japanese green tea powder whisked with steamed oat milk.', 4.50, 'beverage', 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80', 0],
        ['Iced Earl Grey Tea', 'Refreshing cold-brewed Earl Grey tea infused with lavender syrup and a splash of lemon.', 3.50, 'beverage', 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80', 0]
    ];

    $stmt = $db->prepare("INSERT INTO menu_items (name, description, price, category, image_url, is_featured) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $stmt->execute($item);
    }
}
?>
