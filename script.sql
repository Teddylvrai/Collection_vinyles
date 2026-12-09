CREATE DATABASE IF NOT EXISTS `collection_vinyles` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `collection_vinyles`;

CREATE TABLE `utilisateur` (
   `utilisateur_id` INT AUTO_INCREMENT,
   `utilisateur_username` VARCHAR(100) NOT NULL,
   `full_name` VARCHAR(255),
   PRIMARY KEY(`utilisateur_id`),
   UNIQUE(`utilisateur_username`)
);

CREATE TABLE `vinyles` (
   `vinyle_id` INT AUTO_INCREMENT,
   `length` INT,
   `title` VARCHAR(255) NOT NULL,
   `author` VARCHAR(255) NOT NULL,
   PRIMARY KEY(`vinyle_id`)
);

CREATE TABLE `vinyles_reviews` (
   `reviews_id` INT AUTO_INCREMENT,
   `vinyle_id` INT NOT NULL,
   `review_date` DATE NOT NULL,
   `utilisateur_id` INT NOT NULL,
   `rating` TINYINT UNSIGNED CHECK (`rating` BETWEEN 1 and 5),
   `comment` TEXT,
   PRIMARY KEY(`reviews_id`),
   FOREIGN KEY(`vinyle_id`) REFERENCES `vinyles`(`vinyle_id`) ON DELETE CASCADE,
   FOREIGN KEY(`utilisateur_id`) REFERENCES `utilisateur`(`utilisateur_id`) ON DELETE CASCADE
);


INSERT INTO `vinyles` (`length`, `title`, `author`) VALUES
(42, 'The dark side of the Moon (50th Anniversary Remasterd)', 'Pink Floyd'),
(43, 'Nevermind', 'Nirvana'),
(47, 'Abbey Road', 'The Beatles'),
(42, 'Back in Black', 'AC/DC'),
(42, 'IV', 'Led Zeppelin'),
(40, 'Rumours', 'Fleetwood Mac'),
(67, 'Exile on Main St.', 'The Rolling Stones'),
(53, 'OK Computer', 'Radiohead'),
(40, 'Horses', 'Patti Smith'),
(39, 'Are You Experienced', 'The Jimi Hendrix Experience');

INSERT INTO `utilisateur` (`utilisateur_username`, `full_name`) VALUES
('JonhD', 'John Doe'),
('Martin03', 'Martin Soir'),
('Boby', 'Bob Johnson'),
('Jean7', 'Jean Dupont');