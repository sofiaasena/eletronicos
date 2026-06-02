# 💻 Sistema de Gerenciamento de Equipamentos Eletrônicos

Este é um sistema de gerenciamento e controle de estoque de equipamentos eletrônicos desenvolvido em **Laravel 12**. A aplicação permite cadastrar, editar, listar e remover equipamentos, além de vincular cada item a um tipo de equipamento específico e gerenciar alertas de estoque mínimo.

---

## 🚀 Funcionalidades

* **Autenticação Completa:** Sistema de login e segurança estruturado com Laravel Breeze.
* **CRUD de Equipamentos:** Cadastro completo incluindo campos para:
    * Nome, Fabricante, Cor;
    * Especificações técnicas (Processador, Memória RAM, Armazenamento);
    * Controle de Estoque (Quantidade atual e Estoque mínimo para alerta);
    * Upload e tratamento de Imagens do produto.
* **Relacionamento de Dados:** Vínculo dinâmico entre Equipamentos e a tabela de Tipos de Equipamentos (`tipos_equipamentos`).
* **Interface Responsiva:** Desenvolvida utilizando Tailwind CSS e componentes Blade.

---

## 🛠️ Tecnologias Utilizadas

* **PHP 8.2+**
* **Laravel 12.x**
* **MySQL** (Banco de dados)
* **Tailwind CSS** (Estilização da Interface)
* **JavaScript** (Preview de imagens em tempo real no front-end)

---

## 📦 Como Instalar e Executar o Projeto

Siga os passos abaixo para rodar o projeto localmente na sua máquina:

### 1. Clonar o Repositório
```bash
git clone [https://github.com/sofiaasena/eletronicos.git]

##2. Acessar a pasta do projeto
cd eletronicos

### 3. Instale as dependências de pacotes do PHP/Laravel
composer install

## 4. Instale as dependências do Frontend (Tailwind CSS, Vite, etc.)
npm install

## 5. Crie o arquivo de configuração do ambiente (.env)
### Nota: No Windows use 'copy .env.example .env', no Linux/Mac use 'cp .env.example .env'
cp .env.example .env

## 6. Abra o arquivo .env e ajuste as configurações do seu banco MySQL local:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eletronicos
DB_USERNAME=root
DB_PASSWORD=

## 7. Gere a chave única de segurança do Laravel
php artisan key:generate

## 8. Rode as migrations para criar as tabelas relacionadas no seu banco de dados
php artisan migrate

## 9. Inicialize o compilador do Tailwind/Vite (Deixe este terminal aberto rodando)
npm run dev

## 10. Em um NOVO terminal, ligue o servidor local do PHP/Laravel e acesse http://127.0.0.1:8000
php artisan serve
