# Contributing

This project is licensed under GPL-3.0-or-later (see `LICENSE`). By
submitting a contribution, you agree it's licensed under the same terms.

## Local setup

```bash
composer install
```

No Docker, no real network calls — tests run against Orchestra Testbench,
see [Testing](README.md#testing) in the README.

## Before opening a merge request

```bash
composer check   # rector + pint + phpstan + pest
```

Runs, in order: Rector, Pint, PHPStan/Larastan, Pest. All of it must pass —
the same gate runs in GitLab CI (`.gitlab-ci.yml`).

## Code style

Class/method/variable names should make the code self-explanatory. Avoid
comments that restate what the code does; a comment is only warranted when
it captures something the code itself can't — a non-obvious workaround, a
constraint from an external API, or the reason a particular approach was
chosen over the obvious one.

## Commits

[Conventional Commits](https://www.conventionalcommits.org/), header only —
no body, no bullet points.

```
feat: add Ukrainian to the Language enum
fix: retry on a 429 from the GTX endpoint
```

## Releases

The version lives in `composer.json`. Bump it, record the change under a new
heading in `CHANGELOG.md`, and merge to `main` — CI tags the new version and
publishes it to the GitLab Composer registry on its own; there's nothing to
tag or push by hand.
