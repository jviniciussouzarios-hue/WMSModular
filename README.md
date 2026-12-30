# WMSModular

**Gestão modular de armazéns com inteligência operacional, foco em FEFO e controle de perecibilidade.**

[![Licença MIT](https://img.shields.io/badge/license-MIT-blue)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)](https://www.php.net/)
[![Python](https://img.shields.io/badge/Python-3-3776AB)](requirements.txt)

[English documentation](README.en.md) · [Roadmap](ROADMAP.md) · [Contribuição](CONTRIBUTING.md) · [Segurança](SECURITY.md)

## Visão do projeto

WMSModular é um Warehouse Management System (WMS) brasileiro, desenvolvido a partir de desafios reais da logística e voltado à gestão por lote, endereçamento, rastreabilidade e planejamento de estoque. A proposta é tornar recursos normalmente associados a soluções empresariais mais acessíveis e adaptáveis para pequenas e médias operações, desenvolvedores e estudantes.

O projeto é uma base autohospedável em evolução, com código aberto e sem dependência de serviços comerciais para seu núcleo. A visão de longo prazo é permitir que operações brasileiras e latino-americanas adaptem um WMS às próprias necessidades, com transparência e colaboração.

## Evidência de escala operacional

O resultado histórico de importação documentado para o arquivo Kardex ALMOX (relatório de abril de 2026) demonstra a dimensão dos dados processados:

| Indicador documentado | Resultado |
|---|---:|
| Linhas do arquivo de origem | ~118.000 |
| Produtos únicos | 11.787 |
| Lotes com saldo | 11.836 |
| Saldo físico total | 96.383.997 unidades |
| Valor do estoque | R$ 41.286.762,83 |
| Registros históricos mensais (5 meses) | 14.452 |
| Localizações | 53 |

Esses valores representam uma importação histórica declarada no projeto, **não** números de usuários, downloads, instalações ativas, empresas atendidas ou benchmark de desempenho. Não foram reprocessados nesta atualização.

## O que já existe

| Módulo | Funcionalidades |
|---|---|
| Dashboard | Valor de estoque, valor em risco, ruptura, total físico, entradas/saídas, distribuição por categoria |
| Produtos e lotes | Cadastro, filtros, saldos, reservas, empenhos, bloqueios, validade, exclusão lógica |
| FEFO | Priorização dos lotes liberados pela validade mais próxima, considerando saldo disponível |
| Perecibilidade | Gantt interativo, alertas para 7, 30, 90, 180 e 365 dias e lotes vencidos |
| Movimentações | Entradas, saídas e histórico operacional |
| Localizações | Gestão de filial, armazém e endereço de armazenamento |
| Kardex | Conversão XLSX em SQL, histórico de custo e saldo por mês |
| Usuários | Níveis master e operador, sessões, bcrypt, CSRF e trilha de auditoria |
| Interface | Tema claro/escuro, layout responsivo e gráficos em Canvas |

![Arquitetura do WMSModular](docs/images/architecture.png)

### Demonstração

![Exemplo de análise de perecibilidade com dados fictícios](docs/images/shelf-life-demo.png)

A [prévia HTML do dashboard](docs/demo/index.html) utiliza o design do projeto e números **inteiramente fictícios**, sem autenticação ou backend. Para visualizar, clone/baixe o repositório e abra o arquivo no navegador. Ela é uma ilustração da interface, não uma captura da aplicação em execução.

O exemplo de planilha fictícia pode ser reproduzido com o gerador em [scripts/generate_demo_kardex.py](scripts/generate_demo_kardex.py), sem reutilizar valores empresariais.

## Arquitetura e tecnologias

- PHP 8.2+ com MVC customizado (controllers, models e views).
- Banco relacional MySQL-compatible via PDO, transações e chaves estrangeiras.
- HTML5, CSS3, JavaScript Vanilla e Canvas.
- Python 3, openpyxl e python-dateutil no importador.
- Configuração por arquivo .env; não compartilhe credenciais reais.

```mermaid
flowchart LR
    A["Operador / gestor"] --> B["Interface web"]
    B --> C["Router PHP + Controllers"]
    C --> D["Models e regras FEFO"]
    D --> E[("Banco relacional")]
    F["Kardex XLSX"] --> G["Importador Python"]
    G --> H["SQL para revisão"]
    H --> E
```

## Instalação local

**Pré-requisitos:** PHP 8.2+ com PDO MySQL, Apache (ou servidor compatível configurado corretamente), Python 3 e banco MySQL-compatible. As migrações legadas usam cláusulas `ADD COLUMN IF NOT EXISTS`; utilize um banco que as suporte ou adapte o SQL antes da execução. A configuração integral PHP/banco ainda requer validação automatizada em ambiente limpo.

1. Clone o repositório e coloque-o no diretório servido pelo Apache em `/WMSModular/` (ex.: `htdocs/WMSModular` no XAMPP).
2. Crie um banco vazio e um usuário dedicado com permissões adequadas para a instalação; copie `.env.example` para `.env` e informe o banco, usuário, senha e segredo aleatório.
3. Execute em sequência, usando seu usuário e banco (o cliente solicitará a senha):

   ```bash
   mysql -u wms_user -p wms_demo < migration_paintflow.sql
   mysql -u wms_user -p wms_demo < migration_kardex_v2.sql
   mysql -u wms_user -p wms_demo < migration_historico_custo.sql
   php scripts/create_admin.php
   ```

   Guarde a senha gerada pelo script de administrador. Uma instalação existente com admin ativo não é alterada por padrão; uma rotação deliberada exige `--rotate`.

4. Abra `http://localhost/WMSModular/` e autentique-se.

### Gerar dados sintéticos (recomendado)

Use sempre um **banco de demonstração vazio e separado**.

```bash
python -m pip install -r requirements.txt
python scripts/generate_demo_kardex.py
python importar_kardex.py examples/generated/kardex_demo.xlsx --report-date 2026-12-01 --output examples/generated/demo_import.sql
mysql -u wms_user -p wms_demo < examples/generated/demo_import.sql
mysql -u wms_user -p wms_demo < examples/demo_shelf_life.sql
```

A última etapa adiciona datas de validade fictícias relativas à data atual, úteis para testar alertas e Gantt. A planilha gera oito produtos com saldo, doze lotes, três posições e quarenta registros históricos. O importador ignora uma linha de saldo zero sem reserva/empenho.

Para dados próprios, passe o caminho do XLSX, a data de referência real do relatório e um arquivo de saída separado. Revise o SQL e faça backup antes de qualquer importação. O padrão de data histórico do importador continua abril de 2026, para compatibilidade com a base original.

### Testes do importador

```bash
python -m unittest discover -s tests -v
```

Os testes verificam a geração da planilha, a conversão SQL, os períodos históricos e a proteção contra sobrescrever o arquivo de entrada. Eles **não** substituem testes integrados de banco, PHP, FEFO e autenticação.

## Regras de negócio e limitações atuais

- FEFO ordena lotes liberados pela validade; o saldo disponível desconta empenho e reserva. Testes transacionais e concorrência são prioridades do roadmap.
- O importador utiliza `2099-12-31` quando não há validade real. O Gantt e os alertas excluem datas sentinela, evitando falsos vencimentos.
- As telas de estoque exibem lotes com saldo positivo; produtos abaixo do mínimo definido podem gerar alertas.
- O Gantt limita o retorno a 500 registros; precisa de testes adicionais com volumes elevados.
- A última saída registrada no Kardex é uma evidência histórica de data, não uma quantidade real de saída.
- As séries históricas ainda usam uma regra simplificada de custo ao consolidar diferentes armazéns. A avaliação da média ponderada correta está no roadmap.
- ERP, previsão por IA e APIs externas estáveis são **objetivos futuros**, não recursos prontos.

## Comunidade e licença

Contribuições, problemas reproduzíveis e sugestões são bem-vindos. Consulte [CONTRIBUTING.md](CONTRIBUTING.md) e [ROADMAP.md](ROADMAP.md).

O código e sua documentação são distribuídos sob a [licença MIT](LICENSE). O arquivo histórico `KARDEX ALMOX.xlsx` permanece no repositório com autorização para publicação informada pelo mantenedor; esta licença não concede automaticamente direitos sobre dados de terceiros. Para demonstrações, testes e compartilhamento, prefira os dados sintéticos.

**Mantenedor:** Jose Vinicius de Souza Rios · Brasil.
