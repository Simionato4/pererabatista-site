<?php

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Lê variáveis do arquivo .env na raiz (fora do Git). Linhas no formato
// CHAVE=valor; comentários com # e linhas vazias são ignorados.
function env(string $key, ?string $default = null): ?string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = __DIR__ . '/../.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                    continue;
                }
                [$name, $value] = array_map('trim', explode('=', $line, 2));
                $vars[$name] = trim($value, "\"'");
            }
        }
    }
    $value = $vars[$key] ?? getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

// ID do container do Google Tag Manager, validado para nunca imprimir
// conteúdo arbitrário dentro do <script>.
function gtm_id(): ?string
{
    $id = site_config()['gtm_id'] ?? null;
    return ($id && preg_match('/^GTM-[A-Z0-9]+$/', $id)) ? $id : null;
}

function site_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/site.php';
    }
    return $config;
}

function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = __DIR__ . '/../assets/' . $path;
    $version = is_file($file) ? filemtime($file) : time();
    return url('assets/' . $path) . '?v=' . $version;
}

// Retorna null enquanto 'dominio' não for confirmado em config/site.php —
// usado para não publicar canonical/OG/sitemap com endereço inventado.
function absolute_url(string $path = ''): ?string
{
    $config = site_config();
    if (empty($config['dominio'])) {
        return null;
    }
    return rtrim($config['dominio'], '/') . url($path);
}

// Mensagem por contexto vem de config/site.php; contextos por área chegam
// junto com config/areas.php.
function wa_link(string $contexto = 'home'): string
{
    $config = site_config();
    $mensagem = $config['whatsapp_mensagens'][$contexto] ?? $config['whatsapp_mensagens']['home'];
    return 'https://wa.me/' . $config['whatsapp'] . '?text=' . rawurlencode($mensagem);
}

// Versão clara do logo (bone sobre transparente) — usada no header e no
// rodapé, ambos com fundo azul. Se um dia o logo aparecer sobre fundo claro,
// vai precisar da versão escura correspondente.
function logo_mark(): string
{
    $config = site_config();
    $alt = e($config['nome']);
    return '<picture>'
        . '<source srcset="' . asset('img/logo/logo-claro.webp') . ' 1x, ' . asset('img/logo/logo-claro@2x.webp') . ' 2x" type="image/webp">'
        . '<img src="' . asset('img/logo/logo-claro.png') . '" alt="' . $alt . '" width="220" height="43" class="brand-logo">'
        . '</picture>';
}

function media_placeholder(string $name, string $ratio): string
{
    return '<div class="media-placeholder" style="aspect-ratio:' . e($ratio) . '"><span>' . e($name) . '</span></div>';
}

// SVGs inline equivalentes aos ícones lucide-react usados no design original.
function icon(string $name, int $size = 20, array $attrs = []): string
{
    static $paths = [
        'menu' => '<path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/>',
        'x' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'mail' => '<path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/>',
        'phone' => '<path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>',
        'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'whatsapp' => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'user' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'scale' => '<path d="M12 3v18"/><path d="m19 8 3 8a5 5 0 0 1-6 0zV7"/><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"/><path d="m5 8 3 8a5 5 0 0 1-6 0zV7"/><path d="M7 21h10"/>',
    ];
    static $filled = ['whatsapp'];

    if (!isset($paths[$name])) {
        return '';
    }

    $attrs += ['aria-hidden' => 'true'];
    $attrString = '';
    foreach ($attrs as $key => $value) {
        $attrString .= ' ' . e((string) $key) . '="' . e((string) $value) . '"';
    }

    $isFilled = in_array($name, $filled, true);
    $paint = $isFilled
        ? 'fill="currentColor" stroke="none"'
        : 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';

    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" ' . $paint . $attrString . '>' . $paths[$name] . '</svg>';
}
