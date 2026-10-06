<div align="center">

<img src="assets/img/logo/logo-claro@2x.webp" alt="PereraBatista Advocacia" width="260">

# PereraBatista Advocacia

**Landing page institucional desenvolvida para um escritório de advocacia no Sudoeste do Paraná**

[![Site no ar](https://img.shields.io/badge/site-pererabatista.com-032E51?style=for-the-badge&logo=googlechrome&logoColor=F4F0E8)](https://pererabatista.com)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Apache](https://img.shields.io/badge/Apache-D22128?style=flat-square&logo=apache&logoColor=white)
![Sem frameworks](https://img.shields.io/badge/zero-frameworks-C5A28C?style=flat-square)

<br>

<img src="assets/img/hero/advogado-hero-1200.webp" alt="Seção principal do site" width="100%">

</div>

---

## 📌 Sobre o projeto

Este projeto foi desenvolvido sob demanda para um **cliente real**: um advogado que precisava de uma presença digital profissional para o seu escritório, a **PereraBatista Advocacia**, com atuação em Mariópolis, Pato Branco e região do Sudoeste do Paraná.

O pedido era uma **landing page** que transmitisse confiança e sobriedade, apresentasse as áreas de atuação de forma clara e levasse o visitante a um único próximo passo: **iniciar uma conversa pelo WhatsApp**.

> 🔗 **Veja o site no ar:** [**pererabatista.com**](https://pererabatista.com)

### O desafio

- Criar uma identidade visual elegante e coerente com o meio jurídico, sem cair no visual genérico de "template de advocacia".
- Explicar áreas do Direito em linguagem acessível para pessoas e empresas.
- Ser **rápido**, bem posicionado no Google para buscas locais e fácil de manter sem depender de um CMS.
- Respeitar as regras de publicidade da OAB: informativo, discreto e sem promessas de resultado.

---

## ✨ Destaques

| | |
|---|---|
| 🎨 **Design sob medida** | Paleta azul-marinho, areia e latão, com tipografia serifada (Lora) nos títulos e Inter no texto. Tudo definido em variáveis CSS. |
| 💬 **Conversão via WhatsApp** | Botão flutuante e chamadas por seção, cada uma com **mensagem pré-preenchida** conforme a área de interesse (divórcio, inventário, usucapião…). |
| ⚡ **Performance** | Imagens em WebP com `srcset` responsivo (480 px a 2000 px), fontes auto-hospedadas em `woff2`, *lazy loading* e JavaScript mínimo, sem dependências. |
| 🔎 **SEO local** | Dados estruturados Schema.org (`LegalService`, `Person`, `FAQPage`, `BreadcrumbList`), Open Graph, `sitemap.xml` e `robots.txt` gerados dinamicamente. |
| 📱 **Responsivo** | Layout pensado mobile-first, com menu adaptado e imagem de destaque própria para telas pequenas. |
| ♿ **Acessibilidade** | HTML semântico, rótulos ARIA no menu e respeito a `prefers-reduced-motion` nas animações de entrada. |
| 🔒 **Boas práticas de servidor** | `.htaccess` com HTTPS forçado, remoção do `www`, URLs sem `.php` e bloqueio de acesso direto às pastas internas. |
| 🧩 **Fácil manutenção** | Contatos, endereço, horários e áreas de atuação centralizados em arquivos de configuração. Para atualizar o site, basta editar um único arquivo. |

---

## 🧭 Estrutura da página

1. **Hero:** chamada principal com foto do advogado e botão para contato.
2. **Faixa de confiança:** diferenciais do escritório em destaque.
3. **Áreas de atuação:** 8 áreas, entre elas Família, Sucessões, Usucapião, Regularização de Imóveis, Contratos, Consumidor e Seguros.
4. **O advogado:** apresentação do profissional por trás do escritório.
5. **Como funciona:** o atendimento explicado etapa por etapa.
6. **O escritório:** seção com vídeo de fundo do espaço físico.
7. **Contato:** chamada final, endereço, horários e canais de atendimento.

Além disso: página de **Política de Privacidade** (LGPD) e página **404** personalizada.

---

## 🗂️ Organização do código

```
pererabatista-site/
├── index.php                    # Landing page
├── politica-de-privacidade.php  # Política de privacidade (LGPD)
├── 404.php                      # Página de erro personalizada
├── sitemap.php / robots.php     # Gerados a partir da configuração
├── .htaccess                    # HTTPS, URLs limpas e segurança
│
├── config/
│   ├── site.php                 # Dados do escritório (contato, endereço, horários…)
│   └── areas.php                # Conteúdo das áreas de atuação
│
├── includes/                    # Componentes reutilizáveis
│   ├── head.php                 # Meta tags, Open Graph e Schema.org
│   ├── header.php / footer.php
│   ├── whatsapp-float.php
│   └── helpers.php
│
└── assets/
    ├── css/style.css            # Design system em variáveis CSS
    ├── js/main.js               # Menu, header e animações (JS puro)
    ├── fonts/                   # Lora e Inter auto-hospedadas
    ├── img/                     # Imagens otimizadas em WebP
    └── video/                   # Vídeo do escritório
```

---

## 🚀 Rodando localmente

Só é preciso ter o **PHP 8+** instalado.

```bash
git clone https://github.com/Simionato4/pererabatista-site.git
cd pererabatista-site
php -S localhost:8000
```

Depois, abra **http://localhost:8000** no navegador.

> As regras de URL amigável do `.htaccess` só funcionam no Apache. No servidor embutido do PHP, acesse as páginas com a extensão `.php`.

---

## 👨‍💻 Desenvolvido por

**Gabriel Simionato**: design, desenvolvimento e publicação.

[![GitHub](https://img.shields.io/badge/GitHub-Simionato4-181717?style=flat-square&logo=github)](https://github.com/Simionato4)

<sub>Projeto feito para cliente. O conteúdo, a marca e as imagens pertencem à PereraBatista Advocacia e estão aqui apenas para fins de portfólio.</sub>
