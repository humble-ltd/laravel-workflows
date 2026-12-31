# Laravel workflows

The CI steps shared by our Laravel sites. Each site keeps its own secrets and calls a tagged version.

The site needs two Composer scripts: `setup`, which installs and builds it, and `ci:check`, which runs its formatting, analysis and tests.

```yaml
name: tests

on:
  push:
    branches:
      - main
  pull_request:

permissions:
  contents: read

jobs:
  ci:
    uses: humble-ltd/laravel-workflows/.github/workflows/laravel-ci.yml@v1
    with:
      database: mysql
      create-databases: example example_testing
      browser: true
    secrets:
      FLUX_USERNAME: ${{ secrets.FLUX_USERNAME }}
      FLUX_LICENSE_KEY: ${{ secrets.FLUX_LICENSE_KEY }}
```

A site that already has a `COMPOSER_AUTH` secret can pass that instead of the two Flux ones.

Every input is optional. They are listed at the top of [laravel-ci.yml](.github/workflows/laravel-ci.yml).

To change it, open a pull request; the self-test runs the workflow with each database. Then tag a new version and move the sites to it, one first.
