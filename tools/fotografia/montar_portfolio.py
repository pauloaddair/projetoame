# tools/fotografia/montar_portfolio.py
# Monta o manifesto final da pagina /fotografia, agrupando as galerias por turma.
#
# Uso (na raiz do projeto, depois de processar_publicacao.py e processar_galerias.py):
#   python tools/fotografia/montar_portfolio.py
#
# Entradas intermediarias (local/, fora do Git):
#   local/portfolio_fotografia/portfolio_turma2.json   (alunos da Turma 2, gerado pelo Drive)
#   local/portfolio_fotografia/portfolio_galerias.json (galerias coletivas/Turma 1, OneDrive/E:)
# Saida:
#   VPS/public_html/include/portfolio_fotografia.json  (manifesto final da pagina)

import json
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
BASE = ROOT / "local" / "portfolio_fotografia"
TURMA2_JSON = BASE / "portfolio_turma2.json"
GALERIAS_JSON = BASE / "portfolio_galerias.json"
SAIDA = ROOT / "VPS" / "public_html" / "include" / "portfolio_fotografia.json"

CURSO = "Fotografia Profissional"
INSTITUICAO = "Faculdade SENAI Theobaldo de Nigris"

# A ordem desta lista e a ordem das turmas na pagina (mais recente primeiro).
TURMAS = [
    {
        "slug": "turma-2-2026",
        "rotulo": "Turma 2",
        "ano": 2026,
        "periodo": "Fevereiro a maio de 2026",
        "resumo": "Segunda turma do curso, realizada entre fevereiro e maio de 2026. Reúne portfólios individuais e registros coletivos das aulas e visitas.",
    },
    {
        "slug": "turma-1-2025",
        "rotulo": "Turma 1",
        "ano": 2025,
        "periodo": "Setembro e outubro de 2025",
        "resumo": "Primeira turma do curso, realizada entre setembro e outubro de 2025. Os registros acompanham as aulas de estúdio e edição, a oficina de conteúdo e a visita ao Espaço Canon; a pasta individual de Luiz Renato aparece em destaque.",
    },
]


def galeria_do_aluno(aluno):
    fotos = aluno.get("fotos", [])
    total_pasta = aluno.get("total_pasta", len(fotos))
    nome = aluno["nome"]
    return {
        "slug": aluno["slug"],
        "titulo": nome,
        "curto": aluno.get("nome_curto") or nome.split()[0],
        "tipo": "aluno",
        "badge": "Fotógrafo(a)",
        "subtitulo": f"Seleção de {len(fotos)} de {total_pasta} imagens da pasta do aluno",
        "fotos": fotos,
    }


def main():
    if not TURMA2_JSON.exists():
        raise SystemExit(f"Intermediario ausente: {TURMA2_JSON}. Rode processar_publicacao.py antes.")
    if not GALERIAS_JSON.exists():
        raise SystemExit(f"Intermediario ausente: {GALERIAS_JSON}. Rode processar_galerias.py antes.")

    turma2 = json.loads(TURMA2_JSON.read_text(encoding="utf-8"))
    alunos = turma2.get("alunos", [])
    extras = json.loads(GALERIAS_JSON.read_text(encoding="utf-8")).get("galerias", [])

    total_fotos = 0
    total_galerias = 0
    turmas_saida = []
    for meta in TURMAS:
        slug = meta["slug"]
        galerias = []

        for extra in extras:
            if extra.get("turma_slug") != slug:
                continue
            if int(extra.get("turma_ano", 0)) != int(meta["ano"]):
                raise SystemExit(f"Ano divergente na galeria {extra.get('slug')}")
            g = {k: v for k, v in extra.items() if k not in ("turma_slug", "turma_ano")}
            galerias.append(g)

        if slug == "turma-2-2026":
            galerias.extend(galeria_do_aluno(a) for a in alunos)

        for g in galerias:
            total_galerias += 1
            total_fotos += len(g.get("fotos", []))

        turmas_saida.append({**meta, "galerias": galerias})

    final = {"curso": CURSO, "instituicao": INSTITUICAO, "turmas": turmas_saida}
    SAIDA.parent.mkdir(parents=True, exist_ok=True)
    SAIDA.write_text(json.dumps(final, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"Manifesto final: {SAIDA.relative_to(ROOT)} — {total_fotos} fotos em {total_galerias} galerias / {len(turmas_saida)} turmas")


if __name__ == "__main__":
    main()
