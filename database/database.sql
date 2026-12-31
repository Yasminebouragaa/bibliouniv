
DROP DATABASE IF EXISTS bibliouniv;
CREATE DATABASE bibliouniv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliouniv;
SET NAMES utf8mb4;

CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  prenom VARCHAR(80) NOT NULL,
  matricule VARCHAR(30) UNIQUE,
  groupe VARCHAR(20),
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('etudiant','admin') NOT NULL DEFAULT 'etudiant',
  actif TINYINT(1) NOT NULL DEFAULT 1,
  date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE livres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(200) NOT NULL,
  auteur VARCHAR(150) NOT NULL,
  editeur VARCHAR(150),
  annee SMALLINT,
  isbn VARCHAR(20) UNIQUE,
  resume TEXT,
  couverture VARCHAR(255),
  nb_exemplaires INT UNSIGNED NOT NULL DEFAULT 1,
  nb_disponibles INT UNSIGNED NOT NULL DEFAULT 1,
  categorie_id INT NOT NULL,
  date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categorie_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  livre_id INT NOT NULL,
  date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut ENUM('en_attente','validee','refusee','annulee') NOT NULL DEFAULT 'en_attente',
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE emprunts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT NOT NULL,
  livre_id INT NOT NULL,
  date_emprunt DATE NOT NULL,
  date_retour_prevue DATE NOT NULL,
  date_retour_effective DATE,
  statut ENUM('en_cours','rendu','en_retard') NOT NULL DEFAULT 'en_cours',
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
  FOREIGN KEY (livre_id) REFERENCES livres(id)
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  sujet VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lu TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;


