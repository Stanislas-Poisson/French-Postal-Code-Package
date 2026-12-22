# Symfony

```bash
composer require stanislas-poisson/french-postal-code
```

Register the bundle in `config/bundles.php`:

```php
StanislasPoisson\FrenchPostalCode\Symfony\FrenchPostalCodeBundle::class => ['all' => true],
```

Create the tables with your usual Doctrine tooling, then load the data:

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
php bin/console french-postal-code:load
```

The entities are mapped for you, so the migration your application generates contains the five tables, with their foreign keys. `french-postal-code:load` can be run again at any time: it adds the new rows, updates the others and deletes nothing, so it is also how you take a new version of the data.

The entities are in `StanislasPoisson\FrenchPostalCode\Symfony\Entity`: `Region`, `Department`, `Commune`, `City` and `CommuneSuccession`, with their relations and read-only accessors. The repositories add `current()`, a query builder on the rows that are valid today.

```php
use StanislasPoisson\FrenchPostalCode\Symfony\Entity\City;

$city = $entityManager->getRepository(City::class)->findOneBy(['postalCode' => '37200']);

$city->getCommune()->getName();                                // Tours
$city->getCommune()->getDepartment()?->getRegion()?->getName(); // Centre-Val de Loire
```

An application points to a postal entry with a relation to `City`:

```php
#[ORM\ManyToOne(targetEntity: City::class)]
#[ORM\JoinColumn(nullable: false)]
private City $city;
```

## Configuration

```yaml
# config/packages/french_postal_code.yaml
french_postal_code:
    table_prefix: french_   # an empty value gives "regions", "cities"...
```

Many applications already own a `cities` or a `regions` table, so the tables of the package are prefixed. Set it **before** generating the migration. The entities live in the **default entity manager**, on its connection.

## Compatibility

| | Supported |
| :--- | :--- |
| PHP | 8.4 |
| Symfony | 6.4, 7.4 and 8.1 |
| Doctrine | ORM 3 with DBAL 4, and DoctrineBundle 2 (Symfony 6.4 and 7) or 3 (Symfony 8) |
| Databases | MySQL, MariaDB, PostgreSQL and SQLite |
