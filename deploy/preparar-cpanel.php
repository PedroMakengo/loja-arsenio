<?php
// =====================================================================
// deploy/preparar-cpanel.php — Prepara a loja para subir num alojamento cPanel.
//
//   php deploy/preparar-cpanel.php              (loja nova: catálogo sem dados de teste)
//   php deploy/preparar-cpanel.php --completo   (cópia exacta da BD local, com pedidos e clientes)
//   php deploy/preparar-cpanel.php --sem-css    (não recompila o Tailwind)
//
// Gera em deploy/saida/:
//   diotekno-cpanel.sql   → importar no phpMyAdmin, numa base de dados VAZIA
//   diotekno-cpanel.zip   → enviar para public_html/ e extrair (Gestor de Ficheiros)
//   .env.producao         → renomear para .env na raiz do site e preencher
//
// O SQL é compatível com MySQL 5.7+/8.x e MariaDB 10.3+ (o que os cPanel usam),
// mesmo que a BD local seja MySQL 9. Não tem CREATE DATABASE nem USE: no cPanel
// o nome da BD leva o prefixo da conta (ex.: conta_diotekno).
// =====================================================================

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['HTTP_HOST']   = 'localhost';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../config/db.php';

$completo = in_array('--completo', $argv, true);
$semCss   = in_array('--sem-css', $argv, true);
$raiz     = realpath(__DIR__ . '/..');
$saida    = __DIR__ . '/saida';
if (!is_dir($saida)) {
    mkdir($saida, 0755, true);
}

$passo = fn (string $t) => print("\n== $t\n");

// ---------------------------------------------------------------------
// 1. CSS (Tailwind) — o servidor não tem Node, o CSS vai já compilado
// ---------------------------------------------------------------------
if (!$semCss) {
    $passo('A compilar o CSS (npm run css)');
    chdir($raiz); // os caminhos "content" do tailwind.config.js são relativos à pasta actual
    passthru('npm run css', $codigo);
    if ($codigo !== 0) {
        fwrite(STDERR, "Falhou a compilação do CSS. Corrija ou use --sem-css.\n");
        exit(1);
    }
}

// ---------------------------------------------------------------------
// 2. Base de dados
// ---------------------------------------------------------------------
$passo('A exportar a base de dados ' . DB_NOME . ($completo ? ' (completa)' : ' (catálogo, sem dados de teste)'));
$db = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NOME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Tabelas que numa loja nova ficam vazias: pedidos, clientes e actividade de teste.
$soEstrutura = $completo ? [] : [
    'pedidos', 'pedido_itens', 'pedido_historico', 'pagamentos', 'pagamento_notificacoes',
    'clientes', 'enderecos', 'favoritos', 'avaliacoes', 'pontos_movimentos',
    'carrinhos', 'carrinho_itens', 'sessoes_lembradas', 'tentativas_login',
    'admin_registos', 'contactos', 'newsletter', 'newsletter_campanhas', 'newsletter_envios',
];
// Contas de demonstração com senha pública (database/011_utilizadores_demo.sql)
$adminsDemo = ['admin@gmail.com'];

$tabelas = $db->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
sort($tabelas);

$f = fopen($saida . '/diotekno-cpanel.sql', 'wb');
$escrever = fn (string $s) => fwrite($f, $s);
$escrever("-- =====================================================================\n"
    . "-- " . NOME_SITE . " — base de dados para cPanel (" . ($completo ? 'cópia completa' : 'loja nova') . ")\n"
    . "-- Gerado em " . date('Y-m-d H:i') . " a partir de " . DB_NOME . "\n"
    . "-- Importar no phpMyAdmin numa base de dados VAZIA (utf8mb4).\n"
    . "-- =====================================================================\n\n"
    . "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\nSET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

$resumo = [];
foreach ($tabelas as $t) {
    $create = $db->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1];
    // Compatibilidade com MariaDB / MySQL 5.7: colações e opções exclusivas do MySQL 8+
    $create = preg_replace('/ AUTO_INCREMENT=\d+/', '', $create);
    $create = preg_replace('/utf8mb4_0900_\w+/', 'utf8mb4_unicode_ci', $create);
    $create = preg_replace('#/\*!80016 DEFAULT ENCRYPTION=\'N\' \*/#', '', $create);
    $escrever("-- ---------------------------------------------------------------\n-- $t\n$create;\n\n");

    if (in_array($t, $soEstrutura, true)) {
        $resumo[$t] = 'só estrutura';
        continue;
    }

    $linhas = $db->query("SELECT * FROM `$t`")->fetchAll();
    if (!$completo && $t === 'admins') {
        $linhas = array_values(array_filter($linhas, fn ($a) => !in_array(strtolower($a['email']), $adminsDemo, true)));
        foreach ($linhas as &$a) {
            // A senha inicial do README é pública: obriga a trocá-la no primeiro acesso.
            if (password_verify('Diotekno@2026', $a['senha_hash'])) {
                $a['deve_mudar_senha'] = 1;
            }
            $a['ultimo_login_em'] = null;
        }
        unset($a);
    }
    if (!$completo && $t === 'cupoes') {
        $linhas = array_map(fn ($c) => array_merge($c, ['utilizacoes' => 0]), $linhas); // usos dos pedidos de teste
    }

    $resumo[$t] = count($linhas) . ' linha(s)';
    if (!$linhas) {
        continue;
    }
    $colunas = '`' . implode('`, `', array_keys($linhas[0])) . '`';
    foreach (array_chunk($linhas, 100) as $lote) {
        $valores = array_map(
            fn ($l) => '(' . implode(', ', array_map(fn ($v) => $v === null ? 'NULL' : $db->quote((string) $v), $l)) . ')',
            $lote
        );
        $escrever("INSERT INTO `$t` ($colunas) VALUES\n" . implode(",\n", $valores) . ";\n");
    }
    $escrever("\n");
}
$escrever("SET FOREIGN_KEY_CHECKS = 1;\n");
fclose($f);

