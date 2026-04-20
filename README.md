## Implementação

Este repositório agora contém o plugin `Apiki Favorites`, desenvolvido em PHP orientado a objetos e compatível com PHP 5.6+.

### O que foi implementado

- Favoritar post para usuário logado;
- Desfavoritar post para usuário logado;
- Persistência em tabela customizada no banco de dados (`wp_apiki_favorites`, respeitando o prefixo do WordPress);
- Endpoints via WP REST API.

### Estrutura principal

- `apiki-favorites.php`: bootstrap do plugin;
- `src/class-apiki-favorites-plugin.php`: inicialização e registro do controller REST;
- `src/class-apiki-favorites-database.php`: criação da tabela no `activate`;
- `src/class-apiki-favorites-repository.php`: camada de persistência;
- `src/class-apiki-favorites-rest-controller.php`: rotas e regras de negócio REST.

### Rotas REST

Namespace: `apiki-favorites/v1`

- `POST /wp-json/apiki-favorites/v1/favorites/{post_id}`
  - Favorita o post informado.
- `DELETE /wp-json/apiki-favorites/v1/favorites/{post_id}`
  - Desfavorita o post informado.
- `GET /wp-json/apiki-favorites/v1/favorites`
  - Lista os IDs de posts favoritados pelo usuário logado.

### Regras aplicadas

- Apenas usuários autenticados acessam as rotas;
- O `post_id` deve existir;
- Não permite favoritar o mesmo post duas vezes (retorna `409`);
- Não permite desfavoritar um favorito inexistente (retorna `404`).

### Interface no front-end

- Em posts comuns (`post`, template single), para usuário logado, o plugin adiciona automaticamente um botão ao final do conteúdo.
- O botão alterna entre `Favoritar` e `Desfavoritar` e chama a REST API sem recarregar a página.
- Se o tema não renderizar `the_content` da forma esperada, use o shortcode `[apiki_favorite_button]`.
- Para listar favoritos do usuário logado, use o shortcode `[apiki_favorites_list]`.

---

## Testando a API com Postman (Senha de aplicativo)

Use este passo a passo para chamar os endpoints sem receber `401 Unauthorized`. Abaixo há **espaço reservado** entre as etapas para você colar prints das requisições e respostas quando quiser.


### 1. Ativar o plugin e criar a senha de aplicativo

1. No WordPress, ative o plugin **Apiki Favorites** (isso cria a tabela no banco na ativação).
2. Acesse **Usuários → Perfil** (ou edite o usuário desejado).
3. Em **Senhas de aplicativo**, informe um nome (ex.: `Postman`) e clique para gerar.
4. Copie a senha gerada e guarde com segurança — ela não será exibida de novo.

![alt text](image.png)
<br>
<br>

### 2. Ambiente local (XAMPP / HTTP)

Em `http://localhost` o WordPress pode restringir senhas de aplicativo sem HTTPS e o Apache pode não repassar o header `Authorization`. Se o Postman retornar `401`, confira:

**`wp-config.php`** (acima de `/* That's all, stop editing! */`):

```php
define( 'WP_ENVIRONMENT_TYPE', 'local' );
```

**`.htaccess` na raiz do WordPress** — logo após `RewriteEngine On`, inclua:

```apache
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
```

Reinicie o Apache no XAMPP após alterar o `.htaccess`.

![alt text](image-1.png)
<br>
<br>

### 3. Configurar o Postman — Basic Auth

1. Crie uma nova requisição ou use uma Collection.
2. Aba **Authorization** → tipo **Basic Auth**.
3. **Username:** o **nome de usuário** da conta WordPress (login), não necessariamente o e-mail.
4. **Password:** a **senha de aplicativo** gerada no passo 1 (se o WordPress mostrou com espaços, use **sem espaços** no Postman).

O Postman enviará o header `Authorization: Basic ...` automaticamente.

![alt text](Imagem-9.png)
<br>
<br>

### 4. Montar a URL base

Substitua pelo seu caminho real. Exemplos:

- `http://localhost/wordpress/wp-json/apiki-favorites/v1/...`
- `https://seu-dominio.com/wp-json/apiki-favorites/v1/...`

Namespace do plugin: `apiki-favorites/v1`.
<br>
<br>

### 5. Listar favoritos do usuário autenticado

- **Método:** `GET`
- **URL:** `{BASE}/wp-json/apiki-favorites/v1/favorites`

**Resposta esperada (200):** JSON com `user_id` e `post_ids` (array de IDs).

![alt text](Imagem-9.png)
<br>
<br>

### 6. Favoritar um post

- **Método:** `POST`
- **URL:** `{BASE}/wp-json/apiki-favorites/v1/favorites/{post_id}`

Troque `{post_id}` por um ID de post que exista no site.

**Resposta esperada (201):** JSON com `favorited: true`, `post_id` e `user_id`.

Se o post já estiver favoritado: **409**.

![alt text](Imagem-7.png)
<br>
<br>

### 7. Desfavoritar um post

- **Método:** `DELETE`
- **URL:** `{BASE}/wp-json/apiki-favorites/v1/favorites/{post_id}`

**Resposta esperada (200):** JSON com `favorited: false`, `post_id` e `user_id`.

Se não existir favorito para esse usuário/post: **404**.

![alt text](Imagem-8.png)
<br>
<br>

### 8. Checklist rápido se ainda retornar 401

- Plugin ativo e usuário com senha de aplicativo válida (não revogada).
- Basic Auth com **login** + **senha de aplicativo** (não a senha normal do admin).
- `WP_ENVIRONMENT_TYPE` como `local` em HTTP, se necessário.
- Regra do `HTTP_AUTHORIZATION` no `.htaccess` no XAMPP.
- URL correta do `wp-json` (subpasta do WordPress no localhost).

### 9. Inteface

- Após o plugins ativo e todas a configurações de ambientes corretas será possivel visualizar o botão de favorito.
![alt text](Imagem-1.png)
- O botão favorito é visto apenas em `posts` caso necessário podera ser utilizado o `shortcode` na página.
![alt text](Imagem-2.png)
- Para listar os favoritos você pode criar uma página e adicionar o `shortcode` de lista de favoritos.
![alt text](Imagem-3.png)
![alt text](image-2.png)
- É necessário estar autenticado para visualizar o botão de `Favoritar` e as Listagens
![alt text](image-3.png)