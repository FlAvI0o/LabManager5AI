CREATE DATABASE OfficinaMeccanica;
USE OfficinaMeccanica;

CREATE TABLE Meccanico (
id_meccanico INT NOT NULL AUTO_INCREMENT,
nome VARCHAR(50) NOT NULL,
PRIMARY KEY (id_meccanico)
);


CREATE TABLE Cliente (
id_cliente INT NOT NULL AUTO_INCREMENT,
nome VARCHAR(50) NOT NULL,
telefono VARCHAR(20),
PRIMARY KEY (id_cliente)
);


CREATE TABLE Veicolo (
targa VARCHAR(10) NOT NULL,
marca VARCHAR(50),
id_cliente INT,
PRIMARY KEY (targa),
FOREIGN KEY (id_cliente) REFERENCES Cliente(id_cliente)
);


CREATE TABLE Intervento (
id_intervento INT NOT NULL AUTO_INCREMENT,
data DATE,
id_meccanico INT,
targa VARCHAR(10),
PRIMARY KEY (id_intervento),
FOREIGN KEY (id_meccanico) REFERENCES Meccanico(id_meccanico),
FOREIGN KEY (targa) REFERENCES Veicolo(targa)
);


CREATE TABLE Ricambio (
id_ricambio INT NOT NULL AUTO_INCREMENT,
tipo VARCHAR(50),
fornitore VARCHAR(50),
PRIMARY KEY (id_ricambio)
);


CREATE TABLE Intervento_Ricambio (
id_intervento INT NOT NULL,
id_ricambio INT NOT NULL,
PRIMARY KEY (id_intervento, id_ricambio),
FOREIGN KEY (id_intervento) REFERENCES Intervento(id_intervento),
FOREIGN KEY (id_ricambio) REFERENCES Ricambio(id_ricambio)
);


CREATE TABLE Fattura (
id_fattura INT NOT NULL AUTO_INCREMENT,
data DATE,
importo DECIMAL(10,2),
id_intervento INT UNIQUE,
PRIMARY KEY (id_fattura),
FOREIGN KEY (id_intervento) REFERENCES Intervento(id_intervento)
);

INSERT INTO Meccanico (nome) VALUES
('Mario Rossi'),
('Luca Bianchi'),
('Giuseppe Verdi');

INSERT INTO Cliente (nome, telefono) VALUES
('Anna Neri', '3331234567'),
('Paolo Gialli', '3479876543'),
('Sara Blu', '3205551122');

INSERT INTO Veicolo (targa, marca, id_cliente) VALUES
('AB123CD', 'Fiat', 1),
('EF456GH', 'Volkswagen', 2),
('IJ789KL', 'Toyota', 3);

INSERT INTO Intervento (data, id_meccanico, targa) VALUES
('2026-04-10', 1, 'AB123CD'),
('2026-04-12', 2, 'EF456GH'),
('2026-04-15', 3, 'IJ789KL');

INSERT INTO Ricambio (tipo, fornitore) VALUES
('Filtro olio', 'Bosch'),
('Pastiglie freno', 'Brembo'),
('Batteria', 'Varta');

INSERT INTO Intervento_Ricambio (id_intervento, id_ricambio) VALUES
(1, 1),
(1, 2),
(2, 2),
(3, 3);

INSERT INTO Fattura (data, importo, id_intervento) VALUES
('2026-04-10', 120.50, 1),
('2026-04-12', 200.00, 2),
('2026-04-15', 150.75, 3);

-- 1. Aggiunta campi per il Login e Autenticazione
ALTER TABLE Cliente 
ADD COLUMN email VARCHAR(100) UNIQUE, 
ADD COLUMN password VARCHAR(255);

ALTER TABLE Meccanico 
ADD COLUMN email VARCHAR(100) UNIQUE, 
ADD COLUMN password VARCHAR(255), 
ADD COLUMN ruolo ENUM('admin', 'meccanico') DEFAULT 'meccanico';

-- 2. Aggiornamento Interventi (Date, Stato, Descrizione)
ALTER TABLE Intervento 
ADD COLUMN data_chiusura DATE DEFAULT NULL,
ADD COLUMN descrizione_problema TEXT,
ADD COLUMN stato ENUM('in attesa', 'in lavorazione', 'completato') DEFAULT 'in attesa';

-- 3. Aggiornamento Magazzino (Quantità e Prezzi)
ALTER TABLE Ricambio 
ADD COLUMN quantita_magazzino INT DEFAULT 0,
ADD COLUMN prezzo_unitario DECIMAL(10,2) DEFAULT 0.00;

-- 4. Aggiornamento Tabella Ponte (Quantità usata e prezzo bloccato)
ALTER TABLE Intervento_Ricambio 
ADD COLUMN quantita INT DEFAULT 1,
ADD COLUMN prezzo_applicato DECIMAL(10,2); -- Salva il prezzo al momento dell'intervento
