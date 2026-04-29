# WMSModular — Warehouse Management System

Sistema de gerenciamento de armazéns (WMS) desenvolvido em PHP 8.2+ com arquitetura MVC, interface **Enterprise Dark** e dados reais integrados via Kardex ALMOX.

---

## 🚀 Stack Técnica

| Camada | Tecnologia |
|---|---|
| **Backend** | PHP 8.2+ — MVC customizado (sem framework) |
| **Banco de Dados** | MySQL 8.0 — PDO, transações, FK com CASCADE |
| **Frontend** | HTML5 + Vanilla JS + CSS3 (Design System próprio) |
| **Gráficos** | HTML5 Canvas (BarChart, DonutChart nativos) |
| **Importação** | Python 3 + openpyxl (script `importar_kardex.py`) |
| **Segurança** | Sessões PHP, Bcrypt, CSRF tokens, audit log |

---

## 📦 Estrutura do Projeto

```
WMSModular/
├── config/                  # Configuração de banco e ambiente
├── controllers/             # Controllers MVC (Lote, Produto, Dashboard...)
├── core/                    # Base: Model, Controller, Router, DB, Security
├── models/                  # Models com queries otimizadas
├── views/                   # Views PHP (layouts, dashboard, lotes, produtos...)
│   ├── layouts/             # Header, Sidebar, Topbar
│   ├── dashboard/           # KPIs, gráficos, alertas
│   ├── lotes/               # Tabela de lotes + Gantt de perecibilidade
│   ├── produtos/            # CRUD de produtos
│   ├── movimentacoes/       # Histórico de movimentações
│   └── localizacoes/        # Endereços do armazém
├── public/
│   ├── css/app.css          # Design System completo (tokens, componentes, responsivo)
│   └── js/app.js            # Sidebar, tema dark/light, FloatingBalls
├── importar_kardex.py       # Importador real do KARDEX ALMOX.xlsx (v2.0)
├── migration_paintflow.sql  # Schema base (tabelas, FK, índices)
├── migration_historico_custo.sql  # Tabela de histórico mensal de custo
├── migration_kardex_v2.sql  # Campos adicionais (dt_ultima_saida, etc.)
├── KARDEX ALMOX.xlsx        # Fonte de dados real (118k linhas)
├── .env                     # Credenciais (não versionado)
└── index.php                # Entry point (router)
```

---

## 🛠️ Instalação

### 1. Configurar ambiente
```bash
# Copiar e editar credenciais
cp .env.example .env
```

```env
DB_HOST=localhost
DB_NAME=invphp
DB_USER=root
DB_PASS=sua_senha
```

### 2. Criar o banco
```bash
mysql -u root -p invphp < migration_paintflow.sql
mysql -u root -p invphp < migration_kardex_v2.sql
mysql -u root -p invphp < migration_historico_custo.sql
```

### 3. Importar dados reais do Kardex
```bash
pip install openpyxl python-dateutil
python importar_kardex.py "KARDEX ALMOX.xlsx"
mysql -u root -p invphp -e "SOURCE import_kardex_real.sql"
```

### 4. Acessar
```
http://localhost/WMSModular/
```

---

## 📊 Dashboard — KPIs e Funcionalidades

| Card | Descrição |
|---|---|
| 💰 **Valor em Estoque** | Total financeiro de todos os lotes com saldo > 0 |
| ⚠️ **Valor em Risco** | Lotes vencendo em ≤ 30 dias (exclui datas sentinela) |
| 📉 **Ruptura de Estoque** | % de SKUs abaixo do estoque mínimo configurado |
| 📦 **Total em Estoque** | Unidades físicas disponíveis |
| 📊 **Movimentação no Tempo** | Gráfico de barras — entradas vs saídas por mês |
| 🎯 **Valor por Categoria** | Donut chart — distribuição financeira por categoria |

### 🚨 Alertas Operacionais (novo)
Filtro de período no card de alertas:

| Filtro | Janela |
|---|---|
| **7d** | Próxima semana |
| **30d** | Próximo mês |
| **90d** | Trimestre |
| **180d** | Semestre |
| **365d** | 1 Ano |

- Mini dashboard de contagens por janela (vencidos / semana / mês / trimestre / semestre / ano)
- Exibe SKU + nome do produto em cada alerta
- Alertas de ruptura apenas para produtos com `estoque_min > 0`

---

## 🏷️ Lotes — Gestão de Shelf Life

