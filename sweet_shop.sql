-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2026 at 12:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sweet_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `address`, `phone`, `total`, `status`, `created_at`) VALUES
(1, 'Hadeel I', 'kkkkk', '010000', 115.00, 'pending', '2026-03-06 23:20:25'),
(2, 'Hadeel I', 'kkkkk', '010000', 38.00, 'pending', '2026-03-06 23:37:36'),
(3, 'Hadeel I', 'kkkkk', '010000', 135.00, 'pending', '2026-03-06 23:41:27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('cupcake','latte','dessert') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `description`, `details`) VALUES
(1, 'Strawberry Cupcake', 'cupcake', 25.00, 'images/strawberry cupcake.jpg', 'Soft sponge with fresh strawberry frosting.', 'Fresh strawberries, vanilla sponge, and cream cheese frosting.'),
(2, 'Chocolate Lava Cupcake', 'cupcake', 30.00, 'images/chocolate lava cupcake.jpg', 'Molten chocolate center with vanilla cream.', 'Dark chocolate ganache center with a soft cake exterior.'),
(3, 'Rainbow Sprinkles Cupcake', 'cupcake', 28.00, 'images/rainbow sprinkles cupcake.jpg', 'Funfetti style with colorful sprinkles.', 'Vanilla cake loaded with rainbow sprinkles.'),
(4, 'Red Velvet Cupcake', 'cupcake', 35.00, 'images/red velvet cupcake.jpg', 'Classic red velvet with cream cheese frosting.', 'Cocoa-infused cake with a tangy cream cheese topping.'),
(5, 'Lemon Drizzle Cupcake', 'cupcake', 22.00, 'images/lemon drizzle cupcake.jpg', 'Zesty lemon cake with sweet glaze.', 'Fresh lemon zest in the batter with a sugary glaze.'),
(6, 'Salted Caramel Cupcake', 'cupcake', 32.00, 'images/salted caramel cupcake.jpg', 'Sweet caramel with a hint of sea salt.', 'Buttercream frosting with caramel drizzle and sea salt.'),
(7, 'Cookies & Cream Cupcake', 'cupcake', 30.00, 'images/cookies and cream cupcake.jpg', 'Chocolate cake with cookie pieces.', 'Chocolate sponge with crushed Oreo cookies inside.'),
(8, 'Pumpkin Spice Cupcake', 'cupcake', 35.00, 'images/pumpkin spice cupcake.jpg', 'Spiced pumpkin cake with cinnamon.', 'Seasonal favorite with warm spices and cream cheese frosting.'),
(9, 'Blueberry Muffin', 'cupcake', 20.00, 'images/blueberry muffin close up.jpg', 'Baked with fresh blueberries and streusel.', 'Fluffy muffin topped with a crunchy streusel crumble.'),
(10, 'Vanilla Bean Cupcake', 'cupcake', 23.00, 'images/vanilla bean cupcake.jpg', 'Classic vanilla with buttercream frosting.', 'Pure vanilla bean in the batter with smooth buttercream.'),
(11, 'Caramel Latte', 'latte', 45.00, 'images/caramel latte close up.jpg', 'Rich espresso with sweet caramel milk.', 'Made with premium Arabica beans and house-made caramel syrup.'),
(12, 'Matcha Latte', 'latte', 50.00, 'images/matcha latte oat milk.jpg', 'Authentic Japanese matcha with oat milk.', 'Ceremonial grade matcha with creamy oat milk.'),
(13, 'Mocha Frappe', 'latte', 55.00, 'images/mocha frappe iced.jpg', 'Iced coffee with chocolate and whipped cream.', 'Blended ice, espresso, chocolate syrup, and whipped cream.'),
(14, 'Espresso Shot', 'latte', 15.00, 'images/double espresso shot.jpg', 'Pure double shot espresso.', 'Strong and bold, perfect for a quick energy boost.'),
(15, 'Berry Smoothie', 'latte', 45.00, 'images/berry smoothie glass.jpg', 'Mixed berries blended with yogurt.', 'Strawberries, blueberries, and raspberries with Greek yogurt.'),
(16, 'Iced Americano', 'latte', 25.00, 'images/iced americano.jpg', 'Espresso with cold water and ice.', 'Refreshing and strong, served over ice.'),
(17, 'Hot Chocolate', 'latte', 35.00, 'images/hot chocolate marshmallows.jpg', 'Rich cocoa with marshmallows.', 'Creamy hot chocolate topped with fluffy marshmallows.'),
(18, 'Pistachio Latte', 'latte', 55.00, 'images/pistachio latte.jpg', 'Creamy latte with pistachio syrup.', 'Sweet pistachio flavor with a nutty finish.'),
(19, 'Cappuccino', 'latte', 35.00, 'images/cappuccino latte art.jpg', 'Espresso with steamed milk and foam.', 'Classic cappuccino with equal parts espresso, milk, and foam.'),
(20, 'Frappuccino', 'latte', 50.00, 'images/frappuccino coffee.jpg', 'Blended coffee drink.', 'Iced coffee blended with ice and milk.'),
(21, 'Cheesecake Slice', 'dessert', 40.00, 'images/new york cheesecake slice.jpg', 'Creamy New York style cheesecake.', 'Smooth cheesecake with a graham cracker crust.'),
(22, 'Donut Glaze', 'dessert', 18.00, 'images/glazed donut.jpg', 'Classic glazed donut.', 'Fluffy doughnut with a sweet sugar glaze.'),
(23, 'Macarons Box', 'dessert', 60.00, 'images/assorted macarons box.jpg', 'Box of 6 assorted French macarons.', 'Delicate almond meringue cookies in various flavors.'),
(24, 'Tiramisu', 'dessert', 45.00, 'images/tiramisu dessert.jpg', 'Classic Italian coffee-flavored dessert.', 'Ladyfingers dipped in coffee, layered with mascarpone.'),
(25, 'Brownie', 'dessert', 20.00, 'images/chocolate brownie fudgy.jpg', 'Fudgy chocolate brownie.', 'Rich chocolate brownie with a gooey center.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
