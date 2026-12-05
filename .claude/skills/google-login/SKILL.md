---
name: google-login
description: Configurar e manter o "Continuar com o Google" (OAuth 2.0 / OpenID Connect) da loja arsenio-e-commerce — produção em https://koteka.totanga.site e local em http://localhost/arsenio-e-commerce (XAMPP). Cobre o Google Cloud Console (cliente OAuth Web, URIs de redireccionamento, ecrã de consentimento), as variáveis GOOGLE_* no .env / Coolify / cPanel, a migração 012, o código (core/Google.php, AuthController::google/googleRetorno, views/auth/_google.php), testes e diagnóstico de erros (redirect_uri_mismatch, botão que não aparece, "A ligação ao Google expirou"). Usar ao configurar o login Google num ambiente novo, mudar de domínio, rodar o segredo ou quando o login com Google falhar.
---

# Entrar com o Google — arsenio-e-commerce

Implementação própria, **sem Composer nem bibliotecas**: fluxo *authorization code* no servidor.
O botão só aparece quando `GOOGLE_CLIENT_ID` **e** `GOOGLE_CLIENT_SECRET` estão definidos.

## 1. Ambientes

| Ambiente | URL do site | URI de redireccionamento (tem de estar no Google) |
|---|---|---|
| Produção | `https://koteka.totanga.site` | `https://koteka.totanga.site/entrar/google/retorno` |
| Local (XAMPP) | `http://localhost/arsenio-e-commerce` | `http://localhost/arsenio-e-commerce/entrar/google/retorno` |

Os dois URIs ficam no **mesmo** cliente OAuth (o mesmo `GOOGLE_CLIENT_ID` serve os dois ambientes).
O URI tem de ser **exactamente** igual: protocolo, host, subpasta, sem barra final. `localhost` ≠ `127.0.0.1`.

## 2. Google Cloud Console (só o dono da conta Google pode fazer)

