---
title: Releasing
summary: How a change, here or in Codebook, reaches the people who use it.
kind: reference
---

1. `composer quality`.
2. For a new version of Codebook: `composer update atendwa/codebook`, and commit `composer.lock`. Without it, Docker builds the old one.
3. Try it as a new person would: clone it into an empty folder, write `PROJECTS` in `.env`, and run `docker compose up -d` with another `PORT`.
4. Give the version and its date a heading in `CHANGELOG.md`, and merge that into `develop`.
5. Merge `develop` into `main`. `release.yml` makes the tag and the release, and Packagist reads the tag by itself.

While Codebook is below 1.0, `^0.2` in `composer.json` means "0.2 only". A new middle number has to be written there by hand.

## Try an unreleased Codebook

The README shows a `compose.override.yaml` that puts your own copy of Codebook into the container. It must hold a fresh `build/`: run `npm test` in Codebook first.

## Undo

Nothing here changes a project, and the pages can be made again. So going back is `git checkout` of the earlier tag, and `docker compose up -d --build`.
