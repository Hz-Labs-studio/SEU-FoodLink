-- Reload All Data
SET NAMES utf8mb4;
USE seu_foodlink;

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE menu_items;
TRUNCATE TABLE categories;
TRUNCATE TABLE hotels;
SET FOREIGN_KEY_CHECKS=1;

-- Categories
INSERT INTO categories (category_id, category_name, icon) VALUES
(1, 'Rice and Curry', '🍚'),
(2, 'Kottu', '🥘'),
(3, 'Biryani', '🍛'),
(4, 'Short Eats', '🥟'),
(5, 'Beverages', '🥤'),
(6, 'Breakfast', '🍳');

-- Hotels
INSERT INTO hotels (hotel_id, hotel_name, owner_name, email, phone, address, password_hash, is_accepting_orders, image_path) VALUES
(1, 'ABC Restaurant', 'Mohamed Rizwan', 'abc@restaurant.com', '0771234567', 'Near South Eastern University Main Gate', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 1, 'assets/images/hotel-abc.jpg'),
(2, 'City Food Corner', 'Ahmed Faiz', 'cityfood@gmail.com', '0779876543', 'University Road, Oluvil', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 1, 'assets/images/hotel-city.jpg'),
(3, 'Campus Bites', 'Fathima Naziya', 'campusbites@gmail.com', '0765551234', 'Behind SEUSL Library', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 1, 'assets/images/hotel-campus.jpg');

