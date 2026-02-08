# 🚀 Sistema de Cadastro de Usuários | CRUD em PHP

![PHP](https://img.shields.io/badge/PHP-Backend-blue)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-UI-purple)
![Status](https://img.shields.io/badge/Status-Concluído-success)

---

## 📌 Sobre o Projeto

Este projeto consiste em um sistema web completo de Cadastro de Usuários, desenvolvido para aplicar na prática conceitos fundamentais de desenvolvimento backend e integração com banco de dados.

A aplicação implementa um CRUD completo (Create, Read, Update e Delete), com estrutura organizada e separação lógica de responsabilidades.

---

## 🧠 Principais Aprendizados

- Estruturação de aplicações em PHP
- Conexão e manipulação de dados com MySQL
- Organização de rotas via parâmetro `page`
- Separação básica de responsabilidades
- Estilização com CSS e Bootstrap
- Deploy em hospedagem real
- Versionamento com Git e GitHub

---

## 🛠 Tecnologias Utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap
- XAMPP
- Git & GitHub

---

## ⚙️ Funcionalidades

- ✅ Cadastro de novos usuários  
- 📋 Listagem dinâmica de usuários  
- ✏️ Edição de registros existentes  
- ❌ Exclusão de usuários  
- 🔄 Integração completa com banco de dados  

---

## 🗄 Estrutura do Banco de Dados

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🌐 Demonstração Online

🔗 Acesse o projeto em produção:  
> https://lucaslourenco-crud.infinityfreeapp.com

---

## 📈 Melhorias Futuras

- Implementação de autenticação (login)
- Uso de Prepared Statements para maior segurança
- Estruturação em padrão MVC
- Validações mais robustas no backend
- Melhorias na interface e responsividade

---

## 👨‍💻 Desenvolvedor

**Lucas Lourenço**  
Desenvolvedor em formação  

GitHub: https://github.com/LucrecioZ
