# Millionaire Quiz

Millionaire is a full-stack quiz game inspired by the familiar escalating-prize format. Players create an account, start a randomized game from an administrator-managed question bank, answer up to 15 questions, and review their result and answer history.

This is Narek Vardzelyan's original 2016 CakePHP project, completed as a portfolio application while deliberately preserving its original CakePHP 3.2/PHP-era architecture. It is not a replacement application or a framework rewrite.

## Project history and authorship

Narek built the original domain and application across seven authored commits between April 6 and April 22, 2016. That work includes users, authentication and registration confirmation, games and ownership, question CRUD, dynamically managed answer choices, correct-answer selection, navigation/UI work, and the `GameQuestion` model.

The later completion pass keeps that code and design in place, fixes essential security and correctness issues, and finishes the playable game loop. Current tooling and AI assistance were used under Narek's direction for auditing, testing, documentation, and completion work. The Git history remains the primary evidence of the original implementation.

## Current features

- Registration, login, POST-only logout, and CakePHP password hashing
- Automatic creation of the first registered user as an administrator
- Administrator-only user and question-bank management
- Two to four dynamically managed answer choices per question
- A validated, one-based correct-answer selection
- Player-owned games and private game history
- Random assignment of up to 15 available questions when a game starts
- Persisted question order, submitted answers, correctness, score, and completion state
- Immediate progression after correct answers and game completion after an incorrect answer
- A 15-step prize ladder ending at $1,000,000
- Result pages with an answer-by-answer review
- CSRF protection, restricted entity mass assignment, and stricter model validation
- Responsive game, history, registration, and administration views

## Intentionally legacy stack

The framework version is intentionally unchanged so the repository continues to demonstrate the code Narek wrote in its original technical context.

- PHP `>=5.5.9` (use a compatible, isolated legacy runtime)
- CakePHP `3.2.x` (lock file currently resolves `3.2.6`)
- MySQL with PDO MySQL
- Composer
- PHP extensions: `intl`, `mbstring`, and `pdo_mysql`
- jQuery and the CakePHP 3 application skeleton's Foundation-based styles

CakePHP 3.2 and its supported PHP runtimes are obsolete. Do not expose this application directly to the public internet or use it for sensitive data. A portfolio deployment should be isolated, contain demo-only data, run behind a maintained TLS/reverse-proxy layer, and receive a deployment-specific security review.

## Setup

### Recommended: isolated local demo

Docker is the most reproducible way to run the unchanged PHP/CakePHP generation. The included Compose configuration binds the app and database to loopback only. MySQL is initialized on the first run and then reused through a named Docker volume.

Copy `.env.example` to `.env`, then replace all three placeholder values with non-reused local values:

```text
SECURITY_SALT
DB_PASSWORD
MYSQL_ROOT_PASSWORD
```

`DB_PORT` defaults to `3306`. If a password contains a literal `$`, either wrap the entire value in single quotes or write the character as `$$`; otherwise Docker Compose treats it as variable interpolation.

Then build and start the local demo:

```bash
docker compose up --build
```

Open `http://127.0.0.1:8765`. Register the first account, which becomes the administrator, and use **Question Bank** to add demo questions.

The named `millionaire_database` volume retains local demo data. The container definition is not a production-hardening claim: it intentionally contains obsolete software and must remain local/private.

To inspect the database with a host application such as DBeaver, use the MySQL driver with host `127.0.0.1`, the configured `DB_PORT`, database `millionaire_db`, username `millionaire`, and the `DB_PASSWORD` value. The application account is preferred over `root` for ordinary inspection.

Changing either password in `.env` does not change accounts already stored in the named volume. For a genuinely empty local database, run `docker compose down --volumes` before starting Compose again. This permanently deletes all data in the local demo database.

### Manual legacy runtime

#### 1. Restore dependencies

Use the committed `composer.lock` with a Composer/PHP combination that can install these legacy packages:

```bash
composer install
```

Do not run an unconstrained dependency update: this project intentionally keeps its original framework generation.

#### 2. Configure secrets and database access

The application accepts environment variables that override local CakePHP configuration:

```text
SECURITY_SALT
DB_HOST
DB_USERNAME
DB_PASSWORD
DB_DATABASE
DB_TEST_HOST
DB_TEST_USERNAME
DB_TEST_PASSWORD
DB_TEST_DATABASE
```

Create a unique, high-entropy `SECURITY_SALT`. Never commit credentials or reuse the historical local database password. That historical credential must be considered exposed and rotated anywhere it was used.

`config/app.php` is intentionally Git-ignored for local configuration. `config/app.default.php` contains safe defaults and environment-variable support.

#### 3. Create or update the database

For a new MySQL database, import:

```text
config/schema/tables.sql
```

For an existing copy of the 2016 database, back it up first and run the gameplay migration:

```bash
bin/cake migrations migrate
```

The migration preserves historical games but marks those records as `abandoned`, because the old implementation did not persist enough state to resume them safely.

#### 4. Run locally

```bash
bin/cake server
```

Register the first account to create the administrator, then add at least one valid question through **Question Bank**. New games randomly use up to 15 questions; a smaller question bank produces a shorter game.

## Tests

Configure a separate disposable test database through the `DB_TEST_*` environment variables. With a PHPUnit version compatible with this CakePHP/PHP generation available, run:

```bash
vendor/bin/phpunit
```

The focused test suite covers model associations and validation, ownership-filtered game history, authentication gates, administrator authorization, and prevention of password-hash rendering in user pages.

## Gameplay rules

1. The administrator maintains the question bank.
2. A player names and starts a game.
3. The server snapshots a random order of up to 15 questions into `game_questions`.
4. A correct answer advances the player and increases the score.
5. An incorrect answer ends the game.
6. Answering every assigned question wins the game.
7. The result page records the final status, prize, and answer history.

## Security notes

The completion pass addresses the most visible application-level defects: player ownership checks, administrator-only CRUD, CSRF protection, POST-only destructive actions, mass-assignment restrictions, password-hash exposure in templates, answer validation, and environment-based secret overrides.

This does not make an unsupported framework safe for general production use. Remaining deployment risks include the obsolete runtime/framework and bundled legacy frontend dependencies. Use demo accounts and non-sensitive data only.

## Portfolio scope

The completed MVP emphasizes a coherent full-stack flow over feature quantity. Good follow-up additions, if needed after the MVP is demonstrated, are categories and difficulty levels, lifelines, timed questions, seeded demo data, and an anonymized leaderboard. Multiplayer and real-time features are intentionally outside the current scope.

## Repository

[github.com/narekcat/millionaire](https://github.com/narekcat/millionaire)
