# BirlaCar

Plataforma web de serviços automotivos desenvolvida como projeto integrador/TCC no **SENAI Jorge Mahfuz**.

O BirlaCar conecta clientes que precisam de ajuda com o veículo a prestadores de serviços automotivos, reunindo cadastro, login, áreas específicas para cliente, prestador e administrador, apresentação dos serviços e geração de pagamento via Pix com QR Code.

## Serviços apresentados

- Guincho 24 horas
- Recarga/auxílio de bateria
- Chaveiro automotivo
- Lava-rápido
- Auxílio de pane seca
- Troca de pneu

## Funcionalidades

- Página inicial institucional com apresentação dos serviços
- Cadastro e login de usuários
- Área do cliente
- Painel do prestador, com acompanhamento de solicitações
- Área administrativa
- Páginas individuais para cada serviço
- Banco de dados relacional com usuários, clientes, prestadores, endereços, veículos, serviços, avaliações, pagamentos, chat e notificações
- Geração de payload Pix e QR Code para pagamento

## Tecnologias

- PHP
- MySQL/MariaDB
- HTML5 e CSS3
- JavaScript
- Bootstrap e Font Awesome
- Composer
- `mpdf/qrcode` para geração do QR Code Pix

## Estrutura do projeto

```text
.
├── controllers/   # Regras de controle e conexão com o banco
├── css/           # Folhas de estilo
├── database/      # Script SQL de criação e dados de demonstração
├── imagens/       # Imagens utilizadas nas páginas
├── models/        # Modelos e lógica de acesso/organização dos dados
├── public/        # Páginas acessíveis ao usuário
│   ├── app/       # Scripts JavaScript das páginas
│   └── service/   # Páginas dos serviços automotivos
├── src/Pix/       # Geração do payload Pix
├── composer.json
└── index.php      # Página inicial
```

## Como executar localmente

### Pré-requisitos

- PHP 7.4 ou superior, com a extensão `mysqli`
- MySQL ou MariaDB
- Composer

### 1. Instale as dependências

```bash
composer install
```

### 2. Crie o banco de dados

Importe o arquivo `database/birlacar.sql` no MySQL/MariaDB.

> **Atenção:** o script apaga e recria o banco `birlaCar`. Execute apenas em ambiente local ou de testes. Os usuários, documentos e senhas incluídos são dados fictícios de demonstração acadêmica.

### 3. Configure as variáveis de ambiente

Use `.env.example` como referência e configure as variáveis no seu servidor local:

```text
DB_HOST=localhost
DB_NAME=birlaCar
DB_USER=root
DB_PASSWORD=

PIX_KEY=chave-pix-exemplo
PIX_MERCHANT_NAME=BIRLACAR
PIX_MERCHANT_CITY=SAO PAULO
PIX_DESCRIPTION=Pagamento para servico
PIX_TXID=BIRLACAR2025
PIX_AMOUNT=200.00
```

Não publique credenciais reais nem uma chave Pix pessoal no repositório.

### 4. Inicie o servidor local

Na raiz do projeto:

```bash
php -S localhost:8000
```

Depois acesse `http://localhost:8000`.

## Contexto acadêmico

Este repositório reúne a versão final organizada do projeto desenvolvido durante a formação técnica no SENAI Jorge Mahfuz. Ele foi mantido como registro do aprendizado em desenvolvimento web, modelagem de banco de dados, organização em camadas (páginas, controladores e modelos) e integração de pagamento via Pix.
