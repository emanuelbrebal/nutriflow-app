# NutriFlow: diagrama do banco de dados

> Se o GitHub não renderizar o diagrama, use a versão em PNG: [imagem 1](img/banco-de-dados-1.png).


O diagrama abaixo mostra as tabelas, chaves (PK, FK, UK) e relações 1:N.

Gerado a partir do schema real: todas as migrations rodadas num PostgreSQL 16 limpo, na branch `docs/readme-screenshots`. As tabelas `cache`, `jobs`, `sessions` e `migrations` do Laravel ficam de fora.

```mermaid
erDiagram
    circumferences {
        bigint id PK
        bigint physical_evaluation_id FK
        float circ_neck_cm
        float circ_chest_cm
        float circ_waist_cm
        float circ_abdomen_cm
        float circ_hip_cm
        float circ_arm_cm
        float circ_thigh_cm
        float circ_calf_cm
        timestamp created_at
        timestamp updated_at
    }
    consents {
        bigint id PK
        bigint user_id FK
        varchar type
        varchar version
        timestamp accepted_at
        timestamp revoked_at
        timestamp created_at
        timestamp updated_at
    }
    foods {
        bigint id PK
        varchar photo_path
        varchar name
        float calories
        float carbos
        float fats
        float proteins
        timestamp created_at
        timestamp updated_at
        varchar source
    }
    link_requests {
        bigint id PK
        bigint nutritionist_id FK
        bigint patient_id FK
        varchar status
        timestamp expires_at
        timestamp responded_at
        timestamp created_at
        timestamp updated_at
    }
    meal_log_items {
        bigint id PK
        bigint meal_log_id FK
        bigint food_id FK
        varchar food_name
        float quantity
        varchar unit
        float calories
        float protein
        timestamp created_at
        timestamp updated_at
    }
    meal_logs {
        bigint id PK
        bigint user_id FK
        bigint meal_id FK
        timestamp eaten_at
        varchar photo_path
        text notes
        timestamp created_at
        timestamp updated_at
    }
    meals {
        bigint id PK
        bigint protocol_id FK
        smallint order
        bool is_substitute
        varchar title
        varchar description
        time time
        bool skipped
        varchar justification
        timestamp created_at
        timestamp updated_at
    }
    meals_foods {
        bigint id PK
        bigint meal_id FK
        bigint food_id FK
        float quantity
        varchar unit
        timestamp created_at
        timestamp updated_at
    }
    nutritionists {
        bigint id PK
        bigint user_id FK
        varchar specialty
        varchar crn
        timestamp created_at
        timestamp updated_at
    }
    patients {
        bigint id PK
        bigint user_id FK
        bigint linked_nutritionist FK
        date birth_date
        float height
        float weight
        int biological_sex
        int activity_level
        int main_objective
        timestamp created_at
        timestamp updated_at
    }
    physical_evaluations {
        bigint id PK
        bigint patient_id FK
        bigint nutritionist_id FK
        bool is_previous
        date evaluation_date
        float weight_kg
        float height_cm
        text observations
        timestamp created_at
        timestamp updated_at
    }
    planners {
        bigint id PK
        bigint user_id FK
        varchar title
        timestamp created_at
        timestamp updated_at
    }
    protocols {
        bigint id PK
        bigint patient_id FK
        bigint nutritionist_id FK
        varchar title
        date start_date
        date end_date
        int objective
        text message
        bool is_active
        timestamp created_at
        timestamp updated_at
    }
    results {
        bigint id PK
        bigint physical_evaluation_id FK
        smallint calculus_protocol
        float imc
        float body_fat_percentage
        float fat_mass
        float lean_mass
        float basal_metabolic_rate
        timestamp created_at
        timestamp updated_at
    }
    skin_folds {
        bigint id PK
        bigint physical_evaluation_id FK
        float fold_triceps_mm
        float fold_biceps_mm
        float fold_subscapular_mm
        float fold_chest_mm
        float fold_midaxillary_mm
        float fold_suprailiac_mm
        float fold_abdominal_mm
        float fold_thigh_mm
        float fold_calf_mm
        timestamp created_at
        timestamp updated_at
    }
    tasks {
        bigint id PK
        bigint planner_id FK
        varchar description
        bool finished
        date due_date
        timestamp created_at
        timestamp updated_at
    }
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        int account_type
        int plan_level
        varchar user_code UK
        varchar mobile_number
        int account_status
        varchar profile_picture_path
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
        timestamp anonymized_at
    }
    physical_evaluations ||--o{ circumferences : "physical_evaluation_id"
    users ||--o{ consents : "user_id"
    nutritionists ||--o{ link_requests : "nutritionist_id"
    patients ||--o{ link_requests : "patient_id"
    foods ||--o{ meal_log_items : "food_id"
    meal_logs ||--o{ meal_log_items : "meal_log_id"
    meals ||--o{ meal_logs : "meal_id"
    users ||--o{ meal_logs : "user_id"
    protocols ||--o{ meals : "protocol_id"
    foods ||--o{ meals_foods : "food_id"
    meals ||--o{ meals_foods : "meal_id"
    users ||--o{ nutritionists : "user_id"
    nutritionists ||--o{ patients : "linked_nutritionist"
    users ||--o{ patients : "user_id"
    nutritionists ||--o{ physical_evaluations : "nutritionist_id"
    patients ||--o{ physical_evaluations : "patient_id"
    users ||--o{ planners : "user_id"
    nutritionists ||--o{ protocols : "nutritionist_id"
    patients ||--o{ protocols : "patient_id"
    physical_evaluations ||--o{ results : "physical_evaluation_id"
    physical_evaluations ||--o{ skin_folds : "physical_evaluation_id"
    planners ||--o{ tasks : "planner_id"
```

## Como ler

- **users** é a conta; **nutritionists** e **patients** são os perfis por papel. O paciente aponta para o nutricionista vinculado.
- **link_requests** é o pedido de vínculo (pendente, aceito, recusado ou expirado) e **consents** registra cada consentimento dado.
- **physical_evaluations** reúne **circumferences**, **skin_folds** e **results** da avaliação física.
- **protocols**, **meals**, **meals_foods** e **foods** montam a dieta; **meal_logs** e **meal_log_items** guardam o diário do paciente.
- **planners** e **tasks** são a agenda de tarefas.
