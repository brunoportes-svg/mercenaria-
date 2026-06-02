# Mercenaria

Este projeto é um sistema simples de gerenciamento de ferramentas e categorias, construído com Laravel 12 e PHP 8.2.

## O que o site faz

- Permite cadastrar categorias de ferramentas.
- Permite cadastrar ferramentas com dados como nome, material, tensão, setor, quantidade e categoria.
- Permite adicionar imagem da ferramenta durante criação ou edição.
- Exibe a imagem da ferramenta na lista e no detalhe.
- Oferece edição e exclusão de ferramentas.
- Funciona com autenticação, protegendo as rotas de administração.

## Principais funcionalidades

- `Categorias`: CRUD para categorias de ferramentas.
- `Ferramentas`: CRUD para ferramentas com upload de imagem.
- Upload de imagem armazenado em `storage/app/public/ferramentas`.
- Visualização de imagem com URL pública via `storage`.

## Como usar

1. Copie o arquivo `.env.example` para `.env`.
2. Configure o banco de dados MySQL em `.env`.
3. Rode `composer install` para instalar dependências.
4. Rode `php artisan key:generate`.
5. Rode `php artisan migrate` para criar as tabelas.
6. Rode `php artisan storage:link` para tornar as imagens acessíveis.
7. Rode `php artisan serve` para iniciar o servidor local.

## Rotas importantes

- `/categorias` ? listar e gerenciar categorias.
- `/ferramentas` ? listar e gerenciar ferramentas.
- `/ferramentas/create` ? formulário para criar ferramenta com imagem.
- `/ferramentas/{id}/edit` ? editar ferramenta existente.

## Estrutura de dados

- `ferramentas`:
  - `nome`
  - `material`
  - `tensao`
  - `setor`
  - `quantidade`
  - `categoria_id`
  - `image`
- `categorias`:
  - `name`

## Observações

- As imagens são salvas no disco `public` através do storage link.
- O projeto é baseado em Laravel, então boa parte da lógica está em controllers, models e views Blade.

---

Este README descreve o funcionamento do site para quem está vendo o projeto pela primeira vez.
