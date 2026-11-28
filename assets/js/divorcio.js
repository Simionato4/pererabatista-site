/*
 * Divórcio — triagem de 5 perguntas (seção #triagem).
 * Mesmo comportamento do design: uma pergunta por vez, barra de progresso,
 * Voltar / Continuar, resumo no final e "Enviar pelo WhatsApp" com todas as
 * respostas na mensagem. "Refazer" limpa tudo.
 * As respostas ficam só na memória da página (nada é salvo nem enviado ao
 * servidor); só saem do navegador quando a pessoa clica em Enviar.
 * O clique em Enviar também gera o evento whatsapp_click (origem "triagem")
 * pelo planejamento.js, porque o link tem data-wa-origem.
 */
(function () {
  'use strict';

  var quiz = document.querySelector('[data-quiz]');
  if (!quiz) return;

  var perguntas;
  try {
    perguntas = JSON.parse(quiz.getAttribute('data-perguntas'));
  } catch (erro) {
    return;
  }
  var whatsapp = quiz.getAttribute('data-whatsapp');
  // Primeira linha da mensagem. Cada página pode definir a sua em data-intro
  // (o planejamento usa); sem o atributo, vale a frase da página de divórcio.
  var intro = quiz.getAttribute('data-intro') || 'Olá! Gostaria de orientação sobre divórcio.';
  var total = perguntas.length;

  var el = {
    bar: quiz.querySelector('[data-quiz-bar]'),
    asking: quiz.querySelector('[data-quiz-asking]'),
    count: quiz.querySelector('[data-quiz-count]'),
    question: quiz.querySelector('[data-quiz-question]'),
    options: quiz.querySelector('[data-quiz-options]'),
    back: quiz.querySelector('[data-quiz-back]'),
    next: quiz.querySelector('[data-quiz-next]'),
    done: quiz.querySelector('[data-quiz-done]'),
    doneTitle: quiz.querySelector('[data-quiz-done-title]'),
    summary: quiz.querySelector('[data-quiz-summary]'),
    send: quiz.querySelector('[data-quiz-send]'),
    restart: quiz.querySelector('[data-quiz-restart]')
  };

  var state = { step: 0, answers: perguntas.map(function () { return null; }) };

  function mensagem() {
    var linhas = perguntas.map(function (p, i) {
      var r = state.answers[i];
      return p.q + ' ' + (r === null ? '' : p.o[r]);
    });
    return intro + '\n\n' + linhas.join('\n');
  }

  function render(focar) {
    var done = state.step >= total;
    el.bar.style.width = (done ? 100 : state.step * (100 / total)) + '%';
    el.asking.hidden = done;
    el.done.hidden = !done;

    if (done) {
      el.summary.innerHTML = '';
      perguntas.forEach(function (p, i) {
        var item = document.createElement('div');
        item.className = 'pd-summary-item';
        var q = document.createElement('span');
        q.textContent = p.q;
        item.appendChild(q);
        item.appendChild(document.createElement('br'));
        item.appendChild(document.createTextNode(state.answers[i] === null ? '' : p.o[state.answers[i]]));
        el.summary.appendChild(item);
      });
      el.send.href = 'https://wa.me/' + whatsapp + '?text=' + encodeURIComponent(mensagem());
      if (focar) el.doneTitle.focus();
      return;
    }

    var atual = perguntas[state.step];
    var escolhida = state.answers[state.step];
    el.count.textContent = 'Pergunta ' + (state.step + 1) + ' de ' + total;
    el.question.textContent = atual.q;
    el.options.innerHTML = '';
    atual.o.forEach(function (label, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'pd-option';
      b.textContent = label;
      b.setAttribute('aria-pressed', escolhida === i ? 'true' : 'false');
      b.addEventListener('click', function () {
        state.answers[state.step] = i;
        render(false);
        el.options.children[i].focus();
      });
      el.options.appendChild(b);
    });
    el.back.disabled = state.step === 0;
    el.next.disabled = escolhida === null;
    if (focar) el.question.focus();
  }

  el.back.addEventListener('click', function () {
    if (state.step > 0) { state.step -= 1; render(true); }
  });
  el.next.addEventListener('click', function () {
    if (state.answers[state.step] !== null) { state.step += 1; render(true); }
  });
  el.restart.addEventListener('click', function () {
    state.step = 0;
    state.answers = perguntas.map(function () { return null; });
    render(true);
  });

  render(false);
})();
