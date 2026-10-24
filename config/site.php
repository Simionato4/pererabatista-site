<?php

return [
    'nome' => 'PereraBatista Advocacia',
    'advogado' => 'João Henrique Perera',
    'oab' => 'OAB/PR 128.595',
    'slogan' => 'Advocacia clara para pessoas e empresas no Sudoeste do Paraná',

    'email' => 'pererabatista.adv@gmail.com',
    'telefone_exibicao' => '(46) 99127-5762',
    'telefone_e164' => '+5546991275762',

    'whatsapp' => '5546991275762',
    'whatsapp_mensagens' => [
        'home' => 'Olá, João Henrique. Gostaria de tirar uma dúvida jurídica.',
        'divorcio' => 'Olá, João Henrique. Gostaria de falar sobre divórcio.',
        'inventario' => 'Olá, João Henrique. Gostaria de falar sobre inventário.',
        'recuperacao-de-credito' => 'Olá, João Henrique. Gostaria de falar sobre recuperação de crédito para minha empresa.',
        'usucapiao' => 'Olá, João Henrique. Gostaria de falar sobre usucapião.',
        'regularizacao-de-imoveis' => 'Olá, João Henrique. Gostaria de falar sobre regularização de imóvel.',
        'contratos' => 'Olá, João Henrique. Gostaria de falar sobre um contrato.',
        'direito-do-consumidor' => 'Olá, João Henrique. Gostaria de falar sobre um problema de consumo.',
        'negativa-de-seguro' => 'Olá, João Henrique. Gostaria de falar sobre uma negativa de seguro.',
    ],

    'endereco' => [
        'rua'    => 'R. 5',
        'numero' => '997',
        'bairro' => 'Centro',
        'cidade' => 'Mariópolis',
        'uf'     => 'PR',
        'cep'    => '85525-000',
    ],
    'horario' => "Segunda a sexta, das 9h às 12h\ne das 13h30 às 18h",
    'area_atendida' => ['Pato Branco', 'Sudoeste do Paraná'],

    // Pendentes — não preencher sem confirmação do cliente.
    'instagram' => 'https://www.instagram.com/joaopererabatista.adv/',
    'linkedin' => null,
    'maps_embed' => null,
    'dominio' => 'https://pererabatista.com',
    'formacao' => null,
    'ga_id' => null,

    // Definido no .env (fora do Git) — ver .env.example.
    'gtm_id' => env('GTM_ID'),
];
