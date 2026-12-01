-- Atlas konfliktů – databáze (MySQL / MariaDB)
CREATE TABLE IF NOT EXISTS visits_daily (
  day  DATE PRIMARY KEY,
  hits INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- jednodenní anonymní otisky (bez IP), mažou se automaticky
CREATE TABLE IF NOT EXISTS visit_seen (
  hash CHAR(64) PRIMARY KEY,
  day  DATE NOT NULL,
  KEY (day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- historie týdenních statistik z ACLED
CREATE TABLE IF NOT EXISTS acled_stats (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  conflict_id VARCHAR(40) NOT NULL,
  date_from   DATE NOT NULL,
  date_to     DATE NOT NULL,
  events      INT UNSIGNED NOT NULL,
  fatalities  INT UNSIGNED NOT NULL,
  fetched_at  DATETIME NOT NULL,
  KEY (conflict_id, fetched_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
