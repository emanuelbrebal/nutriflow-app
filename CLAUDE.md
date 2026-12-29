# CLAUDE.md

Guia para agentes e contribuidores do NutriFlow (Laravel 12 + Inertia 2 + Vue 3/TypeScript + Tailwind 4).

## Convenções

- Branch de trabalho: `development` (não `main`). Cada tarefa em uma branch `tipo/id-slug` a partir de `development` (ou da branch da qual depende).
- Commits em Conventional Commits, em pt-BR (`feat(escopo): ...`, `fix(...)`, `docs(...)`).
- Pull requests pequenos, restritos ao escopo da tarefa, com a descrição do que foi e do que não foi verificado. Quando a issue existir no GitHub, referenciar com `Closes #N`.
- Textos de interface e mensagens de validação em pt-BR.

## Comandos

```bash
php artisan test          # testes (sqlite em memória, ver phpunit.xml)
vendor/bin/pint --test    # estilo PHP, sem escrever
npm run format:check      # prettier, sem escrever
npx eslint .              # lint do frontend
npm run build             # build de produção do frontend
```

## Regras fixas

- Nunca usar dado real de saúde ou de pessoas: seeds, testes e demonstrações só com dados fictícios.
- Nunca enviar dado pessoal identificável a serviço externo (inclusive provedores de IA).
- Nunca commitar segredos nem `.env` reais.
- Todo acesso a dado de paciente passa por verificação de autorização (Policy ou equivalente): um nutricionista só enxerga pacientes vinculados a ele, e um paciente só enxerga os próprios dados.
- Dados de saúde são sensíveis (LGPD, art. 11): coletar o mínimo necessário e registrar consentimento quando aplicável.