-- Menu Items for ABC Restaurant (hotel_id = 1)
INSERT INTO menu_items (item_id, hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(1, 1, 1, 'Chicken Rice', 'Steamed rice with spicy chicken curry, dhal, and fresh vegetable curries', 450.00, 'lunch', 1, 'assets/images/chicken-rice.jpg'),
(2, 1, 1, 'Fish Rice', 'Rice with fried fish, spicy pol sambol, and creamy lentil curry', 400.00, 'lunch', 1, 'assets/images/fish-rice.jpg'),
(3, 1, 1, 'Vegetable Rice', 'Healthy rice with four mixed vegetable curries and crispy papadam', 300.00, 'lunch', 1, 'assets/images/veg-rice.jpg'),
(4, 1, 2, 'Chicken Kottu', 'Chopped godamba roti with tender chicken, vegetables, and scrambled egg', 500.00, 'dinner', 1, 'assets/images/chicken-kottu.jpg'),
(5, 1, 2, 'Vegetable Kottu', 'Chopped roti tossed with garden vegetables and aromatic Sri Lankan spices', 350.00, 'dinner', 1, 'assets/images/veg-kottu.jpg'),
(6, 1, 4, 'Egg Roti', 'Flaky, pan-roasted roti filled with spiced egg, onions, and green chillies', 100.00, 'all_day', 1, 'assets/images/egg-roti.jpg'),
(7, 1, 4, 'Fish Roll', 'Golden deep-fried roll with seasoned spiced fish and potato filling', 80.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(8, 1, 4, 'Vegetable Samosa', 'Crispy triangular pastry packed with aromatic spiced potatoes and peas', 60.00, 'all_day', 1, 'assets/images/samosa.jpg'),
(9, 1, 5, 'Milk Tea', 'Authentic Sri Lankan Ceylon milk tea brewed with cardamom', 70.00, 'all_day', 1, 'assets/images/tea.jpg'),
(10, 1, 5, 'Chilled Milo', 'Iced chocolate malt beverage topped with Milo powder', 120.00, 'all_day', 1, 'assets/images/milo.jpg'),
(11, 1, 6, 'String Hoppers with Curry', 'Ten freshly steamed string hoppers served with chicken curry and spicy pol sambol', 250.00, 'breakfast', 1, 'assets/images/string-hoppers.jpg');

-- Menu Items for City Food Corner (hotel_id = 2)
INSERT INTO menu_items (item_id, hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(12, 2, 3, 'Chicken Biryani', 'Fragrant basmati rice layered with spiced chicken, boiled egg, and mint raita', 550.00, 'lunch', 1, 'assets/images/chicken-biryani.jpg'),
(13, 2, 3, 'Mutton Biryani', 'Rich long-grain biryani with tender mutton pieces and hard-boiled egg', 750.00, 'lunch', 1, 'assets/images/mutton-biryani.jpg'),
(14, 2, 1, 'Chicken Rice', 'Traditional Sri Lankan rice and chicken curry with dhal and fried aubergine', 420.00, 'lunch', 1, 'assets/images/chicken-rice.jpg'),
(15, 2, 2, 'Cheese Kottu', 'Creamy shredded roti loaded with melted cheese, chicken, and egg', 600.00, 'dinner', 1, 'assets/images/cheese-kottu.jpg'),
(16, 2, 2, 'Egg Kottu', 'Wok-chopped godamba roti with beaten eggs, leeks, carrots, and curry sauce', 400.00, 'dinner', 1, 'assets/images/egg-kottu.jpg'),
(17, 2, 4, 'Chicken Roll', 'Deep-fried crumbed roll filled with shredded chicken and peppered potato', 90.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(18, 2, 5, 'Special Faluda', 'Chilled rose milk layered with basil seeds, sweet jelly, and vanilla ice cream', 220.00, 'all_day', 1, 'assets/images/faluda.jpg'),
(19, 2, 5, 'Fresh Lime Juice', 'Freshly pressed lime with chilled soda water and crushed ice', 120.00, 'all_day', 1, 'assets/images/lime-juice.jpg'),
(20, 2, 6, 'Roti with Dhal', 'Two freshly made godamba rotis served with rich spiced dhal curry and lunu miris', 150.00, 'breakfast', 1, 'assets/images/roti-dhal.jpg');

-- Menu Items for Campus Bites (hotel_id = 3)
INSERT INTO menu_items (item_id, hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(21, 3, 1, 'Special Rice', 'Steamed samba rice served with spicy devilled chicken, fried egg, and salad', 500.00, 'lunch', 1, 'assets/images/special-rice.jpg'),
(22, 3, 2, 'Dolphin Kottu', 'Special large portion kottu packed with roasted chicken and savoury curry', 650.00, 'dinner', 1, 'assets/images/dolphin-kottu.jpg'),
(23, 3, 4, 'Crispy Pastry', 'Golden puff pastry filled with spiced chicken and tender vegetables', 70.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(24, 3, 5, 'Iced Coffee', 'Freshly brewed cold drip coffee with milk and vanilla syrup', 180.00, 'all_day', 1, 'assets/images/iced-coffee.jpg'),
(25, 3, 6, 'Egg Hoppers', 'Crispy-edged bowl hopper with a soft steamed egg centre and katta sambol', 80.00, 'breakfast', 1, 'assets/images/egg-hoppers.jpg');

-- Sample Orders
INSERT INTO orders (order_id, order_number, hotel_id, customer_name, customer_phone, delivery_location, total_amount, order_status, created_at) VALUES
(1, 'SEU-20261120-00001', 1, 'Kamal Silva', '0771234567', 'Boys Hostel 02, Room 14', 900.00, 'delivered', '2026-11-20 12:30:00'),
(2, 'SEU-20261120-00002', 2, 'Ayesha Perera', '0769876543', 'Girls Hostel 01, Entrance', 550.00, 'out_for_delivery', '2026-11-20 13:00:00'),
(3, 'SEU-20261120-00003', 1, 'Mohamed Rikas', '0751122334', 'Faculty of Applied Sciences, Ground Floor', 500.00, 'preparing', '2026-11-20 13:15:00'),
(4, 'SEU-20261120-00004', 1, 'Nimal Fernando', '0778899001', 'Main Library Canteen Area', 450.00, 'pending', '2026-11-20 13:30:00');

-- Sample Order Items
INSERT INTO order_items (order_id, item_id, item_name, unit_price, quantity, subtotal) VALUES
(1, 1, 'Chicken Rice', 450.00, 2, 900.00),
(2, 12, 'Chicken Biryani', 550.00, 1, 550.00),
(3, 4, 'Chicken Kottu', 500.00, 1, 500.00),
(4, 1, 'Chicken Rice', 450.00, 1, 450.00);
