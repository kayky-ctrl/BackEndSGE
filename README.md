# 📦 Sistema de Controle de Insumos (API)

Sistema centralizado para controle de estoque de insumos industriais (Rolamentos, Ventoinhas e outros), com foco em rastreabilidade, níveis de acesso e organização visual.

---

## 🚀 Visão Geral do Projeto
O objetivo principal é garantir a integridade dos dados e o controle rigoroso de inventário através de:
* **Rastreabilidade:** Registro de quem retirou, o que, quando e quanto.
* **Segurança:** Separação clara entre perfis de Administrador e Operador.
* **Organização:** Sistema visual de cores para status de disponibilidade.

---

## 🔐 Níveis de Acesso e Permissões

### 🛠️ Perfil Administrador (Gestão Total)
* **Produtos:** Cadastro, edição e exclusão (Soft Delete).
* **Usuários:** Criação, edição e ativação/desativação de contas.
* **Categorias:** Configuração e normalização inteligente de nomes.
* **Auditoria:** Acesso total ao log de movimentações e histórico.

### 👤 Perfil Operador (Movimentação)
* **Consulta:** Visualização do estoque em tempo real com busca dinâmica.
* **Movimentação:** Registro de entradas e saídas (retiradas).
* **Filtros:** Busca instantânea por nome, código ou categoria.

---

## 💡 Regras de Negócio Implementadas

### 1. Catálogo e Categorização
* **Identificação Única:** O sistema impede a duplicidade de nomes/códigos técnicos.
* **Categorias Inteligentes:** Ao selecionar "Outros", o sistema cria a categoria e normaliza o texto (Ex: "Rolamentos" vs "rolamento") para evitar duplicatas.
* **Soft Delete:** Produtos "excluídos" permanecem no banco de dados para integridade histórica, mas ficam invisíveis no sistema.

### 2. Controle de Movimentação (Saídas)
* **Bloqueio de Saldo Negativo:** O sistema cancela automaticamente qualquer retirada superior à quantidade disponível em estoque.
* **Consistência de Dados:** Uso de transações de banco de dados (`DB::transaction`) para garantir que a atualização do saldo e o registro do log ocorram sem erros.

### 3. Sinalização Visual (Status)
O sistema calcula o status com base na quantidade:
* **⚫ Preto (Normal):** Estoque em nível adequado.
* **🔴 Vermelho (Crítico):** Quantidade igual ou inferior ao estoque mínimo de segurança.
* **🔵 Azul (Pedido):** Marcado manualmente como solicitado ao fornecedor.

---

## 🛠️ Tecnologias e Requisitos
* **Framework:** Laravel 11
* **Autenticação:** Laravel Sanctum (Tokens de Acesso)
* **Banco de Dados:** MySQL / PostgreSQL
* **PHP:** ^8.2

---

## 📋 Principais Endpoints

### Autenticação
* `POST /api/login`: Autentica e gera token de acesso.
* `POST /api/logout`: Revoga o token atual.

### Movimentações
* `POST /api/movements`: Registra entrada/saída de itens.
* `GET /api/movements/history`: (Admin) Lista histórico paginado de logs.

### Gestão de Produtos
* `GET /api/products`: Lista produtos com busca dinâmica.
* `POST /api/products`: (Admin) Cadastra novo produto/categoria.
* `DELETE /api/products/{id}`: (Admin) Desativa um produto (Soft Delete).

### Gestão de Usuários (Admin)
* `GET /api/users`: Lista todos os usuários.
* `PATCH /api/users/{id}/status`: Ativa ou desativa um usuário.

---

## ⚙️ Como Instalar

1. Clone o repositório.
2. Execute `composer install`.
3. Configure o arquivo `.env` com suas credenciais de banco de dados.
4. Execute `php artisan migrate --seed` para criar as tabelas e usuários iniciais.
5. Inicie o servidor com `php artisan serve`.