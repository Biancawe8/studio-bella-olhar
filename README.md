# ✨ Studio Bella Olhar — Sistema de Agendamento

- **Número: 32
- **Aluno(a):Maria Bianca Araujo da Silva

---

## 📋 Descrição do Projeto

Aplicação web desenvolvida em **Laravel 13** para gerenciamento de agendamentos e catálogo de serviços de um estúdio de design de sobrancelhas e extensão de cílios, com identidade visual editorial minimalista.

### Funcionalidades Implementadas
- **Página Inicial Editorial (`/`):** Apresentação da marca, catálogo visual dos procedimentos (Sobrancelhas, Cílios e Combos VIP) com valores e navegação integrada.
- **Autenticação Completa (`/login` e `/cadastro`):** Sistema próprio de cadastro, login e logout com proteção CSRF e controle de sessão.
- **Painel de Agendamentos (`/agenda`):**
  - Criação de novos agendamentos com seleção de serviço, data, horário e upload opcional de foto de referência.
  - Edição e exclusão de horários marcados, além de controle de status (*Confirmado*, *Concluído*, *Cancelado*).
  - Indicadores em tempo real: total de agendamentos, atendimentos do dia e faturamento estimado.
  - Busca por nome da cliente e filtro por procedimento.
- **Exportação em PDF (`/agenda/pdf`):** Geração de relatório da agenda em formato PDF para impressão ou compartilhamento.
- **Controle de Perfil:** Visualização diferenciada entre clientes (acesso aos próprios horários) e administradores (acesso completo à agenda do estúdio).

---

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP 8.5, Laravel 13
- **Banco de Dados:** SQLite
- **Front-end:** Blade Templates, Tailwind CSS, Google Fonts (*Cormorant Garamond* e *Plus Jakarta Sans*)
- **Bibliotecas:** `barryvdh/laravel-dompdf` (geração de PDF)

---

## 🚀 Como Executar o Projeto Localmente

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/Biancawe8/studio-bella-olhar.git](https://github.com/Biancawe8/studio-bella-olhar.git)
   cd studio-bella-olhar
