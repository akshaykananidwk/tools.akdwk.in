<?php
/**
 * KRISHNA TOOLS — unique, useful text for every /convert/ page.
 *
 * Every page gets: a direct answer, the formula, three worked examples with steps, what each unit is,
 * where the conversion is used, the reverse conversion, a practical tip, a 30–40 row table and 6–8
 * page-specific FAQs. Sentences are chosen per page (stable hash of the slug) and filled with the
 * page's own units, factors and examples, so pages don't read like copies of each other.
 */
require_once __DIR__ . '/generated_tools.php';
require_once __DIR__ . '/convert_units_info.php';
require_once __DIR__ . '/gsc_pairs.php';

/** Short form people type in searches (qtl, kg, mg, Mbps…). */
function gen_short(string $unit, string $cat): string {
    $map = ['quintal' => 'qtl', 'metric-ton' => 'ton', 'pound' => 'lbs', 'us-ton' => 'US ton', 'square-foot' => 'sq ft', 'square-meter' => 'sq m',
        'square-yard' => 'sq yd (gaj)', 'square-kilometer' => 'sq km', 'square-centimeter' => 'sq cm', 'square-inch' => 'sq in', 'square-mile' => 'sq mi',
        'cubic-foot' => 'cft', 'cubic-meter' => 'cubic meter', 'kilometer-per-hour' => 'km/h', 'tola' => 'tola', 'bigha' => 'bigha', 'guntha' => 'guntha',
        'acre' => 'acre', 'hectare' => 'hectare', 'maund' => 'maund', 'ser' => 'seer', 'month' => 'month', 'year' => 'year', 'week' => 'week', 'day' => 'day', 'hour' => 'hour', 'minute' => 'min'];
    return $map[$unit] ?? gen_unit_label($cat, $unit)['symbol'];
}

/** Plural-friendly lower-case name for running text ("kilograms", "square feet"). */
function gen_plural(string $name): string {
    $n = strtolower($name);
    $irregular = ['foot' => 'feet', 'square foot' => 'square feet', 'cubic foot' => 'cubic feet', 'inch' => 'inches', 'square inch' => 'square inches',
        'cubic inch' => 'cubic inches', 'celsius' => 'degrees Celsius', 'fahrenheit' => 'degrees Fahrenheit', 'kelvin' => 'kelvin', 'rankine' => 'degrees Rankine',
        'mach' => 'Mach', 'psi' => 'psi', 'mmhg' => 'mmHg', 'torr' => 'torr', 'rpm' => 'rpm', 'hertz' => 'hertz', 'btu' => 'BTU', 'century' => 'centuries', 'thousand' => 'thousand', 'million' => 'million', 'billion' => 'billion', 'trillion' => 'trillion'];
    if (isset($irregular[$n])) return $irregular[$n];
    if (preg_match('/^(us|uk) (.+)$/', $n, $m)) return strtoupper($m[1]) . ' ' . gen_plural($m[2]);
    if (preg_match('/^(.+?) per (.+)$/', $n, $m)) return gen_plural($m[1]) . ' per ' . $m[2];   // "megabits per second"
    if (str_contains($n, '/') || str_contains($n, '(')) return $n;
    if (preg_match('/(s|x|ch|sh)$/', $n)) return $n . 'es';
    return $n . 's';
}

/** Stable "random" choice for this page, so the text differs between pages but never changes on reload. */
function gen_pick(string $seed, array $options, string $salt = '') {
    return $options[crc32($seed . '|' . $salt) % count($options)];
}

/** Units with number pages (1–100, 150, 200, 250, 500, 1000): the ones with real Indian search demand. */
function gen_popular_units(): array {
    return ['quintal', 'tola', 'milligram', 'millimeter', 'kilogram', 'gram', 'megabit-per-second', 'metric-ton'];
}

/** Values that get an indexed number page for a promoted pair. */
function gen_index_values(): array {
    return array_merge(range(1, 100), [150, 200, 250, 500, 1000]);
}

/** True when this pair has number pages (popular unit → one of its usual partners). */
function gen_is_promoted_pair(string $from, string $to): bool {
    return (in_array($from, gen_popular_units(), true) && in_array($to, gen_main_partner($from), true))
        || isset(gen_extra_pairs()[$from . '>' . $to]);
}

/** More pairs with number pages: these already get impressions in Search Console (owner's list, Nov 2026). */
function gen_extra_pairs(): array {
    static $set = null;
    if ($set !== null) return $set;
    $set = array_fill_keys([
        'hour>day', 'gram>ounce', 'minute>second', 'acre>square-foot', 'bar>psi', 'fahrenheit>celsius', 'milliliter>cup',
        'meter>mile', 'inch>millimeter', 'centimeter>foot', 'quart>gallon-us', 'month>day', 'pound>gram',
        // Phase 5: Indian units with Gujarati/Hindi number pages (maund, vigha).
        'maund>kilogram', 'bigha>guntha', 'bigha>square-foot', 'bigha>acre',
    ], true);
    // Pairs with 2,000+ impressions in Search Console (includes/gsc_pairs.php).
    require_once __DIR__ . '/gsc_pairs.php';
    $set += gen_gsc_pairs()['full'];
    return $set;
}

/**
 * Larger amounts people ask for where the site does get clicks: Indian units ("300 quintal in kg",
 * "1500 kg to quintal") and hours to days ("how many days is 720 hours").
 */
function gen_big_values(string $from, string $to): array {
    if (array_intersect([$from, $to], ['quintal', 'tola', 'bigha', 'guntha', 'maund']))
        return [110, 120, 125, 130, 140, 160, 175, 180, 300, 350, 400, 450, 600, 700, 750, 800, 900, 1200, 1500, 2000, 2500, 3000, 5000, 10000];
    if ($from . '>' . $to === 'hour>day') return [120, 125, 130, 140, 144, 160, 168, 180, 300, 350, 400, 450, 600, 700, 720, 750, 800, 900, 1500, 2000, 3000, 5000, 10000, 20000];
    return [];
}

/**
 * Time in whole units, the answer people really want: 500 hours → "20 days 20 hours", 62 minutes → "1 hour 2 minutes".
 * '' when it adds nothing (exact, or less than one larger unit).
 */
