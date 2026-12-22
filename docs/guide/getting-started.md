# Getting started

A Composer package that gives an application the French administrative areas and postal codes as **data**, **models with their relations** and a **command that loads them** into its database. It is built to work with **Laravel** (Eloquent) and **Symfony** (Doctrine), and its core needs no framework.

The data comes from the [French-Postal-Code](https://github.com/Stanislas-Poisson/French-Postal-Code) project, which builds it from the official open sources (INSEE, La Poste, the Base Adresse Nationale) and publishes it on [data.gouv.fr](https://www.data.gouv.fr/datasets/regions-departements-communes-et-codes-postaux-de-france-avec-un-point-gps-par-code-postal-et-lhistorique-des-changements).

## Install

```bash
composer require stanislas-poisson/french-postal-code
```

Then follow the guide of [Laravel](./laravel) or [Symfony](./symfony), or [read the data without a framework](./without-framework).

## Why a package

An application that stores addresses wants to point each one to a stable postal entry, such as "37200 Tours", with a foreign key. This package keeps the **original identifiers** of the dataset when it loads the rows, and never deletes a row: a closed row has a `valid_to` date, and a replaced city points to its successor. The foreign keys of your application therefore stay valid from one version to the next.

## What the data holds

| Table | Content |
| :--- | :--- |
| `regions` | The regions. |
| `departments` | The departments and the overseas collectivities. |
| `communes` | The communes and the municipal arrondissements, closed ones included. |
| `cities` | **One row per commune and per postal code**, with its GPS point. The table to reference by a foreign key. |
| `commune_successions` | For an old INSEE code, the code that follows it, the kind of change and its date. |

Every table has `valid_from` and `valid_to` columns. The files are in [`data/`](https://github.com/Stanislas-Poisson/French-Postal-Code-Package/tree/main/data), described by a `manifest.json` and by a [Table Schema](https://github.com/Stanislas-Poisson/French-Postal-Code-Package/tree/main/schemas) per file.
