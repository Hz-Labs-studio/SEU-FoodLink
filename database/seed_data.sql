-- ============================================
-- SEU FoodLink Seed Data
-- Sample data for development and testing
-- With Authentic Sri Lankan Food & Hotel Photography
-- ============================================

SET NAMES utf8mb4;
USE seu_foodlink;

-- ============================================
-- Sample Hotels
-- Password for all: Test@1234 (hashed with password_hash)
-- ============================================
INSERT INTO hotels (hotel_name, owner_name, email, phone, address, password_hash, is_accepting_orders, image_path) VALUES
('ABC Restaurant', 'Mohamed Rizwan', 'abc@restaurant.com', '0771234567', 'Near South Eastern University Main Gate', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 1, 'assets/images/hotel-abc.jpg'),
('City Food Corner', 'Ahmed Faiz', 'cityfood@gmail.com', '0779876543', 'University Road, Oluvil', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 1, 'assets/images/hotel-city.jpg'),
('Campus Bites', 'Fathima Naziya', 'campusbites@gmail.com', '0765551234', 'Behind SEUSL Library', '$2y$10$3zXgD91XLI4wev5cWSyBfe17cQaqetqC6QwjhwG3yERtTnYRLy8S6', 0, 'assets/images/hotel-campus.jpg');

-- ============================================
-- Sample Menu Items for ABC Restaurant (hotel_id = 1)
-- ============================================
INSERT INTO menu_items (hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(1, 1, 'Chicken Rice', 'Steamed rice with spicy chicken curry, dhal, and vegetables', 450.00, 'lunch', 1, 'assets/images/chicken-rice.jpg'),
(1, 1, 'Fish Rice', 'Rice with fried fish, pol sambol, and lentil curry', 400.00, 'lunch', 1, 'assets/images/fish-rice.jpg'),
(1, 1, 'Vegetable Rice', 'Rice with mixed vegetable curries and papadam', 300.00, 'lunch', 1, 'assets/images/veg-rice.jpg'),
(1, 2, 'Chicken Kottu', 'Chopped roti with chicken, vegetables, and egg', 500.00, 'dinner', 1, 'assets/images/chicken-kottu.jpg'),
(1, 2, 'Vegetable Kottu', 'Chopped roti with mixed vegetables and spices', 350.00, 'dinner', 0, 'assets/images/veg-kottu.jpg'),
(1, 4, 'Egg Roti', 'Flaky roti filled with spiced egg mixture', 100.00, 'all_day', 1, 'assets/images/egg-roti.jpg'),
(1, 4, 'Fish Roll', 'Deep-fried roll with spiced fish filling', 80.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(1, 4, 'Vegetable Samosa', 'Crispy pastry filled with spiced potatoes', 60.00, 'all_day', 1, 'assets/images/samosa.jpg'),
(1, 5, 'Plain Tea', 'Sri Lankan black tea', 50.00, 'all_day', 1, 'assets/images/tea.jpg'),
(1, 5, 'Milo', 'Hot chocolate malt drink', 100.00, 'all_day', 1, 'assets/images/milo.jpg'),
(1, 6, 'String Hoppers with Curry', 'Fresh string hoppers with chicken curry and coconut sambol', 250.00, 'breakfast', 1, 'assets/images/string-hoppers.jpg');

-- ============================================
-- Sample Menu Items for City Food Corner (hotel_id = 2)
-- ============================================
INSERT INTO menu_items (hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(2, 3, 'Chicken Biryani', 'Fragrant basmati rice with spiced chicken and boiled egg', 550.00, 'lunch', 1, 'assets/images/chicken-biryani.jpg'),
(2, 3, 'Mutton Biryani', 'Premium mutton biryani with raita', 750.00, 'lunch', 1, 'assets/images/mutton-biryani.jpg'),
(2, 1, 'Chicken Rice', 'Rice and curry with chicken, dhal, and vegetables', 420.00, 'lunch', 1, 'assets/images/chicken-rice.jpg'),
(2, 2, 'Cheese Kottu', 'Kottu with cheese, chicken, and egg', 600.00, 'dinner', 1, 'assets/images/cheese-kottu.jpg'),
(2, 2, 'Egg Kottu', 'Chopped roti with egg and vegetables', 400.00, 'dinner', 1, 'assets/images/egg-kottu.jpg'),
(2, 4, 'Chicken Roll', 'Deep-fried roll with shredded chicken filling', 90.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(2, 5, 'Faluda', 'Cold rose-flavored milk drink with ice cream', 200.00, 'all_day', 1, 'assets/images/faluda.jpg'),
(2, 5, 'Fresh Lime Juice', 'Freshly squeezed lime with soda or water', 120.00, 'all_day', 1, 'assets/images/lime-juice.jpg'),
(2, 6, 'Roti with Dhal', 'Soft roti served with spiced dhal curry', 150.00, 'breakfast', 1, 'assets/images/roti-dhal.jpg');

-- ============================================
-- Sample Menu Items for Campus Bites (hotel_id = 3)
-- ============================================
INSERT INTO menu_items (hotel_id, category_id, item_name, description, price, meal_period, is_available, image_path) VALUES
(3, 1, 'Special Rice', 'Premium rice packet with devilled chicken and salad', 500.00, 'lunch', 1, 'assets/images/special-rice.jpg'),
(3, 2, 'Dolphin Kottu', 'Large portion kottu with extra cheese and chicken', 650.00, 'dinner', 1, 'assets/images/dolphin-kottu.jpg'),
(3, 4, 'Pastry', 'Chicken and vegetable puff pastry', 70.00, 'all_day', 1, 'assets/images/short-eats.jpg'),
(3, 5, 'Iced Coffee', 'Cold coffee with milk and ice', 180.00, 'all_day', 1, 'assets/images/iced-coffee.jpg'),
(3, 6, 'Egg Hoppers', 'Crispy hopper with fried egg', 80.00, 'breakfast', 1, 'assets/images/egg-hoppers.jpg');

-- ============================================
-- Sample Orders
-- ============================================
INSERT INTO orders (order_number, hotel_id, customer_name, customer_phone, delivery_location, total_amount, order_status, created_at) VALUES
('SEU-20261119-00001', 1, 'Kamal Perera', '0771112233', 'Hostel Block A, Room 205', 1100.00, 'delivered', '2026-11-19 12:30:00'),
('SEU-20261119-00002', 1, 'Nimal Silva', '0774445566', 'Hostel Block C, Room 101', 500.00, 'preparing', '2026-11-19 13:00:00'),
('SEU-20261119-00003', 2, 'Amara Khan', '0777778899', 'Faculty of Engineering', 1300.00, 'pending', '2026-11-19 13:15:00');

-- ============================================
-- Sample Order Items
-- ============================================
INSERT INTO order_items (order_id, item_id, item_name, unit_price, quantity, subtotal) VALUES
(1, 1, 'Chicken Rice', 450.00, 2, 900.00),
(1, 6, 'Egg Roti', 100.00, 2, 200.00),
(2, 4, 'Chicken Kottu', 500.00, 1, 500.00),
(3, 12, 'Chicken Biryani', 550.00, 2, 1100.00),
(3, 17, 'Faluda', 200.00, 1, 200.00);