function gen_time_split(array $p): string {
    $n = ['hour>day' => 24, 'minute>hour' => 60, 'second>minute' => 60, 'day>week' => 7][$p['from'] . '>' . $p['to']] ?? 0;
    $v = (float) ($p['value'] ?? 0);
    if (!$n || $v != floor($v) || $v <= $n || fmod($v, $n) == 0.0) return '';
    $big = (int) floor($v / $n); $rest = (int) fmod($v, $n);
    return "$big {$p['to']}" . ($big === 1 ? '' : 's') . " $rest {$p['from']}" . ($rest === 1 ? '' : 's');
}

/** Number pages that exist (linked + in the sitemap) for a pair. Other numbers still work but are noindex. */
function gen_value_pages_for(string $from, string $to): array {
    if (gen_is_promoted_pair($from, $to)) return array_merge(gen_index_values(), gen_big_values($from, $to));
    // Other pairs Google already shows: the everyday values stay indexed.
    require_once __DIR__ . '/gsc_pairs.php';
    return isset(gen_gsc_pairs()['common'][$from . '>' . $to]) ? gen_common_values() : [];
}

/**
 * Should this number page be indexed? Yes for promoted pairs with a listed value, and for any page
 * the owner listed in Admin → SEO (pages that already get impressions in Search Console).
 */
function gen_value_indexable(string $from, string $to, float $value): bool {
    foreach (gen_value_pages_for($from, $to) as $x) if (abs($x - $value) < 1e-9) return true;
    $slug = gen_canonical_slug($value, $from, $to);
    return isset(gen_gsc_pairs()['keep'][$slug]) || isset(gen_keep_slugs()[$slug]);
}

/** Canonical slugs the owner wants kept in the index (Admin → SEO, from Search Console). */
function gen_keep_slugs(): array {
    static $keep = null;
    if ($keep !== null) return $keep;
    $keep = [];
    $raw = function_exists('setting') ? (string) setting('seo_keep_convert', '') : '';
    foreach (preg_split('/[\s,]+/', $raw) as $line) {
        $line = strtolower(trim($line));
        if ($line === '') continue;
        if (preg_match('#/convert/([a-z0-9.\-]+)#', $line, $m)) $line = $m[1];
        $p = gen_parse_slug($line);
        if ($p && $p['value'] !== null) $keep[$p['canonical_slug']] = true;
    }
    return $keep;
}

/** For each popular unit, the partner units people actually convert it to. */
function gen_main_partner(string $unit): array {
    return [
        'quintal' => ['kilogram', 'metric-ton', 'gram', 'pound'], 'tola' => ['gram', 'milligram', 'ounce', 'kilogram'],
        'milligram' => ['gram', 'kilogram', 'microgram', 'ounce'], 'millimeter' => ['centimeter', 'inch', 'meter', 'foot'],
        'kilogram' => ['pound', 'gram', 'quintal', 'metric-ton', 'ounce', 'stone'], 'gram' => ['kilogram', 'milligram', 'ounce', 'tola', 'pound'],
        'megabit-per-second' => ['megabyte-per-second', 'kilobyte-per-second', 'gigabit-per-second', 'kilobit-per-second'],
        'metric-ton' => ['kilogram', 'quintal', 'pound'], 'centimeter' => ['inch', 'millimeter', 'meter', 'foot'],
        'pound' => ['kilogram', 'gram', 'ounce'], 'bigha' => ['guntha', 'acre', 'hectare', 'square-foot', 'square-meter'],
        'guntha' => ['square-foot', 'acre', 'square-meter', 'bigha'], 'acre' => ['hectare', 'square-foot', 'guntha', 'bigha', 'square-meter'],
        'square-foot' => ['square-meter', 'square-yard', 'acre', 'guntha'],
    ][$unit] ?? [];
}

/** Factor for linear categories (1 from = factor to), or null for temperature / fuel. */
function gen_factor(string $cat, string $from, string $to): ?float {
    $c = gen_unit_categories()[$cat];
    if (!empty($c['special'])) return null;
    return $c['units'][$from][0] / $c['units'][$to][0];
}

/** A tidy number for running text: "3,000", "0.45359", "1.2e-7". */
function gen_n(float $n): string { return gen_fmt($n); }

/** Formula pieces for this pair. */
function gen_formula(string $cat, string $from, string $to): array {
    $fs = gen_short($from, $cat); $ts = gen_short($to, $cat);
    if ($cat === 'temperature') {
        $f = [
            'celsius>fahrenheit' => '°F = °C × 9/5 + 32', 'fahrenheit>celsius' => '°C = (°F − 32) × 5/9', 'celsius>kelvin' => 'K = °C + 273.15',
            'kelvin>celsius' => '°C = K − 273.15', 'fahrenheit>kelvin' => 'K = (°F − 32) × 5/9 + 273.15', 'kelvin>fahrenheit' => '°F = (K − 273.15) × 9/5 + 32',
            'celsius>rankine' => '°R = (°C + 273.15) × 9/5', 'rankine>celsius' => '°C = °R × 5/9 − 273.15', 'fahrenheit>rankine' => '°R = °F + 459.67',
            'rankine>fahrenheit' => '°F = °R − 459.67', 'kelvin>rankine' => '°R = K × 9/5', 'rankine>kelvin' => 'K = °R × 5/9',
        ][$from . '>' . $to] ?? '';
        return ['text' => $f, 'op' => 'formula', 'factor' => null];
    }
    if ($cat === 'fuel') {
        $one = gen_convert($cat, 1, $from, $to);
        if ($to === 'liter-per-100km' || $from === 'liter-per-100km') {
            $k = 100 * ($from === 'liter-per-100km' ? (1 / gen_unit_categories()['fuel']['units'][$to][0]) : gen_unit_categories()['fuel']['units'][$from][0]);
            return ['text' => "$ts = " . gen_n($k) . " ÷ $fs", 'op' => 'inverse', 'factor' => $k];
        }
        return ['text' => "$ts = $fs × " . gen_n($one), 'op' => 'multiply', 'factor' => $one];
    }
    $f = gen_factor($cat, $from, $to);
    $inv = 1 / $f;
    // Prefer "÷ 100" over "× 0.01" when the inverse is a clean number.
    if ($f < 1 && abs($inv - round($inv)) < 1e-9 && $inv <= 1e12) {
        return ['text' => "$ts = $fs ÷ " . gen_n(round($inv)), 'op' => 'divide', 'factor' => $f, 'div' => round($inv)];
    }
    return ['text' => "$ts = $fs × " . gen_n($f), 'op' => 'multiply', 'factor' => $f];
}

