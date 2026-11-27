# Streaming / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Plataforma de streaming (OTT) em Laravel 11 + Tailwind: lado consumidor (home com carrosséis, catálogo, detalhe do título, player mock, minha lista, planos) e painel de gestão com dashboard (assinantes, churn, horas, MRR), conteúdo, assinantes e audiência. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Home com carrosséis e hero de destaque
- Catálogo, detalhe do título e player mock
- Minha lista e continue assistindo
- Dashboard: assinantes, churn, horas, MRR
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Home: Hero e carrosséis
- Título: Detalhe e episódios
- Player: Reprodução (mock)
- Dashboard: Assinantes e MRR

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `admin@stream.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/streaming-react
- Vue 3: https://github.com/danilo62x/streaming-vue3
- Angular 19: https://github.com/danilo62x/streaming-angular
- HTML estático: https://github.com/danilo62x/streaming-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
