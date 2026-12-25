# DT209G Moment 2

Denna webbplats är byggd med HTML, CSS, objektorienterad PHP och MySQL-databas. Webbplatsen är en bucketlist där man kan lägga till, visa och radera saker man vill göra i livet.

## Funktioner

- Startsida med information om uppgiften och reflektioner kring PHP
- Bucketlist sida med formulär för att lägga till saker
- Validering av formulär
- Lista med alla sparade saker
- Möjlighet att radera saker
- AI sida med reflektioner kring AI verktyg
- Responsive design för mobil, tablet och desktop

## Teknik

- **HTML5** – struktur
- **CSS** – styling och responsiv design
- **PHP** – objektorienterad programmering
- **MySQL** – databas
- **mysqli** – databasanslutning

## Installation

1. Klona repot:

   ```
   git clone https://github.com/umavanmoriel/DT209G_Moment2.git
   ```

2. Placera mappen i MAMP:s `htdocs`-katalog:

   ```
   /Applications/MAMP/htdocs/DT209G_Moment2/
   ```

3. Skapa databasen `DT209G_Moment2` i phpMyAdmin.

4. Importera `sql/install.sql` i phpMyAdmin

5. Kontrollera att `config.php` har rätt databasuppgifter:
   ```php
   'host'     => 'localhost',
   'dbname'   => 'DT209G_Moment2',
   'username' => 'root',
   'password' => 'root',
   'port'     => 8889,
   ```
6. Starta MAMP (Apache + MySQL) och öppna:
   ```
   http://localhost:8888/DT209G_Moment2/
   ```

## Databas

Tabellen `bucketlist` innehåller:

| Fält          | Datatyp                          | Beskrivning              |
| ------------- | -------------------------------- | ------------------------ |
| `id`          | INT, PRIMARY KEY, AUTO_INCREMENT | Primärnyckel             |
| `name`        | VARCHAR(100)                     | Namn på saken            |
| `description` | TEXT                             | Beskrivning              |
| `priority`    | INT                              | Prioritet (1–3)          |
| `created_at`  | TIMESTAMP                        | Datum när saken skapades |

7. ER-diagram och UML diagram

- [ER-diagram](diagram/ER-diagram.png)
- [UML-klassdiagram](diagram/UML-diagram.png)

8. Publicerad webbplats

- [Länk](https://studenter.miun.se/~umva2400/DT209G_Moment2/index.php)
