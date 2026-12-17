# tools/fotografia/processar_publicacao.py
# Converte os originais selecionados em imagens de publicacao (WebP, sRGB, sem
# metadados) e gera o manifesto consumido pela pagina /fotografia.
#
# Uso (na raiz do projeto, apos drive_manifest.mjs e baixar_originais.mjs):
#   python tools/fotografia/processar_publicacao.py
#
# Entrada : tools/fotografia/selecao.json + local/portfolio_fotografia/drive_manifest.json
#           + local/portfolio_fotografia/originais/<slug>/<fileId>.<ext>
# Saida   : VPS/public_html/img/portfolio/fotografia/2026/<slug>/<slug>-NN.webp
#           VPS/public_html/img/portfolio/fotografia/2026/<slug>/<slug>-NN-thumb.webp
#           local/portfolio_fotografia/portfolio_turma2.json (intermediario;
#           o JSON final da pagina e gerado por montar_portfolio.py)

import io
import json
import sys
from pathlib import Path

from PIL import Image, ImageCms, ImageOps

ROOT = Path(__file__).resolve().parents[2]
BASE = ROOT / "local" / "portfolio_fotografia"
SELECAO = ROOT / "tools" / "fotografia" / "selecao.json"
MANIFEST = BASE / "drive_manifest.json"
ORIGINAIS = BASE / "originais"
SAIDA = ROOT / "VPS" / "public_html" / "img" / "portfolio" / "fotografia" / "2026"
JSON_SAIDA = ROOT / "local" / "portfolio_fotografia" / "portfolio_turma2.json"

LADO_MAX = 1600
LADO_MAX_THUMB = 700
QUALIDADE = 82
QUALIDADE_THUMB = 80


def para_srgb(im):
    """Converte para RGB/sRGB; ignora perfis invalidos em vez de quebrar a geracao."""
    icc = im.info.get("icc_profile")
    if icc:
        try:
            origem = ImageCms.ImageCmsProfile(io.BytesIO(icc))
            destino = ImageCms.createProfile("sRGB")
            return ImageCms.profileToProfile(im, origem, destino, outputMode="RGB")
        except Exception as e:  # pragma: no cover - depende do arquivo
            print(f"  aviso: perfil de cor ignorado ({e})", file=sys.stderr)
    return im.convert("RGB")


def salvar_webp(im, destino, lado_max, qualidade):
    imagem = ImageOps.contain(im, (lado_max, lado_max), Image.Resampling.LANCZOS)
    imagem.save(
        destino,
        format="WEBP",
        quality=qualidade,
        method=6,
        exif=b"",
        icc_profile=None,
    )
    return imagem.size


def main():
    selecao = json.loads(SELECAO.read_text(encoding="utf-8"))
    manifest = json.loads(MANIFEST.read_text(encoding="utf-8"))
    por_slug = {a["slug"]: a for a in manifest["alunos"]}

    publicacao = {
        "curso": selecao["curso"],
        "instituicao": selecao["instituicao"],
        "turma": selecao["turma"],
        "ano": selecao["ano"],
        "alunos": [],
    }

    total = 0
    for aluno in selecao["alunos"]:
        m = por_slug.get(aluno["slug"])
        if not m:
            raise SystemExit(f"aluno ausente no manifesto: {aluno['slug']}")
        pasta = SAIDA / aluno["slug"]
        pasta.mkdir(parents=True, exist_ok=True)
        for antigo in pasta.glob(f"{aluno['slug']}-*.webp"):
            antigo.unlink()

        fotos_pub = []
        for n, foto in enumerate(aluno["fotos"], 1):
            base_nome = f"{aluno['slug']}-{n:02d}"
            no_manifesto = next((f for f in m["fotos"] if f["fileId"] == foto["fileId"]), None)
            if not no_manifesto:
                raise SystemExit(f"fileId fora do manifesto: {aluno['slug']}/{foto['arquivo']}")
            ext = Path(no_manifesto["fileName"]).suffix or ".jpg"
            origem = ORIGINAIS / aluno["slug"] / f"{foto['fileId']}{ext}"
            if not origem.exists():
                raise SystemExit(f"original ausente: {origem}")

            with Image.open(origem) as bruto:
                im = ImageOps.exif_transpose(bruto)
                im = para_srgb(im)
                largura, altura = salvar_webp(im, pasta / f"{base_nome}.webp", LADO_MAX, QUALIDADE)
                tw, th = salvar_webp(im, pasta / f"{base_nome}-thumb.webp", LADO_MAX_THUMB, QUALIDADE_THUMB)

            fotos_pub.append({
                "arquivo": f"{aluno['slug']}/{base_nome}.webp",
                "thumb": f"{aluno['slug']}/{base_nome}-thumb.webp",
                "alt": foto["alt"],
                "largura": largura,
                "altura": altura,
                "thumb_largura": tw,
                "thumb_altura": th,
            })
            total += 1

        publicacao["alunos"].append({
            "slug": aluno["slug"],
            "nome": aluno["nome"],
            "nome_curto": aluno["nome_curto"],
            "total_pasta": len(m["fotos"]),
            "fotos": fotos_pub,
        })
        print(f"{aluno['slug']}: {len(fotos_pub)} foto(s) publicada(s) de {len(m['fotos'])} na pasta")

    JSON_SAIDA.parent.mkdir(parents=True, exist_ok=True)
    JSON_SAIDA.write_text(json.dumps(publicacao, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"Intermediario Turma 2: {JSON_SAIDA.relative_to(ROOT)} ({total} fotos)")


if __name__ == "__main__":
    main()
