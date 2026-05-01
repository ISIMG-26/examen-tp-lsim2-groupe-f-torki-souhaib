-- ===================================================
-- Little Lemon – database/script.sql
-- Base de données MySQL
-- ===================================================

CREATE DATABASE IF NOT EXISTS little_lemon
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE little_lemon;

-- ---------------------------------------------------
-- Table 1 : utilisateurs
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id               INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe     VARCHAR(255) NOT NULL,
    role             ENUM('client','admin') NOT NULL DEFAULT 'client',
    date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin par défaut (mot de passe : admin123)
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('Admin Little Lemon', 'admin@littlelemon.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ---------------------------------------------------
-- Table 2 : categories_menu
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS categories_menu (
    id          INT         UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(80) NOT NULL,
    slug        VARCHAR(80) NOT NULL UNIQUE,
    ordre       TINYINT     UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories_menu (nom, slug, ordre) VALUES
('Entrées',   'starters',  1),
('Salades',   'salads',    2),
('Plats',     'mains',     3),
('Desserts',  'desserts',  4),
('Boissons',  'drinks',    5);

-- ---------------------------------------------------
-- Table 3 : menu_items  (liée à categories_menu)
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS menu_items (
    id           INT            UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT            UNSIGNED NOT NULL,
    nom          VARCHAR(120)   NOT NULL,
    description  TEXT,
    prix         DECIMAL(8,2)   NOT NULL DEFAULT 0.00,
    image        VARCHAR(200)   DEFAULT NULL,
    is_new       TINYINT(1)     NOT NULL DEFAULT 0,
    featured     TINYINT(1)     NOT NULL DEFAULT 0,
    disponible   TINYINT(1)     NOT NULL DEFAULT 1,
    categorie    VARCHAR(80)    NOT NULL DEFAULT '',
    CONSTRAINT fk_item_categorie
        FOREIGN KEY (categorie_id) REFERENCES categories_menu(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Entrées
INSERT INTO menu_items (categorie_id, nom, description, prix, image, is_new, featured, categorie) VALUES
(1, 'Falafel',          'Boulettes de pois chiches aux herbes fraîches et épices orientales.',      12.00, 'falafel.jpg',    1, 1, 'starters'),
(1, 'Calamari Frit',    'Encornets frais panés au babeurre, servis avec sauce citronnée.',          18.00, 'calamari.jpg',   0, 1, 'starters'),
(1, 'Houmous Maison',   'Purée de pois chiches, tahini, huile d\'olive extra-vierge.',              10.00, 'houmous.jpg',    0, 0, 'starters'),
(1, 'Briouates',        'Feuilletés croustillants farcis au fromage et épinards.',                  14.00, 'briouates.jpg',  1, 0, 'starters');

-- Salades
INSERT INTO menu_items (categorie_id, nom, description, prix, image, is_new, featured, categorie) VALUES
(2, 'Salade de Pâtes',  'Laitue fraîche, légumes croquants, mozzarella et vinaigrette basilic.',   14.00, 'pasta_salad.jpg', 0, 1, 'salads'),
(2, 'Salade Grecque',   'Concombres, oignons rouges, feta AOP, olives Kalamata.',                  15.00, 'greek_salad.jpg', 0, 1, 'salads'),
(2, 'Salade Fattouche', 'Tomates, concombres, radis, pain pita grillé, sumac.',                    13.00, 'fattouche.jpg',   1, 0, 'salads');

-- Plats
INSERT INTO menu_items (categorie_id, nom, description, prix, image, is_new, featured, categorie) VALUES
(3, 'Grillade Méditerranéenne', 'Poulet mariné aux herbes, légumes grillés, riz pilaf safran.',    28.00, 'grillade.jpg',   0, 0, 'mains'),
(3, 'Tajine d\'Agneau',         'Agneau mijoté aux pruneaux, amandes et épices marocaines.',       35.00, 'tajine.jpg',     0, 0, 'mains'),
(3, 'Pasta al Pesto',           'Tagliatelles fraîches, pesto au basilic, pignons de pin.',        24.00, 'pasta.jpg',      1, 0, 'mains');

-- Desserts
INSERT INTO menu_items (categorie_id, nom, description, prix, image, is_new, featured, categorie) VALUES
(4, 'Baklawa au Miel',    'Pâte filo croustillante, pistaches concassées, sirop de miel.',         8.00, 'baklawa.jpg',    0, 0, 'desserts'),
(4, 'Mouhalabia',         'Crème de lait parfumée à la fleur d\'oranger et pistaches.',            7.00, 'mouhalabia.jpg', 1, 0, 'desserts'),
(4, 'Tiramisu Citron',    'Revisité avec crème au citron, biscuits à la cuillère.',                9.00, 'tiramisu.jpg',   0, 0, 'desserts');

-- Boissons
INSERT INTO menu_items (categorie_id, nom, description, prix, image, is_new, featured, categorie) VALUES
(5, 'Citronnade Menthe', 'Limonade fraîche à la menthe et sirop de canne.',                        5.00, 'citronnade.jpg', 0, 0, 'drinks'),
(5, 'Jus de Grenade',    'Jus de grenade fraîchement pressé.',                                     6.00, 'grenade.jpg',    0, 0, 'drinks'),
(5, 'Thé à la Menthe',   'Thé vert traditionnel, menthe fraîche, miel.',                           4.00, 'the.jpg',        0, 0, 'drinks');

-- ---------------------------------------------------
-- Table 4 : reservations  (liée à utilisateurs)
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS reservations (
    id               INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id   INT          UNSIGNED DEFAULT NULL,
    nom              VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL,
    telephone        VARCHAR(30)  DEFAULT NULL,
    date_reservation DATE         NOT NULL,
    heure            TIME         NOT NULL,
    nb_personnes     TINYINT      UNSIGNED NOT NULL DEFAULT 1,
    notes            TEXT,
    statut           ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
    date_creation    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservation_user
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exemple de réservations
INSERT INTO reservations (nom, email, telephone, date_reservation, heure, nb_personnes, statut) VALUES
('Ahmed Ben Ali',   'ahmed@example.com',  '+216 20 000 001', '2026-05-10', '12:30', 2, 'confirmee'),
('Sana Trabelsi',   'sana@example.com',   '+216 20 000 002', '2026-05-11', '20:00', 4, 'en_attente'),
('Khalil Mansour',  'khalil@example.com', '+216 20 000 003', '2026-05-12', '19:30', 3, 'confirmee');

-- ---------------------------------------------------
-- Useful views
-- ---------------------------------------------------

-- Vue : réservations du jour
CREATE OR REPLACE VIEW v_reservations_aujourd_hui AS
SELECT r.id, r.nom, r.email, r.telephone,
       r.heure, r.nb_personnes, r.statut, r.notes
FROM reservations r
WHERE r.date_reservation = CURDATE()
ORDER BY r.heure;

-- Vue : plats disponibles avec catégorie
CREATE OR REPLACE VIEW v_menu_complet AS
SELECT m.id, c.nom AS categorie, m.nom, m.description,
       m.prix, m.image, m.is_new, m.featured
FROM menu_items m
JOIN categories_menu c ON c.id = m.categorie_id
WHERE m.disponible = 1
ORDER BY c.ordre, m.nom;
