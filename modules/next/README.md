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
- A Next.js app (guide: https://next-drupal.org/docs/quick-start)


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

1. Go to **Configuration → Web services → Next.js settings**.  
2. Add the frontend URL, preview secret, and preview route.  
3. In your Next.js project, add:

```
NEXT_PUBLIC_DRUPAL_BASE_URL=https://example.com
DRUPAL_PREVIEW_SECRET=your-secret
```

4. Set up preview handling in your Next.js app using the guide above.


## Features

- Preview for draft and revision content  
- Automatic route resolution for Next.js pages  
- JSON:API improvements for decoupled setups
- ISR (Incremental Static Regeneration) support  
- Multi-site preview support  
