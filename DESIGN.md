# NutriFlow — design

Leia antes de criar ou mudar uma tela. Tokens em `resources/css/app.css`; nenhum componente usa cor hexadecimal solta.

## Direção

App de acompanhamento nutricional, versão clara. A cor vem do assunto: verde-floresta (peso, seriedade clínica) e a menta original do app (marca). Um único ponto quente, o amarelo, reservado à ação principal sobre fundo escuro.

Referências (Repo Inspo): "dashboard com coluna de KPIs em bloco de cor sólida" para as telas; "hero verde-escuro com CTA único amarelo" para a landing.

## Tokens

| Token | Hex | Uso |
|---|---|---|
| `floresta` | #0E3B34 | coluna de KPIs, totais, hero, rodapé; botão padrão |
| `menta` | #5AD598 | marca; só preenchimento sobre claro (anel, carboidrato, item ativo) |
| `menta-texto` | #0B7A55 | links e texto verde sobre claro |
| `amarelo` | #F4F53D | botão `accent`; só sobre floresta |
| `neblina` | #BFD8D6 | texto secundário sobre floresta |
| `fundo` / `superficie` | #F3F7F5 / #FFFFFF | página e cards |
| `tinta` / `tinta-2` | #10201C / #4E625D | texto principal e secundário |
| `proteina` `carbo` `gordura` `agua` | #FF7A59 #5AD598 #F5C542 #3D8BFD | só barras, anéis e gráficos, sempre com rótulo |

Tipografia: Bricolage Grotesque (títulos e números grandes, utility `num`) + Figtree (texto e tabelas, `tabular-nums`). Raio: cards 16px, controles 12px; pílula só em chips e abas. Sombra suave em duas camadas (`shadow-card`), nunca sombra dura.

## App

- Até 1024 px: marca em cima, abas embaixo (`Shell/TabBar.vue`), sem menu escondido. Acima: barra lateral.
- Tabela vira lista no celular; nada rola para o lado.
- Números e datas por `lib/format.ts`; avaliações por `lib/evaluations.ts`. Peso e cintura não têm cor de melhora, porque dependem do objetivo.

## Regras

- Contraste mínimo 4,5:1 em texto; foco visível em tudo (`:focus-visible`, amarelo dentro de `.on-dark`).
- Toque: todo controle ≥ 44×44 px em tela de toque (utility `alvo` ou `pointer-coarse:min-h-11`).
- Animação: só `transform` e `opacity`, nunca `transition-all`. Um destaque por página (na landing, a entrada do hero); o resto mostra causa e efeito (troca de aba, carrossel). `MotionConfig reduced-motion="user"`.
- Abas e filtros vão para a URL (`lib/url.ts`): `?aba=`, `?grafico=`, `?perfil=`.
- Botão em carregamento mantém o rótulo e ganha o indicador (`BusyLabel`).
- Ícones só do Lucide; nada de caractere Unicode no lugar de ícone.
- Sem rótulo pequeno acima de título, sem fileira de números decorativos, sem grade de cards iguais com ícone + título + texto, sem vidro decorativo.
- Texto: a língua do produto, verbo + objeto nos botões, sem frase de efeito nem promessa que o app não cumpre. Tela logada só mostra o que está no banco; sem registro, uma frase diz quando o dado aparece.

## Revisão antes de dar como pronto

Impeccable (`critique`/`audit`) e as Web Interface Guidelines da Vercel; axe sem violações em 360 e 1366 px; nenhuma rolagem lateral.
