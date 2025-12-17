# SiSRemir-BA - Sistema de Remissão de Penas

## Visão Geral
Sistema web completo para controle e acompanhamento de processos de remissão de pena de apenados no sistema prisional baiano (SEAP Bahia).

## Tecnologias
- **Backend:** PHP 8.4
- **Banco de Dados:** PostgreSQL
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Servidor:** PHP Built-in Server

## Credenciais de Acesso
| Perfil | Email | Senha |
|--------|-------|-------|
| Administrativo | admin@sisremir.ba.gov.br | admin123 |
| Superintendente | super@sisremir.ba.gov.br | super123 |

## Perfis de Usuário
1. **Administrativo** - Acesso total, gestão de unidades e usuários
2. **Gestor de Unidade** - Gerencia apenados da sua unidade
3. **Superintendente** - Dashboard e relatórios
4. **Setor Técnico** - Preenche formulários via link

## Estrutura do Projeto
```
/public          - Arquivos públicos (index.php, assets)
/app
  /controllers   - Controladores MVC
  /models        - Modelos de dados
  /views         - Templates HTML
/config          - Configurações (database, session)
/routes          - Definição de rotas
```

## Rotas Principais
- `/login` - Tela de login
- `/admin` - Painel administrativo
- `/gestor` - Painel do gestor de unidade
- `/superintendente` - Dashboard e relatórios
- `/setor/{token}` - Formulário de setor técnico

## Tipos de Remissão
1. Atividade Laborativa Remunerada – Área Livre
2. Atividade Laborativa Não Remunerada – Área Livre
3. Atividade Laborativa Não Remunerada – Área Interna
4. Remissão por Estudo – Área Interna
5. Remissão por Leitura – Área Interna
6. Remissão por Artesanato – Área Interna

## Cálculo de Remissão
- Regras configuráveis por tipo em Admin > Tipos de Remissão
- **Trabalho:** Padrão 3 dias trabalhados = 1 dia remido (configurável)
- **Estudo/Leitura:** Padrão 12 horas = 1 dia remido (configurável)
- Contagem inicia apenas após parecer favorável do Diretor (Setor 6)

## Setores Técnicos
1. Coordenação de Segurança
2. Coordenação de Cadastro de Visitas
3. Coordenação de Registro e Controle
4. Comissão Disciplinar
5. Coordenação Psicossocial
6. Parecer Final da Direção

## Funcionalidades Implementadas
- [x] Autenticação por email/senha com hash
- [x] Controle de sessão e permissões
- [x] CRUD de Unidades Prisionais
- [x] CRUD de Usuários
- [x] CRUD de Apenados
- [x] Gestão de Remissões por tipo
- [x] Formulários de setores técnicos
- [x] Dashboard com estatísticas
- [x] Relatórios com geração de PDF
- [x] Importação via CSV
- [x] Interface responsiva
- [x] Campos configuráveis por setor (Admin > Formulários)
- [x] Logs de preenchimento com auditoria completa (Admin > Logs)
- [x] Linha do tempo visual de aprovação por setor (Gestor)
- [x] Validação server-side de campos obrigatórios
- [x] Atribuição automática do usuário que preencheu o formulário

## Banco de Dados
Tabelas: unidades, usuarios, setores, tipos_remissao, apenados, apenado_remissao, formularios

## Reinicialização do Banco
```bash
php config/setup_database.php
```
