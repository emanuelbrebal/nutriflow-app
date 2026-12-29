<?php

return [

    /*
    | Versão vigente dos textos de consentimento. Ao alterar qualquer texto,
    | incremente a versão: novos aceites gravam a versão em `consents.version`.
    */
    'version' => '2026-11-28.1',

    /*
    | Dias de validade de um pedido de vínculo enviado pelo nutricionista.
    */
    'link_request_days' => 7,

    'texts' => [
        'health_data_processing' => 'Autorizo o NutriFlow a tratar meus dados de saúde (peso, altura, objetivo, avaliações físicas e plano alimentar) '
            .'para a finalidade de acompanhamento nutricional, conforme o art. 11, II, a, da LGPD. '
            .'Posso revogar este consentimento a qualquer momento. Este é um projeto de demonstração: use somente dados fictícios.',

        'nutritionist_access' => 'Autorizo o nutricionista indicado a acessar e tratar meus dados de saúde registrados no NutriFlow '
            .'para o meu acompanhamento nutricional. Posso desvincular o profissional a qualquer momento, o que revoga este acesso.',
    ],

];
