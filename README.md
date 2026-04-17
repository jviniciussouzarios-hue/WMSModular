<h1 align="center">
  <br>
  📦 WMSModular Enterprise
  <br>
</h1>

<h4 align="center">Sistema de Gestão de Armazém de Alta Performance com Motor FEFO e Controle de Perecibilidade</h4>

<p align="center">
  <a href="#proposta"><img src="https://img.shields.io/badge/PHP-8.2+-777BB4.svg?style=flat-square&logo=php" alt="PHP Version"></a>
  <a href="#proposta"><img src="https://img.shields.io/badge/MySQL-8.0+-4479A1.svg?style=flat-square&logo=mysql" alt="MySQL Version"></a>
  <a href="#design"><img src="https://img.shields.io/badge/UI-Enterprise_Dark-111827.svg?style=flat-square" alt="Enterprise Dark UI"></a>
  <a href="#licença"><img src="https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square" alt="License"></a>
</p>

<p align="center">
  <a href="#sobre">Sobre o Projeto</a> •
  <a href="#funcionalidades">Funcionalidades</a> •
  <a href="#tecnologias">Tecnologias</a> •
  <a href="#instalação">Instalação</a> •
  <a href="#diferenciais">Diferenciais</a>
</p>

---

## 🎯 Sobre o Projeto

O **WMSModular** é um Sistema de Gerenciamento de Armazém (WMS - Warehouse Management System) de grau corporativo construído para resolver o desafio complexo da gestão de estoque de produtos com validade (shelf life). 

Indo além do controle de estoque tradicional (onde 1 Produto = 1 Quantidade Global), o WMSModular utiliza uma arquitetura baseada em **Lotes**, permitindo o rastreamento individualizado de remessas e a aplicação implacável do motor **FEFO (First Expired, First Out - Primeiro a Vencer, Primeiro a Sair)**.

Isto não apenas garante que o produto correto seja expedido, mas minimiza drasticamente as perdas por perecibilidade financeiras com a visualização preventiva e o exclusivo *Gantt de Validade*.

## ✨ Funcionalidades Core

* 🏷️ **Arquitetura Produto vs. Lote:** Separação estrita entre o catálogo de SKUs e a rastreabilidade física.
* ⚡ **Motor de Despacho FEFO Automático:** Saídas consumindo automaticamente do lote mais próximo do vencimento para evitar quebras por perecibilidade.
* 📊 **Dashboard Executive-Class:** Métricas de alto impacto exibidas em "tempo real":
  * _Valor Total em Estoque_ vs _Valor Financeiro em Risco_ (vencendo em até 30 dias).
  * Taxa de Ruptura de Estoque dinâmica.
  * Gráfico de histórico de Consumo Mensal e distribuição monetária por Categorias.
* 📅 **Gantt de Perecibilidade (Shelf Life):** Visualização matricial preditiva exclusiva indicando o período crítico de lotes se aproximando da validade, para tomadas de decisão de queima de estoque/promoção.
* 🛡️ **Segurança e Auditoria:** 
  * `Audit Log` Imutável: Gravação intrínseca de todas as ações de usuários, entidades modificadas, e IPs envolvidos.
  * Autenticação via `Bcrypt`.
* 🔄 **Migrações e Modelagem Avançada:** Auto-Seed dinâmico com auto-migração de banco de dados diretamente via Singleton PDO connection.

## 🛠️ Tecnologias

Optou-se por uma "Vanilla Stack" limpa, robusta e de altíssimo desempenho, dispensando a sobrecarga de frameworks monolíticos (como Laravel/Symfony) em favor de uma arquitetura leve, transparente e orientada a objetos (MVC).

- Base: **PHP 8.2+** (Backend Orientado a Objetos - Clean MVC)
- Database: **MySQL 8.0+** (Relacionamentos FK, Indexes otimizados)
- Interface/Styling: **Vanilla CSS3** com *Design System* Enterprise Dark personalizado (Responsivo + Glassmorphism UX).
- Funcionalidades Frontend: **Vanilla JavaScript (ES6)** e HTML5 nativo de alto rendimento.
- Motor de Gráficos Nativos via HTML5 CanvasAPI.

## 🚀 Como Executar Localmente

### Pré-requisitos
- Servidor Web (Apache/Nginx local) e PHP 8.2 ou superior (XAMPP/MAMP).
- Servidor MySQL.

### Passo 1: Clonar e Mover
Clone o repositório dentro do seu diretório público ou de documentos e modifique o nome da pasta localmente para `WMSModular`.
```bash
git clone https://github.com/SeuUsuario/WMSModular.git C:/xampp/htdocs/WMSModular
```

### Passo 2: Banco de Dados
Crie a database no seu servidor MySQL local. A migração das tabelas será automática.
```sql
CREATE DATABASE invphp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Passo 3: Credenciais do DB
O arquivo de banco de dados se ajustará para sua configuração em `config/database.php`. Modifique o banco, usuário e senha conforme a necessidade.
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'invphp');
define('DB_USER', 'root');
define('DB_PASS', ''); // Senha padrao
```

### Passo 4: Rodar o WMS!
Acesse do seu navegador:
```text
http://localhost/WMSModular/
```
Após o primeiro acesso a migração rodará e o usuário de administrador estará disponível:
- **Login:** `admin`
- **Senha:** `admin123`

### Opcional: Dados de Teste Sensatos
Para popular a base de dados do App limpo para testar, abra seu terminal SQL ou client e extraia/sourceie o script `seed_test_data.sql` incluído no projeto.

## 🎨 Enterprise Dark Design System

O WMSModular aplica conceitos modernos de UI/UX, substituindo painéis administrativos de interface defasada, pesada e branca por uma estética vibrante, minimalista e moderna:
- Tons pastéis imersivos de fundo escuro `(--bg-deep)`.
- Cards com profundidades e micro-animações.
- Destaques suaves nas interações ativas e badging color-coded semântico.
- Tipografia primária sans-serif (*Inter*) com tabelamento de métricas em tipo Monospace (*Jetbrains Mono*).

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo [LICENSE.md](LICENSE.md) para maiores detalhes.
