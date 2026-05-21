# TavernBoard

## Trabalho Acadêmico — Cloud Computing

TavernBoard é uma aplicação web desenvolvida como trabalho acadêmico da disciplina de Cloud Computing do curso de Sistemas de Informação.

O projeto consiste em um fórum online temático para RPG de mesa, permitindo que usuários criem, editem, removam e visualizem tópicos e comentários relacionados a campanhas, personagens, sessões, regras e lore de jogos de RPG.

A aplicação foi desenvolvida utilizando arquitetura multicontainer com Docker e Docker Compose, simulando um ambiente real de Cloud Computing.

---

# Tecnologias Utilizadas

- Laravel 12
- PHP 8.3
- PostgreSQL 16
- Docker
- Docker Compose
- TailwindCSS

---

# Funcionalidades

## CRUD de Tópicos
- Criar tópicos
- Visualizar tópicos
- Editar tópicos
- Remover tópicos

## CRUD de Comentários
- Criar comentários
- Visualizar comentários
- Editar comentários
- Remover comentários



# Para executar o projeto, é necessário ter o Docker e o Docker Compose instalados.

## 1. Clonar o repositório

```bash
git clone https://github.com/viniciusVitorio/tavernBoard.git
```

## 2. Acessar a pasta do projeto

```bash
cd forum-online
```

## 3. Subir os containers

```bash
docker compose up --build
```

## 4. Acessar a aplicação

```bash
http://localhost:8000
```


## 5. Caso seja a primeira execução

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```


## DockerHub

```base
viniciusvitorio/tavernboard:latest
```