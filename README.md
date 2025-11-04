# ProjectTrackAPI

API REST para gerenciamento de projetos e tarefas.  
Desenvolvida com **Laravel** e **PHP 8.3+**, utilizando **Docker** para ambiente de desenvolvimento.

---

## 🚀 Instalação

### 🧩 Requisitos
Antes de começar, garanta que possui instalado:
- **Docker Desktop** ou **Docker Engine + Docker Compose**
- **PHP 8.3+**
- **Composer**
- **Git**

### ⚙️ Passos para Instalação

1. **Copie o arquivo de ambiente:**
   ```bash
   cp .env.example .env
   ```

2. **Configure as variáveis de ambiente**  
   Ajuste o arquivo `.env` conforme o banco de dados e portas desejadas.

3. **Suba os containers:**
   ```bash
   docker compose up -d
   ```

4. **Instale as dependências do Laravel:**
   ```bash
   docker compose exec app composer install
   ```

5. **Gere a key da aplicação:**
   ```bash
   docker compose exec app php artisan key:generate
   ```

7. **Execute as migrações:**
   ```bash
   docker compose exec app php artisan migrate
   ```

Após esses passos, a API estará disponível em:
```
http://localhost:8000
```

---

## 📂 Estrutura do Projeto

- `app/Models` → Modelos principais da aplicação  
- `app/Http/Controllers` → Lógica dos endpoints  
- `routes/api.php` → Definição das rotas  
- `database/migrations` → Estrutura do banco de dados  
- `tests/` → Testes automatizados  

---

## 🔑 Principais Funcionalidades

- CRUD de **projetos**
- CRUD de **tarefas**
- Filtros avançados e paginação
- Validação com Form Requests
- Suporte a containers com **Docker**

---

## 🧠 Tecnologias Utilizadas

- **Laravel 12**
- **PHP 8.3+**
- **MySQL 8**
- **Docker / Docker Compose**
- **Repository Pattern**
- **PHPUnit**

---

## 🐳 Docker Compose vs Laravel Sail

Este projeto utiliza **Docker Compose nativo** ao invés de **Laravel Sail**.

### Diferenças:

| Aspecto | Docker Compose | Laravel Sail |
|---------|----------------|--------------|
| **Controle** | Total controle sobre Dockerfile e serviços | Abstração automática |
| **Customização** | Alta - configure tudo manualmente | Limitada aos presets do Sail |
| **Comandos** | `docker compose exec app` | `./vendor/bin/sail` |
| **Peso** | Apenas containers necessários | Inclui ferramentas extras |
| **Aprendizado** | Ensina Docker real | Mais fácil para iniciantes |

### Por que Docker Compose?

✅ **Controle total** sobre configuração de containers  
✅ **Leveza** - apenas PHP-FPM, Nginx e MySQL  
✅ **Produção-ready** - mesma estrutura para deploy  
✅ **Padrão da indústria** - conhecimento transferível  
✅ **Sem dependências** do vendor do Laravel  

---

## 🧪 Testes

Execute os testes da aplicação:
```bash
docker compose exec app php artisan test
```

---

## 👥 Autor

**Rafael Pires**  
Desenvolvedor Front-end e entusiasta de arquitetura limpa.
