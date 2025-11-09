# Capivara Bookshelf

Capivara Bookshelf é uma plataforma web desenvolvida para facilitar a troca e o empréstimo de livros entre usuários.  
O projeto foi criado como parte de um Trabalho de Conclusão de Curso (TCC) do curso técnico de Informática para a Internet da Etec de Mogi Mirim.

---

## Sobre o Projeto

O Capivara Bookshelf tem como objetivo incentivar o compartilhamento de livros físicos, conectando pessoas que desejam emprestar ou trocar exemplares.  
A plataforma permite que cada usuário:

- Faça cadastro e login para acessar as funcionalidades;
- Publique livros disponíveis para troca ou empréstimo;
- Avalie outros usuários após trocas bem-sucedidas;
- Envie denúncias em caso de mau comportamento;
- Utilize um chat integrado para comunicação direta.

Com uma interface simples e intuitiva, o sistema visa promover a sustentabilidade e o incentivo à leitura por meio da economia colaborativa.

---

## Tecnologias Utilizadas

- **PHP** – Linguagem principal do back-end  
- **MySQL (banco de dados local)** – Armazenamento de dados de usuários, livros e avaliações  
- **HTML5 / CSS3 / JavaScript** – Estrutura e design das páginas  
- **XAMPP** – Servidor local para testes e execução do projeto

---

## Como Executar o Projeto Localmente

### Pré-requisitos
- Ter o XAMPP instalado no computador  
- Ter o MySQL ativo no painel de controle do XAMPP  

---

### Passo a Passo

1. **Baixe ou clone este repositório**
   ```bash
   git clone https://github.com/SeuUsuario/CapivaraBookshelf.git
   ```

2. **Coloque a pasta `CapivaraBookshelf` dentro da pasta `htdocs` do XAMPP**  
   Exemplo:
   ```
   C:\xampp\htdocs\CapivaraBookshelf
   ```

3. **Inicie o Apache e o MySQL** no painel de controle do XAMPP

4. **Importe o banco de dados**

   - Acesse o `phpMyAdmin` no navegador:  
     [http://localhost/phpmyadmin](http://localhost/phpmyadmin)

   - Clique em **Importar**

   - Selecione o arquivo:
     ```
     CapivaraBookshelf/Dump BD/CapivaraBookshelf BD.sql
     ```

   - Clique em **Executar**

5. **Acesse o site no navegador**
   ```
   http://localhost/CapivaraBookshelf
   ```

---

## Funcionalidades Principais

| Módulo | Descrição |
|--------|------------|
**Login e Cadastro** | Autenticação de usuários e controle de sessão |
**Postagem de Livros** | Permite cadastrar livros para troca ou empréstimo |
**Avaliações** | Usuários podem avaliar outros usuários após interações |
**Denúncias** | Sistema de envio de denúncias via e-mail |
**Chat** | Comunicação direta entre usuários logados |
**Upload de Imagens** | Cada livro pode conter uma imagem ilustrativa |

---

## Créditos

Desenvolvido por um grupo de alunos do curso técnico de Informática para a Internet da Etec de Mogi Mirim,  
como parte do Trabalho de Conclusão de Curso (TCC).

---

## Licença

Este projeto é de caráter acadêmico e está disponível apenas para fins de aprendizado e demonstração.
