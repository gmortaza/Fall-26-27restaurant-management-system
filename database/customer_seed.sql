
USE rms;

INSERT IGNORE INTO categories (name) VALUES ('Pizza'), ('Pasta'), ('Burger'), ('Drinks');

INSERT IGNORE INTO foods (category_id, name, price, stock, image)
SELECT c.id, f.name, f.price, 50, f.image
FROM categories c
JOIN (
    SELECT 'Pizza' AS category, 'Margherita Pizza' AS name, 350 AS price, 'pizza.png' AS image
    UNION ALL SELECT 'Pizza', 'Pepperoni Pizza', 450, 'pizza.png'
    UNION ALL SELECT 'Pasta', 'Alfredo Pasta', 280, 'pasta.png'
    UNION ALL SELECT 'Burger', 'Classic Beef Burger', 220, 'burger.png'
    UNION ALL SELECT 'Burger', 'Cheese Chicken Burger', 200, 'burger.png'
    UNION ALL SELECT 'Drinks', 'Cold Coffee', 120, 'drinks.png'
    UNION ALL SELECT 'Drinks', 'Soft Drinks', 50, 'drinks.png'
) AS f ON f.category = c.name;


INSERT IGNORE INTO users (name, email, password, phone, address, role)
VALUES ('Nirjora', 'customer@restaurant.com', '$2y$10$2ENsdyWm.5aM6nX0Mmbpx.mEd778V.pndQqCM2aWKedktRRj/kFSW', '01841464801', 'House 12, Road 5, Bashundhara R/A, Dhaka', 'customer');
