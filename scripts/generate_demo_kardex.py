#!/usr/bin/env python3
"""Generate a fictional Kardex workbook compatible with importar_kardex.py."""
import argparse
from datetime import date, timedelta
from pathlib import Path

from openpyxl import Workbook

HEADERS = {
    0: "Filial", 1: "Produto", 2: "Armazem", 3: "Saldo Atual",
    4: "Sld.Atu.", 5: "C Unitario", 6: "Sld.Atu.2a M", 7: "Cus.Uni.2a M",
    8: "Sld.Atu.3a M", 9: "Cus.Uni.3a M", 10: "Sld.Atu.4a M",
    11: "Cus.Uni.4a M", 12: "Sld.Atu.5a M", 13: "Cus.Uni.5a M",
    14: "Empenho", 16: "DT.Ult.Saida", 17: "Qtd. Reserva",
    18: "Endereco", 29: "Status Sld", 35: "Tipo Armazem",
    46: "Ident.Export", 47: "Tp.Bloqueio", 50: "Dt Movimento",
}

# These invented identifiers, balances and prices are unrelated to the real workbook.
RECORDS = [
    ("DEMO-001", "Alimentos", 120, 12.50, "liberado", 5, 4),
    ("DEMO-002", "Alimentos", 85, 23.90, "liberado", 8, 2),
    ("DEMO-003", "Embalagens", 450, 1.85, "liberado", 0, 50),
    ("DEMO-004", "Higiene", 24, 16.30, "quarentena", 0, 0),
    ("DEMO-005", "Alimentos", 96, 9.75, "liberado", 12, 0),
    ("DEMO-006", "Higiene", 38, 41.20, "bloqueado", 0, 0),
    ("DEMO-007", "Embalagens", 185, 3.10, "liberado", 10, 10),
    ("DEMO-008", "Alimentos", 15, 28.50, "vencido", 0, 0),
    ("DEMO-001", "Alimentos", 44, 12.50, "liberado", 0, 5),
    ("DEMO-002", "Alimentos", 32, 23.90, "liberado", 0, 10),
    ("DEMO-003", "Embalagens", 100, 1.85, "liberado", 0, 0),
    ("DEMO-005", "Alimentos", 60, 9.75, "liberado", 0, 3),
    ("DEMO-ZERO", "Embalagens", 0, 2.00, "liberado", 0, 0),
]


def generate(output: Path, reference: date) -> None:
    output.parent.mkdir(parents=True, exist_ok=True)
    wb = Workbook()
    ws = wb.active
    ws.title = "KARDEX_DEMO_SYNTHETIC"
    ws.append([HEADERS.get(i, f"Unused {i + 1}") for i in range(51)])
    for i, (sku, category, qty, cost, status, committed, reserved) in enumerate(RECORDS):
        row = [None] * 51
        row[0], row[1], row[2] = "DEMO", sku, "DEMO-WH"
        row[3], row[4], row[5] = qty, qty, cost
        for month in range(1, 5):
            row[4 + 2 * month] = qty + month * 3 if qty else 0
            row[5 + 2 * month] = round(cost * (1 - month * 0.02), 2)
        row[14], row[16], row[17] = committed, reference - timedelta(days=3+i), reserved
        row[18] = f"DEMO-A{1 + i % 3:02d}"
        row[29], row[35] = status, category
        row[46] = "DEMO"
        row[47] = "Revisao ficticia" if status in {"bloqueado", "quarentena"} else None
        row[50] = reference - timedelta(days=30+i)
        ws.append(row)
    wb.save(output)
    wb.close()


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--output", type=Path, default=Path("examples/generated/kardex_demo.xlsx"))
    parser.add_argument("--reference-date", type=date.fromisoformat, default=date.today())
    args = parser.parse_args()
    if args.output.exists():
        parser.error(f"Refusing to overwrite an existing file: {args.output}")
    generate(args.output, args.reference_date)
    print(f"Created fictional demo workbook: {args.output}")


if __name__ == "__main__":
    main()
