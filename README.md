# NutriFlow

Avaliação física e dieta para nutricionistas e pacientes. O nutricionista registra as medidas e monta o plano alimentar; o paciente vincula a conta por código e vê a dieta.

**Projeto de portfólio, em desenvolvimento.** Todos os dados das telas são fictícios. Ainda não há demonstração no ar.

![Montador de dieta, com refeição preenchida e totais calculados](docs/screenshots/montador.png)

## O que já funciona

**Nutricionista**
- Vínculo com o paciente por código. O acesso só começa depois do aceite.
- Avaliação física com circunferências e dobras cutâneas. O app calcula IMC, % de gordura, massa magra e taxa metabólica basal.
- Evolução de cada paciente: gráfico e variação entre avaliações.
- Montador de dieta com busca em uma seleção de alimentos da tabela TACO e totais de calorias e macronutrientes na hora.

**Paciente**
- Cadastro com consentimento para uso dos dados de saúde.
- Painel com o plano do dia e a última avaliação.
- Plano alimentar ativo, por refeição.
- Evolução das próprias avaliações.
- Fim do vínculo e exclusão da conta quando quiser.

## O que ainda não existe

- Registro diário de refeições, água e peso.
- Planos pagos: a tela é só demonstração, sem cobrança.
- Protocolos de dobras além do Pollock 3.

## Decisões técnicas

| Problema | Solução |
| --- | --- |
| Um nutricionista não pode ver o paciente de outro | Policies no servidor exigem vínculo e consentimento ativo. Os testes cobrem cada papel. |
| Dado de saúde é sensível pela LGPD (art. 11) | O consentimento tem versão e pode ser revogado. Excluir a conta apaga os dados de saúde e anonimiza o usuário. |
| Erro de cálculo muda a avaliação | O cálculo (Pollock 3 dobras, Siri e Mifflin-St Jeor) fica numa classe sem banco nem framework, com testes próprios. |
| Medida impossível | O servidor recusa valores fora da faixa e dobras que gerem um resultado inviável. |

São 118 testes automatizados. O CI roda a suíte em PostgreSQL 16.

## Telas

| Evolução do paciente | Meus pacientes |
| --- | --- |
| ![Evolução do paciente, com gráfico](docs/screenshots/historico.png) | ![Lista de pacientes](docs/screenshots/pacientes.png) |

| Minha dieta, no computador | No celular |
| --- | --- |
| ![Dieta do paciente no computador](docs/screenshots/minha-dieta.png) | <img src="docs/screenshots/minha-dieta-celular.png" alt="Dieta do paciente no celular" width="240"> |

## Tecnologias

Laravel 12, Inertia 2, Vue 3, TypeScript e Tailwind CSS 4. SQLite no desenvolvimento local e PostgreSQL no CI.

## Como rodar

Requisitos: PHP 8.2+, Composer e Node 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed   # cria as tabelas e carrega os alimentos
npm ci
npm run dev                  # em um terminal
php artisan serve            # em outro terminal
```

Testes e verificações:

```bash
php artisan test
vendor/bin/pint --test
npm run format:check
npm run typecheck
npm run build
```

## Documentação

- [Diagrama do banco de dados](docs/diagramas/banco-de-dados.md)
- [Fluxos de vínculo, avaliação e dieta](docs/diagramas/fluxo-de-atividades.md)

## Privacidade

Use só dados fictícios. Não coloque informação de saúde real no repositório nem em ambiente de demonstração. A política em `/privacidade` é um texto-base, sem revisão jurídica.
