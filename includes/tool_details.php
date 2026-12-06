<?php
/**
 * KRISHNA TOOLS — "Details" block on tool pages: what you enter, what you get, how the tool
 * handles your data, and related tools with a one-line description. Built from each tool's own
 * inputs and outputs, so every page gets text that is specific to it (and real internal links).
 */

/** Plain-English labels from a tool's inputs/outputs ("Wall length", "Bricks needed"). */
function kt_td_labels(array $list): array {
    $out = [];
    foreach ($list as $x) {
        $l = trim((string) ($x['en'] ?? ''));
        if ($l !== '' && !preg_match('/[\x{0900}-\x{097F}\x{0A80}-\x{0AFF}]/u', $l)) $out[] = $l;
    }
    return array_values(array_unique($out));
}

function kt_td_join(array $a): string {
    if (count($a) <= 1) return implode('', $a);
    return implode(', ', array_slice($a, 0, -1)) . ' and ' . end($a);
}

/** How the tool works and what happens to the user's data, by kind of tool. */
function kt_td_how(array $t): string {
    $n = $t['name_en']; $e = $t['engine'];
    if (preg_match('/^(img|heic|passport|signature|dpi|exif|favicon|meme|color-picker)/', $e) || kt_is_bulk($t) && !str_starts_with($e, 'pdf')) {
        return "$n works inside your browser: the picture is read and processed on your own phone or computer, so it is never uploaded to a server and nobody else can see it. That also makes it fast on a slow connection. Large photos from modern phones (12–50 MP) are handled fine; if a file is very big, close other tabs first. The result downloads straight to your device, ready to share on WhatsApp or upload to a form.";
    }
    if (str_starts_with($e, 'pdf') || in_array($e, ['sheet-to-pdf', 'server-convert'], true)) {
        return "$n reads your PDF and builds the new file for you. Most PDF tools here run fully in your browser, so documents such as ID proofs, bills and bank statements stay on your device; the few conversions that need a server delete the file automatically within 2 hours. Password-protected PDFs must be unlocked first. Check the page count and order of the result before you send or submit it.";
    }
    if (in_array($e, ['json-format', 'xml-json', 'csv-merge', 'word-count', 'case-convert', 'find-replace', 'dedupe-lines', 'text-diff', 'md-html', 'html-text', 'excel-csv', 'json-excel', 'lorem-gen', 'text-binary', 'slugify', 'string-escape'], true) || $e === 'textgen') {
        return "$n processes your text right in the browser as you type or paste — nothing is saved on our server. You can paste thousands of lines; the result updates instantly and can be copied with one tap or downloaded. It works the same on Android, iPhone and computers, with no app and no login.";
    }
    if (str_contains($e, 'jwt') || in_array($e, ['api-tester', 'webhook-tester', 'regex-tester', 'cron-parser', 'uuid-gen', 'json-yaml', 'json-ts', 'sql-format', 'http-status', 'mime-lookup', 'ua-parser', 'my-ip', 'dns-lookup', 'html-min', 'css-min', 'js-min', 'code-beautify', 'chmod-calc', 'color-convert', 'base-convert', 'meta-gen', 'robots-gen', 'htaccess-gen', 'hash-gen', 'base64-tool', 'url-tool', 'password-gen', 'epoch-convert'], true)) {
        return "$n is built for developers, students and site owners who need a quick answer without installing anything. Everything runs in the browser except lookups that must reach the internet (such as DNS or the API tester), and nothing you paste is stored. Results can be copied with one tap, and the tool works on mobile as well as desktop.";
    }
    if ($e === 'doc' || in_array($e, ['quote-gen', 'invoice-gen', 'cctv-quote', 'po-gen', 'cctv-amc', 'job-sheet', 'site-survey'], true)) {
        return "Fill in the details once and the document is laid out for you in a clean, printable format. Your business name, address and phone are remembered in your own browser for next time, so repeat documents take seconds. Print it, save it as a PDF or send it on WhatsApp. Nothing you type is stored on our server.";
    }
    if ($e === 'card') {
        return "Type your text, pick a size and colour, and the design is drawn live in your browser — choose a WhatsApp status, square post or poster size. Download it as a sharp PNG image or share it directly. No design app, no login and no watermark on the free design.";
    }
    return "$n gives the answer the moment you change a value — there is no submit button to press. The calculation runs in your browser, so it works even on a slow connection and nothing you enter is stored. Copy the result, print it or send it on WhatsApp.";
}

/** The details HTML for a tool page, or '' if there is nothing useful to add. */
function kt_tool_details_html(array $t, array $related): string {
    $o = $t['opt'] ?? [];
    $n = e($t['name_en']);
    $in = kt_td_labels($o['in'] ?? []);
    $outs = kt_td_labels($o['out'] ?? []);
    $h = '<section class="kt-card p-5 mb-6 leading-relaxed"><h2 class="section-title text-xl mb-2">' . $n . ' — details</h2>';
    if ($in) $h .= '<p><b>What you enter:</b> ' . e(kt_td_join(array_slice($in, 0, 10))) . '.</p>';
    if ($outs) $h .= '<p class="mt-2"><b>What you get:</b> ' . e(kt_td_join(array_slice($outs, 0, 8))) . '.</p>';
    if (!empty($o['tpl_en']) && is_array($o['tpl_en'])) $h .= '<p class="mt-2"><b>What you get:</b> ' . count($o['tpl_en']) . ' ready-to-send messages in different styles, filled in with your details — pick one, copy it or send it on WhatsApp.</p>';
    if (!empty($o['doc']['items'])) $h .= '<p class="mt-2">Add as many item lines as you need; totals' . (!empty($o['doc']['tax_key']) ? ', tax' : '') . ' and the grand total are calculated for you.</p>';
    $h .= '<p class="mt-2">' . e(kt_td_how($t)) . '</p>';
    if ($related) {
        $h .= '<h3 class="font-bold mt-4 mb-2">Related tools</h3><ul class="space-y-1.5">';
        foreach (array_slice($related, 0, 4) as $r) {
            $d = trim((string) ($r['desc_en'] ?? ''));
            $d = mb_strlen($d) > 110 ? rtrim(mb_substr($d, 0, mb_strrpos(mb_substr($d, 0, 110), ' ') ?: 110), ' ,.;:') . '…' : $d;
            $h .= '<li><a class="underline font-semibold" href="' . SITE_URL . '/tool/' . e($r['slug']) . '">' . e($r['name_en']) . '</a>' . ($d !== '' ? ' — ' . e($d) : '') . '</li>';
        }
        $h .= '</ul>';
    }
    return $h . '</section>';
}
