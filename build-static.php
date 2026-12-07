<?php
/**
 * Génère la version statique du portfolio pour GitHub Pages.
 *
 * GitHub Pages ne sait pas exécuter Laravel : il sert simplement les fichiers
 * du dépôt. Ce script rend la vue Blade en HTML (index.html à la racine) et
 * copie public/assets vers assets/ pour que le site en ligne soit à jour.
 *
 * Utilisation, après chaque modification :
 *   php build-static.php
 * puis commit + push.
 */

// Pas de base de données nécessaire pour le rendu.
foreach (['SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array', 'APP_URL' => 'http://static.local'] as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('http://static.local/', 'GET');
$response = $kernel->handle($request);
if ($response->getStatusCode() !== 200) {
    fwrite(STDERR, "Rendu impossible (HTTP {$response->getStatusCode()})\n");
    exit(1);
}

$html = $response->getContent();
// URLs absolues -> relatives (le site est servi sous /portfolio/ sur GitHub Pages).
$html = str_replace(
    ['http://static.local/', 'http:\/\/static.local\/', 'http://static.local'],
    ['', '', './'],
    $html
);
// Signale à portfolio.js que le formulaire n'a pas de serveur derrière lui.
$html = preg_replace('/<html lang="fr"/', '<html lang="fr" data-static', $html, 1);
// Le jeton CSRF n'a aucun sens sur un site statique.
$html = preg_replace('/<input type="hidden" name="_token"[^>]*>\s*/', '', $html);

file_put_contents(__DIR__ . '/index.html', $html);
$kernel->terminate($request, $response);

// Copie public/assets -> assets
$src = __DIR__ . '/public/assets';
$dst = __DIR__ . '/assets';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
$n = 0;
foreach ($it as $file) {
    $target = $dst . DIRECTORY_SEPARATOR . $it->getSubPathName();
    if ($file->isDir()) {
        if (!is_dir($target)) mkdir($target, 0777, true);
    } elseif (!is_file($target) || md5_file($target) !== md5_file($file->getPathname())) {
        copy($file->getPathname(), $target);
        $n++;
    }
}

echo "index.html généré, $n fichier(s) copié(s) dans assets/.\n";
