# tools/fotografia/contact_sheet.py
# Gera folhas de contato numeradas a partir do manifesto local do Drive.
# Uso (na raiz do projeto):
#   python tools/fotografia/contact_sheet.py
# Saida: local/portfolio_fotografia/contatos/<slug>_<n>.jpg

import json
import math
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont, ImageOps

ROOT = Path(__file__).resolve().parents[2]
BASE = ROOT / "local" / "portfolio_fotografia"
MANIFEST = BASE / "drive_manifest.json"
OUT = BASE / "contatos"
THUMBS = BASE / "thumbs"

COLS = 4
ROWS = 4
CELL_W = 340
CELL_H = 250
PAD = 6

try:
    FONT = ImageFont.truetype("C:/Windows/Fonts/arialbd.ttf", 15)
except OSError:
    FONT = ImageFont.load_default()


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    manifest = json.loads(MANIFEST.read_text(encoding="utf-8"))
    index_global = 0

    for aluno in manifest["alunos"]:
        slug = aluno["slug"]
        fotos = aluno["fotos"]
        for inicio in range(0, len(fotos), COLS * ROWS):
            lote = fotos[inicio:inicio + COLS * ROWS]
            linhas = math.ceil(len(lote) / COLS)
            sheet = Image.new("RGB", (COLS * CELL_W, linhas * CELL_H), (24, 24, 24))
            draw = ImageDraw.Draw(sheet)
            for i, foto in enumerate(lote):
                idx = inicio + i + 1
                thumb_path = THUMBS / aluno["slug"] / f"{foto['fileId']}.jpg"
                if not thumb_path.exists():
                    continue
                with Image.open(thumb_path) as im:
                    im = ImageOps.exif_transpose(im).convert("RGB")
                    im.thumbnail((CELL_W - 2 * PAD, CELL_H - 40))
                    x = (i % COLS) * CELL_W + (CELL_W - im.width) // 2
                    y = (i // COLS) * CELL_H + 30 + (CELL_H - 40 - im.height) // 2
                    sheet.paste(im, (x, y))
                draw.text(
                    ((i % COLS) * CELL_W + PAD, (i // COLS) * CELL_H + 6),
                    f"#{idx}  {foto['fileName'][:34]}",
                    fill=(255, 255, 255),
                    font=FONT,
                )
            name = f"{slug}_{inicio // (COLS * ROWS) + 1}.jpg"
            sheet.save(OUT / name, quality=86)
            print(name)
        index_global += len(fotos)


if __name__ == "__main__":
    main()
