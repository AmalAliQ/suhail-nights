CREATE DATABASE IF NOT EXISTS suhail_nights CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE suhail_nights;

DROP TABLE IF EXISTS night_passes;
DROP TABLE IF EXISTS stargazers;

CREATE TABLE stargazers (
    stargazer_id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(60) NOT NULL,
    email VARCHAR(80) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    pass_hash VARCHAR(255) NOT NULL,
    joined_on DATE NOT NULL,
    PRIMARY KEY (stargazer_id),
    UNIQUE KEY (email)
);

CREATE TABLE night_passes (
    pass_id INT NOT NULL AUTO_INCREMENT,
    stargazer_id INT NOT NULL,
    night_code VARCHAR(10) NOT NULL,
    night_title VARCHAR(60) NOT NULL,
    night_date DATE NOT NULL,
    seats INT NOT NULL,
    ride VARCHAR(10) NOT NULL,
    scope_addon TINYINT NOT NULL DEFAULT 0,
    total_sar INT NOT NULL,
    guest_note VARCHAR(120) NOT NULL DEFAULT '',
    booked_at DATETIME NOT NULL,
    PRIMARY KEY (pass_id),
    FOREIGN KEY (stargazer_id) REFERENCES stargazers (stargazer_id) ON DELETE CASCADE
);

INSERT INTO stargazers (full_name, email, mobile, pass_hash, joined_on) VALUES
    ('Reem Al-Dossary', 'reem.dossary@example.com', '0551234107', '$2y$10$pMVREVfpEMxJBMljQWMR1.fWtkmXUuNQJ0NKRc63rHcWZmOXpWVmO', '2026-10-04'),
    ('Faisal Al-Mutairi', 'faisal.mutairi@example.com', '0509876312', '$2y$10$/m6QNfykhmmDIYEO9cWm9e7gHatpPgISckJHHkdU.qKCK/Tt/.Wci', '2026-10-19'),
    ('Noura Al-Harbi', 'noura.harbi@example.com', '0534455820', '$2y$10$9kISq1adh4Fs8FBSXGeVl.0vNaRq7qrj914uqQq8aXlTGJscMvLQm', '2026-11-02'),
    ('Khalid Al-Otaibi', 'khalid.otaibi@example.com', '0567788431', '$2y$10$rYg5JnVs4GC1LYyodGcugevNzri2bg6tAF7/gRy1rd19GrQPk5qZ2', '2026-11-11'),
    ('Lama Al-Shehri', 'lama.shehri@example.com', '0541122965', '$2y$10$GWSl5N8Pa04dxg3SoYlpB.65perk9Tjyu1AzV1UYAV6tFu3DkGSiK', '2026-11-23');

INSERT INTO night_passes (stargazer_id, night_code, night_title, night_date, seats, ride, scope_addon, total_sar, guest_note, booked_at) VALUES
    (1, 'GEM14', 'Geminid Meteor Vigil', '2026-12-14', 2, 'own', 1, 340, 'First meteor shower for both guests.', '2026-11-05 20:14:09'),
    (1, 'THU08', 'Thuraya Family Night', '2027-01-08', 4, 'shuttle', 0, 520, 'Two children aged 7 and 10.', '2026-11-18 09:41:52'),
    (2, 'ORI11', 'Orion Nebula Deep-Sky Night', '2026-12-11', 1, 'own', 0, 120, '', '2026-11-08 22:03:30'),
    (3, 'MOON17', 'Moon Craters Evening', '2026-12-17', 5, 'shuttle', 1, 660, 'One guest uses a wheelchair.', '2026-11-12 17:26:44'),
    (3, 'SUH15', 'Suhail Southern Horizon Night', '2027-01-15', 2, 'own', 1, 380, 'Bringing a camera tripod.', '2026-11-20 13:55:18'),
    (4, 'QUA03', 'Quadrantid Dawn Watch', '2027-01-03', 3, 'shuttle', 0, 495, '', '2026-11-21 07:12:03'),
    (5, 'GEM14', 'Geminid Meteor Vigil', '2026-12-14', 6, 'own', 0, 840, 'Photography club group.', '2026-11-24 19:30:27'),
    (2, 'QUA03', 'Quadrantid Dawn Watch', '2027-01-03', 2, 'own', 1, 320, 'Vegetarian breakfast for one guest.', '2026-11-26 11:08:59');
