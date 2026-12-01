# Contributing

> This project follows the [Zairakai Global Contributing Guide][handbook-contributing].  
> Please read it before contributing. The sections below document project-specific workflow.
> Questions and bugs: [open an issue][issues].

---

## Development Workflow

| Step | Command / Action | Description |
| :--- | :--- | :--- |
| **1. Install** | `composer install` | Install dependencies and set up git hooks. |
| **2. Branch** | `git checkout -b feature/#TICKET-name` | Create a feature branch from `develop`. |
| **3. Code** | *(your IDE)* | Implement your changes following quality standards. |
| **4. Quality** | `make quality` | Run the full quality gate. |
| **5. Test** | `make test` | Ensure all tests are passing. |
| **6. Commit** | `git commit -m "type(scope): #TICKET subject"` | Use [Conventional Commits][git-rules] format. |
| **7. Push** | `git push origin feature/#TICKET-name` | Push and open a Merge Request to `develop`. |

---

## Types of Contributions

| Type | Guidelines |
| :--- | :--- |
| **Bug Reports** | Open an [issue][issues] with minimal reproduction steps, expected vs actual behavior, PHP/Laravel/Twitch API versions. |
| **Feature Requests** | Describe the use case in an [issue][issues]. Must fit the scope (Helix API, OAuth, EventSub, TwitchUser persistence). |
| **Helix API Methods** | Add trait in `src/Services/Concerns/Has*Methods.php`. Use existing traits as reference. Add mock-based tests. |
| **OAuth / Auth** | Covers `TwitchOAuthService`, `TwitchAuthController`, and token lifecycle. All branches must be tested. |
| **DTOs** | In `src/Dto/`. Use `spatie/laravel-data`. Keep DTOs immutable and typed. |
| **ServiceProvider** | Registration, config merging, route loading only. No business logic. |

---

## Quality Targets

| Command | Tool | Description |
| :--- | :--- | :--- |
| `make quality` | All | Full static analysis and formatting gate. |
| `make phpstan` | PHPStan | PHP static analysis (Level Max). |
| `make pint` | Pint | Check code style. |
| `make pint-fix` | Pint | Fix code style automatically. |
| `make test` | PHPUnit | Run unit tests with coverage. |
| `make markdownlint` | Markdownlint | Validate Markdown documentation. |

---

## Documentation site

The site has the guides and the reference of the classes, read from the source: write the documentation where the class or the method is written, and it cannot drift from the code.

| Where | What |
| :--- | :--- |
| `docs/data/guides/*.md` | The guides, written by hand, with their own front matter. |
| The rest of `docs/` | The template of the site, published by `laravel-dev-tools` (`bash vendor/zairakai/laravel-dev-tools/scripts/setup-package.sh --publish=docs`): do not edit it here. |

- Try the site, in the PHP image: `composer install`, then `cd docs && npm install && npm run build`, and serve `docs/dist`.
- The job `pages` of the pipeline builds the site of every released version from its own tag, and of `main` as `next`. Only the latest version is indexed.
- The pages and the assets are generated and not committed.

---

[handbook-contributing]: https://gitlab.com/zairakai/handbook/-/blob/main/CONTRIBUTING.md
[git-rules]: https://gitlab.com/zairakai/handbook/-/blob/main/policies/git-rules.md
[issues]: https://gitlab.com/zairakai/php-packages/laravel-twitch/-/issues
