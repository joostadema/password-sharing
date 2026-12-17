# Password Sharing Tool
This tool enables the user to share passwords and other secret information with third parties through sharing a link.

## Features
- Creating a sharable link with a password
- Viewing a shared password through opening a link
- Deleting a password after it has been viewed
- Adding an expiry date and maximum number of uses to a password link

## Requirements
PHP 8.3, Composer, Node and a modern browser.

## Installation
Clone the repository, then run from the project folder:

```bash
composer run setup
```

This installs the PHP and JavaScript dependencies, creates the `.env` file and an application key, creates the SQLite database, runs the migrations and builds the frontend.

### Running locally
```bash
composer run dev
```

Then open http://localhost:8000.

### Cleaning up expired secrets
Expired secrets are deleted daily by a scheduled task. On a server, add this cron line so Laravel's scheduler runs:

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Locally you can run `php artisan schedule:work`, or clean up once by hand with `php artisan model:prune`.

### Running the tests
```bash
php artisan test
```

## Security design
This tool uses symmetric encryption (AES-GCM with a 256-bit key), so the encryption and decryption are done with the same key. All encryption and decryption is done locally in the browser. The server never sees the plaintext or the key.

When the client has encrypted the plaintext password, the ciphertext and the IV are saved on the server. The key is placed in the fragment of the link that is shared. Browsers never send the fragment to the server, so the server never sees the key. This also means that if the database leaks, the passwords can't be decrypted.

Some other choices:
- The ID in the link is a random UUID, so links can't be guessed.
- The password is only fetched after clicking the reveal button, so link previews in chat apps don't use up a view.
- A view is counted and checked in one database query, so two people can't both get the last view at the same time.

## Choices
- The expiry date is always required, with a maximum of 30 days. This way no password stays in the database forever.
- The sender can choose unlimited views, but the expiry date still applies.
- The app stores all dates in UTC. Dates from the form are converted from Dutch time on the server.

## Limitations
- The encryption runs in JavaScript that comes from the server. If someone takes over the server, they could change that JavaScript to steal the key.
- It uses `toBase64` and `fromBase64`, which need a recent browser: Chrome/Edge 140+, Firefox 133+ or Safari 18.2+.
- A link with a wrong key only fails after the view is counted, because the key can only be checked by decrypting.
- The automated tests only cover creating, viewing and deleting secrets.
