CREATE TABLE utilisateurs (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    role_user VARCHAR(50) CHECK (role_user IN ('Client', 'Administrateur')), #respecte les conditions précises
    nom_user VARCHAR(50),
    mail_user VARCHAR(100) UNIQUE, #éviter les doublons adresse mail
    mot_de_passe_user VARCHAR(255)
);
 
CREATE TABLE fidelite (
    id_fid INT PRIMARY KEY AUTO_INCREMENT,
    nbr_pt_fid INT DEFAULT 0, #lors de la creation du compte les points sont par defaut à 0
    statut_fid VARCHAR(50) CHECK (statut_fid IN ('Bronze', 'Argent', 'Or', 'Diamant'))
);
 
CREATE TABLE produits (
    id_prod INT PRIMARY KEY AUTO_INCREMENT,
    stock_prod INT,
    description_prod VARCHAR(200),
    nom_prod VARCHAR(50),
    prix_prod DECIMAL(10,2),
    image_prod VARCHAR(255)
);
 
CREATE TABLE livraison (
    id_liv INT PRIMARY KEY AUTO_INCREMENT,
    date_liv DATE,
    ville_liv VARCHAR(50),
    code_postal_liv VARCHAR(10),
    adresse_liv VARCHAR(100)
);
 
CREATE TABLE clients (
    id_cl INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    id_fid INT,
    mail_cl VARCHAR(100) UNIQUE,
    telephone_cl VARCHAR(20),
    nom_cl VARCHAR(50),
    prenom_cl VARCHAR(50),
    adresse_cl VARCHAR(255),
    date_naissance_cl DATE,
    FOREIGN KEY (id_user) REFERENCES utilisateurs(id_user),
    FOREIGN KEY (id_fid) REFERENCES fidelite(id_fid)
);
 
CREATE TABLE commandes (
    id_com INT PRIMARY KEY AUTO_INCREMENT,
    id_cl INT,
    date_com DATE,
    statut_com VARCHAR(50),
    FOREIGN KEY (id_cl) REFERENCES clients(id_cl)
);
 
CREATE TABLE appartenir (
    id_app INT PRIMARY KEY AUTO_INCREMENT,
    id_prod INT,
    id_com INT,
    quantite INT,
    FOREIGN KEY (id_prod) REFERENCES produits(id_prod),
    FOREIGN KEY (id_com) REFERENCES commandes(id_com)
);
 
CREATE TABLE lier (
    id_lier INT PRIMARY KEY AUTO_INCREMENT,
    id_liv INT,
    id_com INT,
    FOREIGN KEY (id_liv) REFERENCES livraison(id_liv),
    FOREIGN KEY (id_com) REFERENCES commandes(id_com)
);
 
 CREATE TABLE avis_clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    produit VARCHAR(150) NOT NULL,
    note INT DEFAULT 0,
    commentaire TEXT NOT NULL,
    date_avis DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO utilisateurs (role_user, nom_user, mail_user, mot_de_passe_user) VALUES
('Client', 'Alice Dupont', 'alice@email.com', 'hashed_pw1'),
('Administrateur', 'Bob Martin', 'bob.admin@email.com', 'hashed_pw2'),
('Client', 'Claire Lefevre', 'claire@email.com', 'hashed_pw3'),
('Client', 'David Moreau', 'david@email.com', 'hashed_pw4'),
('Client', 'Emma Blanc', 'emma@email.com', 'hashed_pw5');
 
INSERT INTO fidelite (nbr_pt_fid, statut_fid) VALUES
(50, 'Bronze'),
(130, 'Argent'),
(280, 'Or'),
(350, 'Diamant'),
(70, 'Bronze');
 
INSERT INTO clients (id_user, id_fid, mail_cl, telephone_cl, nom_cl, prenom_cl, adresse_cl, date_naissance_cl) VALUES
(1, 1, 'alice@email.com', '0612345678', 'Dupont', 'Alice', '15 rue des Lilas, Paris', '1995-04-12'),
(3, 2, 'claire@email.com', '0699887766', 'Lefevre', 'Claire', '8 rue Victor Hugo, Marseille', '1992-06-30'),
(4, 3, 'david@email.com', '0655443322', 'Moreau', 'David', '42 rue de Bretagne, Nantes', '2000-11-05'),
(5, 4, 'emma@email.com', '0666778899', 'Blanc', 'Emma', '5 allée des Acacias, Toulouse', '1993-01-19'),
(2, 5, 'bob.admin@email.com', '0688990077', 'Martin', 'Bob', '11 boulevard Haussmann, Paris', '1985-03-15');
 
