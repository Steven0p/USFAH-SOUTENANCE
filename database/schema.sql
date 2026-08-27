-- USFAH Soutenance — schéma de la base de données
-- MySQL / MariaDB, InnoDB, utf8mb4

CREATE DATABASE IF NOT EXISTS usfah_soutenance
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE usfah_soutenance;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS corrections;
DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS defense_jury;
DROP TABLE IF EXISTS defenses;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS jury_members;
DROP TABLE IF EXISTS theses;
DROP TABLE IF EXISTS supervisors;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS programs;
DROP TABLE IF EXISTS faculties;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'responsable') NOT NULL DEFAULT 'responsable',
    status ENUM('actif', 'inactif') NOT NULL DEFAULT 'actif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE faculties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT NULL,
    responsible_name VARCHAR(150) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE programs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    level VARCHAR(80) NOT NULL,
    duration VARCHAR(50) NULL,
    type ENUM('Licence', 'Diplôme', 'Maîtrise') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_programs_faculty FOREIGN KEY (faculty_id) REFERENCES faculties(id)
) ENGINE=InnoDB;

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    sex ENUM('M', 'F') NOT NULL,
    birth_date DATE NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    faculty_id INT UNSIGNED NOT NULL,
    program_id INT UNSIGNED NOT NULL,
    level VARCHAR(50) NULL,
    academic_year VARCHAR(20) NOT NULL,
    status ENUM('actif', 'inactif', 'diplômé') NOT NULL DEFAULT 'actif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_faculty FOREIGN KEY (faculty_id) REFERENCES faculties(id),
    CONSTRAINT fk_students_program FOREIGN KEY (program_id) REFERENCES programs(id)
) ENGINE=InnoDB;

CREATE TABLE supervisors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    specialty VARCHAR(150) NULL,
    institution VARCHAR(150) NULL,
    title VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE theses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    summary TEXT NULL,
    research_field VARCHAR(150) NULL,
    supervisor_id INT UNSIGNED NOT NULL,
    submission_date DATE NULL,
    academic_year VARCHAR(20) NOT NULL,
    status ENUM('En préparation', 'Soumis', 'Validé', 'À corriger', 'Autorisé à soutenir', 'Soutenu') NOT NULL DEFAULT 'En préparation',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_theses_student FOREIGN KEY (student_id) REFERENCES students(id),
    CONSTRAINT fk_theses_supervisor FOREIGN KEY (supervisor_id) REFERENCES supervisors(id)
) ENGINE=InnoDB;

CREATE TABLE jury_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    specialty VARCHAR(150) NULL,
    institution VARCHAR(150) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rooms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    campus VARCHAR(100) NULL,
    capacity INT UNSIGNED NULL,
    availability ENUM('disponible', 'indisponible') NOT NULL DEFAULT 'disponible',
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE defenses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    thesis_id INT UNSIGNED NOT NULL,
    defense_date DATE NOT NULL,
    defense_time TIME NOT NULL,
    room_id INT UNSIGNED NOT NULL,
    status ENUM('Programmée', 'Reportée', 'Réalisée', 'Annulée') NOT NULL DEFAULT 'Programmée',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_defenses_thesis FOREIGN KEY (thesis_id) REFERENCES theses(id),
    CONSTRAINT fk_defenses_room FOREIGN KEY (room_id) REFERENCES rooms(id)
) ENGINE=InnoDB;

CREATE TABLE defense_jury (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    defense_id INT UNSIGNED NOT NULL,
    jury_member_id INT UNSIGNED NOT NULL,
    role ENUM('Président', 'Examinateur', 'Rapporteur') NOT NULL,
    CONSTRAINT fk_defense_jury_defense FOREIGN KEY (defense_id) REFERENCES defenses(id) ON DELETE CASCADE,
    CONSTRAINT fk_defense_jury_member FOREIGN KEY (jury_member_id) REFERENCES jury_members(id),
    CONSTRAINT uq_defense_role UNIQUE (defense_id, role)
) ENGINE=InnoDB;

CREATE TABLE results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    defense_id INT UNSIGNED NOT NULL UNIQUE,
    final_grade DECIMAL(5,2) NOT NULL,
    mention ENUM('Passable', 'Assez bien', 'Bien', 'Très bien', 'Excellent') NOT NULL,
    decision ENUM('Admis', 'Admis avec corrections', 'Ajourné') NOT NULL,
    jury_comments TEXT NULL,
    validation_date DATE NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_results_defense FOREIGN KEY (defense_id) REFERENCES defenses(id)
) ENGINE=InnoDB;

CREATE TABLE corrections (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    thesis_id INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    due_date DATE NULL,
    status ENUM('À faire', 'En cours', 'Soumise', 'Validée') NOT NULL DEFAULT 'À faire',
    validation_date DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_corrections_thesis FOREIGN KEY (thesis_id) REFERENCES theses(id)
) ENGINE=InnoDB;
