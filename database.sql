-- Database: food_recipes_db
CREATE DATABASE IF NOT EXISTS `food_recipes_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `food_recipes_db`;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `ingredients` TEXT NOT NULL,
  `instructions` TEXT NOT NULL,
  `prep_time` VARCHAR(50) DEFAULT '30 mins',
  `image_url` VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80',
  `status` ENUM('published', 'draft') DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Main Dishes', 'Hearty traditional and modern main courses for lunch and dinner.'),
(2, 'Desserts & Sweets', 'Delicious cakes, pastries, and traditional Oriental sweets.'),
(3, 'Healthy & Salads', 'Fresh, nutritious, and quick-to-prepare salads and light meals.');

INSERT INTO `posts` (`category_id`, `title`, `ingredients`, `instructions`, `prep_time`, `image_url`, `status`) VALUES
(1, 'Authentic Egyptian Koshary', '2 cups rice, 1 cup brown lentils, 1 cup elbow pasta, 1 can chickpeas, 3 onions sliced, 4 cloves garlic, 2 cups tomato puree, cumin, vinegar, chili.', '1. Cook lentils in boiling water until tender.
2. Cook rice and pasta separately.
3. Fry sliced onions until crispy and golden.
4. Prepare tomato sauce with garlic, vinegar, cumin, and tomato puree.
5. Layer rice, lentils, pasta, sauce, chickpeas, and top with crispy onions.', '45 mins', 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=800&q=80', 'published'),
(1, 'Grilled Herb Chicken Breast', '4 chicken breasts, 3 tbsp olive oil, 2 cloves minced garlic, 1 tsp dried oregano, 1 tsp paprika, lemon juice, salt and black pepper.', '1. Mix olive oil, garlic, lemon juice, and spices in a bowl.
2. Marinate chicken breasts for at least 30 minutes.
3. Preheat grill pan over medium-high heat.
4. Grill chicken for 6-7 minutes per side until fully cooked and juicy.', '35 mins', 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=800&q=80', 'published'),
(2, 'Classic Molten Chocolate Cake', '100g dark chocolate, 100g butter, 2 eggs, 2 egg yolks, 1/4 cup sugar, 2 tbsp all-purpose flour, pinch of salt.', '1. Preheat oven to 200°C and grease ramekins.
2. Melt chocolate and butter together gently.
3. Whisk eggs, yolks, and sugar until pale, then fold in chocolate mixture.
4. Gently fold in flour and salt.
5. Bake for 10-12 minutes until edges are firm and center is soft.', '25 mins', 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?auto=format&fit=crop&w=800&q=80', 'published'),
(3, 'Mediterranean Quinoa Salad', '1 cup cooked quinoa, 1 diced cucumber, 1 cup cherry tomatoes, 1/2 cup feta cheese, Kalamata olives, olive oil, lemon juice, fresh parsley.', '1. Fluff cooled quinoa in a large salad bowl.
2. Add chopped cucumber, halved cherry tomatoes, olives, and parsley.
3. Whisk olive oil, lemon juice, salt, and pepper.
4. Toss salad with dressing and top with crumbled feta cheese.', '15 mins', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80', 'published'),
(2, 'Creamy Om Ali Bread Pudding', '1 pack puff pastry sheets, 4 cups warm milk, 1/2 cup sugar, 1/2 cup mixed nuts, 1/4 cup raisins, 1/2 cup heavy cream, 1 tsp vanilla.', '1. Bake puff pastry sheets until golden and crispy, then break into pieces.
2. Place pastry pieces, nuts, and raisins in a baking dish.
3. Dissolve sugar and vanilla in warm milk and pour over pastry.
4. Top with whipped cream and broil in oven for 10 minutes until golden.', '30 mins', 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=800&q=80', 'published');