/** One worked example with plain-language steps. */
function gen_example(string $cat, float $v, string $from, string $to): array {
    $fs = gen_short($from, $cat); $ts = gen_short($to, $cat);
    $r = gen_convert($cat, $v, $from, $to);
    $fm = gen_formula($cat, $from, $to);
    $steps = ["Start with the value: <b>" . gen_n($v) . " $fs</b>."];
    if ($fm['op'] === 'formula') {
        $steps[] = 'Use the formula <b>' . e($fm['text']) . '</b>.';
        $steps[] = 'Put the value in: ' . e(str_replace(['°C', '°F', 'K', '°R'], gen_n($v), explode(' = ', $fm['text'])[1] ?? $fm['text'])) . ' = <b>' . gen_n($r) . " $ts</b>.";
    } elseif ($fm['op'] === 'inverse') {
        $steps[] = 'Divide ' . gen_n($fm['factor']) . ' by the value: ' . gen_n($fm['factor']) . ' ÷ ' . gen_n($v) . '.';
        $steps[] = 'Result: <b>' . gen_n($r) . " $ts</b>.";
    } elseif ($fm['op'] === 'divide') {
        $steps[] = "Divide by " . gen_n($fm['div']) . " (because 1 $ts = " . gen_n($fm['div']) . " $fs).";
        $steps[] = gen_n($v) . ' ÷ ' . gen_n($fm['div']) . ' = <b>' . gen_n($r) . " $ts</b>.";
    } else {
        $steps[] = "Multiply by " . gen_n($fm['factor']) . " (because 1 $fs = " . gen_n($fm['factor']) . " $ts).";
        $steps[] = gen_n($v) . ' × ' . gen_n($fm['factor']) . ' = <b>' . gen_n($r) . " $ts</b>.";
    }
    return ['v' => $v, 'r' => $r, 'steps' => $steps];
}

/** 30–40 table values, centred on the page's own number for number pages. */
function gen_table_values(?float $value, string $cat, string $from): array {
    $base = [0.1, 0.25, 0.5, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 12, 15, 20, 25, 30, 40, 50, 60, 70, 75, 80, 90, 100, 150, 200, 250, 300, 400, 500, 750, 1000, 2000, 5000];
    if ($cat === 'temperature') $base = [-40, -30, -20, -10, -5, 0, 5, 10, 15, 20, 21, 22, 24, 25, 27, 30, 32, 35, 36, 37, 38, 39, 40, 45, 50, 60, 70, 80, 90, 100, 120, 150, 180, 200, 250, 300];
    if ($value !== null) {
        $near = [];
        $step = $value >= 100 ? 10 : ($value >= 10 ? 1 : 0.5);
        for ($k = -5; $k <= 5; $k++) { $x = round($value + $k * $step, 4); if ($x > 0 || $cat === 'temperature') $near[] = $x; }
        $base = array_values(array_unique(array_merge($near, $base), SORT_REGULAR));
        sort($base);
        $base = array_slice($base, 0, 40);
    }
    return $base;
}

