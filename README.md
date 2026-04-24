# WMSModular — Warehouse Management System

WMSModular é um sistema de gerenciamento de armazéns (WMS - Warehouse Management System) desenvolvido para oferecer controle total sobre inventário, lotes, validades (FEFO) e posições de estoque, com uma interface "Enterprise Dark" moderna e focada em performance.

## 🚀 Como Usar (Roadmap)

Siga os passos abaixo para configurar e começar a utilizar o sistema:

### 1. Configuração de Localizações (Mapeamento do Armazém)
Antes de receber produtos, é essencial mapear o seu armazém.
- Acesse **Operações > Localizações**.
- Clique em **+ Nova Localização** para cadastrar os endereços físicos do seu estoque.
- **Tipos de Área:**
  - **Chão (🏗️)**: Áreas de blocado, pallets no chão.
  - **Aéreo (✈️)**: Estruturas de porta-pallet (níveis superiores).
  - **Mezanino (🔼)**: Áreas suspensas.
  - **Doca (🚛)**: Áreas de recebimento e expedição.
  - **Externo (🌐)**: Pátio ou áreas fora do galpão principal.
- *Dica:* Crie as localizações no padrão hierárquico: Filial > Armazém > Rua > Prateleira > Posição.

### 2. Cadastro de Produtos (SKU Master)
Com o armazém mapeado, cadastre os itens.
- Acesse **Operações > Produtos**.
- Clique em **+ Novo Produto**.
- Preencha o código de barras (EAN), código interno (SKU) e identificações para exportação (integrações).
- Defina a categoria, unidade de medida principal e o **Estoque Mínimo** (usado para gerar alertas de ruptura).

### 3. Recebimento de Lotes (Entrada de Estoque)
Sempre que mercadorias chegarem, você registra a entrada vinculando ao Produto e à Localização.
- Acesse **Operações > Lotes** e clique em **+ Novo Lote**.
- Selecione o produto, informe o número do Lote (do fornecedor ou gerado internamente) e a Data de Validade.
- Escolha a **Localização no Armazém** onde o pallet ou caixa foi armazenado.
- *O sistema registrará automaticamente o Saldo Financeiro e a entrada no Kardex.*

### 4. Controle e Bloqueios
Se um lote precisar de análise de qualidade ou for avariado:
- Edite o Lote e altere o **Status** para `Bloqueado` ou `Quarentena`.
- O sistema **automaticamente irá ignorar este lote** nas regras de saída, garantindo que produtos bloqueados não sejam consumidos acidentalmente.

### 5. Expedição e Saída (Lógica FEFO)
A saída do estoque obedece estritamente à regra **FEFO (First Expired, First Out)** — o que vence primeiro, sai primeiro.
- Acesse **Operações > Movimentações** e registre uma Saída.
- Ao informar a quantidade a ser consumida, o sistema irá buscar automaticamente os lotes mais próximos do vencimento (ignorando lotes bloqueados ou já empenhados) e abaterá o saldo.

---

## 📊 Entendendo o Dashboard (Cards)

O Dashboard centraliza os Indicadores de Performance (KPIs) para a gestão à vista:

*   💰 **Valor em Estoque:** O montante financeiro total de todos os lotes liberados e disponíveis no armazém. Calculado com base na quantidade atual × valor de compra de cada lote.
*   ⚠️ **Valor em Risco:** Representa o montante financeiro alocado em lotes que estão próximos da data de validade (vencendo em até 30 dias). Se não forem expedidos logo, causarão prejuízo.
*   📉 **Ruptura de Estoque:** A porcentagem de SKUs (produtos) cujo saldo atual está abaixo do Estoque Mínimo configurado. Mostra quantos produtos precisam de reposição urgente.
*   📦 **Total em Estoque:** A contagem bruta de todas as unidades disponíveis fisicamente no armazém.
*   📊 **Gráfico "Movimentação ao Longo do Tempo":** Mostra o volume de entradas e saídas ao longo dos últimos meses. **Os rótulos no topo das barras** indicam os valores exatos movimentados.
*   🍩 **Gráfico "Valor por Categoria":** Exibe a distribuição financeira do seu estoque entre as diferentes categorias de produtos (ex: Limpeza, Bebidas, Carnes), para identificar onde o capital está mais concentrado.

---

## 🛠️ Tecnologias Utilizadas
*   **Backend:** PHP 8.2+ (Arquitetura MVC Customizada, sem frameworks pesados)
*   **Banco de Dados:** MySQL 8.0 (PDO, transações, integridade referencial)
*   **Frontend:** HTML5, Vanilla JavaScript, CSS3 Customizado ("Enterprise Dark" UI)
*   **Gráficos:** HTML5 Canvas (renderização nativa, performance otimizada, responsivo)
*   **Segurança:** Autenticação por sessão, Hash Bcrypt para senhas.