INSERT INTO utilisateurs (id, nom, prenom, matricule, groupe, email, mot_de_passe, role) VALUES
(1,'المكتبي','Admin',NULL,NULL,'admin@bibliouniv.dz','$2y$10$sEq74X12vfIi36LfeeXmHue1zgSwAxMkTQSJ5hek12SPw5NCRQjZS','admin'),
(2,'بن علي','سارة','ISIL2026001','G1','sarabenali@bibliouniv.dz','$2y$10$T2wuH0P1NaO3Al5QWq7b7OsWqvDQ.3bcRp19Px3GV4IDo.lrL9a1e','etudiant'),
(3,'منصوري','أمين','ISIL2026002','G1','aminemansouri@bibliouniv.dz','$2y$10$T2wuH0P1NaO3Al5QWq7b7OsWqvDQ.3bcRp19Px3GV4IDo.lrL9a1e','etudiant'),
(4,'حداد','ليلى','ISIL2026003','G1','layelahaded@bibliouniv.dz','$2y$10$T2wuH0P1NaO3Al5QWq7b7OsWqvDQ.3bcRp19Px3GV4IDo.lrL9a1e','etudiant'),
(5,'قاسم','يوسف','ISIL2026004','G2','youcefkacem@bibliouniv.dz','$2y$10$T2wuH0P1NaO3Al5QWq7b7OsWqvDQ.3bcRp19Px3GV4IDo.lrL9a1e','etudiant'),
(6,'زروقي','مريم','ISIL2026005','G2','meriemzerouki@bibliouniv.dz','$2y$10$T2wuH0P1NaO3Al5QWq7b7OsWqvDQ.3bcRp19Px3GV4IDo.lrL9a1e','etudiant');
INSERT INTO categories (id, nom, description) VALUES
(1,'إعلام آلي','البرمجة والخوارزميات والأنظمة'),
(2,'رياضيات','التحليل والجبر والإحصاء'),
(3,'فيزياء','الميكانيك والكهرباء'),
(4,'اقتصاد','الاقتصاد والتسيير'),
(5,'أدب ولغات','الأدب واللغات الأجنبية');
INSERT INTO livres (id, titre, auteur, editeur, annee, isbn, nb_exemplaires, nb_disponibles, categorie_id) VALUES
(1,'Introduction to Algorithms','Cormen, Leiserson, Rivest, Stein','MIT Press',2009,NULL,3,2,1),
(2,'Clean Code','Robert C. Martin','Prentice Hall',2008,NULL,2,2,1),
(3,'Database System Concepts','Silberschatz, Korth, Sudarshan','McGraw-Hill',2019,NULL,3,2,1),
(4,'Operating System Concepts','Silberschatz, Galvin, Gagne','Wiley',2018,NULL,2,2,1),
(5,'Computer Networking: A Top-Down Approach','Kurose, Ross','Pearson',2016,NULL,2,2,1),
(6,'Head First Java','Kathy Sierra, Bert Bates','O Reilly',2005,NULL,4,3,1),
(7,'Design Patterns','Gamma, Helm, Johnson, Vlissides','Addison-Wesley',1994,NULL,1,1,1),
(8,'Calculus','James Stewart','Cengage',2015,NULL,3,2,2),
(9,'Linear Algebra and Its Applications','Gilbert Strang','Cengage',2006,NULL,2,2,2),
(10,'Discrete Mathematics and Its Applications','Kenneth Rosen','McGraw-Hill',2018,NULL,3,3,2),
(11,'Introduction to Probability','Bertsekas, Tsitsiklis','Athena Scientific',2008,NULL,2,2,2),
(12,'Fundamentals of Physics','Halliday, Resnick, Walker','Wiley',2013,NULL,3,3,3),
(13,'The Feynman Lectures on Physics','Richard Feynman','Addison-Wesley',1964,NULL,1,1,3),
(14,'University Physics','Young, Freedman','Pearson',2015,NULL,2,2,3),
(15,'Principles of Economics','N. Gregory Mankiw','Cengage',2017,NULL,3,3,4),
(16,'مقدمة ابن خلدون','عبد الرحمن بن خلدون','دار الفكر',2004,NULL,2,2,4),
(17,'The Wealth of Nations','Adam Smith','Penguin',1999,NULL,1,1,4),
(18,'نجمة','كاتب ياسين','Seuil',1956,NULL,2,2,5),
(19,'الأيام','طه حسين','دار المعارف',1992,NULL,2,2,5),
(20,'English Grammar in Use','Raymond Murphy','Cambridge University Press',2019,NULL,4,4,5);
-- أغلفة الكتب
UPDATE livres SET couverture='livre_01.jpg' WHERE id=1;
UPDATE livres SET couverture='livre_02.jpg' WHERE id=2;
UPDATE livres SET couverture='livre_03.jpg' WHERE id=3;
UPDATE livres SET couverture='livre_04.jpg' WHERE id=4;
UPDATE livres SET couverture='livre_05.jpg' WHERE id=5;
UPDATE livres SET couverture='livre_06.jpg' WHERE id=6;
UPDATE livres SET couverture='livre_07.jpg' WHERE id=7;
UPDATE livres SET couverture='livre_08.jpg' WHERE id=8;
UPDATE livres SET couverture='livre_09.jpg' WHERE id=9;
UPDATE livres SET couverture='livre_10.jpg' WHERE id=10;
UPDATE livres SET couverture='livre_11.jpg' WHERE id=11;
UPDATE livres SET couverture='livre_12.jpg' WHERE id=12;
UPDATE livres SET couverture='livre_13.jpg' WHERE id=13;
UPDATE livres SET couverture='livre_14.jpg' WHERE id=14;
UPDATE livres SET couverture='livre_15.jpg' WHERE id=15;
UPDATE livres SET couverture='livre_16.jpg' WHERE id=16;
UPDATE livres SET couverture='livre_17.jpg' WHERE id=17;
UPDATE livres SET couverture='livre_18.jpg' WHERE id=18;
UPDATE livres SET couverture='livre_19.jpg' WHERE id=19;
UPDATE livres SET couverture='livre_20.jpg' WHERE id=20;
-- إعارات: تواريخ نسبية، لذلك تبقى إعارتان متأخرتان يوم العرض
INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, date_retour_effective, statut) VALUES
(2,1,DATE_SUB(CURDATE(), INTERVAL 30 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 30 DAY), INTERVAL 14 DAY),NULL,'en_retard'),
(3,3,DATE_SUB(CURDATE(), INTERVAL 20 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 20 DAY), INTERVAL 14 DAY),NULL,'en_retard'),
(4,6,DATE_SUB(CURDATE(), INTERVAL 5 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL 14 DAY),NULL,'en_cours'),
(5,8,DATE_SUB(CURDATE(), INTERVAL 2 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL 14 DAY),NULL,'en_cours'),
(6,2,DATE_SUB(CURDATE(), INTERVAL 40 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 40 DAY), INTERVAL 14 DAY),DATE_SUB(CURDATE(), INTERVAL 28 DAY),'rendu'),
(2,15,DATE_SUB(CURDATE(), INTERVAL 25 DAY),DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 25 DAY), INTERVAL 14 DAY),DATE_SUB(CURDATE(), INTERVAL 15 DAY),'rendu');
INSERT INTO reservations (utilisateur_id, livre_id) VALUES (4, 2), (6, 10), (5, 7);

-- تقييم الكتب (bonus)
CREATE TABLE IF NOT EXISTS avis (
  utilisateur_id INT NOT NULL,
  livre_id INT NOT NULL,
  note TINYINT NOT NULL,
  PRIMARY KEY (utilisateur_id, livre_id),
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
) ENGINE=InnoDB;
