# Security Policy

## Supported versions

| Version | Supported |
|---|---|
| 0.1.x | Yes |

## Reporting a vulnerability

Please report security issues privately to **you@example.com** rather than opening a public issue.

Include:

- a description of the issue and its impact,
- steps to reproduce or a proof of concept,
- affected package, Laravel and PHP versions.

You can expect an acknowledgement within a few business days and an update on remediation once the report has been triaged.

## What the package guarantees

- The submission endpoint runs behind the `web` middleware group with CSRF protection and rate limiting.
- Feedback type and attachments are validated against server-side allowlists; the client-supplied MIME type is never trusted.
- Uploaded files are stored under generated UUID paths. The original filename is never used in a path.
- Page context is an allowlist. Request payloads, form values, cookies, session contents, CSRF tokens, passwords and authenticated models are never persisted.
- All rendered values pass through Blade escaping; the package contains no unescaped output.
- The package creates no foreign keys to, and holds no references to, host application tables or classes.

## What is your responsibility

- Restricting who can reach the endpoint (add `auth` to the middleware if feedback should be authenticated).
- Choosing an appropriate storage disk and its visibility - attachments inherit whatever the configured disk does.
- Reviewing anything a listener on `FeedbackSubmitted` forwards to a third party.