INSERT INTO produits (id_prod, nom_prod, description_prod, prix_prod, stock_prod, image_prod) VALUES
(1, 'Pullover d''hiver', 'Pull confortable en coton', 20.00, 30, 'https://cdn11.bigcommerce.com/s-rgij110q2h/images/stencil/original/products/928/20306/chemisier-chic-floral__41921.1665602867.jpg?c=1&ref=bingss&sub_id=bing'),
(2, 'Paletot Hermès', 'Paletot en cachemire double face (100 % cachemire).', 5200.00, 10, 'https://assets.hermes.com/is/image/hermesproduct/paletot--4H0102DAA3-worn-1-0-0-800-800_g.jpg'),
(3, 'Maillot Officiel Doux Gentle Mates 2025', 'La saison 2025 des Gentle Mates est arrivée, incarnée par un maillot emblématique qui incarne l''ambition et la quête de gloire.', 79.00, 25, 'https://cdn.shopify.com/s/files/1/0727/9575/0735/files/M8_Maillot2025_Frontcopie_ed2099ff-9567-458f-a638-29f36ac4670a.png?v=1733336730'),
(4, 'Pull Bleu Col Rond Ami De Coeur En Alpaga', 'Pull en maille alpaga', 490.00, 8, 'https://www.amiparis.com/cdn/shop/files/UKS836.KN0135_3ebafc71-ec00-48f8-a557-a62a07e22cc0.jpg?v=1759056396'),
(5, 'Oversized Junko T-Shirt', 'T-shirt « Junko » 100 % coton, imprimé et unisexe, idéal pour l''été.', 35.00, 40, 'https://tenshi.fr/cdn/shop/products/T-Shirt-Oversize-Junko-tenshi-streetwear-8_2048x2048.jpg?v=1656422248'),
(6, 'Miss Selfridge - Gilet en points de feston - Vert', 'Looks décontractés et glamour pour toutes occasions.', 37.99, 22, 'https://images.asos-media.com/products/miss-selfridge-gilet-en-points-de-feston-vert/209301025-1-green?$n_640w$&wid=513&fit=constrain'),
(7, 'Chemise Lin Manches Longues', 'Chemise élégante en lin naturel, col classique, manches longues.', 54.99, 35, 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf'),
(8, 'Veste Bomber Aviateur', 'Veste bomber style aviateur avec fermeture éclair et doublure satinée.', 69.99, 18, 'https://images.unsplash.com/photo-1551028719-00167b16eac5'),
(9, 'Short Cargo Multi-Poches', 'Short cargo urbain avec multiples poches et ceinture ajustable.', 37.99, 30, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b'),
(10, 'Blazer Femme Cintré', 'Blazer élégant à coupe cintrée, col tailleur, fermeture un bouton.', 79.99, 15, 'https://images.unsplash.com/photo-1591369822096-ffd140ec948f'),
(11, 'Jogging Coton Confort', 'Pantalon de jogging en coton mélangé avec cordon de serrage.', 34.99, 40, 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8'),
(12, 'Pull Col Roulé Femme', 'Pull chaud en maille douce avec col roulé montant, manches longues.', 42.99, 25, 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105'),
(13, 'Polo Piqué Classique', 'Polo en coton piqué avec col côtelé et coupe classique.', 29.99, 38, 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99'),
(14, 'Jupe Plissée Mi-Longue', 'Jupe plissée élégante à hauteur mi-mollet, taille élastique.', 36.99, 28, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa'),
(15, 'Parka Homme Capuche Fourrure', 'Parka d''hiver chaude et imperméable avec capuche à bordure fausse fourrure.', 89.99, 20, 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3'),
(16, 'Top Crop Sans Manches', 'Haut court sans manches en tissu extensible, col rond.', 19.99, 35, 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1'),
(17, 'Cardigan Long Ouvert', 'Cardigan long en maille douce, coupe ouverte sans boutons, poches plaquées.', 47.99, 22, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea'),
(18, 'Bermuda Chino Homme', 'Bermuda chino en coton, coupe droite, 4 poches.', 33.99, 30, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b'),
(19, 'Combi-Short Femme Été', 'Combi-short léger en tissu fluide, bretelles fines ajustables, taille élastique.', 41.99, 25, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f'),
(20, 'Doudoune Sans Manches', 'Gilet matelassé léger et chaud, fermeture éclair complète, poches zippées.', 54.99, 30, 'https://images.unsplash.com/photo-1525457136159-8878648a7ad0'),
(21, 'Pantalon Costume Homme', 'Pantalon de costume coupe droite, plis marqués, 4 poches, ceinture à passants.', 59.99, 18, 'https://images.unsplash.com/photo-1594938291221-94f18cbb5660');

 
INSERT INTO livraison (date_liv, ville_liv, code_postal_liv, adresse_liv) VALUES
('2025-10-10', 'Paris', '75001', '15 rue des Lilas'),
('2025-10-12', 'Marseille', '13001', '8 rue Victor Hugo'),
('2025-10-14', 'Nantes', '44000', '42 rue de Bretagne');
 
INSERT INTO commandes (id_cl, date_com, statut_com) VALUES
(1, '2025-10-08', 'En cours'),
(2, '2025-10-09', 'Expédiée'),
(3, '2025-10-11', 'Livrée');
 
INSERT INTO appartenir (id_prod, id_com, quantite) VALUES
(1, 1, 2),  -- Alice a commandé 2 T-shirts
(2, 1, 1),  -- Alice a commandé 1 Jean
 
(3, 2, 1),  -- Claire a commandé 1 Sweat
(6, 2, 1),  -- Claire a commandé 1 paire de Baskets
 
(4, 3, 1),  -- David a commandé 1 Robe
(5, 3, 1);  -- David a commandé 1 Blouson
 
INSERT INTO lier (id_liv, id_com) VALUES
(1, 1),  -- Commande 1 livrée à Paris
(2, 2),  -- Commande 2 livrée à Marseille
(3, 3);  -- Commande 3 livrée à Nantes