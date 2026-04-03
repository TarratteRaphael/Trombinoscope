CREATE DATABASE IF NOT EXISTS `Trombinoscope_LA_MANU` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `Trombinoscope_LA_MANU`

CREATE TABLE IF NOT EXISTS `grades` (

`id_grade` int PRIMARY KEY, 
`level_grade` varchar(50) NOT NULL,
`name_classe` varchar(50) NOT NULL,
`date_start_grade`date NOT NULL,
`date_end_grade` date NOT NULL

) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `students` (

`id_student` int PRIMARY KEY
`last_name_student` varchar(50) NOT NULL,
`first_name_student` varchar(50) NOT NULL,
`birth_student` date NOT NULL,
`description_student` varchar(50) NOT NULL,

) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `teachers` (

`id_teacher` int PRIMARY KEY
`last_name_teacher` varchar(50) NOT NULL,
`first_name_teacher` varchar(50) NOT NULL,
`birth_teacher` date NOT NULL,
`description_teacher` varchar(50) NOT NULL,
`birth_teacher`date NOT NULL,


) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `pictures` (

`id_picture` int PRIMARY KEY,
`way_picture` varchar(50) NOT NULL,
`school_year` date NOT NULL



) ENGINE = InnoDB;
