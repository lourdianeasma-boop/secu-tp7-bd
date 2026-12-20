-- TP7 - script SQL des exos 4, 6 et 10
-- pour l'exécuter : mysql -u root < db_persons.sql

-- exo 4 : on crée la base (slide 33)
CREATE DATABASE IF NOT EXISTS db_persons;

-- exo 6 : on choisit la base puis on crée la table (slides 34 et 40)
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id     INT PRIMARY KEY,   -- clé primaire (slides 20 à 22)
    nom    VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- exo 10 : on insère quelques lignes pour que le tableau ne soit pas vide (slide 44)
-- (INSERT IGNORE pour ne pas avoir d'erreur si on lance le script deux fois)
INSERT IGNORE INTO person VALUES (1, 'JOHN',   'DOE',     15);
INSERT IGNORE INTO person VALUES (2, 'BOB',    'CARLTON', 9);
INSERT IGNORE INTO person VALUES (3, 'RAYANE', 'SMITH',   13);
INSERT IGNORE INTO person VALUES (4, 'ROSIE',  'WOOD',    14);

-- exo 10 : lecture, modification, suppression (à tester dans le client SQL)
-- SELECT * FROM person;                       -- toutes les colonnes
-- SELECT nom, prenom FROM person;             -- 2 colonnes
-- UPDATE person SET points = 18 WHERE id = 1; -- modifier
-- DELETE FROM person WHERE id = 2;            -- supprimer
