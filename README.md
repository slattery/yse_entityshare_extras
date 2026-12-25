# YSE Entity Share Extras

## Introduction

This module lets filtered JSON:API requests, such as those Entity Share makes,
list unpublished content for users who may view it.

Drupal core's *View any unpublished content* permission lets a user open
unpublished content, but core still leaves other people's unpublished content
out of JSON:API lists that use a filter. With this module, those lists include
it for users who have the permission.

- Only content items (nodes) are affected, not media, taxonomy terms or other
  types.
- Users also need *View published content*. Without it they get nothing.
- Users without *View any unpublished content* see no change.

## Requirements

- Drupal 11.5 or later, with the core JSON:API module
- PHP 8.3 or later
- [Entity Share](https://www.drupal.org/project/entity_share) 3

The core Content Moderation module provides the *View any unpublished content*
permission. The module installs without it, but then has no effect unless
another module provides that permission.

Sites on Drupal 10 should stay on version 0.1.0.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/yse_entityshare_extras:^3.0
drush pm:install yse_entityshare_extras
```

### Upgrading from 0.1.0

JSON:API is now a declared dependency. Check that it is installed before you
update; the module never had any effect without it.

## Configuration

There are no settings. On the site that shares the content:

1. Install Content Moderation.
2. Go to *People > Permissions*.
3. Give the role of the account that the client signs in with *View published
   content* and *View any unpublished content*.

That role can then view all unpublished content on the site, not only what you
share. Don't give the permission to anonymous users.

With the core Help module installed, these steps are also at
`/admin/help/topic/yse_entityshare_extras.sharing_unpublished`.

## Maintainers

- [slattery](https://github.com/slattery)
