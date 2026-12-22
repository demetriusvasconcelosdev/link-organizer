# Organizador de Links

Save web links and organize them by category.

## Run locally

Use PHP 8.4+ with PDO SQLite. Run `php -S 127.0.0.1:8000 -t public public/index.php`. POST email and password (10–72 bytes) as JSON to /register then /login. Send the returned bearer token in Authorization.

GET or POST /links with fields title url category. Filter with ?q=. Append /ID to GET, PUT or DELETE one record. This is a standalone PHP API without a web framework or UI.

## Project structure

The Bookmark value object validates input. Collection scopes every operation to the logged-in owner. The Records port separates application code from SQLite. Only public/ should be served.

## Verification

Exercise registration, login and the documented collection routes with an isolated local database.

<!-- fluxo -->
## Organização de links

Cadastre a conta, obtenha o token e salve o link com título e categoria. Consulte o item, edite-o e remova-o.

### Regras de negócio

- Os três campos são obrigatórios. A URL deve ser válida e usar HTTP ou HTTPS.
- O token Bearer identifica o proprietário. A consulta e as alterações ficam restritas aos registros dessa conta.

### Fluxo HTTP verificado

| Etapa | Ação | Requisição | HTTP |
| ---: | --- | --- | ---: |
| 1 | Criar conta | `POST /register` | 201 |
| 2 | Iniciar sessão | `POST /login` | 200 |
| 3 | Criar registro | `POST /links` | 201 |
| 4 | Listar registros | `GET /links` | 200 |
| 5 | Consultar por ID | `GET /links/{id}` | 200 |
| 6 | Atualizar dados | `PUT /links/{id}` | 200 |
| 7 | Remover registro | `DELETE /links/{id}` | 200 |

### Swagger e exemplos

O [contrato OpenAPI](docs/fluxo/openapi.json) reúne as operações do exemplo e as respostas da execução local em `http://127.0.0.1:8000`. Use credenciais de teste próprias e os valores de sessão devolvidos pela sua instância.

<details>
<summary>Abrir o contrato no Swagger UI local</summary>

Na raiz do repositório, execute o comando abaixo e abra [o Swagger UI](http://127.0.0.1:8091). O contêiner serve a documentação. Inicie a aplicação separadamente para consultar as rotas. As chamadas pelo navegador dependem das permissões de origem da API.

```sh
docker run --rm -p 127.0.0.1:8091:8080 \
  -v "$PWD/docs/fluxo:/exemplos:ro" \
  -e SWAGGER_JSON=/exemplos/openapi.json swaggerapi/swagger-ui
```

</details>

**1. Swagger UI com as operações de organização de links**

![Swagger UI com as operações de organização de links](docs/fluxo/1.png)

**2. Criar registro no Swagger UI**

![Criar registro no Swagger UI](docs/fluxo/2.png)
<!-- /fluxo -->
