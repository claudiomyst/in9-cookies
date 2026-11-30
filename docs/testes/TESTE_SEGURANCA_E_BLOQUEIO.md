# Roteiro de Teste Manual: Correções de Segurança e Bloqueio de Cookies (In9 Cookies)

Este documento detalha os passos para validação manual das correções de segurança, conformidade e bloqueio real de scripts no plugin **In9 Cookies & LGPD Privacy Manager**.

---

## Pré-requisitos
- Plugin ativo em um ambiente WordPress (local ou homologação).
- Navegador Google Chrome, Edge ou Firefox com as Ferramentas do Desenvolvedor (DevTools).

---

## Teste 1: Bloqueio Inicial Pré-Consentimento (Opt-In Estrito)

1. Abra uma janela anônima no navegador.
2. Abra o DevTools pressionando `F12`.
3. Selecione a aba **Network** e marque o filtro **Fetch/XHR** ou **JS**.
4. Acesse qualquer página do site.
5. Verifique o banner de cookies visível na tela.
6. Na aba **Network**, confirme que NÃO há requisições para:
   - `google-analytics.com` ou `googletagmanager.com/gtag/js`
   - `connect.facebook.net`
7. Na aba **Application > Storage > Cookies**, verifique que cookies de terceiros (`_ga`, `_gid`, `_fbp`) NÃO existem.
8. No **Console**, digite `window.dataLayer` e certifique-se de que os estados de consentimento padrão do Google Consent Mode v2 estão definidos como `'denied'`.

---

## Teste 2: Aceitação Total e Execução Ordenada

1. Com o banner visível, clique em **"Aceitar todos"**.
2. Na aba **Network**, observe o disparo imediato das tags de Analytics e Marketing autorizadas.
3. Na aba **Application > Cookies**, verifique a criação do cookie `in9_cookie_consent` com o valor JSON contendo `analytics: true, marketing: true`.
4. No **Console**, confirme que o evento `in9_cookie_consent_updated` foi disparado sem erros de `ReferenceError`.

---

## Teste 3: Revogação de Consentimento e Limpeza de Cookies

1. Após aceitar os cookies, localize o **Selo Flutuante** de privacidade no canto inferior da tela.
2. Clique no selo flutuante para abrir a **Central de Preferências**.
3. Clique no botão **"Rejeitar opcionais"** (ou desmarque as categorias e clique em salvar).
4. Verifique a notificação de confirmação e o recarregamento automático da página.
5. Na aba **Application > Cookies**, confirme que os cookies de rastreamento (`_ga`, `_gid`, `_fbp`) foram removidos do domínio.

---

## Teste 4: Segurança do Shortcode contra Stored XSS

1. No painel do WordPress, crie ou edite um post como um usuário com papel de **Autor** ou **Colaborador** (sem a capability `unfiltered_html`).
2. Insira o shortcode:
   ```text
   [in9_cookie_script category="essential"]alert('xss')[/in9_cookie_script]
   ```
3. Publique ou pré-visualize o post.
4. Acesse o post: o script NÃO deve ser executado e nenhum alerta deve aparecer (o conteúdo é neutralizado no backend).

---

## Teste 5: Desinstalação Limpa (`uninstall.php`)

1. Acesse o painel **Plugins > Plugins Instalados**.
2. Desative e clique em **Excluir** no plugin In9 Cookies.
3. No banco de dados (via phpMyAdmin ou WP-CLI), execute:
   ```sql
   SELECT * FROM wp_options WHERE option_name = 'in9_cookies_settings';
   ```
4. Confirme que o registro foi totalmente removido.