/** All the text blocks for a converter page. */
function gen_page_content(array $p): array {
    $cat = $p['cat']; $from = $p['from']; $to = $p['to']; $value = $p['value'];
    $seed = $p['canonical_slug'];
    $info = gen_units_info(); $cinfo = gen_category_info()[$cat] ?? ['why' => '', 'tip' => ''];
    $fl = gen_unit_label($cat, $from); $tl = gen_unit_label($cat, $to);
    $fN = $fl['name']; $tN = $tl['name']; $fP = gen_plural($fN); $tP = gen_plural($tN);
    $fs = gen_short($from, $cat); $ts = gen_short($to, $cat);
    $one = gen_convert($cat, 1, $from, $to); $back = gen_convert($cat, 1, $to, $from);
    $fm = gen_formula($cat, $from, $to);
    $fi = $info[$from] ?? ['about' => "$fN is a unit of " . strtolower(gen_unit_categories()[$cat]['name']) . '.', 'use' => 'science and everyday measurement', 'ex' => [1, 10, 100]];
    $ti = $info[$to] ?? ['about' => "$tN is a unit of " . strtolower(gen_unit_categories()[$cat]['name']) . '.', 'use' => 'science and everyday measurement', 'ex' => [1, 10, 100]];
    $v = $value ?? 1; $r = gen_convert($cat, $v, $from, $to);
    $vs = gen_n($v); $rs = gen_n($r);

    // ---- Answer (shown first, in HTML) ----
    $cap = fn(string $n, float $x) => abs($x - 1) < 1e-12 ? $n : ucwords(gen_plural($n));
    $answer = $value !== null ? "$vs " . $cap($fN, $v) . " = $rs " . $cap($tN, $r) : "1 $fN = " . gen_n($one) . ' ' . $cap($tN, $one);
    $answerSub = $value !== null
        ? "$vs $fs in $ts is $rs. " . ($fm['op'] === 'formula' ? 'Formula: ' . $fm['text'] . '.' : ($fm['op'] === 'divide' ? "Divide the $fs value by " . gen_n($fm['div']) . '.' : ($fm['op'] === 'inverse' ? 'Formula: ' . $fm['text'] . '.' : "Multiply the $fs value by " . gen_n($fm['factor']) . '.')))
        : ($fm['op'] === 'formula' ? "$fs to $ts formula: " . $fm['text'] : ($fm['op'] === 'divide' ? "$fs to $ts: divide by " . gen_n($fm['div']) : ($fm['op'] === 'inverse' ? "$fs to $ts: " . $fm['text'] : "$fs to $ts: multiply by " . gen_n($fm['factor']))));

    if (($split = gen_time_split($p)) !== '') $answerSub = "That is $split. " . $answerSub;

    // ---- Intro ----
    $intro = $value !== null ? gen_pick($seed, [
        "If you have $vs $fP and want the same amount in $tP, the answer is <b>$rs $ts</b>. People search this as “$vs $fs to {$ts}”, “{$vs}{$fs} to {$ts}” or “$vs $fs in {$tP}” — all mean the same conversion, worked out below with the formula and steps.",
        "<b>$vs $fs = $rs $ts.</b> That is the exact value of $vs " . strtolower($fN) . " expressed in " . strtolower($tP) . ". Below you can see how the number is calculated, check nearby values in the table, or type any other amount into the converter.",
        "Converting $vs $fP to $tP gives <b>$rs $ts</b>. Whether you write it as “$vs $fs in {$ts}” or “$vs " . strtolower($fN) . " to " . strtolower($tN) . "”, the method is the same: " . ($fm['op'] === 'formula' ? 'apply the temperature formula' : ($fm['op'] === 'divide' ? 'divide by ' . gen_n($fm['div']) : 'multiply by the conversion factor')) . '.',
    ], 'intro') : gen_pick($seed, [
        "<b>1 $fN is equal to " . gen_n($one) . " $tP</b>, so " . ($fm['op'] === 'formula' ? "temperatures need the formula below rather than a simple multiplication." : "every $fs value can be changed to $ts with one quick step.") . " This $fs to $ts converter gives the exact answer as you type, and the guide below shows how to do it by hand.",
        "Need to change $fP into $tP? One " . strtolower($fN) . ' equals <b>' . gen_n($one) . ' ' . strtolower($tP) . "</b>. You will also see this written as “$fs to {$ts}” or “" . strtolower($fN) . " in {$ts}”. Use the live converter, or follow the formula and examples on this page.",
        "The $fN to $tN conversion is simple once you know the factor: <b>1 $fs = " . gen_n($one) . " $ts</b>. Below are the formula, three solved examples, a ready table and answers to the questions people ask most about $fs and $ts.",
    ], 'intro');

    // ---- Formula ----
    if ($fm['op'] === 'formula') {
        $formula = "Temperature scales start at different points, so the conversion uses an offset as well as a ratio. The formula from $fN to $tN is <b>" . e($fm['text']) . "</b>. Work the brackets first, then multiply or add.";
    } elseif ($fm['op'] === 'inverse') {
        $formula = "Fuel use and fuel economy are inverse measures — more km per liter means fewer liters per 100 km — so you divide instead of multiply: <b>" . e($fm['text']) . '</b>.';
    } elseif ($fm['op'] === 'divide') {
        $formula = "Since 1 $tN = " . gen_n($fm['div']) . " $fP, the rule is <b>" . e($fm['text']) . "</b>. In words: divide the number of $fP by " . gen_n($fm['div']) . " to get $tP.";
    } else {
        $formula = "Since 1 $fN = " . gen_n($fm['factor']) . " $tP, the rule is <b>" . e($fm['text']) . "</b>. In words: multiply the number of $fP by " . gen_n($fm['factor']) . " to get $tP.";
    }

    // ---- Examples ----
    $exVals = $fi['ex'] ?? [1, 10, 100];
    if ($value !== null) {
        $alt = array_values(array_filter($exVals, fn($x) => abs($x - $value) > 1e-9));
        $exVals = [$value, $alt[0] ?? $value * 2, $alt[1] ?? $value * 10];
    }
    $examples = array_map(fn($x) => gen_example($cat, (float) $x, $from, $to), array_slice($exVals, 0, 3));
    $useLine = gen_pick($seed, ["For example, someone dealing with %s might need this.", "This is the kind of calculation that comes up in %s.", "Typical situations: %s."], 'exuse');
    $exIntro = sprintf($useLine, $fi['use']);

    // ---- Where used ----
    $where = gen_pick($seed, [
        "You meet $fP in " . $fi['use'] . ", while $tP are common in " . $ti['use'] . ". " . $cinfo['why'],
        $cinfo['why'] . " In practice $fs appears in " . $fi['use'] . "; $ts is used for " . $ti['use'] . '.',
        "Converting $fs to $ts is handy because the two units live in different worlds: $fP are used in " . $fi['use'] . ", and $tP in " . $ti['use'] . '. ' . $cinfo['why'],
    ], 'where');

    // ---- Reverse ----
    $reverse = "To go the other way, 1 $tN = <b>" . gen_n($back) . " $fs</b>"
        . ($fm['op'] === 'multiply' || $fm['op'] === 'divide' ? ($fm['op'] === 'divide' ? ", so you multiply $ts by " . gen_n($fm['div']) : ', so you divide ' . $ts . ' by ' . gen_n($fm['factor'])) : '')
        . ". For example, $rs $ts is back to $vs $fs. Use the <a class=\"underline\" href=\"" . SITE_URL . "/convert/$to-to-$from\">$tN to $fN converter</a> for that direction.";

    // ---- Bigger or smaller ----
    $cmp = '';
    if ($fm['op'] === 'multiply' || $fm['op'] === 'divide') {
        $cmp = $one > 1
            ? "A $fN is bigger than a $tN — about " . gen_n($one) . " times — so the number in $ts is always larger than the number in $fs."
            : "A $fN is smaller than a $tN (1 $tN is " . gen_n($back) . " $fP), so the number in $ts is always smaller than the number in $fs.";
    }

    // ---- FAQ (6–8, specific to this page) ----
    $faq = [];
    // The question form people type: "How many days is 500 hours?"
    $howQ = gen_how_many($p, ['fN' => $fN, 'fP' => $fP]);
    if ($value !== null) $faq[] = [$howQ, ucfirst("$vs " . (abs($v - 1) < 1e-12 ? strtolower($fN) : $fP) . " is $rs " . (abs($r - 1) < 1e-12 ? strtolower($tN) : $tP) . '.')];
    if ($split !== '') $faq[] = ["How long is $vs $fP?", "$vs $fP is $split, or $rs $tP as a decimal."];
    $faq[] = [$value === null && gen_is_word_unit($to) ? $howQ : "How many $tP are in 1 $fN?", "1 $fN = " . gen_n($one) . " $tP (1 $fs = " . gen_n($one) . " $ts)."];
    $faq[] = ["How do I convert $fs to $ts?", strip_tags($formula)];
    if ($value !== null) $faq[] = ["What is $vs $fs in $ts?", "$vs $fN = $rs $tN."];
    $faq[] = ["How many $fP make 1 $tN?", "1 $tN = " . gen_n($back) . " $fP."];
    foreach (array_slice($examples, $value !== null ? 1 : 0, 2) as $ex) {
        $faq[] = ['What is ' . gen_n($ex['v']) . " $fs in $ts?", gen_n($ex['v']) . " $fP = " . gen_n($ex['r']) . " $tP."];
    }
    if ($cmp) $faq[] = ["Which is bigger, $fN or $tN?", $cmp];
    if (!empty($fi['faq'])) $faq[] = $fi['faq'];
    elseif (!empty($ti['faq'])) $faq[] = $ti['faq'];
    $faq[] = ["What is $fN used for?", ucfirst($fN) . ' is used in ' . $fi['use'] . '.'];
    // Drop the plain "What is 500 h in day?" twin when the "How many days is 500 hours?" form is already there.
    if ($value !== null) $faq = array_values(array_filter($faq, fn($q) => $q[0] !== "What is $vs $fs in $ts?"));
    $faq = array_slice($faq, 0, 8);

    // ---- Quick answers (long-tail: "5 qtl in kg", "10 mg to g") ----
    $quick = [];
    foreach (array_unique(array_merge([2, 10], array_slice($fi['ex'] ?? [], 0, 3), [50, 1000])) as $q) {
        if ($value !== null && abs($q - $value) < 1e-9) continue;
        $quick[] = gen_n((float) $q) . " $fs = " . gen_n(gen_convert($cat, (float) $q, $from, $to)) . " $ts";
        if (count($quick) >= 5) break;
    }
    $quickText = 'Quick answers: ' . implode('; ', $quick) . '.';

    // ---- The same amount in every other unit of the category (unique numbers per page) ----
    $others = [];
    foreach (gen_unit_categories()[$cat]['units'] as $uk => $u) {
        if ($uk === $from) continue;
        $others[] = ['unit' => $uk, 'name' => $u[1], 'sym' => $u[2], 'val' => gen_n(gen_convert($cat, $v, $from, $uk))];
    }

    // "What is a quintal?" / "What is an ounce?" / "What is Celsius?"
    $what = function (string $name) use ($cat): string {
        if (in_array($cat, ['temperature', 'fuel'], true)) return "What is $name";
        return 'What is ' . (preg_match('/^[aeiou]/i', $name) && !preg_match('/^(u[bcfhjkqrstvwxyz]|eu)/i', $name) ? 'an ' : 'a ') . $name;
    };

    return [
        'answer' => $answer, 'extra' => gen_value_extra($p)['line'] ?? '', 'quick' => $quickText, 'others' => $others, 'vs' => $vs, 'what_from' => $what($fN), 'what_to' => $what($tN), 'answer_sub' => $answerSub, 'intro' => $intro, 'formula' => $formula, 'formula_text' => $fm['text'],
        'examples' => $examples, 'ex_intro' => $exIntro,
        'about_from' => $fi['about'], 'about_to' => $ti['about'], 'where' => $where, 'reverse' => $reverse,
        'compare' => $cmp, 'tip' => $cinfo['tip'], 'faq' => $faq,
        'fs' => $fs, 'ts' => $ts, 'fP' => $fP, 'tP' => $tP, 'fN' => $fN, 'tN' => $tN, 'one' => $one, 'back' => $back,
        'table' => gen_table_values($value, $cat, $from),
    ];
}

