-- Date : 28/04/2025
-- Classe L2Info
-- Etudiant : Noa Coinon

-- mysql -h 192.168.22.48 -u ncoinon -p


DROP TABLE IF EXISTS Serie_Tag;
DROP TABLE IF EXISTS Casting;
DROP TABLE IF EXISTS Realisation;
DROP TABLE IF EXISTS Episode;
DROP TABLE IF EXISTS Saison;
DROP TABLE IF EXISTS Serie;
DROP TABLE IF EXISTS Realisateur;
DROP TABLE IF EXISTS Acteur;
DROP TABLE IF EXISTS Tag;

CREATE TABLE Tag(
  id_tag INT AUTO_INCREMENT,
  nom_tag VARCHAR(255) NOT NULL,
  CONSTRAINT pk_Tag PRIMARY KEY (id_tag)
);

CREATE TABLE Acteur (
  id_act INT AUTO_INCREMENT,
  nom_act VARCHAR(255) NOT NULL,
  photo_act VARCHAR(1000) DEFAULT NULL,
  CONSTRAINT pk_act PRIMARY KEY (id_act)
);

CREATE TABLE Realisateur (
  id_real INT AUTO_INCREMENT,
  nom_real VARCHAR(255) NOT NULL,
  photo_real VARCHAR(1000) DEFAULT 'https://fr.web.img6.acsta.net/c_310_420/commons/v9/common/empty/empty_portrait.png',
  CONSTRAINT pk_real PRIMARY KEY (id_real)
);

CREATE TABLE Serie (
  id_serie INT AUTO_INCREMENT,
  titre_serie VARCHAR(255),
  synopsis_serie VARCHAR(2000) DEFAULT 'https://fr.web.img6.acsta.net/c_310_420/commons/v9/common/empty/empty_portrait.png',
  CONSTRAINT pk_serie PRIMARY KEY (id_serie)
);

CREATE TABLE Saison (
  id_saison INT AUTO_INCREMENT,
  id_serie INT NOT NULL,
  num_saison INT NOT NULL,
  affiche_saison VARCHAR(255) DEFAULT 'https://fr.web.img6.acsta.net/c_310_420/commons/v9/common/empty/empty_portrait.png',
  CONSTRAINT pk_saison PRIMARY KEY (id_saison),
  CONSTRAINT fk_serie_saison FOREIGN KEY (id_serie) REFERENCES Serie(id_serie)
);

CREATE TABLE Episode (
  id_ep INT AUTO_INCREMENT,
  id_saison INT NOT NULL,
  num_ep INT NOT NULL,
  titre_ep VARCHAR(255) NOT NULL,
  synopsis_ep VARCHAR(2000) NOT NULL,
  duree INT NOT NULL,
  CONSTRAINT pk_ep PRIMARY KEY (id_ep),
  CONSTRAINT fk_saison_episode FOREIGN KEY (id_saison) REFERENCES Saison(id_saison)
);

CREATE TABLE Realisation (
  id_ep INT,
  id_real INT,
  CONSTRAINT pk_realisation PRIMARY KEY (id_ep, id_real),
  CONSTRAINT fk_real_ep FOREIGN KEY (id_ep) REFERENCES Episode(id_ep),
  CONSTRAINT fk_ep_real FOREIGN KEY (id_real) REFERENCES Realisateur(id_real)
);

CREATE TABLE Casting (
  id_saison INT,
  id_act INT,
  CONSTRAINT pk_saison_acteur PRIMARY KEY (id_saison, id_act),
  CONSTRAINT fk_saison_acteur FOREIGN KEY (id_act) REFERENCES Acteur(id_act),
  CONSTRAINT fk_acteur_saison FOREIGN KEY (id_saison) REFERENCES Saison(id_saison)
);

CREATE TABLE Serie_Tag (
  id_serie INT,
  id_tag INT,
  CONSTRAINT pk_serie_tag PRIMARY KEY (id_serie, id_tag),
  CONSTRAINT fk_tag_serie FOREIGN KEY (id_serie) REFERENCES Serie(id_serie),
  CONSTRAINT fk_serie_tag FOREIGN KEY (id_tag) REFERENCES Tag(id_tag)
);

