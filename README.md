# NutriFlow

Aplicação web de acompanhamento nutricional que conecta nutricionistas e pacientes. É um **projeto de portfólio**: o ambiente de demonstração usa **somente dados fictícios**.

## Stack

| Camada | Tecnologia |
| --- | --- |
| Backend | PHP ^8.2, Laravel 12 |
| Ponte backend/frontend | Inertia.js 2 (`inertiajs/inertia-laravel` e `@inertiajs/vue3`) |
| Frontend | Vue 3.5, TypeScript 5, Vite 7 |
| Estilo | Tailwind CSS 4, componentes estilo shadcn-vue (reka-ui) |
| Gráficos | unovis |
| Banco | SQLite por padrão em desenvolvimento local; PostgreSQL é o alvo (ver issues do milestone de deploy) |

Versões conferidas em `composer.json` e `package.json`.

## O que funciona hoje

- Cadastro, login e logout (`/sign-up`, `/sign-in`), com perfis de paciente e de nutricionista.
- Formulário de onboarding para paciente e para nutricionista.
- Perfil do usuário, alteração de senha e exclusão de conta.
- Vínculo entre nutricionista e paciente por código; listagem de pacientes do nutricionista.
- Painel inicial do paciente.

Telas de avaliação física e de montagem de dieta existem como páginas, mas ainda não salvam dados. O restante do que está planejado é acompanhado nos milestones do GitHub, não neste arquivo.

## Como rodar localmente

Requisitos: PHP 8.2+, Composer, Node 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run dev        # em um terminal
php artisan serve  # em outro terminal
```

Testes e qualidade:

```bash
php artisan test
vendor/bin/pint --test
npm run format:check
npx eslint .
npm run build
```

## Privacidade

Dados de saúde são dados pessoais sensíveis (LGPD, art. 11). Por isso este projeto usa exclusivamente dados fictícios em seeds, testes e demonstrações, e nenhum dado real de pessoas deve ser inserido no ambiente de demonstração.

## Roadmap

Acompanhado nos milestones do repositório no GitHub.
