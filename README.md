# 🚗 AutoFoz — Revenda de Carros

Sistema web para gerenciar o estoque de uma revenda de veículos, feito em **PHP** com arquitetura
**MVC em camadas** e funcionalidades **AJAX** usando `XMLHttpRequest`.

Projeto da disciplina de Linguagem de Programação para Web — Curso Técnico em Desenvolvimento de
Sistemas, IFPR Campus Foz do Iguaçu.

## ✨ Funcionalidades

- **Login** com sessão de usuário
- **CRUD de veículos:** cadastrar, listar, alterar e excluir
- **Cards** com o carro desenhado em SVG, pintado na cor do veículo, e placa no estilo Mercosul
- **Foto do veículo (opcional):** enviada do computador ou colada por link; se o link falhar, o card
  volta ao desenho do carro
- **Busca e filtro por marca** na listagem
- **Painel na home** com total de veículos, marcas, preço médio e valor do estoque
- **Pré-visualização** do card enquanto o formulário é preenchido

## ⚡ Funcionalidades com AJAX

| API | Método | Resposta | O que faz |
|---|---|---|---|
| `api/lista_modelos.php` | GET | JSON | Carrega o select de modelos conforme a marca escolhida |
| `api/verifica_placa.php` | GET | Texto | Valida a placa enquanto o usuário digita (formato e duplicidade) |
| `api/detalhe_veiculo.php` | GET | JSON | Mostra a ficha completa do veículo em um card |
| `api/salvar_veiculo.php` | POST | Texto | Grava ou altera o veículo, com foto, sem recarregar a página |

O JavaScript que faz essas chamadas está em `js/veiculos_form.js` (formulário) e
`js/veiculos_listar.js` (listagem). Todas as APIs exigem usuário logado.

## 🛠️ Tecnologias

- PHP 8.2 (PDO)
- MySQL / MariaDB
- JavaScript (`XMLHttpRequest`, sem bibliotecas)
- Bootstrap 5.3 e Bootstrap Icons (via CDN)
- XAMPP (Apache + MySQL)

## 📦 Como executar

### Pré-requisitos
- [XAMPP](https://www.apachefriends.org/) com Apache e MySQL (PHP 8.1 ou superior)
- Acesso à internet (o Bootstrap e os ícones são carregados por CDN)

### Passo a passo

1. **Copie a pasta do projeto** para dentro do `htdocs` do XAMPP, por exemplo:
   `C:\xampp\htdocs\RevendaCarros`

2. **Inicie o Apache e o MySQL** no painel do XAMPP.

3. **Crie o banco de dados:** abra o phpMyAdmin (`http://localhost/phpmyadmin`), vá na aba
   **Importar** e selecione o arquivo `script_revenda.sql`. Ele cria o banco `db_revenda`, as
   tabelas e alguns dados de exemplo.

4. **Ajuste o `util/config.php`** se necessário:

   ```php
   define("DB_HOST", "localhost");
   define("DB_NAME", "db_revenda");
   define("DB_USER", "root");
   define("DB_PASSWORD", "");               // senha padrão do XAMPP é vazia

   define("BASE_URL", "/RevendaCarros");    // caminho da pasta dentro do htdocs
   ```

   O `BASE_URL` deve ser igual ao caminho da pasta no navegador. Se você colocou o projeto em
   `htdocs/Camargo/Ling_Prog/RevendaCarros`, use `"/Camargo/Ling_Prog/RevendaCarros"`.

5. **Acesse** `http://localhost/RevendaCarros` e entre com:

   | Login | Senha |
   |---|---|
   | `admin` | `admin` |

## 🗂️ Estrutura do projeto

```
RevendaCarros/
├── index.php                 Home (painel e últimos veículos)
├── script_revenda.sql        Script do banco (tabelas + dados de exemplo)
├── api/                      Endereços chamados via AJAX
├── js/                       JavaScript do navegador (AJAX)
├── controller/               Coordenam as requisições
├── service/                  Regras de validação e arquivos
├── dao/                      Acesso ao banco (SQL)
├── model/                    Classes: Veiculo, Modelo, Marca, Usuario
├── view/                     Páginas (login, veículos, perfil, menu, rodapé)
├── css/estilo.css            Visual do sistema
├── util/                     Configuração, conexão e funções de apoio
└── arquivos/                 Fotos enviadas pelos usuários
```

Cada requisição AJAX segue o caminho:
`api/*.php → Controller → Service / DAO → Model → banco de dados`.

## 🗄️ Banco de dados

| Tabela | Conteúdo |
|---|---|
| `usuarios` | Usuários do sistema (login) |
| `marcas` | Marcas dos veículos (Fiat, Toyota, BMW...) |
| `modelos` | Modelos de cada marca, com categoria (Hatch, Sedan, SUV, Picape, Esportivo) |
| `veiculos` | Veículos em estoque: placa, ano, cor, km, preço, modelo e foto |

Relacionamentos: `veiculos → modelos → marcas`.

## 🔒 Segurança

- Consultas com *prepared statements* (PDO), contra SQL Injection
- Saídas escapadas com `htmlspecialchars` no PHP e `textContent` no JavaScript, contra XSS
- Upload de fotos validado pelo **conteúdo** do arquivo (JPG, PNG, WEBP ou GIF, até 5 MB), com nome
  gerado pelo servidor
- Links de imagem aceitos apenas com `http://` ou `https://`
- Validações feitas no servidor, além das do navegador

## ⚠️ Observações

- Este é um **projeto escolar**, feito para uso local. As senhas dos usuários ficam em texto puro
  no banco e o `config.php` exibe erros do PHP (`display_errors`). Não use assim em produção.
- A estrutura base (login, camadas e conexão) vem do projeto de exemplo apresentado em aula; o
  tema, o CRUD de veículos, as APIs, o upload de fotos e o visual foram desenvolvidos para este
  trabalho.

## 📄 Licença

Projeto educacional, sem fins comerciais.