- **Tabela com scroll horizontal** — suporta muitas colunas sem quebrar layout
- **Validade sentinela (2099)** exibe `—` em vez de data fictícia
- **Shelf Life** exibe `—` para lotes sem validade real
- Filtros: status, localização, validade
- Ações: editar, soft-delete
- Badge de empenho (🔒) e reserva (📌) por lote

### 📅 Gantt de Perecibilidade (novo)
Visualização Canvas do shelf life por produto com filtros de período:

```
[7 dias] [1 mês] [Trimestre] [Semestre] [1 Ano]  ⚠️ Incluir vencidos
```

- Cores por urgência: 🔴 Vencido → 🟠 ≤15d → 🟡 ≤30d → 🔵 ≤90d → 🟢 >90d
- Tooltip interativo (SKU, lote, validade, dias restantes, valor)
- Exclui automaticamente lotes com validade sentinela (2099)
- LIMIT 500 para performance com grandes volumes

---

## 📈 Histórico de Custo por Produto (novo)

Tabela `historico_custo_paintflow` — 5 meses de evolução de custo e saldo:

| Período | Colunas Origem (Kardex) |
|---|---|
| Mês atual (Abr/26) | `Saldo Atual` + `C Unitario` |
| Mês -1 (Mar/26) | `Sld.Atu.2a M` + `Cus.Uni.2a M` |
| Mês -2 (Fev/26) | `Sld.Atu.3a M` + `Cus.Uni.3a M` |
| Mês -3 (Jan/26) | `Sld.Atu.4a M` + `Cus.Uni.4a M` |
| Mês -4 (Dez/25) | `Sld.Atu.5a M` + `Cus.Uni.5a M` |

---

## 🔄 Importador Kardex (v2.0)

Script `importar_kardex.py` — processa 118k linhas do `KARDEX ALMOX.xlsx`:

### Mapeamento de colunas
| Col | Campo Kardex | Campo WMS |
|---|---|---|
| 1 | Produto (SKU) | `sku` |
| 3 | Saldo Atual | `qtd_atual` |
| 5 | C Unitario | `valor_compra` (custo real) |
| 6–13 | 2a M a 5a M | `historico_custo_paintflow` |
| 14 | Empenho | `qtd_empenho` |
| 16 | DT.Ult.Saida | `dt_ultima_saida` + movimentação |
| 17 | Qtd. Reserva | `qtd_reserva` |
| 18 | Endereco | `localizacoes_paintflow.posicao` |
| 29 | Status Sld | `status_saldo` |
| 47 | Tp. Bloqueio | `tipo_bloqueio` |
| 50 | Dt Movimento | `data_entrada` |

### Resultado da importação (produção)
| Métrica | Valor |
|---|---|
| Produtos únicos | 11.787 |
| Lotes com saldo | 11.836 |
| Saldo total | 96.383.997 un |
| Valor do estoque | R$ 41.286.762,83 |
| Histórico mensal | 14.452 registros (5 meses) |
| Localizações | 53 |

---

## 🔒 Regras de Negócio

### FEFO (First Expired, First Out)
Saídas consomem sempre o lote com validade mais próxima entre os lotes **liberados** com saldo disponível.

### Filtro de Estoque Zero
Nenhuma tela exibe produtos ou lotes com `qtd_atual = 0`. Isso é garantido em:
- `getComProduto()` — `WHERE l.qtd_atual > 0`
- `getEstoqueConsolidado()` — `HAVING estoque_atual > 0`
- `getDadosGantt()` — `WHERE l.qtd_atual > 0`
- `getVencendoEmRange()` — `WHERE l.qtd_atual > 0`

### Datas Sentinela
Lotes sem validade real recebem `validade = 2099-12-31`. Todas as queries de alerta e Gantt excluem `validade >= 2090-01-01`, evitando falsos alertas.

### Índices de Performance
```sql
idx_lote_saldo    (ativo, qtd_atual)
idx_lote_validade (ativo, validade, qtd_atual)
idx_prod_ativo    (ativo)
```

---

## 🎨 Interface

- **Tema Dark/Light** com toggle — preferência salva em `localStorage`
- **Sidebar colapsável** — `body.sidebar-collapsed` libera 100% da largura
- **Responsivo** — sidebar vira overlay em mobile (`body.sidebar-open`)
- **FloatingBalls** — animação Canvas na tela inicial (tema-aware)
- **Watermark** — © JRios semi-transparente em todas as telas
