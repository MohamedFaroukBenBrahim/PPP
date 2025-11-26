-- Insert Drinks into products table
INSERT INTO products (name, type, image, price, description, created_at, updated_at) VALUES
('Espresso Shot', 'drinks', 'drink-1.jpg', 3.50, 'Rich and bold espresso shot, perfectly brewed for an intense coffee experience.', NOW(), NOW()),
('Caramel Macchiato', 'drinks', 'drink-2.jpg', 5.90, 'Smooth espresso with vanilla and caramel, topped with frothy milk and caramel drizzle.', NOW(), NOW()),
('Iced Americano', 'drinks', 'drink-3.jpg', 4.20, 'Refreshing cold brew with ice, perfect for hot days.', NOW(), NOW()),
('Mocha Frappuccino', 'drinks', 'drink-4.jpg', 6.50, 'Blended coffee with chocolate, ice, and whipped cream topping.', NOW(), NOW()),
('Lemon Iced Tea', 'drinks', 'drink-5.jpg', 3.90, 'Fresh brewed tea with a hint of lemon, served cold over ice.', NOW(), NOW()),
('Vanilla Latte', 'drinks', 'drink-6.jpg', 5.50, 'Creamy latte with vanilla syrup and steamed milk.', NOW(), NOW()),
('Green Tea Matcha', 'drinks', 'drink-7.jpg', 5.80, 'Traditional Japanese matcha blended with milk and sweetener.', NOW(), NOW()),
('Cappuccino Classic', 'drinks', 'drink-8.jpg', 4.90, 'Classic cappuccino with equal parts espresso, steamed milk, and foam.', NOW(), NOW()),
('Hot Chocolate', 'drinks', 'drink-9.jpg', 4.50, 'Rich and creamy hot chocolate topped with marshmallows.', NOW(), NOW());

-- Insert Desserts into products table
INSERT INTO products (name, type, image, price, description, created_at, updated_at) VALUES
('Chocolate Cake', 'desserts', 'dessert-1.jpg', 6.90, 'Decadent chocolate cake with rich frosting and chocolate shavings.', NOW(), NOW()),
('Strawberry Cheesecake', 'desserts', 'dessert-2.jpg', 7.50, 'Creamy cheesecake topped with fresh strawberries and glaze.', NOW(), NOW()),
('Tiramisu', 'desserts', 'dessert-3.jpg', 7.20, 'Classic Italian dessert with coffee-soaked ladyfingers and mascarpone.', NOW(), NOW()),
('Apple Pie', 'desserts', 'dessert-4.jpg', 5.90, 'Warm apple pie with cinnamon and a flaky golden crust.', NOW(), NOW()),
('Crème Brûlée', 'desserts', 'dessert-5.jpg', 6.50, 'Smooth vanilla custard with a crispy caramelized sugar topping.', NOW(), NOW()),
('Brownie Sundae', 'desserts', 'dessert-6.jpg', 6.80, 'Warm chocolate brownie with vanilla ice cream and chocolate sauce.', NOW(), NOW());

-- Insert Main Dishes into products table
INSERT INTO products (name, type, image, price, description, created_at, updated_at) VALUES
('Grilled Salmon', 'dishes', 'dish-1.jpg', 16.90, 'Fresh grilled salmon fillet with lemon butter sauce and vegetables.', NOW(), NOW()),
('Chicken Alfredo', 'dishes', 'dish-2.jpg', 14.50, 'Creamy fettuccine pasta with grilled chicken in Alfredo sauce.', NOW(), NOW()),
('Beef Steak', 'dishes', 'dish-3.jpg', 22.90, 'Premium beef steak cooked to perfection with garlic butter.', NOW(), NOW()),
('Margherita Pizza', 'dishes', 'dish-4.jpg', 12.90, 'Classic pizza with tomato sauce, mozzarella, and fresh basil.', NOW(), NOW()),
('Caesar Salad', 'dishes', 'dish-5.jpg', 9.50, 'Fresh romaine lettuce with Caesar dressing, croutons, and parmesan.', NOW(), NOW()),
('Spaghetti Carbonara', 'dishes', 'dish-6.jpg', 13.90, 'Traditional Italian pasta with bacon, eggs, and parmesan cheese.', NOW(), NOW()),
('Fish and Chips', 'dishes', 'dish-7.jpg', 15.50, 'Crispy battered fish with golden fries and tartar sauce.', NOW(), NOW()),
('Chicken Curry', 'dishes', 'dish-8.jpg', 14.90, 'Aromatic curry with tender chicken pieces and jasmine rice.', NOW(), NOW()),
('Lobster Pasta', 'dishes', 'dish-11.jpg', 24.90, 'Fresh lobster with linguine in a creamy tomato sauce.', NOW(), NOW());

-- Insert Burgers into products table
INSERT INTO products (name, type, image, price, description, created_at, updated_at) VALUES
('Classic Beef Burger', 'burgers', 'burger-1.jpg', 11.90, 'Juicy beef patty with lettuce, tomato, cheese, and special sauce.', NOW(), NOW()),
('Chicken Burger', 'burgers', 'burger-2.jpg', 10.50, 'Crispy fried chicken breast with coleslaw and mayo.', NOW(), NOW()),
('Veggie Burger', 'burgers', 'burger-3.jpg', 9.90, 'Plant-based patty with avocado, lettuce, and tomato.', NOW(), NOW());