/**
 * The part of the answer Google's own converter box does not show, for the number pages with the most
 * searches and the fewest clicks (Search Console, 27 Dec 2026: kg to lbs, °F to °C, mm to inch, cm to feet,
 * ml to cups and g to oz had 105,000 views and 6 clicks in one day).
 * ['hook' => short text for the title, 'line' => one sentence for the page and the description] or null.
 */
function gen_value_extra(array $p): ?array {
    if ($p['value'] === null) return null;
    $v = (float) $p['value']; $vs = gen_plain($v);
    // 50.7 lb → [50, 11.3]; rounding never gives "50 lb 16 oz".
    $split = function (float $x, int $per): array { $t = round($x * $per, 1); $w = floor($t / $per + 1e-9); return [(int) $w, round($t - $w * $per, 1)]; };
    switch ($p['from'] . '>' . $p['to']) {
    case 'kilogram>pound':
        if ($v < 0.5 || $v > 1000) return null;
        [$lb, $oz] = $split($v * 2.2046226218, 16);
        $txt = number_format($lb) . ' lb' . ($oz > 0 ? " $oz oz" : '');
        if (abs($v - 23) < 1e-9) return ['hook' => 'Airline Bag Limit', 'line' => "23 kg is $txt. It is the usual checked-bag limit in economy class, printed as 50 lb on many tickets; check your own airline."];
        if (abs($v - 32) < 1e-9) return ['hook' => 'Airline Bag Limit', 'line' => "32 kg is $txt. It is the heaviest single bag most airlines accept, printed as 70 lb."];
        $line = "$vs kg is $txt in pounds and ounces";
        if ($v >= 30 && $v <= 250) { [$st, $l] = $split($v * 2.2046226218 / 14, 14); $line .= ", or $st stone $l lb"; }
        return ['hook' => $txt, 'line' => $line . '.'];
    case 'gram>ounce':
        if ($v < 454 || $v > 20000) return null;
        [$lb, $oz] = $split($v / 453.59237, 16);
        return ['hook' => "$lb lb" . ($oz > 0 ? " $oz oz" : ''), 'line' => "$vs g is $lb lb" . ($oz > 0 ? " $oz oz" : '') . ' in pounds and ounces.'];
    case 'centimeter>foot':
        if ($v < 31 || $v > 1000) return null;
        [$ft, $in] = $split($v / 30.48, 12);
        return ['hook' => "$ft ft $in in", 'line' => "$vs cm is $ft feet $in inches, the way height is written."];
    case 'millimeter>inch':
        if ($v < 5 || $v > 1000) return null;
        $den = $v < 20 ? 32 : 16; $n = (int) round($v / 25.4 * $den); if ($n < 1) return null;
        $w = intdiv($n, $den); $r = $n % $den; $d = $den;
        while ($r && $r % 2 === 0) { $r = intdiv($r, 2); $d = intdiv($d, 2); }
        $f = trim(($w ? $w : '') . ($r ? " $r/$d" : ''));
        $mm = $n / $den * 25.4; $exact = abs($mm - $v) < 0.005;
        return ['hook' => ($exact ? '' : '≈ ') . "$f in", 'line' => "On a tape measure or drill set, $vs mm is " . ($exact ? 'exactly' : 'closest to') . " $f inch" . ($exact ? '.' : ' (' . round($mm, 1) . ' mm).')];
    case 'milliliter>cup':
        if ($v < 15 || $v > 5000) return null;
        $tb = (int) round($v / 14.78676); $c = intdiv($tb, 16); $t = $tb % 16;
        $f = trim(($c ? $c . ' cup' . ($c > 1 ? 's' : '') : '') . ($c && $t ? ' + ' : '') . ($t ? "$t tbsp" : ''));
        return ['hook' => "≈ $f", 'line' => "In US measuring cups, $vs ml is about $f. With a 250 ml metric cup it is " . gen_plain(round($v / 250, 2)) . ' cups.'];
    case 'fahrenheit>celsius':
        if ($v >= 250 && $v <= 500) { $c = ($v - 32) / 1.8; return ['hook' => 'Oven Setting', 'line' => "For baking, set a normal oven to about " . round($c / 5) * 5 . " °C, or a fan oven to about " . (round($c / 5) * 5 - 20) . ' °C.']; }
        if ($v >= 100.4 && $v <= 108) return ['hook' => 'Fever', 'line' => "As a body temperature, $vs °F is a fever: doctors usually count 100.4 °F (38 °C) or more as fever."];
        if ($v >= 97 && $v <= 99) return ['hook' => 'Normal Body Temperature', 'line' => "As a body temperature, $vs °F is in the normal range for most adults."];
        if ($v < -40 || $v > 120) return null;
        foreach ([[32, 'Freezing', 'freezing weather: water turns to ice, so wear a heavy coat, gloves and a hat'], [50, 'Cold Weather', 'cold weather: wear a warm coat'],
            [60, 'Cool Weather', 'cool weather: a jacket or sweater is enough'], [68, 'Mild Weather', 'mild weather: long sleeves or a light layer'],
            [77, 'Room Temperature', 'comfortable, about normal room temperature'], [86, 'Warm Weather', 'warm weather: T-shirt and shorts'],
            [96, 'Hot Weather', 'hot weather: drink water often and stay in the shade'], [121, 'Extreme Heat', 'extreme heat: avoid hard work outdoors']] as [$max, $hook, $say])
            if ($v < $max || ($max === 32 && $v == 32.0)) return ['hook' => $hook, 'line' => "As an air temperature, $vs °F is $say."];
    }
    return null;
}

