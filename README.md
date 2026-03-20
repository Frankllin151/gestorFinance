# gestorFinance - Sistema de Gestão Financeira

## Visão geral

Aplicativo em Laravel para gestão de finanças pessoais, com controle de receitas, despesas, distribuição e investimentos. O objetivo é permitir ao usuário cadastrar valores e visualizar totais, reserva disponível, saldo e gráficos mensais.

## Funcionalidades

1. Receitas
   - Registrar receitas fixas e variáveis
   - Somar receitas do período
   - Campo para valor, descrição, data e duração (quando aplicável)

2. Despesas
   - Registrar despesas de qualquer tipo
   - Totalizar despesas do período
   - Subtrair do total de receitas para calcular saldo líquido

3. Modelo de Distribuição
   - Criar modelo de distribuição de orçamento: despesas, qualidade de vida e reserva
   - Cada item é porcentagem do total de receita

4. Investimentos
   - Registrar investimentos a partir do valor de reserva
   - Ciclo de 12 meses (janeiro a dezembro)
   - Salvar percentual de valorização e calcular rendimento

5. Dashboard
   - Cards com totais: receitas, despesas, investimentos, reserva disponível
   - Saldo líquido com sinalização de positivo/negativo
   - Gráfico (Chart.js) de receitas vs despesas por mês para o ano selecionado
   - Filtro de ano: do ano de criação do usuário até +10 anos

## Setup

1. Instalar dependências
   - `composer install`
   - `npm install`
   - `npm run dev`

2. Configurar `.env`
   - `cp .env.example .env`
   - limitar `DB_*` para banco local
   - `php artisan key:generate`

3. Rodar migrações e seeders
   - `php artisan migrate --seed`
   - ou `php artisan migrate:refresh --seed`

## Seeders criados

- `ReceitasSeeder`: dados de receitas para 12 meses
- `DespesasSeeder`: despesas mensais para 12 meses
- `ModeloDistribuicaoSeeder`: 12 valores de distribuição (50/30/20)
- `InvestimentosSeeder`: 4 investimentos de exemplo

## Rotas principais

- `/dashboard` : painel principal (requere auth)
- `/dashboard/receitas` : CRUD receitas
- `/dashboard/despesas` : CRUD despesas
- `/dashboard/distribuicao` : CRUD modelo de distribuição
- `/dashboard/investimentos` : CRUD investimentos

## Observações

- Campo de valor no backend utiliza centavos (inteiro) e na view converte para real (dividindo por 100).
- Ao calcular reserva disponível, usa-se o último modelo de distribuição registrado.
- Botão de adicionar investimento deve ficar desabilitado se `reservaDisponivel <= 0`.

## Melhorias futuras

- Autenticação e usuários múltiplos
- Filtros por período customizado (mês/ano)
- Exportar relatórios (CSV/PDF)
- Gráfico de evolução de patrimônio




