-- ============================================================
-- Food Marketplace — Base de données
-- ============================================================
CREATE DATABASE IF NOT EXISTS food_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE food_marketplace;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') NOT NULL DEFAULT 'client',
    adresse TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS restaurants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    adresse TEXT NOT NULL,
    horaires VARCHAR(100) NULL,
    type_cuisine VARCHAR(100) NOT NULL,
    note_moyenne DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    temps_livraison_estime INT NOT NULL COMMENT 'en minutes',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS plats (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    restaurant_id BIGINT UNSIGNED NOT NULL,
    nom VARCHAR(150) NOT NULL,
    description TEXT NULL,
    prix DECIMAL(10,3) NOT NULL,
    image VARCHAR(255) NULL,
    categorie VARCHAR(100) NOT NULL,
    is_available BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_plat_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS commandes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    restaurant_id BIGINT UNSIGNED NOT NULL,
    date DATETIME NOT NULL,
    total DECIMAL(10,3) NOT NULL,
    statut_livraison ENUM('en_attente','confirmee','en_preparation','en_livraison','livree','annulee') NOT NULL DEFAULT 'en_attente',
    adresse_livraison TEXT NOT NULL,
    mode_paiement ENUM('carte','livraison','mobile_money') NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_commande_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_commande_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS commande_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    commande_id BIGINT UNSIGNED NOT NULL,
    plat_id BIGINT UNSIGNED NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,3) NOT NULL,
    sous_total DECIMAL(10,3) NOT NULL,
    CONSTRAINT fk_item_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_plat FOREIGN KEY (plat_id) REFERENCES plats(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Seed data
-- ============================================================
INSERT INTO users (nom, email, telephone, password, role, adresse) VALUES
('Administrateur', 'admin@foodmarket.tn', '+216 20 000 000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Tunis, Tunisie'),
('Aymen Ben Ali', 'aymen@email.tn', '+216 22 111 222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Av. Habib Bourguiba, Tunis'),
('Sarra Mansour', 'sarra@email.tn', '+216 55 333 444', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'La Marsa, Tunis'),
('Mohamed Trabelsi', 'med@email.tn', '+216 97 555 666', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Sfax, Tunisie'),
('Ines Chaabane', 'ines@email.tn', '+216 23 777 888', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Sousse, Tunisie');

INSERT INTO restaurants (nom, description, image, adresse, horaires, type_cuisine, note_moyenne, temps_livraison_estime, is_active) VALUES
('Le Gourmet', 'Cuisine tunisienne raffinée au coeur de Tunis', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&q=80', 'Av. Habib Bourguiba, Tunis', '09:00 - 23:00', 'Tunisienne', 4.80, 30, TRUE),
('Pizza Roma', 'Pizzas artisanales cuites au feu de bois', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80', 'Rue de Rome, Tunis', '11:00 - 23:30', 'Italienne', 4.50, 25, TRUE),
('Burger Spot', 'Les meilleurs burgers artisanaux de Tunis', 'https://images.unsplash.com/photo-1552566626-52f8b828add9?w=800&q=80', 'Les Berges du Lac, Tunis', '10:00 - 00:00', 'Américaine', 4.30, 20, TRUE),
('Sushi Zen', 'Sushi frais et cuisine japonaise authentique', 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=800&q=80', 'La Marsa, Tunis', '12:00 - 22:00', 'Japonaise', 4.70, 40, TRUE),
('Dar Zarrouk', 'Cuisine traditionnelle tunisienne maison', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80', 'Sidi Bou Said, Tunis', '08:00 - 22:00', 'Tunisienne', 4.90, 35, TRUE),
('Le Mexicain', 'Tacos, burritos et saveurs mexicaines', 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800&q=80', 'Menzah 9, Tunis', '11:00 - 23:00', 'Mexicaine', 4.20, 30, FALSE);

INSERT INTO plats (restaurant_id, nom, description, prix, image, categorie, is_available) VALUES
(1,'Salade Mechouia','Poivrons et tomates grilles, capres, thon',8.500,'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400&q=80','Entrées',TRUE),
(1,'Brik a oeuf','Feuille de brik croustillante, oeuf et persil',6.000,'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80','Entrées',TRUE),
(1,'Couscous Royal','Couscous traditionnel, legumes, merguez, agneau',28.000,'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400&q=80','Plats',TRUE),
(1,'Tajine de Poulet','Poulet mijote aux epices, olives, citron confit',22.000,'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80','Plats',TRUE),
(1,'Makroudh','Gateau de semoule farci aux dattes, miel',5.500,'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?w=400&q=80','Desserts',TRUE),
(1,'The a la menthe','The vert, menthe fraiche, pignons de pin',3.500,'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&q=80','Boissons',TRUE),
(2,'Bruschetta','Pain grille, tomates fraiches, basilic, huile d olive',7.000,'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?w=400&q=80','Entrées',TRUE),
(2,'Pizza Margherita','Sauce tomate, mozzarella, basilic frais',18.000,'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400&q=80','Plats',TRUE),
(2,'Pizza 4 Fromages','Mozzarella, gorgonzola, parmesan, chevre',22.000,'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80','Plats',TRUE),
(2,'Tiramisu','Mascarpone, biscuits, cafe, cacao',9.000,'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&q=80','Desserts',TRUE),
(2,'Limonade Maison','Citron presse, menthe, sucre de canne',5.000,'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400&q=80','Boissons',TRUE),
(3,'Onion Rings','Rondelles d oignon panees, sauce barbecue',8.000,'https://images.unsplash.com/photo-1639024471283-03518883512d?w=400&q=80','Entrées',TRUE),
(3,'Classic Burger','Steak hache, cheddar, salade, tomate, oignon',19.000,'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80','Plats',TRUE),
(3,'Double Smash','Double steak, double cheddar, sauce speciale',26.000,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=400&q=80','Plats',TRUE),
(3,'Cheesecake','Cheesecake new-yorkais, coulis de framboise',10.000,'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&q=80','Desserts',TRUE),
(3,'Milkshake Chocolat','Glace chocolat, lait, chantilly',9.000,'https://images.unsplash.com/photo-1572490122747-3e9ae4b0ccce?w=400&q=80','Boissons',TRUE),
(4,'Miso Soup','Bouillon miso, tofu, wakame',6.000,'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400&q=80','Entrées',TRUE),
(4,'California Roll (8 pcs)','Crabe, avocat, concombre, sesame',22.000,'https://images.unsplash.com/photo-1617196034183-421b4040ed20?w=400&q=80','Plats',TRUE),
(4,'Sashimi Saumon (10 pcs)','Saumon frais, gingembre, wasabi',32.000,'https://images.unsplash.com/photo-1534482421-64566f976cfa?w=400&q=80','Plats',TRUE),
(4,'Mochi Glace','Mochi au the vert, framboise, mangue',12.000,'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&q=80','Desserts',TRUE),
(4,'The Matcha','Matcha premium, lait de soja ou lait entier',7.000,'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&q=80','Boissons',TRUE),
(5,'Chorba Frik','Soupe traditionnelle a l amidonnier, poulet',9.000,'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80','Entrées',TRUE),
(5,'Kafteji','Legumes frits, oeuf, harissa',15.000,'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&q=80','Plats',TRUE),
(5,'Osban','Tripes farcies aux herbes et epices tunisiennes',20.000,'https://images.unsplash.com/photo-1574484284002-952d92a03a05?w=400&q=80','Plats',TRUE),
(5,'Assida','Assida au miel et noix, beurre smen',8.000,'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=400&q=80','Desserts',TRUE),
(5,'Jus de Grenade','Grenade fraiche pressee, sucre de canne',6.000,'https://images.unsplash.com/photo-1592897951426-f69b9f7a0e01?w=400&q=80','Boissons',TRUE);

INSERT INTO commandes (user_id, restaurant_id, date, total, statut_livraison, adresse_livraison, mode_paiement, created_at) VALUES
(2,1,'2025-05-10 12:30:00',42.000,'livree','Av. Habib Bourguiba, Tunis','carte','2025-05-10 12:00:00'),
(2,3,'2025-05-12 19:45:00',54.000,'livree','Av. Habib Bourguiba, Tunis','livraison','2025-05-12 19:30:00'),
(3,2,'2025-05-13 13:00:00',45.000,'en_livraison','La Marsa, Tunis','mobile_money','2025-05-13 12:45:00'),
(4,4,'2025-05-14 20:00:00',60.000,'en_preparation','Sfax, Tunisie','carte','2025-05-14 19:45:00'),
(5,5,'2025-05-15 09:30:00',35.000,'confirmee','Sousse, Tunisie','livraison','2025-05-15 09:15:00'),
(2,1,'2025-05-16 11:00:00',28.000,'en_attente','Av. Habib Bourguiba, Tunis','carte','2025-05-16 10:55:00'),
(3,3,'2025-04-20 18:00:00',45.000,'livree','La Marsa, Tunis','carte','2025-04-20 17:45:00'),
(4,1,'2025-04-25 12:00:00',56.000,'livree','Sfax, Tunisie','livraison','2025-04-25 11:45:00'),
(5,2,'2025-03-15 19:00:00',40.000,'livree','Sousse, Tunisie','carte','2025-03-15 18:45:00'),
(2,4,'2025-03-22 13:00:00',70.000,'livree','Av. Habib Bourguiba, Tunis','mobile_money','2025-03-22 12:45:00');

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total) VALUES
(1,3,1,28.000,28.000),(1,1,1,8.500,8.500),(1,6,1,3.500,3.500),
(2,13,1,19.000,19.000),(2,14,1,26.000,26.000),(2,12,1,8.000,8.000),
(3,8,1,18.000,18.000),(3,9,1,22.000,22.000),(3,10,1,9.000,9.000),
(4,18,1,22.000,22.000),(4,19,1,32.000,32.000),(4,17,1,6.000,6.000),
(5,23,1,15.000,15.000),(5,25,1,8.000,8.000),(5,26,1,6.000,6.000),
(6,4,1,22.000,22.000),(6,2,1,6.000,6.000),
(7,13,2,19.000,38.000),(8,3,1,28.000,28.000),
(9,8,2,18.000,36.000),(10,18,1,22.000,22.000),(10,19,1,32.000,32.000);
