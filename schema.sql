CREATE TABLE IF NOT EXISTS LearningResource (
    ResourceID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ResourceTitle VARCHAR(150) NOT NULL,
    ResourceDescription TEXT NOT NULL,
    Category VARCHAR(80) NOT NULL,
    ResourceImage VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (ResourceID),
    INDEX idx_learning_resource_category (Category),
    INDEX idx_learning_resource_title (ResourceTitle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO LearningResource (ResourceTitle, ResourceDescription, Category) VALUES
('Web development foundations', 'Build a strong foundation in the language of the web, one thoughtful step at a time.', 'Computer Science'),
('Think in data', 'Turn numbers into narratives and learn to see the patterns behind information.', 'Data & Analytics'),
('Design with purpose', 'Discover visual principles that make ideas clearer, more useful and memorable.', 'Creative Thinking'),
('Write to be understood', 'Shape your thinking and communicate complex ideas with confidence.', 'Communication'),
('MDN Web Docs', 'Clear documentation and practical guides for web technologies.', 'Computer Science'),
('freeCodeCamp', 'Hands-on coding lessons and projects for independent learners.', 'Computer Science'),
('MIT OpenCourseWare', 'Explore course materials from a wide range of academic subjects.', 'Open Learning');
