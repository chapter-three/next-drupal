# Next.js

The Next.js module provides tools to connect a Drupal site with a Next.js
frontend. It helps with content previews, route handling, and improves the
JSON:API workflow for decoupled projects.

For more details, visit the
[project page](https://www.drupal.org/project/next).
Development happens on GitHub: https://github.com/chapter-three/next-drupal.


## Table of contents

- Requirements
- Installation
- Configuration
- Features


## Requirements

- Drupal 10 or Drupal 11
- JSON:API (core)
- [Decoupled Router](https://www.drupal.org/project/decoupled_router)
- [Pathauto](https://www.drupal.org/project/pathauto)
- [Simple OAuth](https://www.drupal.org/project/simple_oauth)
- [Subrequests](https://www.drupal.org/project/subrequests)
- A Next.js app
  (guide: https://next-drupal.org/learn/quick-start)


## Installation

Install the module with Composer:

```bash
composer require drupal/next:^2.0
```

Then enable it:

```bash
drush en next
```


## Configuration

1. Go to **Configuration → Web services → Next.js** and add a site with its
   base URL, preview URL, and preview secret.
2. On the **Entity Types** tab, choose which content types use the site.
3. On the **Settings** tab, review the draft mode and site previewer plugins.
4. Add the environment variables to your Next.js project. See
   https://next-drupal.org/docs/environment-variables.


## Features

- Preview for draft and revision content
- Automatic route resolution for Next.js pages
- JSON:API improvements for decoupled setups
- ISR (Incremental Static Regeneration) support
- Multi-site preview support
