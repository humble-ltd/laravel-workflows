# Laravel workflows

The CI steps shared by our Laravel sites. Each site keeps its own secrets and calls a tagged version.

What it does, its options and how to make it faster are in [the shared-ci skill](resources/boost/skills/shared-ci/SKILL.md). That is the only copy: Laravel Boost installs it in each site.

## Calling it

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
    uses: humble-ltd/laravel-workflows/.github/workflows/laravel-ci.yml@v1.1
    with:
      database: mysql
      create-databases: example example_testing
      browser: true
    secrets:
      FLUX_USERNAME: ${{ secrets.FLUX_USERNAME }}
      FLUX_LICENSE_KEY: ${{ secrets.FLUX_LICENSE_KEY }}
```

## Adding the skill to a site

1. In `composer.json`, add this to `repositories`:

   ```json
   "laravel-workflows": {
       "type": "vcs",
       "url": "https://github.com/humble-ltd/laravel-workflows"
   }
   ```

2. Run `composer require --dev humble-ltd/laravel-workflows:^1.2`.
3. Add `"packages": ["humble-ltd/laravel-workflows"]` to `boost.json`.
4. Run `php artisan boost:update` and commit what it changes.

## Changing it

Open a pull request, updating the skill if an option changes. The self-test runs the workflow with each database. Then tag a new version and move the sites to it, one first.
