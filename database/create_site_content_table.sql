-- Create site_content table for dynamic content management
CREATE TABLE IF NOT EXISTS `site_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section` varchar(50) NOT NULL,
  `content_key` varchar(100) NOT NULL,
  `content_value` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_content` (`section`, `content_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert some default content
INSERT IGNORE INTO `site_content` (`section`, `content_key`, `content_value`) VALUES
('hero', 'title', 'Welcome to Aunt Joy\'s Restaurant'),
('hero', 'subtitle', 'Authentic Malawian Cuisine'),
('hero', 'description', 'Experience the rich flavors of traditional Malawian dishes prepared with love and authentic ingredients.'),
('about', 'title', 'About Us'),
('about', 'description', 'Aunt Joy\'s Restaurant has been serving authentic Malawian cuisine for over 20 years. We pride ourselves on using traditional recipes and fresh, local ingredients.'),
('contact', 'phone', '+265 123 456 789'),
('contact', 'email', 'info@auntjoys.com'),
('contact', 'address', 'Lilongwe, Malawi'),
('hours', 'monday_friday', '8:00 AM - 10:00 PM'),
('hours', 'saturday', '9:00 AM - 11:00 PM'),
('hours', 'sunday', '10:00 AM - 9:00 PM'),
('social', 'facebook', 'https://facebook.com/auntjoys'),
('social', 'instagram', 'https://instagram.com/auntjoys'),
('footer', 'copyright', '© 2024 Aunt Joy\'s Restaurant. All rights reserved.');