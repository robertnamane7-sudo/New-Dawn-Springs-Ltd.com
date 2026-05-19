USE new_dawn_springs;

INSERT INTO products (product_name, capacity, price, impact_category, impact_amount, stock_quantity, description) VALUES
('New Dawn Sip', '250ml', 2.00, 'Education', 0.50, 500, 'Perfect for school lunches and on-the-go hydration. Every sip supports education in Aratiufa.'),
('New Dawn Daily', '500ml', 3.00, 'Both', 0.75, 450, 'Your daily hydration companion. Supports both Education and Medical funds with every bottle.'),
('New Dawn Family', '1L', 5.00, 'Medical', 1.25, 300, 'Family size bottle perfect for sharing. Supports mothers'' health and medical emergencies.'),
('New Dawn Home', '5L', 12.00, 'Both', 3.00, 200, 'Bulk size for home and cooking. Maximum impact for your community.');

INSERT INTO users (full_name, gender, address, contact, email, password) VALUES
('John Doe', 'Male', 'Goroka Town, EHP', '71234567', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'Female', 'Aratiufa Village, EHP', '72345678', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Peter Kila', 'Male', 'Goroka Heights, EHP', '73456789', 'peter@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO reviews (user_id, product_id, rating, comment) VALUES
(1, 1, 5, 'Perfect size for my kids'' lunchboxes. Love that it helps education!'),
(1, 2, 4, 'Great water, refreshing taste. Will buy again.'),
(2, 3, 5, 'Supporting mothers while getting clean water? This is what we need in PNG!'),
(2, 4, 5, 'The 5L bottle lasts our family a week. Highly recommend.'),
(3, 1, 4, 'Good product, fast delivery. The impact tracking is transparent.');