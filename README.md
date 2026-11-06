# 🌱 EcoGym

> **Pagas só o que treinas.**

O **EcoGym** é um sistema web para ginásios e centros desportivos que substitui a mensalidade fixa por **pagamento proporcional ao tempo real de utilização**. O cliente passa o cartão NFC à entrada e à saída, e o sistema calcula automaticamente o tempo de treino e o valor a pagar, ao minuto.

Projeto desenvolvido no âmbito do 1.º trimestre do 1.º ano do **CTeSP em Programação Web, Dispositivos e Aplicações Móveis (PWDAM)**, na **Escola Superior de Tecnologia do Instituto Politécnico de Setúbal**, na unidade curricular de IoT, por o grupo **Mafarricos** (2026).

---

## 📌 Índice

- [Problema e Objetivo](#-problema-e-objetivo)
- [Como Funciona](#-como-funciona)
- [Funcionalidades](#-funcionalidades)
- [Modelo de Preços](#-modelo-de-preços)
- [Exemplo Comparativo](#-exemplo-comparativo)
- [Tecnologias](#-tecnologias)
- [Arquitetura](#-arquitetura)
- [Instalação](#-instalação)
- [Estrutura do Repositório](#-estrutura-do-repositório)
- [Equipa](#-equipa)
- [Licença](#-licença)

---

## 🎯 Problema e Objetivo

Muitas pessoas pagam uma mensalidade fixa e vão poucas vezes ao ginásio. O EcoGym propõe um modelo mais justo: **o cliente paga apenas o tempo que lá esteve**, sem mensalidades nem contratos longos para quem treina ocasionalmente.

**Benefícios:**

- **Justiça financeira:** pagamento estritamente proporcional ao tempo real de utilização.
- **Acesso automático:** entradas e saídas rápidas, sem burocracia.
- **Sustentabilidade:** eficiência energética e incentivo a um estilo de vida eco-responsável.

---

## ⚙️ Como Funciona

1. **Entrada:** o cliente passa o cartão NFC no leitor e a sessão é iniciada.
2. **Treino:** o sistema contabiliza o tempo em que o cliente está nas instalações.
3. **Saída:** o cliente passa o cartão novamente e a sessão é terminada.
4. **Pagamento:** o valor é calculado automaticamente e descontado do saldo associado ao cartão.

---

## ✨ Funcionalidades

- Cartão pessoal **NFC** com saldo associado a cada cliente
- Registo automático de entrada e saída
- Cálculo automático do tempo de treino e do preço, por minuto
- Carregamento e consulta de saldo
- Histórico de sessões e consumos
- Painel web para o cliente (saldo, sessões, gastos)
- Painel de administração (clientes, tarifas, ocupação em tempo real)
- Integração com sensores IoT

> ⚠️ Atualizar esta lista conforme as funcionalidades forem sendo implementadas.

---

## 💶 Modelo de Preços

Tarifa base de exemplo: **0,25 € por cada 15 minutos** (≈ 0,0167 €/minuto), cobrada ao minuto de utilização real.

```
preço = minutos_de_treino × (tarifa_por_15min / 15)
```

A tarifa é configurável pela administração.

---

## 📊 Exemplo Comparativo

| | Cliente A (utilizador diário) | Cliente B (utilizador ocasional) |
|---|---|---|
| Utilização | 60 h / mês | 20 h / mês |
| Mensalidade normal | 40 € | 40 € |
| Proposta EcoGym | 60 € | 20 € |
| Resultado | +50 % (prefere mensalidade) | **50 % de poupança** |

O EcoGym é ideal para quem treina de forma irregular.

---

## 🛠️ Tecnologias

| Camada | Tecnologia |
|---|---|
| Front-End | _a preencher (ex.: HTML, CSS, JavaScript)_ |
| Back-End | _a preencher (ex.: Node.js / PHP)_ |
| Base de Dados | _a preencher (ex.: MySQL / PostgreSQL)_ |
| IoT / Sensores | NFC (leitor de cartões) _+ restante hardware a preencher_ |

---