/**
 * Calculators that go with a converter page, for the side box: [[slug, label], …]. A person who converts
 * quintals usually wants the mandi amount next; one who converts kg to lbs wants BMI or a bag weight.
 */
function gen_next_tools(string $cat, string $from, string $to): array {
    $is = fn(string ...$u) => in_array($from, $u, true) || in_array($to, $u, true);
    if ($is('quintal', 'maund')) $t = ['apmc-mandi-net-amount-calculator', 'grain-moisture-weight-loss-calculator', 'crop-yield-income-calculator', 'cost-of-cultivation-profit-calculator'];
    elseif ($is('tola', 'carat')) $t = ['gold-karat-price-calculator', 'gold-jewellery-price-calculator', 'gold-loan-calculator'];
    elseif ($is('bigha', 'guntha', 'acre', 'hectare')) $t = ['land-area-acre-hectare-guntha-vigha-converter', 'land-price-per-vigha-acre-calculator', 'property-price-per-sq-ft-calculator', 'seed-rate-calculator'];
    else $t = [
        'weight' => ['bmi-calculator', 'ideal-body-weight-calculator', 'daily-protein-requirement-calculator', 'cups-to-grams-converter'],
        'length' => ['floor-tile-calculator', 'steps-to-km-calories-calculator', 'screen-ppi-calculator', 'bmi-calculator'],
        'temperature' => ['cups-to-grams-converter', 'recipe-scaling-calculator', 'daily-water-intake-calculator'],
        'volume' => ['cups-to-grams-converter', 'recipe-scaling-calculator', 'daily-water-intake-calculator', 'rectangular-water-tank-capacity-calculator'],
        'time' => ['days-calculator', 'date-add-subtract', 'age-calculator', 'exam-countdown-days-calculator'],
        'area' => ['property-price-per-sq-ft-calculator', 'floor-tile-calculator', 'wall-paint-quantity-calculator', 'plaster-material-calculator'],
        'digital' => ['file-transfer-time', 'download-time-calculator', 'hdd-real-capacity', 'cctv-storage-calculator'],
        'data-rate' => ['internet-speed-test', 'download-time-calculator', 'cctv-bandwidth-calculator'],
        'speed' => ['trip-fuel-cost-calculator', 'steps-to-km-calories-calculator', 'road-trip-budget-calculator'],
        'energy' => ['tdee-daily-calorie-calculator', 'calories-burned-calculator', 'steps-to-km-calories-calculator'],
        'power' => ['water-pump-hp-calculator', 'ups-backup-time', 'irrigation-pump-hp-calculator'],
        'fuel' => ['vehicle-mileage-calculator-odometer', 'trip-fuel-cost-calculator', 'petrol-litres-for-amount-calculator', 'fuel-amount-for-litres-calculator'],
        'number' => ['number-to-words-converter', 'gujarati-hindi-number-converter', 'emi-calculator'],
        'pressure' => ['water-pump-hp-calculator', 'blood-pressure-category-checker'],
    ][$cat] ?? [];
    $out = [];
    foreach ($t as $s) if ($x = kt_tool($s)) $out[] = [$s, preg_replace('/\s*\(.*$/', '', $x['name_en'])];
    return $out;
}

/** Plain number for titles/meta (no thousands commas — matches what people type: "3000 kg"). */
function gen_plain(float $n): string {
    $a = abs($n);
    if ($a != 0 && ($a >= 1e9 || $a < 1e-4)) return gen_fmt($n);
    return rtrim(rtrim(number_format($n, $a >= 100 ? 2 : ($a >= 1 ? 4 : 6), '.', ''), '0'), '.');
}

