DROP DATABASE IF EXISTS event_reservation_system;
CREATE DATABASE event_reservation_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_reservation_system;

CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(150) NOT NULL,
    site_email VARCHAR(150) NOT NULL,
    site_phone VARCHAR(50) NOT NULL,
    about_content TEXT NULL,
    cover_image VARCHAR(255) NULL,
    site_theme ENUM('light','dark') NOT NULL DEFAULT 'light',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings (site_name, site_email, site_phone, about_content, cover_image, site_theme)
VALUES (
    'Event Reservation System',
    'contact@example.com',
    '+213 000 00 00 00',
    'Bienvenue sur notre plateforme de gestion et réservation d’événements.',
    NULL,
    'light'
);

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (full_name, username, password_hash, role)
VALUES (
    'Administrator',
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);
-- mot de passe = password

CREATE TABLE event_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO event_types (name) VALUES
('Mariage'),
('Anniversaire'),
('Conférence'),
('Séminaire'),
('Soirée privée');

CREATE TABLE packs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name ENUM('Classique','VIP') NOT NULL UNIQUE,
    multiplier DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO packs (name, multiplier, description) VALUES
('Classique', 1.00, 'Pack de base avec services standards'),
('VIP', 1.50, 'Pack premium avec options supplémentaires');

CREATE TABLE venues (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    capacity INT UNSIGNED NOT NULL,
    base_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO venues (name, address, description, capacity, base_price, image, is_active) VALUES
('Salle El Hana', 'Alger Centre', 'Salle moderne idéale pour les mariages et événements professionnels.', 200, 50000.00, NULL, 1),
('Palais des Fêtes', 'Oran', 'Grande salle premium pour les grands événements.', 350, 90000.00, NULL, 1),
('Espace Lumière', 'Constantine', 'Salle élégante pour anniversaires et soirées privées.', 150, 40000.00, NULL, 1);

CREATE TABLE venue_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    venue_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_venue_images_venue FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NULL,
    classic_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    vip_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO services (name, category, description, classic_price, vip_price, is_active) VALUES
('DJ', 'Animation', 'Animation musicale pour votre événement', 10000.00, 15000.00, 1),
('Photographe', 'Média', 'Photographe professionnel', 12000.00, 18000.00, 1),
('Décoration', 'Décoration', 'Décoration complète selon le thème', 15000.00, 25000.00, 1),
('Traiteur', 'Restauration', 'Service traiteur complet', 20000.00, 35000.00, 1),
('Vidéaste', 'Média', 'Couverture vidéo professionnelle', 18000.00, 26000.00, 1);

CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_code VARCHAR(50) NOT NULL UNIQUE,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    event_date DATE NOT NULL,
    venue_id INT UNSIGNED NOT NULL,
    event_type_id INT UNSIGNED NOT NULL,
    pack_id INT UNSIGNED NOT NULL,
    guests_count INT UNSIGNED NOT NULL DEFAULT 1,
    special_request TEXT NULL,
    venue_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    services_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservation_venue FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_reservation_event_type FOREIGN KEY (event_type_id) REFERENCES event_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_reservation_pack FOREIGN KEY (pack_id) REFERENCES packs(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reservation_services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rs_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_rs_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE event_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_event_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    event_type VARCHAR(150) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    message TEXT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;