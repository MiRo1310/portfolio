# Portfolio-Shop (Symfony/PHP)

Details zu Ziel und Architektur siehe [KONZEPT.md](KONZEPT.md), Aufgaben-Fortschritt siehe [TODO.md](TODO.md).

## Setup

```
composer install
```

`.env.local` anlegen (git-ignored) mit der DB-Verbindung:
```
DATABASE_URL="mysql://USER:PASSWORT@HOST:PORT/DATENBANKNAME?serverVersion=8.0.32&charset=utf8mb4"
```

Datenbank anlegen:
```
php bin/console doctrine:database:create
```

## Entities & Migrations

Neue Entity per Wizard erzeugen:
```
php bin/console make:entity
```

Migration aus den aktuellen Entity-Mappings generieren:
```
php bin/console make:migration
```

Migration ausführen:
```
php bin/console doctrine:migrations:migrate
```

Migrations-Status anzeigen:
```
php bin/console doctrine:migrations:status
```

Mapping gegen die DB validieren (rein lesend, ändert nichts):
```
php bin/console doctrine:schema:validate
```

## Tests

Alle Tests ausführen:
```
php bin/phpunit
```

Einzelne Testdatei ausführen:
```
php bin/phpunit phpUnit/ValueObject/MoneyTest.php
```

## Sonstiges

Paket hinzufügen:
```
composer require <paket>
```

Dev-Paket hinzufügen (z. B. Testing-Tools):
```
composer require --dev <paket>
```

Cache leeren (z. B. nach Config-Änderungen):
```
php bin/console cache:clear
```
