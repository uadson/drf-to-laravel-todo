#!/usr/bin/env python3
"""Validação estrutural básica do sdd-standard; utiliza somente a biblioteca padrão."""

from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]

REQUIRED_FILES = [
    "README.md",
    "AGENTS.md",
    ".ai/governance/constitution.md",
    ".ai/governance/coding-standards.md",
    ".ai/governance/definition-of-done.md",
    ".ai/context/project-context.md",
    ".ai/context/context-map.md",
    ".ai/agents/registry.yaml",
    ".ai/workflows/feature-development.md",
    ".ai/templates/specification.md",
    ".ai/templates/implementation-plan.md",
    ".ai/templates/tasks.md",
]

REQUIRED_TEXT = {
    "AGENTS.md": ["Fonte de verdade", "Contexto inicial obrigatório", "Saída esperada"],
    ".ai/governance/constitution.md": ["Princípios de engenharia", "Segurança", "Governança"],
    ".ai/templates/specification.md": ["Requisitos funcionais", "Critérios de aceitação"],
}

def main() -> int:
    errors = []
    for rel in REQUIRED_FILES:
        if not (ROOT / rel).is_file():
            errors.append(f"Arquivo obrigatório ausente: {rel}")

    for rel, markers in REQUIRED_TEXT.items():
        path = ROOT / rel
        if path.is_file():
            content = path.read_text(encoding="utf-8")
            for marker in markers:
                if marker not in content:
                    errors.append(f"Marcador ausente em {rel}: {marker}")

    if errors:
        print("VALIDAÇÃO: FALHOU")
        for error in errors:
            print(f"- {error}")
        return 1

    print("VALIDAÇÃO: OK")
    print(f"Raiz verificada: {ROOT}")
    print(f"Arquivos obrigatórios verificados: {len(REQUIRED_FILES)}")
    print("Observação: validação estrutural; não substitui revisão semântica ou testes.")
    return 0

if __name__ == "__main__":
    sys.exit(main())
