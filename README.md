
# Portal de Consulta Processual

> Desafio técnico: módulo de consulta e acompanhamento de processos judiciais.

O foco do projeto é a qualidade do frontend: componentes reutilizáveis, boa usabilidade e código organizado.

## Sumário

- [Como funciona](#como-funciona)
- [Tecnologias](#tecnologias)
- [Início rápido](#início-rápido)
- [Gestão do projeto](#gestão-do-projeto)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Comandos (Make)](#comandos-make)
- [Qualidade de código](#qualidade-de-código)
- [Variáveis de ambiente](#variáveis-de-ambiente)
- [Solução de problemas](#solução-de-problemas)
- [Documentação](#documentação)

## Como funciona

1. O Symfony renderiza a página com Twig.
2. Os controllers Stimulus, escritos em TypeScript, buscam os dados na API.
3. A tela é preenchida sem recarregar a página.

Tudo roda em containers Docker.

## Tecnologias

| Camada         | Ferramentas                                   |
| -------------- | ----------------------------------------------|
| Backend        | PHP 8.5+, Symfony 7.4, Doctrine ORM           |
| Frontend       | Twig, Stimulus, TypeScript, Sass, Bootstrap 5 |
| Banco de dados | MySQL 9.7                                     |
| Infraestrutura | Nginx, Docker e Docker Compose                |
| Qualidade      | PHPUnit, PHPStan, PHP-CS-Fixer, PHPMD         |
| Apoio          | Doctrine Fixtures, Symfony Web Profiler       |

## Início rápido

### Pré-requisitos

- Docker e Docker Compose
- Git
- Make (opcional, mas recomendado)

### 1. Clone o repositório

```bash
git clone https://github.com/rejmann/portal-juridico
cd portal-juridico
```

### 2. Rode a configuração inicial

```bash
make setup
```

Esse comando:

- copia `.env.dist` para `.env`
- instala o hook de pre-commit do Git
- sobe os containers
- instala as dependências do Composer
- executa as migrações do banco
- ajusta as permissões dos arquivos
- adiciona `portal-juridico.test` ao `/etc/hosts` (pode pedir sua senha de `sudo`)

### 3. Carregue os dados fictícios

```bash
make fixtures
```

Popula o banco com processos, partes e movimentações de exemplo.

### 4. Acesse

| Serviço | Endereço                                                       |
| ------- | -------------------------------------------------------------- |
| Web     | http://portal-juridico.test:8080 ou http://localhost:8080      |
| MySQL   | `localhost:3310`                                               |

## Gestão do projeto

As tarefas foram planejadas e acompanhadas no GitHub Projects, com status, prioridade e pull requests vinculados.

- [Ver o quadro do projeto](https://github.com/users/rejmann/projects/10)

## Estrutura do projeto

- **`src/PortalJuridico`**: as regras do negócio (processo, partes, movimentações)
- **`src/App`**: a ligação com a web (rotas, API, dados de exemplo)
- **`templates` e `assets`**: o que aparece na tela

### Scripts da pasta `cli/`

Cada script executa o comando correspondente dentro do container, sem precisar entrar nele.

| Script                 | O que faz                              |
| ---------------------- | -------------------------------------- |
| `cli/console`          | Console do Symfony                     |
| `cli/composer`         | Composer                               |
| `cli/tests`            | Testes                                 |
| `cli/phpstan`          | Análise estática                       |
| `cli/phpmd`            | Detecção de problemas                  |
| `cli/php-cs-fixer`     | Formatação de código                   |
| `cli/run-at-container` | Qualquer comando dentro do container   |

## Comandos (Make)

### Ambiente

```bash
make setup              # config inicial completa
make up                 # sobre ambiente de desenvolvimento
make composer-install   # instala as dependências PHP
make fix-permissions    # corrige as permissões dos arquivos
```

### Banco de dados

```bash
make migrate            # executa as migrations pendentes
make fixtures           # carrega os dados fictícios
make doctrine-diff      # gera uma migration com o diff das entidades
make empty-migration    # cria uma migration vazia
```

### TypeScript

Os controllers Stimulus ficam em `assets/controllers/*_controller.ts`. O build apenas remove os tipos, sem validá-los. Para validar, use `make ts-check`.

```bash
make ts-build           # compilar o TS
make ts-watch           # recompilar o TS a cada mudança
make ts-check           # validar os tipos
```

### Sass

```bash
make sass-build         # compilar o SCSS
make sass-watch         # recompilar o SCSS a cada mudança
```

### Qualidade e testes

```bash
make check              # executa todas as verificações
make tests              # executa todos os testes
make phpstan            # análise estática
make phpmd              # detecção de problemas
make php-cs-fixer       # corrige a formatação
make auto-fix           # corrige automaticamente o que for possível
```

## Qualidade de código

### Hook de pre-commit

Antes de cada commit, o hook executa:

1. verificação de sintaxe PHP
2. PHPStan
3. PHPMD
4. PHP-CS-Fixer

### Arquivos de configuração

| Arquivo                  | Ferramenta    |
| ------------------------ | ------------- |
| `phpstan.neon`           | PHPStan       |
| `phpmd.xml`              | PHPMD         |
| `phpunit.dist.xml`       | PHPUnit       |
| `.php-cs-fixer.dist.php` | PHP-CS-Fixer  |

### Padrões adotados

- Formatação PSR-12
- PHPStan no nível máximo
- Testes para todo código novo
- Classes e métodos públicos documentados

## Variáveis de ambiente

As principais variáveis ficam no `.env`, gerado a partir do `.env.dist`:

```env
APP_ENV=dev                      # Ambiente (dev/prod)
APP_SECRET=<secret>              # Chave secreta do Symfony
APP_DOMAIN=portal-juridico.test  # Domínio da aplicação
APP_PORT=8080                    # Porta da aplicação
DATABASE_URL=mysql://...         # Conexão com o banco de dados
REDIS_URL=redis://redis          # Conexão com o Redis
MAILER_DSN=null://null           # Envio de e-mails (desativado em dev)
```

## Solução de problemas

- **Erro de permissão:** rode `make fix-permissions`.
- **O site não carrega:** confira se o `/etc/hosts` tem `127.0.0.1 portal-juridico.test` e se a porta 8080 está livre. Também dá para acessar por http://localhost:8080.

### Comandos úteis

```bash
make up                   # sobe o ambiente (depois do primeiro setup)
cli/console <comando>     # executa o bin/console do Symfony no container
cli/console cache:clear   # limpa o cache, se necessario
```

## Documentação

- [Symfony](https://symfony.com/doc)
- [Stimulus](https://stimulus.hotwired.dev/handbook/introduction)
- [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html)
- [PHPUnit](https://phpunit.de/documentation.html)
- [PHPStan](https://phpstan.org/user-guide/getting-started)
