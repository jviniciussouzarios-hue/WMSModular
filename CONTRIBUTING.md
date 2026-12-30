# Contributing / Como contribuir

Contributions are welcome. WMSModular is a Brazilian warehouse-management project; Portuguese and English discussion are both welcome.

1. Open an issue describing the logistics problem, expected behavior and reproduction steps.
2. Use a separate branch and keep each change focused.
3. Never attach real company data, credentials, tokens, internal screenshots or personal information to issues or pull requests. Use the synthetic Kardex example.
4. Install Python development dependencies and run `python -m unittest discover -s tests -v`.
5. For PHP changes, run PHP syntax checks locally and test against a dedicated disposable database. Never validate write operations in a production warehouse database.
6. Document changed behavior, test evidence, assumptions and any data migration/rollback requirements.
7. Submit a pull request and explain its value to the warehouse workflow.

Report sensitive security findings privately as described in [SECURITY.md](SECURITY.md).

No claim of formal external review is made. The project is actively seeking constructive feedback and a reproducible contribution workflow.
