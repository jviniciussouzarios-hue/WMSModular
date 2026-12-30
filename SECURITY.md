# Security policy / Política de segurança

WMSModular is an evolving warehouse-management project. Do not assume that it has undergone a formal security audit or is ready for unattended production use.

## Reporting

Do not publish credentials, exploitation details or real operational data in public issues. Contact the maintainer privately through the contact information available on their [GitHub profile](https://github.com/jviniciussouzarios-hue), or use GitHub's private vulnerability reporting if it is enabled.

## Deployment checklist

- Create a dedicated database user and restrict database access.
- Keep .env outside public access and do not commit it.
- Set a unique application secret; use HTTPS in production and verify the web-server rules are active.
- Initialize the reserved administrator with `php scripts/create_admin.php` on a fresh installation. On an existing system, rotate it deliberately with `php scripts/create_admin.php --rotate` if appropriate; store the generated password securely.
- Existing active administrator accounts are not overwritten by migrations.
- The repository historically contained exposed example credentials. Removing them from the current source does not remove Git history. Treat them as compromised, rotate any affected credentials, review deployments and consider separately coordinating history cleanup.
- Use fictional data for public demonstrations, avoid exposing raw spreadsheets or generated SQL through HTTP, and review data rights before redistributing datasets.
- Verify backups, rollback, role permissions and FEFO transaction integrity before deployment.

The latest changes introduce baseline hardening and smoke tests; they are not a comprehensive penetration test or a production security certification.
