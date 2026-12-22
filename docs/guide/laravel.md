# Laravel

```bash
composer require stanislas-poisson/french-postal-code
php artisan migrate
php artisan french-postal-code:load
```

`migrate` creates the tables, `french-postal-code:load` fills them. The command can be run again at any time: it adds the new rows, updates the others and deletes nothing, so it is also how you take a new version of the data.

The models are in `StanislasPoisson\FrenchPostalCode\Laravel\Models`: `Region`, `Department`, `Commune`, `City` and `CommuneSuccession`, with their relations.

```php
use StanislasPoisson\FrenchPostalCode\Laravel\Models\City;

$city = City::query()->where('postal_code', '37200')->firstOrFail();

$city->commune->name;                        // Tours
$city->commune->department->region->name;    // Centre-Val de Loire
City::query()->current()->count();           // only the rows that are valid today
```

An application points to a postal entry with a foreign key to `french_cities`:

```php
// In a migration of your application
$table->foreignId('city_id')->constrained('french_cities');

// In your model
public function city(): BelongsTo
{
    return $this->belongsTo(City::class);
}
```

## Configuration

Many applications already own a `cities` or a `regions` table, so the tables of the package are prefixed. Both settings can be set in the environment, or in the configuration file published with `php artisan vendor:publish --tag=french-postal-code-config`:

| Setting | Environment variable | Default |
| :--- | :--- | :--- |
| `table_prefix` | `FRENCH_POSTAL_CODE_TABLE_PREFIX` | `french_` (an empty value gives `regions`, `cities`...) |
| `connection` | `FRENCH_POSTAL_CODE_CONNECTION` | the default connection |

Set them **before** running `php artisan migrate`.

## Compatibility

| | Supported |
| :--- | :--- |
| PHP | 8.4 |
| Laravel | 12 and 13 |
| Databases | Those Laravel supports, with the foreign keys enforced |
