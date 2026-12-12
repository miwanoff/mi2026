# AGENTS.md

## Workspace shape

- This is a Windows XAMPP workspace, not a single application. Workspace root: `C:\xampp\htdocs\Web3-2026\mi`.
- Top-level folders are independent PHP learning projects; root-level `*.php` files are standalone exercises. Do not introduce shared abstractions or refactor across projects unless explicitly asked.
- Browser URLs map to folders: `http://localhost/Web3-2026/mi/<project>/`. This URL is not a filesystem path. In PHP use `__DIR__` or paths relative to the current file; never build filesystem paths from the localhost URL.

## Before editing

- Work inside the target project folder. Read its local docs first, where present:
  - `TASK.md`, `PRD.md`, `Analysis.md`;
  - `AGENTS.md` / `Agents.md`, `DESIGN-SPEC.md`, `HANDOFF.md`.
- Known local instruction files: `tour1/Agents.md`, `tour2/AGENTS.md`, `countries-2026-API/AGENTS.md`. Local instructions override this root file; some require plan approval before implementation.
- `photo-album` uses `openspec/` and has its own `opencode.jsonc`. Read `TASK.md`, `PRD.md`, and `Analysis.md`, and honor the local OpenCode permissions.
- Preserve existing PHP/file structure, form field names, form methods/actions, URLs, request parameters, session/auth behavior, and data sources. Prefer minimal, focused changes over rewrites.
- Do not add frameworks, databases, package managers, build tools, or external services unless the task explicitly requires them.

## Runtime and tooling

- Primary runtime is XAMPP/Apache. There is no root build, lint, test, or package configuration.
- Do not invent `npm`, `composer`, `phpunit`, or similar commands.
- If PHP CLI is available, syntax-check changed PHP files with `php -l <file>`.
- Otherwise verify manually in the browser at the project URL and state that automated checks were unavailable.
- VS Code PHP/Xdebug configuration is in `.vscode/launch.json` (Xdebug port 9003). `.vscode/` and `.kilo/` are gitignored.

## Data, security, text

- Never read or output `.env` contents; use `.env.example` to discover required variables. Do not expose secrets or credentials.
- Where a project uses `db.php` or `db.txt`, treat it as the data source; do not replace it with invented demo data.
- Treat `references/design-reference.html` as read-only. Reuse visual design only; do not copy fictional brand names, tours, prices, contacts, or unsupported controls into live data.
- Preserve the existing UI language. The TourKit projects require Ukrainian; save source files as UTF-8 and do not corrupt Cyrillic text during edits.
- Treat `parser-cinema/simplehtmldom/` as vendored third-party code. Do not modify it unless explicitly asked.
- `.bak` files are backups; do not edit them unless requested.

## Verification

- Review diffs for accidental changes to form names/actions/methods, URLs, request parameters, auth/session checks, data sources, and encoding.
- Test the changed flow manually, including empty or invalid input where relevant.
- Do not claim tests, browser checks, or visual fidelity passed unless actually verified.
