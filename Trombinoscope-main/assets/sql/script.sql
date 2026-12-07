CREATE DATABASE IF NOT EXISTS Trombinoscope_LA_MANU 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE Trombinoscope_LA_MANU;

CREATE TABLE IF NOT EXISTS grades (
  id_grade int PRIMARY KEY AUTO_INCREMENT,
  level_grade varchar(50) NOT NULL,
  name_grade varchar(50) NOT NULL,
  date_start_grade date NOT NULL,
  date_end_grade date NOT NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS teachers (
  id_teacher int PRIMARY KEY AUTO_INCREMENT,
  last_name_teacher varchar(50) NOT NULL,
  first_name_teacher varchar(50) NOT NULL,
  birth_teacher date,
  description_teacher varchar(255)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS students (
  id_student int PRIMARY KEY AUTO_INCREMENT,
  last_name_student varchar(50) NOT NULL,
  first_name_student varchar(50) NOT NULL,
  birth_student date,
  description_student varchar(255) NOT NULL,
  photo_student varchar(255) NOT NULL DEFAULT 'avatar.png',
  grade int NOT NULL,
  FOREIGN KEY (grade) REFERENCES grades(id_grade)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS pictures (
  id_picture int PRIMARY KEY AUTO_INCREMENT,
  way_picture varchar(255) NOT NULL,
  school_year date,
  id_teacher int,
  id_student int,
  FOREIGN KEY (id_teacher) REFERENCES teachers(id_teacher),
  FOREIGN KEY (id_student) REFERENCES students(id_student)
) ENGINE = InnoDB;