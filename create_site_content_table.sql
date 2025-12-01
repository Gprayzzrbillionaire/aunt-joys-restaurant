-- Create site_content table for managing dynamic content
CREATE TABLE IF NOT EXISTS site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50) NOT NULL,
    content_key VARCHAR(100) NOT NULL,
    content_value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_content (section, content_key)
);

-- Insert default content
INSERT IGNORE INTO site_content (section, content_key, content_value) VALUES
('hero', 'title', 'Mzuzu\'s Favorite Cuisine'),
('hero', 'subtitle', 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite'),
('about', 'title', 'Our Story'),
('about', 'text1', 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.'),
('about', 'text2', 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.'),
('testimonial', 'text', 'The best Malawian food I\'ve had in Mzuzu! The nsima was perfectly cooked and the flavors were incredible. We\'ll definitely be ordering again!'),
('testimonial', 'author', 'Sarah Banda'),
('testimonial', 'role', 'Regular Customer'),
('contact', 'address', '123 Mzuzu Road, Mzuzu, Malawi'),
('contact', 'phone', '+265 123 4567'),
('contact', 'email', 'info@auntjoys.com'),
('hours', 'mon_thu', '10:00 AM - 10:00 PM'),
('hours', 'fri_sat', '10:00 AM - 11:00 PM'),
('hours', 'sunday', '12:00 PM - 9:00 PM');