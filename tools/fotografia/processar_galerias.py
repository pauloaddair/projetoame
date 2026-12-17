# tools/fotografia/processar_galerias.py
# Processa as galerias coletivas e a pasta individual da Turma 1 (origens
# OneDrive / acervo E:) usando a curadoria de galerias.json.
#
# Uso (na raiz do projeto):
#   python tools/fotografia/processar_galerias.py
#
# Entrada : tools/fotografia/galerias.json
# Saida   : VPS/public_html/img/portfolio/fotografia/<ano>/<slug>/<slug>-NN(.webp)
#           local/portfolio_fotografia/portfolio_galerias.json (intermediario)
#
# O JSON final da pagina e gerado por montar_portfolio.py.

import json
from pathlib import Path

from PIL import Image, ImageOps

from processar_publicacao import (
    LADO_MAX,
    LADO_MAX_THUMB,
    QUALIDADE,
    QUALIDADE_THUMB,
    para_srgb,
    salvar_webp,
)

ROOT = Path(__file__).resolve().parents[2]
BASE = ROOT / "local" / "portfolio_fotografia"
CONFIG = ROOT / "tools" / "fotografia" / "galerias.json"
SAIDA = ROOT / "VPS" / "public_html" / "img" / "portfolio" / "fotografia"
JSON_SAIDA = BASE / "portfolio_galerias.json"

# Origens externas. O Drive continua sendo a origem da Turma 2 (alunos);
# estas bases cobrem os registros de aula e a Turma 1.
BASES = {
    "onedrive": Path(r"F:\OneDrive\Projeto A.M.E"),
    "e_imagens": Path(r"E:\06_Backup_Local\imagens"),
}


def main():
    config = json.loads(CONFIG.read_text(encoding="utf-8"))
    galerias_saida = []

    for galeria in config["galerias"]:
        ano = int(galeria["turma_ano"])
        slug = galeria["slug"]
        pasta = SAIDA / str(ano) / slug
        pasta.mkdir(parents=True, exist_ok=True)
        for antigo in pasta.glob(f"{slug}-*.webp"):
            antigo.unlink()

        fotos = []
        for n, foto in enumerate(galeria["fotos"], 1):
            base = BASES.get(foto["base"])
            if base is None:
                raise SystemExit(f"base desconhecida: {foto['base']}")
            origem = base / Path(foto["origem"])
            if not origem.exists():
                raise SystemExit(f"origem ausente: {origem}")

            base_nome = f"{slug}-{n:02d}"
            with Image.open(origem) as bruto:
                im = ImageOps.exif_transpose(bruto)
                im = para_srgb(im)
                largura, altura = salvar_webp(im, pasta / f"{base_nome}.webp", LADO_MAX, QUALIDADE)
                tw, th = salvar_webp(im, pasta / f"{base_nome}-thumb.webp", LADO_MAX_THUMB, QUALIDADE_THUMB)

            fotos.append({
                "arquivo": f"{slug}/{base_nome}.webp",
                "thumb": f"{slug}/{base_nome}-thumb.webp",
                "alt": foto["alt"],
                "largura": largura,
                "altura": altura,
                "thumb_largura": tw,
                "thumb_altura": th,
            })

        galerias_saida.append({
            "turma_slug": galeria["turma_slug"],
            "turma_ano": ano,
            "slug": slug,
            "titulo": galeria["titulo"],
            "curto": galeria.get("curto", galeria["titulo"]),
            "tipo": galeria.get("tipo", "turma"),
            "badge": galeria.get("badge", "Registros da turma"),
            "subtitulo": galeria.get("subtitulo", ""),
            "fotos": fotos,
        })
        print(f"{slug}: {len(fotos)} foto(s) processada(s) — {ano}")

    BASE.mkdir(parents=True, exist_ok=True)
    JSON_SAIDA.write_text(
        json.dumps({"galerias": galerias_saida}, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"Intermediario: {JSON_SAIDA.relative_to(ROOT)}")


if __name__ == "__main__":
    main()
