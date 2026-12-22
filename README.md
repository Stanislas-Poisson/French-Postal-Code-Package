<p align="center">
  <img src="https://raw.githubusercontent.com/Stanislas-Poisson/French-Postal-Code-Package/main/assets/banner.png" width="720" alt="French Postal Code Package: the postal codes of France as data, Laravel models and Symfony entities" />
</p>

<div align="center">

# French Postal Code

**The regions, departments, communes and postal codes of France, with one GPS point per postal code, in your own database.**

[![Packagist][badge-packagist]][packagist]
[![CI][badge-ci]][ci]
[![License: MIT][badge-license]][license]
[![PHP 8.4+][badge-php]][composer]

</div>

---

A Composer package that gives an application the French administrative areas and postal codes as **data**, **models with their relations** and a **command that loads them** into its database. It is built to work with **Laravel** (Eloquent) and **Symfony** (Doctrine), and its core needs no framework.

The data comes from the [French-Postal-Code][builder] project, which builds it from the official open sources (INSEE, La Poste, the Base Adresse Nationale) and publishes it on [data.gouv.fr][data-gouv].

## Install

```bash
composer require stanislas-poisson/french-postal-code
```

**Laravel** (12 and 13):

```bash
php artisan migrate
php artisan french-postal-code:load
```

**Symfony** (6.4, 7.4 and 8.1): register the bundle in `config/bundles.php`, then create the tables and load the data.

```php
StanislasPoisson\FrenchPostalCode\Symfony\FrenchPostalCodeBundle::class => ['all' => true],
```

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
php bin/console french-postal-code:load
```

## Documentation

The [documentation site][docs] has the full guide and the reference of every class, for each released version (selector at the top right, `next` is `main`).

| Guide | Content |
| :--- | :--- |
| [Getting started][docs-start] | Why the package, and what the data holds. |
| [Laravel][docs-laravel] | Models, foreign key, configuration, compatibility. |
| [Symfony][docs-symfony] | Entities, relation, configuration, compatibility. |
| [Without a framework][docs-core] | The reader of the dataset. |
| [Keeping a reference up to date][docs-references] | Closed cities and their replacement. |
| [Data updates and versions][docs-versions] | Where a new version comes from, and what its number says. |

## Development

```bash
make install
make test        # PHPUnit: the reader and the loader (see CONTRIBUTING.md for the adapters)
make quality     # Pint, PHPStan, Rector, PHP Insights and the tests
```

See [`CONTRIBUTING.md`][contributing], [`SECURITY.md`][security] and the [code of conduct][conduct].

## Statistics

<details>
<summary>Show the statistics</summary>

<p>
  <img src="https://raw.githubusercontent.com/Stanislas-Poisson/Stanislas-Poisson/main/assets/projects/french-postal-code-package.svg" width="420" alt="Statistics of French-Postal-Code-Package" />
  <img src="https://raw.githubusercontent.com/Stanislas-Poisson/Stanislas-Poisson/main/assets/charts/projects/french-postal-code-package/activity.svg" width="420" alt="Activity of French-Postal-Code-Package" />
  <img src="https://raw.githubusercontent.com/Stanislas-Poisson/Stanislas-Poisson/main/assets/charts/projects/french-postal-code-package/punch-card.svg" width="420" alt="Punch card of French-Postal-Code-Package" />
  <img src="https://raw.githubusercontent.com/Stanislas-Poisson/Stanislas-Poisson/main/assets/charts/projects/french-postal-code-package/releases.svg" width="420" alt="Releases of French-Postal-Code-Package" />
</p>

</details>

## Licence

[MIT][license] for the code. The data stays subject to the licences of its sources, see the [builder][builder].

[badge-packagist]: https://img.shields.io/packagist/v/stanislas-poisson/french-postal-code?style=flat-square&logo=packagist&logoColor=white&label=packagist
[badge-ci]: https://img.shields.io/github/actions/workflow/status/Stanislas-Poisson/French-Postal-Code-Package/ci.yml?branch=main&label=ci&style=flat-square&logo=githubactions&logoColor=white
[badge-license]: https://img.shields.io/badge/license-MIT-2ea44f?style=flat-square
[badge-php]: https://img.shields.io/badge/php-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white
[builder]: https://github.com/Stanislas-Poisson/French-Postal-Code
[packagist]: https://packagist.org/packages/stanislas-poisson/french-postal-code
[ci]: https://github.com/Stanislas-Poisson/French-Postal-Code-Package/actions/workflows/ci.yml
[composer]: composer.json
[conduct]: CODE_OF_CONDUCT.md
[contributing]: CONTRIBUTING.md
[data-gouv]: https://www.data.gouv.fr/datasets/regions-departements-communes-et-codes-postaux-de-france-avec-un-point-gps-par-code-postal-et-lhistorique-des-changements
[license]: LICENSE
[security]: SECURITY.md
[docs]: https://stanislas-poisson.github.io/French-Postal-Code-Package/
[docs-start]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/getting-started
[docs-laravel]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/laravel
[docs-symfony]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/symfony
[docs-core]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/without-framework
[docs-references]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/keeping-references
[docs-versions]: https://stanislas-poisson.github.io/French-Postal-Code-Package/guide/data-and-versions
