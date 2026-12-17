CREATE DATABASE IF NOT EXISTS `collection_vinyles` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `collection_vinyles`;

CREATE TABLE `utilisateur` (
   `utilisateur_id` INT AUTO_INCREMENT,
   `utilisateur_username` VARCHAR(100) NOT NULL,
   `utilisateur_password` VARCHAR(255) NOT NULL,
   `full_name` VARCHAR(255),
   PRIMARY KEY(`utilisateur_id`),
   UNIQUE(`utilisateur_username`)
);

CREATE TABLE `vinyles` (
   `vinyle_id` INT AUTO_INCREMENT,
   `length` INT,
   `title` VARCHAR(255) NOT NULL,
   `author` VARCHAR(255) NOT NULL,
   `cover` VARCHAR(255) NULL AFTER,
   PRIMARY KEY(`vinyle_id`)
);

CREATE TABLE `utilisateur_vinyles` (
   `utilisateur_id` INT NOT NULL,
   `vinyle_id` INT NOT NULL,
   `date_ajout` DATE NOT NULL DEFAULT (CURRENT_DATE),
   PRIMARY KEY(`utilisateur_id`, `vinyle_id`),
   FOREIGN KEY(`utilisateur_id`) REFERENCES `utilisateur`(`utilisateur_id`) ON DELETE CASCADE,
   FOREIGN KEY(`vinyle_id`) REFERENCES `vinyles`(`vinyle_id`) ON DELETE CASCADE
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

INSERT INTO `vinyles_reviews` (`vinyle_id`, `review_date`, `utilisateur_id`, `rating`, `comment`) VALUES
(1, '2026-11-02', 1, 5, 'Un classique absolu, le son remasterisé est superbe.'),
(2, '2026-11-05', 2, 5, 'Smells Like Teen Spirit à elle seule vaut le détour.'),
(3, '2026-11-08', 3, 5, 'Le medley de la face B est génial.'),
(4, '2026-11-10', 4, 4, 'Des riffs mythiques du début à la fin.'),
(5, '2026-11-12', 1, 5, 'Stairway to Heaven, rien à ajouter.'),
(6, '2026-11-15', 2, 4, 'Très bon album, parfait pour une soirée tranquille.'),
(7, '2026-11-18', 3, 4, 'Un peu long mais très rock, un vrai album culte.'),
(8, '2026-11-20', 4, 5, 'Atmosphère unique, un chef-d''œuvre.'),
(9, '2026-11-22', 1, 4, 'Brut et poétique, un album fondateur du punk.'),
(10, '2026-11-25', 2, 5, 'Guitare légendaire, énergie incroyable.');

INSERT INTO `utilisateur` (`utilisateur_username`, `full_name`, `password`) VALUES
('JonhD', 'John Doe'),
('Martin03', 'Martin Soir'),
('Boby', 'Bob Johnson'),
('Jean7', 'Jean Dupont');

INSERT INTO `utilisateur_vinyles` (`utilisateur_id`, `vinyle_id`) VALUES
(1, 1), (1, 5), (1, 9),
(2, 2), (2, 6),
(3, 3), (3, 7), (3, 8),
(4, 4), (4, 10), (4, 2);

UPDATE `vinyles` SET `cover` = 'assets/img/covers/the-dark-side-of-the-moon.jpg' WHERE `vinyle_id` = 1;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/nevermind.jpg'                 WHERE `vinyle_id` = 2;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/abbey-road.jpg'                WHERE `vinyle_id` = 3;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/back-in-black.jpg'             WHERE `vinyle_id` = 4;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/iv.jpg'                        WHERE `vinyle_id` = 5;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/rumours.jpg'                   WHERE `vinyle_id` = 6;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/exile-on-main-st.jpg'          WHERE `vinyle_id` = 7;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/ok-computer.jpg'               WHERE `vinyle_id` = 8;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/horses.jpg'                    WHERE `vinyle_id` = 9;
UPDATE `vinyles` SET `cover` = 'assets/img/covers/are-you-experienced.jpg'       WHERE `vinyle_id` = 10;