/** Name used in titles: the full name, or the short form people really type (Kg, Mbps, MB/s, Lbs). */
function gen_title_name(string $unit, string $cat): string {
    $map = ['kilogram' => 'Kg', 'metric-ton' => 'Ton', 'pound' => 'Lbs', 'kilometer-per-hour' => 'Km/h', 'mile-per-hour' => 'Mph',
        'square-foot' => 'Sq Ft', 'square-meter' => 'Sq Meter', 'square-yard' => 'Sq Yard (Gaj)', 'cubic-foot' => 'CFT'];
    if (isset($map[$unit])) return $map[$unit];
    if (in_array($cat, ['data-rate'], true)) return gen_unit_label($cat, $unit)['symbol'];
    return gen_unit_label($cat, $unit)['name'];
}

/** Units people search by their full word, not a short form ("500 hours to days", "cm to feet"). */
function gen_is_word_unit(string $unit): bool {
    static $w = null;
    $w ??= array_fill_keys(['second', 'minute', 'hour', 'day', 'week', 'month', 'year', 'decade',
        'mile', 'foot', 'yard', 'inch', 'nautical-mile', 'furlong', 'light-year', 'acre', 'hectare', 'bigha', 'guntha',
        'cup', 'quart', 'pint', 'gallon-us', 'gallon-uk', 'tablespoon', 'teaspoon', 'fluid-ounce', 'barrel',
        'stone', 'carat', 'tola', 'maund', 'ser', 'thousand', 'lakh', 'crore', 'million', 'billion', 'trillion', 'knot', 'degree', 'radian', 'revolution', 'arcminute', 'arcsecond', 'gradian'], true);
    return isset($w[$unit]);
}

/** "Hour" / "Hours" / "Feet": capitalised, singular only for exactly 1. */
function gen_word_name(string $unit, string $cat, float $count): string {
    $name = gen_unit_label($cat, $unit)['name'];
    $w = ucwords(abs($count - 1) < 1e-12 ? strtolower($name) : gen_plural($name));
    return preg_replace(['/\bUs\b/', '/\bUk\b/', '/\bBtu\b/', '/\bMmhg\b/', '/\bPsi\b/'], ['US', 'UK', 'BTU', 'mmHg', 'PSI'], $w);
}

/** Title number: at least four correct digits (20.83, 0.082, 0.0004167). */
function gen_title_num(float $n): string {
    $a = abs($n);
    if ($a == 0) return '0';
    if ($a >= 1e15 || $a < 1e-6) return gen_sci($n);
    // Four significant digits: "82 g = 0.082 kg", never a wrong "0.08".
    $dec = $a >= 10 ? 2 : 3 - (int) floor(log10($a));
    return rtrim(rtrim(number_format($n, $dec, '.', ''), '0'), '.');
}

/** True when at least one side of the pair is a word unit: titles then use plural words. */
function gen_word_pair(string $from, string $to): bool {
    return gen_is_word_unit($from) || gen_is_word_unit($to);
}

/** How a unit is written in a title/H1 for a given amount: word units as "Hours", others as Kg, Mbps, Quintal… */
function gen_title_unit(string $unit, string $cat, float $count): string {
    if (gen_is_word_unit($unit)) return gen_word_name($unit, $cat, $count);
    $t = gen_title_name($unit, $cat);
    // A full name (Centimeter, Milliliter) next to a word unit reads better in plural: "30 Centimeters to Feet".
    return $t === gen_unit_label($cat, $unit)['name'] ? gen_word_name($unit, $cat, $count) : $t;
}

/** "How many days is 500 hours?" — the way Search Console shows people ask. */
function gen_how_many(array $p, array $C): string {
    $v = $p['value'] ?? 1.0;
    $tP = gen_plural(gen_unit_label($p['cat'], $p['to'])['name']);
    $from = abs($v - 1) < 1e-12 ? strtolower(gen_unit_label($p['cat'], $p['from'])['name']) : gen_plural(gen_unit_label($p['cat'], $p['from'])['name']);
    $from = preg_replace('/^(us|uk) /', '', $from) === $from ? $from : strtoupper(substr($from, 0, 2)) . substr($from, 2);
    return 'How many ' . $tP . ' is ' . gen_plain($v) . ' ' . $from . '?';
}

/** <title>: answer + short forms, e.g. "30 Quintal to Kilogram = 3000 kg | 30 qtl in kg". */
function gen_seo_title(array $p, array $C): string {
    $fN = gen_title_name($p['from'], $p['cat']); $tN = gen_title_name($p['to'], $p['cat']); $fs = $C['fs']; $ts = $C['ts'];
    if (gen_word_pair($p['from'], $p['to'])) {
        $cat = $p['cat'];
        if ($p['value'] !== null) {
            $vv = (float) $p['value']; $rr = gen_convert($cat, $vv, $p['from'], $p['to']);
            $v = gen_plain($vv); $r = gen_title_num($rr);
            $A = gen_title_unit($p['from'], $cat, $vv); $B = gen_title_unit($p['to'], $cat, 2); $Br = gen_title_unit($p['to'], $cat, (float) $r);
            $Bans = gen_is_word_unit($p['to']) ? $Br : $ts;
            if (($sp = gen_time_split($p)) !== '' && mb_strlen("$v $A to $B = $r $Bans ($sp)") <= 60) return "$v $A to $B = $r $Bans ($sp)";
            foreach (gen_title_hooks($p, ["$v $A to $B = $r $Bans", "$v $A in $B = $r $Bans"], "$v $A in $B") as $t) if (mb_strlen($t) <= 60) return $t;
            return "$v $fs to $ts = $r $ts";
        }
        $A = gen_title_unit($p['from'], $cat, 2); $B = gen_title_unit($p['to'], $cat, 2);
        $one = gen_plain($C['one']); $oneU = gen_is_word_unit($p['to']) ? gen_title_unit($p['to'], $cat, (float) $C['one']) : $ts;
        $A1 = gen_title_unit($p['from'], $cat, 1);
        foreach (["$A to $B Converter — 1 $A1 = $one $oneU", "$A to $B — 1 $A1 = $one $oneU", "$A to $B Converter"] as $t) if (mb_strlen($t) <= 60) return $t;
        return "$A to $B Converter";
    }
    if ($p['value'] !== null) {
        $v = gen_plain($p['value']); $r = gen_title_num(gen_convert($p['cat'], $p['value'], $p['from'], $p['to']));
        $c = gen_title_hooks($p, ["$v $fN to $tN = $r $ts", "$v $fs to $ts = $r $ts"], "$v $fs in $ts");
        foreach ($c as $t) if (mb_strlen($t) <= 60) return $t;
        return "$v $fs to $ts = $r $ts";
    }
    $one = gen_plain($C['one']);
    $same = strtolower($fN) === strtolower($fs) && strtolower($tN) === strtolower($ts);
    if ($same) { $fN = $C['fN']; $tN = $C['tN']; }   // "Megabit/second to Megabyte/second (Mbps to MB/s)"
    $cands = $p['cat'] === 'temperature'
        ? ["$fN to $tN ($fs to $ts) — Formula & Converter", "$fN to $tN ($fs to $ts) Converter"]
        : ["$fN to $tN ($fs to $ts) — 1 $fN = $one $ts | Converter", "$fN to $tN ($fs to $ts) — 1 $fN = $one $ts", "$fN to $tN ($fs to $ts) — 1 $fs = $one $ts", "$fN to $tN ($fs to $ts) Converter", "$fN to $tN Converter"];
    foreach ($cands as $t) if (mb_strlen($t) <= 60) return $t;
    return end($cands);
}

