-- USFAH Soutenance — données de démonstration
USE usfah_soutenance;

-- Mots de passe en clair (démo uniquement) : admin@usfah.edu / Admin#2026
--                                             responsable@usfah.edu / Respo#2026
INSERT INTO users (first_name, last_name, email, password_hash, role, status) VALUES
('Nadège', 'Étienne', 'admin@usfah.edu', '$2y$10$qkAxMyxUz0HEgmmmAmdv/.4ObhVKYsxNfb.hHQkFD3pXO/Ivc7O9y', 'admin', 'actif'),
('Wilkens', 'Joseph', 'responsable@usfah.edu', '$2y$10$paD/lzfpu/LBAeHc8OQToO/.G8.gB0UWB8WCxpRIqY4yoTvLLz2dW', 'responsable', 'actif');

INSERT INTO faculties (name, code, description, responsible_name, status) VALUES
('Sciences Informatiques', 'FSI', 'Formations en informatique et systèmes.', 'Dr. Marc Alcindor', 'active'),
('Sciences Infirmières', 'FSN', 'Formations en soins infirmiers.', 'Dr. Rosemène Cadet', 'active'),
('Sciences Juridiques', 'FSJ', 'Formations en droit.', 'Dr. Elie Bathelemy', 'active');

INSERT INTO programs (faculty_id, name, level, duration, type) VALUES
(1, 'Génie Logiciel', 'Licence', '4 ans', 'Licence'),
(1, 'Réseaux et Sécurité', 'Maîtrise', '2 ans', 'Maîtrise'),
(2, 'Soins Infirmiers Généraux', 'Licence', '4 ans', 'Licence'),
(3, 'Droit des Affaires', 'Diplôme', '3 ans', 'Diplôme');

INSERT INTO students (matricule, first_name, last_name, sex, birth_date, email, phone, faculty_id, program_id, level, academic_year, status) VALUES
('USFAH-2022-001', 'Jonas', 'Pierre', 'M', '2000-03-14', 'jonas.pierre@usfah.edu', '3712-0001', 1, 1, 'L4', '2025-2026', 'actif'),
('USFAH-2022-002', 'Stéphanie', 'Louis', 'F', '2001-07-22', 'stephanie.louis@usfah.edu', '3712-0002', 1, 2, 'M2', '2025-2026', 'actif'),
('USFAH-2021-014', 'Fabricio', 'Noël', 'M', '1999-11-05', 'fabricio.noel@usfah.edu', '3712-0003', 2, 3, 'L4', '2025-2026', 'actif'),
('USFAH-2023-027', 'Guerline', 'Baptiste', 'F', '2002-01-30', 'guerline.baptiste@usfah.edu', '3712-0004', 3, 4, 'D3', '2025-2026', 'actif'),
('USFAH-2022-045', 'Réginald', 'Charles', 'M', '2000-09-18', 'reginald.charles@usfah.edu', '3712-0005', 1, 1, 'L4', '2025-2026', 'actif'),
('USFAH-2021-009', 'Mirlande', 'François', 'F', '1999-05-27', 'mirlande.francois@usfah.edu', '3712-0006', 2, 3, 'L4', '2025-2026', 'diplômé');

INSERT INTO supervisors (first_name, last_name, email, phone, specialty, institution, title) VALUES
('Jean-Robert', 'Milfort', 'jr.milfort@usfah.edu', '3722-1001', 'Génie logiciel', 'USFAH', 'Professeur'),
('Carline', 'Désir', 'carline.desir@usfah.edu', '3722-1002', 'Santé publique', 'USFAH', 'Professeure'),
('Wisly', 'Amazan', 'wisly.amazan@partner.edu', '3722-1003', 'Droit des affaires', 'Cabinet Amazan & Associés', 'Maître');

INSERT INTO jury_members (first_name, last_name, email, phone, specialty, institution) VALUES
('Pascale', 'Toussaint', 'p.toussaint@usfah.edu', '3733-2001', 'Systèmes distribués', 'USFAH'),
('Ronald', 'Excellent', 'r.excellent@usfah.edu', '3733-2002', 'Bases de données', 'USFAH'),
('Édeline', 'Saintil', 'e.saintil@partner.edu', '3733-2003', 'Sécurité informatique', 'Université Partenaire');

INSERT INTO rooms (name, campus, capacity, availability, description) VALUES
('Salle A101', 'Campus Principal', 40, 'disponible', 'Salle équipée d’un projecteur.'),
('Salle B204', 'Campus Principal', 25, 'disponible', 'Salle de soutenance standard.'),
('Amphithéâtre 1', 'Campus Nord', 120, 'disponible', 'Grand amphithéâtre pour soutenances publiques.');

INSERT INTO theses (student_id, title, summary, research_field, supervisor_id, submission_date, academic_year, status) VALUES
(1, 'Plateforme de gestion des soutenances universitaires', 'Conception d’un système web pour automatiser le suivi des mémoires.', 'Génie logiciel', 1, '2026-05-10', '2025-2026', 'Autorisé à soutenir'),
(2, 'Détection d’intrusions par apprentissage automatique', 'Étude comparative de modèles de détection réseau.', 'Sécurité réseau', 1, '2026-04-02', '2025-2026', 'Soumis'),
(3, 'Impact des protocoles de soins sur la réduction des infections', 'Analyse de protocoles hospitaliers en Haïti.', 'Santé publique', 2, '2026-03-15', '2025-2026', 'À corriger'),
(6, 'Cadre juridique des contrats numériques en Haïti', 'Étude du droit des affaires appliqué au commerce électronique.', 'Droit des affaires', 3, '2025-11-20', '2024-2025', 'Soutenu');

INSERT INTO defenses (thesis_id, defense_date, defense_time, room_id, status) VALUES
(4, '2026-01-15', '10:00:00', 1, 'Réalisée'),
(1, '2026-09-20', '14:00:00', 2, 'Programmée');

INSERT INTO defense_jury (defense_id, jury_member_id, role) VALUES
(1, 1, 'Président'),
(1, 2, 'Examinateur'),
(1, 3, 'Rapporteur'),
(2, 2, 'Président'),
(2, 3, 'Examinateur'),
(2, 1, 'Rapporteur');

INSERT INTO results (defense_id, final_grade, mention, decision, jury_comments, validation_date) VALUES
(1, 85.50, 'Très bien', 'Admis', 'Excellente maîtrise du sujet, présentation claire.', '2026-01-15');

INSERT INTO corrections (thesis_id, description, due_date, status) VALUES
(3, 'Revoir la méthodologie du chapitre 3 et compléter la bibliographie.', '2026-09-30', 'À faire');