1. [console.cloud.google.com](https://console.cloud.google.com) → seleccionar o projecto do cliente OAuth
   (o Client ID em uso começa por `349217007695-…`).
2. *APIs e serviços* → **Ecrã de consentimento OAuth** (Google Auth Platform → *Branding* / *Público-alvo*):
   - Tipo **Externo**; nome da app, email de suporte, logótipo opcional.
   - Domínios autorizados: `totanga.site`.
   - Links: `https://koteka.totanga.site/privacidade` e `https://koteka.totanga.site/termos`.
   - Âmbitos: só `openid`, `email`, `profile` (não precisam de verificação da Google).
   - Estado **Em produção** (*Publicar app*). Em "Teste" só entram os emails listados como utilizadores de teste.
3. *Credenciais* → **ID do cliente OAuth** do tipo **Aplicação Web** →
   - *Origens JavaScript autorizadas* (não são usadas pelo fluxo de servidor, mas não fazem mal):
     `https://koteka.totanga.site`, `http://localhost`
   - *URIs de redireccionamento autorizados*: os dois da tabela acima.
   - Guardar. A alteração pode demorar alguns minutos (até ~1 h) a propagar.
4. Copiar o **ID do cliente** e o **Segredo do cliente**. Para rodar o segredo: *Adicionar segredo*,
   actualizar produção e local, depois desactivar o antigo.

## 3. Variáveis

| Variável | Local (`.env` na raiz, fora do Git) | Produção |
|---|---|---|
| `GOOGLE_CLIENT_ID` | obrigatório | obrigatório |
| `GOOGLE_CLIENT_SECRET` | obrigatório | obrigatório |
| `GOOGLE_REDIRECT_URI` | deixar vazio (detecta `http://localhost/arsenio-e-commerce/...`) | `https://koteka.totanga.site/entrar/google/retorno` |
| `URL_SITE` | vazio | `https://koteka.totanga.site` (links dos emails do cron) |

- Sem `GOOGLE_REDIRECT_URI`, o URI vem de `URL_BASE` (`config/config.php`): protocolo pelo `HTTPS` /
  `X-Forwarded-Proto`, host pelo `Host`, subpasta pelo `SCRIPT_NAME`. Atrás de proxy isto pode dar
  `http://` em vez de `https://` → **em produção fixar sempre `GOOGLE_REDIRECT_URI`**.
- **Coolify**: *Environment Variables* do recurso → as 4 variáveis → *Redeploy* (o `docker-compose.yml` já as passa).
- **cPanel**: `php deploy/preparar-cpanel.php` gera `deploy/saida/.env.producao` já com o ID, o segredo
  (lidos do `.env` local) e o `GOOGLE_REDIRECT_URI` de produção; enviar como `.env` para a raiz do site.
- Nunca pôr o segredo em ficheiros do Git (`.env.example`, README, skills) nem em mensagens.

## 4. Base de dados

Migração `database/012_login_google.sql`: `clientes.google_id` (único), `avatar_url`, `senha_definida`.
Aplicar com `php database/migrar.php` (local: `C:\xampp\php\php.exe database\migrar.php`; Docker corre sozinho no arranque).

## 5. Código

| Peça | Ficheiro |
|---|---|
| OAuth/OIDC (URL de autorização, troca do code, validação `iss`/`aud`/`exp`/`nonce`) | `core/Google.php` |
| Rotas `GET /entrar/google` e `GET /entrar/google/retorno` | `index.php` |
| `google()` guarda `state`+`nonce`+`voltar` na sessão (10 min, uso único); `googleRetorno()` liga/cria conta | `app/Controllers/AuthController.php` |
| `porGoogleId`, `ligarGoogle`, `registarGoogle` | `app/Models/Cliente.php` |
| Botão "Continuar com o Google" (em `/entrar` e `/registar`) | `app/Views/auth/_google.php`, `partials/google-logo.php` |
| Constantes `GOOGLE_*` | `config/config.php` |

Regras de ligação de contas: procura por `google_id`; senão, se o email Google estiver **verificado**, liga à
conta com o mesmo email; senão cria conta nova (`senha_definida = 0`) e envia boas-vindas. Um email já ligado a
outro `google_id` é recusado. O carrinho do visitante junta-se à conta. `voltar` passa sempre por `caminhoSeguro()`
(sem redireccionamentos abertos). Não pedir mais âmbitos do que `openid email profile`.

## 6. Testar

```bash
# 1) o botão aparece?
curl -s http://localhost/arsenio-e-commerce/entrar | grep -c 'entrar/google'
# 2) que redirect_uri está a ser enviado?
curl -s -D - -o /dev/null http://localhost/arsenio-e-commerce/entrar/google | grep -i '^location' | tr '&' '\n' | grep redirect_uri
# 3) o Google aceita-o? (sem output de erro = aceite)
L=$(curl -s -D - -o /dev/null http://localhost/arsenio-e-commerce/entrar/google | grep -i '^location:' | sed 's/^[Ll]ocation: //' | tr -d '\r')
curl -s -L "$L" | grep -o -i 'redirect_uri_mismatch\|invalid_client\|deleted_client' | sort -u
```

Repetir com `https://koteka.totanga.site`. Depois, no browser: conta nova, conta existente com o mesmo email
(fica ligada), cancelar no ecrã do Google (mensagem amigável), e `?voltar=/carrinho` volta ao carrinho.
O Apache do XAMPP tem de estar a correr (`C:\xampp\apache\bin\httpd.exe` ou o XAMPP Control Panel).

## 7. Diagnóstico

| Sintoma | Causa / solução |
|---|---|
| Botão não aparece | `GOOGLE_CLIENT_ID`/`SECRET` vazios no ambiente (em produção: Coolify/cPanel `.env`); depois de alterar, redeploy |
| `/entrar/google` volta a `/entrar` com "não está disponível" | o mesmo que acima |
| `Error 400: redirect_uri_mismatch` | o URI enviado (teste 2) não está no cliente OAuth — acrescentar exactamente esse; ou fixar `GOOGLE_REDIRECT_URI` |
| `invalid_client` / `deleted_client` | ID errado, cliente apagado ou segredo de outro cliente |
| "Acesso bloqueado: app em teste" | ecrã de consentimento em *Teste* → publicar ou adicionar o email como utilizador de teste |
| "A ligação ao Google expirou" | sessão perdida entre ida e volta: cookie de sessão com `secure` em http, domínio/host diferente (`localhost` vs `127.0.0.1`), ou mais de 10 min |
| "Não foi possível entrar com o Google" | ver `error_log` (`[google] …`): `invalid_grant` = code reutilizado/expirado ou relógio do servidor errado; "Sem ligação" = servidor sem saída HTTPS / cURL sem CA |
| "email não está verificado" | conta Google sem email verificado — criar conta com email e senha |

Ver também: skill `pedidos-notificacoes` (emails de boas-vindas) e `secure-coding` / `owasp` antes de mexer no fluxo.