foreach ($resumo as $t => $r) {
    printf("  %-24s %s\n", $t, $r);
}

// ---------------------------------------------------------------------
// 3. Modelo do .env de produção (segredo do webhook já gerado)
// ---------------------------------------------------------------------
$passo('A gerar .env.producao');
$env = <<<ENV
# =====================================================================
# Configuração de produção (cPanel). Renomear para .env na raiz do site
# (ao lado do index.php). Nunca enviar este ficheiro para o Git.
# =====================================================================
AMBIENTE=prod
# 1 = mostra os botões "Simular pagamento" (só para demonstração). Em loja real: 0
PAGAMENTOS_SIMULADOS=0

# Endereço público do site, sem barra no fim (usado nos links dos emails do cron)
URL_SITE=https://koteka.totanga.site

# Base de dados — cPanel > Bases de dados MySQL. O nome e o utilizador levam o prefixo da conta.
DB_HOST=localhost
DB_PORT=3306
DB_NOME=CONTA_diotekno
DB_USER=CONTA_diotekno
DB_PASS=SENHA_DA_BASE_DE_DADOS

# Emails. Recomendado no cPanel: uma conta de email do próprio domínio
# (cPanel > Contas de email > Ligar dispositivos mostra o servidor e a porta).
# Alternativa: Gmail com senha de app (smtp.gmail.com, 587) — alguns alojamentos bloqueiam.
EMAIL_LOJA=geral@O-SEU-DOMINIO.ao
SMTP_HOST=mail.O-SEU-DOMINIO.ao
SMTP_PORTA=465
SMTP_UTILIZADOR=geral@O-SEU-DOMINIO.ao
SMTP_SENHA=
# EMAIL_NOTIFICACOES=   (quem recebe os avisos de novos pedidos; padrão: EMAIL_LOJA)

# Assinatura do webhook dos pagamentos (gerado aleatoriamente — partilhar só com o operador)
SEGREDO_WEBHOOK=%s

# Entrar com o Google — copiado do .env local (o mesmo cliente OAuth serve localhost e produção).
# No Google Cloud Console este URI tem de estar em "URIs de redireccionamento autorizados".
GOOGLE_CLIENT_ID=%s
GOOGLE_CLIENT_SECRET=%s
GOOGLE_REDIRECT_URI=https://koteka.totanga.site/entrar/google/retorno
ENV;
file_put_contents($saida . '/.env.producao', sprintf($env, bin2hex(random_bytes(32)), GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET) . "\n");

// ---------------------------------------------------------------------
// 4. ZIP do projecto (sem ferramentas de desenvolvimento nem dados locais)
// ---------------------------------------------------------------------
$passo('A criar o ZIP');
$excluir = [
    // pastas (prefixos relativos à raiz)
    '.git/', '.claude/', 'node_modules/', 'docker/', 'deploy/', 'src/',
    'storage/logs/', 'storage/comprovativos/',
    // ficheiros
    '.env', '.dockerignore', '.gitignore', '.gitattributes', 'Dockerfile', 'docker-compose.yml',
    'servidor-dev.php', 'tailwind.config.js', 'package.json', 'package-lock.json',
    'README.md', 'LICENSE', 'logo.png',
];
$ehExcluido = function (string $rel) use ($excluir): bool {
    foreach ($excluir as $e) {
        if ($rel === $e || (str_ends_with($e, '/') && str_starts_with($rel, $e)) || str_starts_with($rel, '.env.')) {
            return true;
        }
    }
    return false;
};

$zipCaminho = $saida . '/diotekno-cpanel.zip';
@unlink($zipCaminho);
$zip = new ZipArchive();
if ($zip->open($zipCaminho, ZipArchive::CREATE) !== true) {
    fwrite(STDERR, "Não foi possível criar $zipCaminho\n");
    exit(1);
}
$n = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz, FilesystemIterator::SKIP_DOTS));
foreach ($it as $ficheiro) {
    if (!$ficheiro->isFile()) {
        continue;
    }
    $rel = str_replace('\\', '/', substr($ficheiro->getPathname(), strlen($raiz) + 1)); // barras "/" para Linux
    if ($ehExcluido($rel)) {
        continue;
    }
    $zip->addFile($ficheiro->getPathname(), $rel);
    $n++;
}
// Pastas que têm de existir com permissão de escrita (vazias no ZIP)
foreach (['storage/logs/', 'storage/comprovativos/', 'assets/img/produtos/uploads/', 'assets/img/blog/uploads/'] as $d) {
    $zip->addEmptyDir(rtrim($d, '/'));
}
$zip->addFromString('storage/logs/.gitkeep', '');
$zip->close();
printf("  %d ficheiro(s), %.1f MB\n", $n, filesize($zipCaminho) / 1048576);

$passo('Concluído');
echo "  $saida/diotekno-cpanel.sql\n  $saida/diotekno-cpanel.zip\n  $saida/.env.producao\n";
echo "Passos no cPanel: README.md, secção \"Instalação (cPanel)\".\n";
