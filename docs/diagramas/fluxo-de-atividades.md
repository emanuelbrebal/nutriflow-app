# NutriFlow: diagramas de atividades

> Se o GitHub não renderizar o diagrama, use a versão em PNG: [imagem 1](img/fluxo-de-atividades-1.png) · [imagem 2](img/fluxo-de-atividades-2.png).


Os fluxos abaixo seguem o código atual: rotas em `routes/web.php`, `PatientService`, `NutritionistService`, as Policies de isolamento e os controllers de avaliação e protocolo.

## 1. Vínculo entre nutricionista e paciente, com consentimento

```mermaid
flowchart TD
    subgraph PAC[Paciente]
        A([Início]) --> B[Cria a conta e preenche o onboarding]
        B --> C[Lê e aceita o consentimento de tratamento de dados de saúde]
        C --> D[Recebe um código pessoal]
    end
    subgraph NUT[Nutricionista]
        E[Informa o código do paciente em Meus pacientes] --> F{Código válido, paciente ativo e sem vínculo?}
        F -- não --> G[Mensagem genérica de código inválido]
        F -- sim --> H[Cria pedido de vínculo pendente, com validade de 7 dias]
    end
    D --> E
    subgraph PAC2[Paciente decide]
        H --> I[Vê o pedido no perfil]
        I --> J{Aceita?}
        J -- não --> K[Pedido fica recusado]
        J -- sim --> L[Transação: registra o consentimento de acesso do nutricionista]
        L --> M[Grava o nutricionista vinculado]
        M --> N[Fecha os outros pedidos abertos]
    end
    subgraph ALT[Caminho alternativo]
        D --> P[Paciente informa o código do nutricionista]
        P --> Q{Código válido e sem vínculo?}
        Q -- sim --> L
        Q -- não --> G
    end
    N --> R([Nutricionista passa a ver e tratar o paciente])
    K --> S([Fim])
    G --> S
```

Pedidos sem resposta expiram. O paciente pode desfazer o vínculo a qualquer momento (`unlink-nutritionist`) e o nutricionista também, quando a Policy `unlink` permite.

## 2. Avaliação física e dieta, do atendimento até o paciente

```mermaid
flowchart TD
    subgraph NUT[Nutricionista]
        A([Paciente vinculado]) --> B[Abre Avaliações do paciente]
        B --> C{Policy view e treat permitem?}
        C -- não --> C1[Acesso negado: 403]
        C -- sim --> D[Preenche medidas, circunferências e dobras cutâneas]
        D --> E[Envia a avaliação]
    end
    subgraph SRV[Servidor]
        E --> F{Dados válidos?}
        F -- não --> G[Volta com erros]
        F -- sim --> H[Serviço de cálculo gera os resultados da avaliação]
        H --> I[Transação: salva avaliação, circunferências, dobras e resultados]
        I --> J[Histórico de avaliações atualizado]
    end
    G --> D
    subgraph DIE[Nutricionista monta a dieta]
        J --> K[Abre o montador de dieta]
        K --> L[Busca alimentos na base e monta as refeições]
        L --> M[Salva o protocolo]
        M --> N[Totais de calorias recalculados ao exibir]
    end
    subgraph PAC[Paciente]
        N --> O[Abre Minha dieta]
        O --> P{Tem nutricionista vinculado?}
        P -- não --> Q[Acesso bloqueado até haver vínculo]
        P -- sim --> R[Vê o plano alimentar atual]
    end
    R --> S([Fim])
    Q --> S
    C1 --> S
```

**Isolamento:** toda rota com `{patient}` passa por Policy. Um nutricionista só enxerga os pacientes vinculados a ele, e o paciente só enxerga o próprio plano.
