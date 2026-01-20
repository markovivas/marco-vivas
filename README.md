# MarcoVivas WordPress Theme

Um tema WordPress minimalista, moderno e focado em performance, ideal para portfólios e blogs de desenvolvedores. Inspirado em layouts clean de 3 colunas.

## 🎨 Características

*   **Layout de 3 Colunas (CSS Grid):**
    *   **Esquerda:** Perfil introdutório (fixo).
    *   **Centro:** Conteúdo principal rolável (Posts/Páginas).
    *   **Direita:** Card de perfil completo e status (fixo).
*   **Design Responsivo:** Adapta-se perfeitamente a dispositivos móveis, empilhando as colunas de forma lógica.
*   **Header Fixo:** Navegação e branding sempre acessíveis no topo com efeito de sombra suave.
*   **Developer Friendly:**
    *   Blocos de código (`<pre>`) com tema escuro.
    *   Numeração de linhas automática (JS leve).
    *   Botão de "Copiar" integrado com feedback visual.
*   **Personalização via Customizer:** Edite textos, imagens e perfis diretamente pelo painel do WordPress.
*   **Estilo Moderno:** Uso de variáveis CSS, bordas arredondadas, sombras suaves e tipografia limpa.

## 🚀 Instalação

1.  Copie a pasta `marcovivas` para o diretório de temas do seu WordPress: `/wp-content/themes/`.
2.  Acesse o painel administrativo do WordPress.
3.  Vá em **Aparência > Temas** e ative o tema **MarcoVivas**.

## ⚙️ Configuração

O tema é altamente configurável através do **Personalizador** do WordPress (**Aparência > Personalizar**).

### 1. Hero / Destaque Central
Personalize a mensagem de boas-vindas no topo da coluna central (Home).
*   **Título Principal**
*   **Descrição**

### 2. Perfil Esquerdo (Intro)
Configure o pequeno card de introdução exibido na coluna da esquerda.
*   **Avatar / Imagem**
*   **Texto de Introdução**

### 3. Perfil Lateral (Direita)
Configure o card de perfil principal exibido na coluna da direita.
*   **Nome do Perfil**
*   **Biografia**
*   **Foto de Perfil**

### Menus
O tema suporta uma localização de menu principal:
*   **Menu Lateral Esquerdo** (Apesar do nome legado, é exibido no Header fixo).

## 📂 Estrutura de Arquivos

*   `style.css`: Estilos principais, variáveis CSS (`:root`) e reset.
*   `functions.php`: Configurações do tema, suporte a thumbnails (800x450 crop), registro de menus e API do Customizer.
*   `index.php`: Template da página inicial (Loop de posts).
*   `single.php`: Template para posts individuais (com suporte a comentários estilizados).
*   `page.php`: Template para páginas estáticas.
*   `header.php`: Cabeçalho HTML e barra de navegação fixa.
*   `footer.php`: Fechamento do layout.
*   `js/theme-scripts.js`: Script Vanilla JS para funcionalidades dos blocos de código.

## 🛠️ Personalização de Código

Para alterar as cores principais, edite as variáveis no topo do arquivo `style.css`:

```css
:root {
    --accent: #3182ce; /* Cor de destaque (Azul) */
}
```