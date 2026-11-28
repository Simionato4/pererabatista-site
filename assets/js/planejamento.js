/*
 * Planejamento Matrimonial e Patrimonial — rastreamento de cliques no WhatsApp.
 * Todo link com data-wa-origem envia um evento para o Google Tag Manager,
 * igual ao onClick do componente WhatsAppLink da referência:
 *   { event: 'whatsapp_click', servico: 'planejamento_matrimonial_patrimonial', origem: '<origem>' }
 * Um único listener no document cobre todos os links (delegação de evento).
 */
(function () {
  'use strict';

  document.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('a[data-wa-origem]') : null;
    if (!link) return;

    // O serviço vem do <body data-wa-servico="..."> de cada landing page
    // (ex.: divorcio_amigavel). Sem o atributo, vale o da página original.
    var servico = document.body.getAttribute('data-wa-servico') || 'planejamento_matrimonial_patrimonial';

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: 'whatsapp_click',
      servico: servico,
      origem: link.getAttribute('data-wa-origem')
    });
  });
})();
