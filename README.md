# SETUP PHP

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

Crie o arquivo .env com base no .env.example

Defina o usuário e senha do banco de dados

`docker-compose up -d`

Pronto,é sucesso!

Acesse o http://localhost:8080


## Para alterar alguma coisa

Dentro da pasta `public` existe um arquivo `index.php`, altere-o, salve e dê um F5 lá no navegador <http://localhost:8080>

## Para entrar no banco de dados
`docker compose exec mysql bash`

Utilize as credenciais definidas no arquivo .env

> Basta logar no mysql: `mysql -u user -ppassword`;

Agora é só copiar o conteudo do arquivo [db.sql](db.sql), dá um enter e tá pronto o sorvetinho.