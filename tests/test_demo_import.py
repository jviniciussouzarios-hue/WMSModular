"""Smoke tests for the synthetic workbook and the real importer's SQL output."""
import subprocess
import sys
import tempfile
import unittest
from pathlib import Path

from openpyxl import load_workbook

ROOT = Path(__file__).resolve().parents[1]


class DemoImportTest(unittest.TestCase):
    def test_generate_and_import(self):
        with tempfile.TemporaryDirectory() as tmp:
            workbook = Path(tmp) / "demo.xlsx"
            output = Path(tmp) / "demo.sql"
            subprocess.run([sys.executable, str(ROOT / "scripts/generate_demo_kardex.py"),
                            "--output", str(workbook), "--reference-date", "2026-12-01"],
                           cwd=tmp, check=True, capture_output=True, text=True)
            wb = load_workbook(workbook, read_only=True)
            try:
                rows = list(wb.active.values)
                self.assertEqual(len(rows), 14)
                self.assertEqual(len(rows[0]), 51)
                self.assertTrue(all(r[1].startswith("DEMO-") for r in rows[1:]))
            finally:
                wb.close()
            result = subprocess.run([sys.executable, str(ROOT / "importar_kardex.py"), str(workbook),
                                     "--output", str(output), "--report-date", "2026-12-01"],
                                    cwd=tmp, check=True, capture_output=True, text=True)
            sql = output.read_text(encoding="utf-8")
            self.assertIn("Produtos:          8", result.stdout)
            self.assertIn("Lotes:             12", result.stdout)
            self.assertIn("Historico mensal:  40", result.stdout)
            self.assertIn("Ignorados:         1", result.stdout)
            self.assertIn("'2026-12-01'", sql)
            self.assertIn("'2026-08-01'", sql)
            self.assertIn("'2099-12-31'", sql)
            self.assertIn("'bloqueado'", sql)
            self.assertIn("'quarentena'", sql)
            self.assertNotIn("DEMO-ZERO", sql)

    def test_generator_does_not_overwrite(self):
        with tempfile.TemporaryDirectory() as tmp:
            path = Path(tmp) / "existing.xlsx"
            path.write_bytes(b"do not overwrite")
            proc = subprocess.run([sys.executable, str(ROOT / "scripts/generate_demo_kardex.py"),
                                   "--output", str(path)], capture_output=True)
            self.assertNotEqual(proc.returncode, 0)
            self.assertEqual(path.read_bytes(), b"do not overwrite")

    def test_importer_refuses_same_input_and_output(self):
        with tempfile.TemporaryDirectory() as tmp:
            path = Path(tmp) / "existing.xlsx"
            path.write_bytes(b"preserve")
            proc = subprocess.run([sys.executable, str(ROOT / "importar_kardex.py"), str(path),
                                   "--output", str(path)], capture_output=True)
            self.assertNotEqual(proc.returncode, 0)
            self.assertEqual(path.read_bytes(), b"preserve")


if __name__ == "__main__":
    unittest.main()
