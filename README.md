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

## Lokal starten

Symfony-CLI ist hier nicht installiert, daher PHP's eingebauter Webserver:
```
php -S localhost:8000 -t public
```
Danach im Browser z. B. `http://localhost:8000/products` aufrufen.

**Wichtig bei Attribut-Routing:** Ein `#[Route(...)]` auf der **Klasse** registriert für sich allein noch keine erreichbare Route — es dient nur als Präfix/Default für Routen auf einzelnen **Methoden**. Ohne zusätzliches `#[Route(...)]` direkt über der Controller-Methode bleibt die Seite ein 404, selbst wenn der Server läuft. Mit `php bin/console debug:router` prüfen, ob eine Route tatsächlich registriert wurde.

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

## Fixtures / Testdaten

Bundle (bereits installiert): `doctrine/doctrine-fixtures-bundle`, erzeugt `src/DataFixtures/ProductFixtures.php`.

Für generische Testdaten (Preis, Lagerbestand, Text) zusätzlich `fakerphp/faker` (dev-only):
```
composer require --dev fakerphp/faker
```
```php
$faker = \Faker\Factory::create('de_DE');
```

Fixtures laden (**Achtung:** fragt standardmäßig, ob die DB vorher komplett geleert werden soll):
```
php bin/console doctrine:fixtures:load
```

Daten ergänzen statt DB zu leeren:
```
php bin/console doctrine:fixtures:load --append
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