/**
 * Title endings for number pages. Search Console (Nov 2026): metric number pages rank around position 8 but
 * almost never get clicked, because Google answers "100 mg to g" with its own converter above the results.
 * So these titles promise what that box does not have — a chart and the formula. Indian units (quintal,
 * tola, maund…), which Google's box does not cover and which do get clicks, keep the search form, and
 * tola gets the Hinglish form people type ("2 tola kitne gram").
 */
function gen_title_hooks(array $p, array $bases, string $inForm): array {
    $india = ['quintal', 'tola', 'maund', 'ser', 'bigha', 'guntha', 'lakh', 'crore', 'square-yard'];
    $isIndia = in_array($p['from'], $india, true) || in_array($p['to'], $india, true);
    $out = [];
    foreach ($bases as $b) {
        if ($p['from'] === 'tola') $out[] = "$b | " . gen_plain((float) $p['value']) . ' Tola Kitne ' . ($p['to'] === 'gram' ? 'Gram' : ucfirst(gen_short($p['to'], $p['cat'])));
        if ($isIndia) $out[] = "$b | $inForm";
        elseif ($x = gen_value_extra($p)) $out[] = "$b ({$x['hook']})";
        else { $out[] = "$b (Chart & Formula)"; $out[] = "$b (+ Chart)"; }
    }
    return array_merge($out, $bases);
}

/** Meta description (≤155): answer + formula + "free, instant". */
function gen_seo_desc(array $p, array $C): string {
    $fs = $C['fs']; $ts = $C['ts'];
    $f = $C['formula_text'];
    if ($p['value'] !== null) {
        $v = gen_plain($p['value']); $r = gen_plain(gen_convert($p['cat'], $p['value'], $p['from'], $p['to']));
        if (($sp = gen_time_split($p)) !== '') return "$v {$C['fP']} = $sp ($r " . $C['tP'] . "). See how it is worked out, a full {$C['fN']} to {$C['tN']} chart and nearby values. Free, no sign-up.";
        if ($x = gen_value_extra($p)) { $d = "$v $fs = $r $ts. {$x['line']}"; return mb_strlen("$d Chart, formula and nearby values.") <= 158 ? "$d Chart, formula and nearby values." : $d; }
        $d = "$v $fs = $r $ts. Formula: $f. See the $fs to $ts chart, worked steps and nearby values — free, no sign-up.";
    } elseif ($p['cat'] === 'temperature') {
        $d = "Convert $fs to $ts with the formula $f. 37 $fs = " . gen_plain(gen_convert('temperature', 37, $p['from'], $p['to'])) . " $ts. Solved examples and a full table. Free, instant.";
    } else {
        $d = "1 " . strtolower($C['fN']) . " = " . gen_plain($C['one']) . " $ts. Convert $fs to $ts with the formula $f, solved examples and a ready table. Free, instant.";
    }
    if (mb_strlen($d) > 155) $d = preg_replace('/ See the .*? chart, worked steps and nearby values — free, no sign-up\./u', ' Chart and steps inside, free.', $d);
    if (mb_strlen($d) > 155) $d = rtrim(mb_substr($d, 0, 152), ' ,.') . '…';
    return $d;
}

/** The three ways people type the same search, used once in the page text: "30qtl to kg", "30 qtl to kg", "30 quintals in kilograms". */
function gen_search_forms(array $p, array $C): array {
    $fs = strtolower($C['fs']); $ts = strtolower($C['ts']);
    if ($p['value'] !== null) {
        $v = gen_plain($p['value']);
        return [$v . str_replace(' ', '', $fs) . " to $ts", "$v $fs to $ts", "$v " . strtolower(abs($p['value'] - 1) < 1e-9 ? $C['fN'] : $C['fP']) . ' in ' . strtolower($C['tP']), strtolower(rtrim(gen_how_many($p, $C), '?'))];
    }
    return ["$fs to $ts", strtolower($C['fN']) . ' to ' . strtolower($C['tN']), strtolower($C['fN']) . ' in ' . strtolower($C['tP'])];
}

/** Every converter URL that should be in Google: all pair pages + indexable number pages. [[slug, priority], …] */
function gen_sitemap_convert_urls(): array {
    $out = [];
    foreach (gen_all_pairs() as $pr) $out[] = [$pr['from'] . '-to-' . $pr['to'], gen_is_promoted_pair($pr['from'], $pr['to']) ? '0.8' : '0.6'];
    $seen = [];
    foreach (gen_all_pairs() as $pr) {
        foreach (gen_value_pages_for($pr['from'], $pr['to']) as $v) {
            $s = gen_canonical_slug((float) $v, $pr['from'], $pr['to']);
            $seen[$s] = true; $out[] = [$s, '0.5'];
        }
    }
    foreach (array_keys(gen_gsc_pairs()['keep'] + gen_keep_slugs()) as $s) if (!isset($seen[$s])) { $seen[$s] = true; $out[] = [$s, '0.5']; }
    return $out;
}

/** Date the converter content last changed (sitemap lastmod). */
function gen_convert_lastmod(): string {
    return KT_CONVERT_UPDATED;
}
