# Imersão PHP

Uma base de aplicação limpa (sem frameworks), para estudos em PHP Orientado a objetos.

Essa estrutura já está dockerizada, então basta ter o docker compose rodando em seu computador que é pra dar tudo certo.

## Tecnologias

- PHP 8.3
- MySQL
- nginx

## Como usar

Primeiro basta clonar o repositório

`git clone https://github.com/alessandrofeitoza/setup-php-docker`

Agora entre na pasta com o terminal 

`cd setup-php-docker`

E agora basta rodar o docker

`docker-compose up -d`

Pronto,é sucesso!

Acesse o http://localhost:8080


## Para alterar alguma coisa

Dentro da pasta `public` existe um arquivo `index.php`, altere-o, salve e dê um F5 lá no navegaro <http://localhost:8080>

## Configuração do Banco de Dados

As variáveis de ambiente podem ser configuradas no arquivo `.env`. Veja o exemplo em `.env.example`.

| Variável | Padrão |
|----------|--------|
| DB_HOST | localhost |
| DB_NAME | db_name |
| DB_USER | root |
| DB_PASSWORD | (vazio) |

### Para entrar no banco de dados

`docker compose exec mysql bash`

O usuario do banco é `user` e a senha é `password`

> Basta logar no mysql: `mysql -u user -ppassword`;

Agora é só copiar o conteudo do arquivo [db.sql](db.sql), dá um enter e tá pronto o sorvetinho.

## Monitoramento

O MySQL está configurado com `slow_query_log` para registrar consultas lentas (>2s) em produção.

Log: `/var/log/mysql/slow.log`