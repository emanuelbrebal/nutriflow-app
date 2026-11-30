# NutriFlow

Aplicação web de acompanhamento nutricional que conecta nutricionistas e pacientes. É um **projeto de portfólio**: use **somente dados fictícios** (a conta de demonstração dos prints abaixo é inteiramente inventada).

## Stack

| Camada | Tecnologia |
| --- | --- |
| Backend | PHP ^8.2, Laravel 12 |
| Ponte backend/frontend | Inertia.js 2 |
| Frontend | Vue 3.5, TypeScript 5, Vite 7 |
| Estilo | Tailwind CSS 4, componentes estilo shadcn-vue (reka-ui) |
| Banco | SQLite em desenvolvimento local; PostgreSQL 16 no CI |
| Testes | PHPUnit (via `php artisan test`); Pest ainda não instalado |

Versões conferidas em `composer.json` e `package.json`.

## Como rodar

Requisitos: PHP 8.2+, Composer, Node 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed   # cria as tabelas e carrega a base de alimentos (TACO)
npm ci
npm run dev                  # em um terminal
php artisan serve            # em outro terminal
```

## Testes e qualidade

```bash
php artisan test          # suíte completa (sqlite em memória por padrão)
vendor/bin/pint --test    # estilo PHP
npm run format:check      # prettier
npx eslint .              # lint (há dívida pré-existente)
npm run typecheck         # vue-tsc (há dívida pré-existente)
npm run build
```

Para rodar a suíte contra PostgreSQL, exporte `DB_CONNECTION=pgsql` e as variáveis `DB_*` antes de `php artisan test` (é o que o CI faz).

## Funcionalidades

**Nutricionista**
- Cadastro, onboarding profissional (CRN e especialidade) e lista de pacientes vinculados.
- Vínculo por código: o nutricionista informa o código do paciente e o paciente precisa aceitar.
- Avaliação física: formulário com circunferências e dobras (protocolo Pollock 3 dobras), resultado calculado (IMC, % de gordura, massa gorda e magra, TMB) e histórico por paciente.
- Montador de dieta: refeições com horário, busca na base de alimentos (TACO) e totais de calorias e macros em tempo real.

**Paciente**
- Cadastro, onboarding com consentimento para tratamento de dados de saúde, e perfil.
- Vínculo com nutricionista (aceitando o pedido recebido ou informando o código dele, com consentimento).
- Visualização do plano alimentar ativo em "Minha Dieta".

**Ainda não implementado**: dashboard do paciente com dados reais (a tela atual é de exemplo), diário de refeições, planos pagos, relatórios e insights com IA. Veja os milestones do GitHub.

## Privacidade e LGPD

Dados de saúde são dados pessoais sensíveis (LGPD, art. 11). O projeto:
- registra consentimento versionado (tratamento de dados de saúde e acesso do nutricionista), revogável ao desvincular;
- isola os dados por Policies: o nutricionista só acessa pacientes vinculados com consentimento ativo, e o paciente só os próprios;
- permite excluir a conta com confirmação de senha, eliminando os dados de saúde e anonimizando o usuário;
- publica a política em `/privacidade` (texto-base de demonstração, sem revisão jurídica).

## Telas

Capturadas com Chromium headless em 1366 px (desktop) e 390 px (mobile), com dados fictícios de demonstração (nutricionista, paciente, 3 avaliações e um protocolo de dieta). Os prints refletem o estado atual do código; o layout mobile ainda **não é responsivo** (menu lateral fixo e rolagem horizontal), o que está no backlog.

| Tela | Desktop | Mobile |
| --- | --- | --- |
| Login | [desktop](docs/screenshots/01-login-desktop.png) | [mobile](docs/screenshots/01-login-mobile.png) |
| Nutricionista: pacientes | [desktop](docs/screenshots/02-nutricionista-pacientes-desktop.png) | [mobile](docs/screenshots/02-nutricionista-pacientes-mobile.png) |
| Paciente: painel (conteúdo de exemplo) | [desktop](docs/screenshots/03-paciente-painel-desktop.png) | [mobile](docs/screenshots/03-paciente-painel-mobile.png) |
| Avaliação: nova | [desktop](docs/screenshots/04-avaliacao-nova-desktop.png) | [mobile](docs/screenshots/04-avaliacao-nova-mobile.png) |
| Avaliação: histórico | [desktop](docs/screenshots/05-avaliacao-historico-desktop.png) | [mobile](docs/screenshots/05-avaliacao-historico-mobile.png) |
| Dieta: montador | [desktop](docs/screenshots/06-dieta-montador-desktop.png) | [mobile](docs/screenshots/06-dieta-montador-mobile.png) |
| Paciente: minha dieta | [desktop](docs/screenshots/07-paciente-dieta-desktop.png) | [mobile](docs/screenshots/07-paciente-dieta-mobile.png) |
| Paciente: perfil | [desktop](docs/screenshots/08-paciente-perfil-desktop.png) | [mobile](docs/screenshots/08-paciente-perfil-mobile.png) |

![Minha dieta (desktop)](docs/screenshots/07-paciente-dieta-desktop.png)
![Histórico de avaliações (desktop)](docs/screenshots/05-avaliacao-historico-desktop.png)

## Diagramas

- [Diagrama do banco de dados](docs/diagramas/banco-de-dados.md)
- [Diagramas de atividades: vínculo com consentimento, avaliação e dieta](docs/diagramas/fluxo-de-atividades.md)

## Roadmap

Acompanhado nos milestones do repositório no GitHub.
