# API REST – PHP MVC + MariaDB

## Estrutura do Projeto

```
api-rest/
├── public/
│   ├── index.php          ← Front Controller (ponto de entrada)
│   └── .htaccess          ← Rewrite rules + CORS + segurança
├── app/
│   ├── core/
│   │   ├── Database.php   ← Singleton PDO (MariaDB)
│   │   ├── Router.php     ← Roteador HTTP
│   │   └── Response.php   ← Helper JSON
│   ├── controllers/
│   │   └── ClaudeController.php
│   └── models/
│       └── ClaudeModel.php
└── config/
    ├── database.php       ← Credenciais do banco
    └── migration.sql      ← DDL + seeds
```

---

## Configuração Rápida

### 1. Banco de dados
```bash
mysql -u root -p < config/migration.sql
```

### 2. Credenciais
Edite `config/database.php`:
```php
define('DB_USER', 'root');
define('DB_PASS', 'sua_senha');
```

### 3. Virtual Host (Apache)
```apache
<VirtualHost *:80>
    ServerName api.local
    DocumentRoot /var/www/api-rest/public
    <Directory /var/www/api-rest/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 4. Módulo rewrite (Ubuntu/Debian)
```bash
sudo a2enmod rewrite headers
sudo systemctl restart apache2
```

---

## Rotas da API

| Método   | Rota          | Descrição                  |
|----------|---------------|----------------------------|
| `GET`    | `/claude`     | Lista todos os registros   |
| `GET`    | `/claude/:id` | Retorna um registro por ID |
| `POST`   | `/claude`     | Cria novo registro         |
| `PUT`    | `/claude/:id` | Atualiza registro          |
| `DELETE` | `/claude/:id` | Remove registro            |

---

## Campos do Recurso `/claude`

| Campo        | Tipo           | Obrigatório | Descrição            |
|--------------|----------------|-------------|----------------------|
| `peso`       | decimal (kg)   | Sim         | Ex: `72.50`          |
| `altura`     | decimal (m)    | Sim         | Ex: `1.78`           |
| `cor_cabelo` | string (≤50)   | Sim         | Ex: `"castanho"`     |
| `cor_olho`   | string (≤50)   | Sim         | Ex: `"verde"`        |

---

## Testando no Postman

### GET – Listar todos
```
GET http://api.local/claude
```

### GET – Buscar por ID
```
GET http://api.local/claude/1
```

### POST – Criar registro
```
POST http://api.local/claude
Content-Type: application/json

{
    "peso": 75.00,
    "altura": 1.80,
    "cor_cabelo": "castanho",
    "cor_olho": "verde"
}
```

### PUT – Atualizar (pode enviar só os campos que mudam)
```
PUT http://api.local/claude/1
Content-Type: application/json

{
    "peso": 78.00,
    "cor_cabelo": "preto"
}
```

### DELETE – Remover
```
DELETE http://api.local/claude/1
```

---

## Padrão de Resposta

### Sucesso
```json
{
  "status": "success",
  "message": "Registro criado com sucesso.",
  "data": {
    "id": 5,
    "peso": "75.00",
    "altura": "1.80",
    "cor_cabelo": "castanho",
    "cor_olho": "verde",
    "created_at": "2025-04-01 14:32:00",
    "updated_at": "2025-04-01 14:32:00"
  }
}
```

### Erro
```json
{
  "status": "error",
  "message": "Dados inválidos.",
  "detail": [
    "Campo 'peso' é obrigatório.",
    "Campo 'altura' deve ser numérico entre 0.01 e 3.00 (m)."
  ]
}
```

---

## Códigos HTTP utilizados

| Código | Situação                          |
|--------|-----------------------------------|
| 200    | OK (GET, PUT, DELETE)             |
| 201    | Created (POST)                    |
| 400    | Bad Request (body inválido)       |
| 404    | Not Found (ID inexistente)        |
| 422    | Unprocessable Entity (validação)  |
| 500    | Internal Server Error             |
