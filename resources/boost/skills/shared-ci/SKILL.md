---
name: shared-ci
description: "How this site's CI works. Use when reading, changing, fixing or speeding up GitHub Actions, or the `setup` and `ci:check` Composer scripts."
---

# Shared CI

If a file in `.github/workflows` calls `humble-ltd/laravel-workflows/.github/workflows/laravel-ci.yml@<tag>`, this site uses the shared CI. If none does, the site has its own CI and the rest of this does not apply.

The `<tag>` in that file decides what runs. It is separate from the version of the Composer package that brings this skill, so read the workflow at that tag before relying on an option: `https://github.com/humble-ltd/laravel-workflows/blob/<tag>/.github/workflows/laravel-ci.yml`.

## What it does

One job on one machine: sets up PHP, Node and the database, runs the site's `composer setup`, then its `composer ci:check`. To change what is installed or checked, change those two scripts in the site. To see what CI will say, run `composer ci:check` locally.

It sets `DB_HOST`, `DB_USERNAME` and `DB_PASSWORD`. The connection and database name come from the site's own `.env.example` and `phpunit.xml`.

## Options

All are optional, under `with:`.

- `database`: `mysql`, `pgsql` or `sqlite` (the default)
- `create-databases`: names to create, separated by spaces
- `browser`: `true` installs Chromium for browser tests
- `php-version` and `node-version`: 8.5 and 24 by default

For Flux Pro, pass either `FLUX_USERNAME` and `FLUX_LICENSE_KEY`, or `COMPOSER_AUTH`, under `secrets:`.

## What stays in the site

Deploying, cancelling old runs (`concurrency`) and skipping draft pull requests. They go in the site's workflow file, around the job that calls this one.

## Making it faster

1. Find the slow step in a recent run. If it is the tests, look for fixed pauses in browser tests first.
2. Run the tests in parallel: add `--parallel` to the `artisan test` command behind `ci:check`. Laravel gives each process its own database. Tests that share files or rely on fixed pauses may start to fail.
3. Sharding across machines is not supported. Each machine would repeat the whole setup and use more minutes.
