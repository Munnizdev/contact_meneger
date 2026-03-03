# Sistema de Gestão de Contatos

Aplicação web desenvolvida em PHP com arquitetura MVC para gerenciar contatos pessoais ou corporativos.

## Tecnologias

- PHP 8+
- MySQL
- PDO
- HTML5
- CSS3
- Bootstrap 5
- jQuery + AJAX

## Funcionalidades

- CRUD completo (Cadastrar, Listar, Editar, Excluir)
- Busca dinâmica por nome ou email
- Ordenação por nome ou data de cadastro
- Paginação de resultados
- Upload de foto do contato
- Persistência de filtros via localStorage
- Proteção contra SQL Injection e XSS

## Como executar

1. Criar o banco de dados:

``bash
mysql -u root -p < banco.sql

2. Iniciar servidor PHP no diretório public:

php -S localhost:8000 -t public

3. Abrir no navegador:

http://localhost:8000


## Implementações futuras

Essas serão as próximas atualizações da versão 2.0:

*Autenticação de usuários e controle de acesso

*Dashboard com estatísticas de contatos

*Exportação de contatos para CSV ou PDF

*Notificações de aniversários e eventos importantes