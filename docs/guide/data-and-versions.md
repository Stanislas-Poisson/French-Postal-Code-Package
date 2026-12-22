# Data updates and versions

## Updating the data

The files of `data/` are never edited by hand. They are the package archive of a release of the builder:

```bash
make data                  # the latest release
make data VERSION=4.0.0    # a given release
```

A workflow (`Update data`) does it for you: the builder starts it when its release is published, and it also
runs every Monday and by hand from the Actions tab. When the latest release of the builder changes `data/`, it
opens a pull request with the new figures, which is merged when the CI passes. The workflow `Release data` then
brings `develop` to `main` and tags the next version (see [Versions](#versions)), which publishes the release. It stops, and says why, when the layout of the files changed: that is a
major release, tagged by hand. The same thing runs locally with `scripts/propose-data-update.sh --dry-run`.

The archive is checked against the `SHA256SUMS` file of the release before anything is replaced.

## Versions

The version of the package follows [SemVer](https://semver.org/), and a data update follows the release of the builder it comes from (the manifest holds it as `builder_release`, and `Dataset::release()` returns it):

- **Z** (4.2.0 to 4.2.1): only the points of the BAN changed (`latitude`, `longitude`, `address_count` of the cities), or a fix of the code. The builder publishes it on Monday, at most once a week.
- **Y** (4.2.1 to 4.3.0): anything else changed in the data of the builder (a row added or removed, another column modified). The builder publishes it at once. Z goes back to 0.
- **X** (4.3.0 to 5.0.0): the layout of the files changed. Reviewed and tagged by hand.

The first release is `4.0.0`, to follow the dataset it holds. The versions of the package and of the builder are not the same number: a fix of the code is a patch of the package only.
