## Summary

<!-- Briefly describe what this pull request changes and why. -->

## Type of Change

- [ ] Bug fix
- [ ] New feature
- [ ] Security fix / hardening
- [ ] Refactor / maintenance
- [ ] Documentation / community standards
- [ ] CI/CD / dependencies

## Checklist

- [ ] Changes follow existing FrameX architecture and coding conventions.
- [ ] Tenant isolation (`team_id` scoping) and server-side authorization are preserved for any workspace-scoped changes.
- [ ] No secrets, `.env` files, API tokens, or credentials are included.
- [ ] Tests have been added or updated for behavior/security changes.
- [ ] Documentation (`README.md`, `resources/docs/`, etc.) has been updated if needed.

## Verification

<!-- List the exact commands you ran and their results. -->

- [ ] `composer validate --strict`
- [ ] `composer lint:check`
- [ ] `composer types:check`
- [ ] `php artisan test`
- [ ] `npm run types:check`
- [ ] `npm run check`
- [ ] `npm run build`

## Related Issues

<!-- e.g., Closes #123 -->
