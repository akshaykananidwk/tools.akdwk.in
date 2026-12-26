<?php
/**
 * KRISHNA TOOLS — seasonal spotlight.
 *
 * Search Console, 25 Dec 2026 (last 24 hours): the Christmas wishes page got 12 of the site's 65 clicks
 * from only 377 impressions (3.2% CTR, against 0.03% for the whole site). Festival pages are where the
 * clicks are, but only in the days around the festival. So for every festival that is coming up, the
 * site now, on its own:
 *   - links its wishes / card tools from the home page, the footer of every page and a top ribbon,
 *   - puts the year in the page title ("Happy New Year Wishes in Gujarati 2027"), the way people search,
 *   - marks those pages as freshly changed and high priority in the sitemap.
 *
 * To change a date or add a festival, edit kt_festival_calendar() below — nothing else.
 */

/** How many days before a festival its tools are promoted, and how many days after. */
const KT_SEASON_DAYS_BEFORE = 25;
const KT_SEASON_DAYS_AFTER = 1;

/**
 * Festivals and their tools: [month-day or full date, label, [tool slugs]].
 * 'md'   — same date every year.
 * 'on'   — dates that move with the lunar calendar, listed per year. Add the next year's dates here
 *          when they are known; a festival with no date for the year is simply not promoted.
 */
function kt_festival_calendar(): array {
    return [
        ['md' => '01-01', 'label' => 'New Year', 'tools' => ['happy-new-year-wishes-gujarati', 'new-year-greeting-card-maker']],
        ['md' => '01-14', 'label' => 'Uttarayan (Makar Sankranti)', 'tools' => ['uttarayan-makar-sankranti-wishes', 'uttarayan-kite-festival-card-maker']],
        ['md' => '01-26', 'label' => 'Republic Day', 'tools' => ['republic-day-wishes-gujarati', 'republic-day-card-maker']],
        ['md' => '05-01', 'label' => 'Gujarat Sthapana Divas', 'tools' => ['gujarat-sthapana-divas-wishes']],
        ['md' => '08-15', 'label' => 'Independence Day', 'tools' => ['independence-day-wishes-gujarati']],
        ['md' => '09-05', 'label' => "Teachers' Day", 'tools' => ['teachers-day-wishes-messages']],
        ['md' => '12-25', 'label' => 'Christmas', 'tools' => ['christmas-wishes-gujarati']],
        // Second Sunday of May / third Sunday of June.
        ['nth' => [5, 2], 'label' => "Mother's Day", 'tools' => ['mothers-day-wishes-gujarati']],
        ['nth' => [6, 3], 'label' => "Father's Day", 'tools' => ['fathers-day-wishes-gujarati']],
        // Lunar-calendar festivals (dates can differ by a day between panchangs).
        ['on' => ['2027-03-06'], 'label' => 'Mahashivratri', 'tools' => ['mahashivratri-wishes-gujarati']],
        ['on' => ['2027-03-10'], 'label' => 'Eid', 'tools' => ['eid-mubarak-wishes-gujarati']],
        ['on' => ['2027-03-22'], 'label' => 'Holi & Dhuleti', 'tools' => ['holi-dhuleti-wishes-gujarati']],
        ['on' => ['2027-04-15'], 'label' => 'Ram Navami', 'tools' => ['ram-navami-wishes-gujarati']],
        ['on' => ['2027-08-17'], 'label' => 'Raksha Bandhan', 'tools' => ['raksha-bandhan-wishes-gujarati', 'raksha-bandhan-card-maker']],
        ['on' => ['2027-08-25'], 'label' => 'Janmashtami', 'tools' => ['janmashtami-wishes-gujarati', 'janmashtami-card-maker']],
        ['on' => ['2027-09-04'], 'label' => 'Ganesh Chaturthi', 'tools' => ['ganesh-chaturthi-wishes-gujarati']],
        ['on' => ['2027-09-30'], 'label' => 'Navratri', 'tools' => ['navratri-wishes-gujarati', 'navratri-greeting-card-maker']],
        ['on' => ['2027-10-09'], 'label' => 'Dussehra', 'tools' => ['dussehra-wishes-gujarati']],
        ['on' => ['2027-10-27'], 'label' => 'Dhanteras', 'tools' => ['dhanteras-wishes-gujarati']],
        ['on' => ['2027-10-29'], 'label' => 'Diwali', 'tools' => ['diwali-wishes-in-gujarati', 'diwali-greeting-card-maker']],
        ['on' => ['2027-10-30'], 'label' => 'Bestu Varas (Gujarati New Year)', 'tools' => ['bestu-varas-saal-mubarak-wishes', 'saal-mubarak-card-maker']],
        ['on' => ['2027-10-31'], 'label' => 'Bhai Beej', 'tools' => ['bhai-beej-wishes']],
    ];
}

/** The festival's dates (Y-m-d) around a given day: this year's and next year's. */
function kt_festival_dates(array $f, int $year): array {
    $out = [];
    foreach ([$year - 1, $year, $year + 1] as $y) {
        if (isset($f['md'])) $out[] = $y . '-' . $f['md'];
        elseif (isset($f['nth'])) $out[] = date('Y-m-d', strtotime(['', 'first', 'second', 'third', 'fourth'][$f['nth'][1]] . ' sunday of ' . $y . '-' . sprintf('%02d', $f['nth'][0])));
    }
    return array_merge($out, $f['on'] ?? []);
}

/**
 * Festivals in the promotion window, nearest first:
 * [['label', 'date', 'days' (negative = already passed), 'year', 'start' (first promoted day), 'tools' => [slug…]], …]
 */
function kt_season_now(?string $today = null): array {
    static $cache = [];
    $today ??= date('Y-m-d');
    if (isset($cache[$today])) return $cache[$today];
    $t0 = strtotime($today . ' 00:00:00 UTC');
    $out = [];
    foreach (kt_festival_calendar() as $f) {
        foreach (kt_festival_dates($f, (int) substr($today, 0, 4)) as $d) {
            $days = (int) round((strtotime($d . ' 00:00:00 UTC') - $t0) / 86400);
            if ($days > KT_SEASON_DAYS_BEFORE || $days < -KT_SEASON_DAYS_AFTER) continue;
            $out[] = ['label' => $f['label'], 'date' => $d, 'days' => $days, 'year' => (int) substr($d, 0, 4),
                'start' => gmdate('Y-m-d', strtotime($d . ' 00:00:00 UTC') - KT_SEASON_DAYS_BEFORE * 86400), 'tools' => $f['tools']];
        }
    }
    // Coming festivals first (nearest first), then the one that has just passed.
    usort($out, fn($a, $b) => [$a['days'] < 0, abs($a['days'])] <=> [$b['days'] < 0, abs($b['days'])]);
    return $cache[$today] = $out;
}

/** The promoted festival a tool belongs to right now, or null. */
function kt_season_for(string $slug, ?string $today = null): ?array {
    foreach (kt_season_now($today) as $s) if (in_array($slug, $s['tools'], true)) return $s;
    return null;
}

/** Promoted tools that exist (and are not switched off), nearest festival first: [[tool, festival], …]. */
function kt_season_tools(int $max = 6, ?string $today = null): array {
    $out = [];
    foreach (kt_season_now($today) as $s) {
        foreach ($s['tools'] as $slug) {
            if (count($out) >= $max) break 2;
            $t = kt_tool($slug);
            if ($t) $out[] = [$t, $s];
        }
    }
    return $out;
}

/** "in 6 days" / "tomorrow" / "today" — only for the given festival. */
function kt_season_when(array $s): string {
    return match (true) {
        $s['days'] > 1 => 'in ' . $s['days'] . ' days',
        $s['days'] === 1 => 'tomorrow',
        $s['days'] === 0 => 'today',
        default => 'this week',
    };
}

/** Link text for a promoted tool: the tool name without its bracket, plus the festival's year. */
function kt_season_name(array $tool, array $s): string {
    $n = trim(preg_replace('/\s*\([^)]*\)\s*$/u', '', preg_replace('/\s+[–—]\s+.*$/u', '', (string) $tool['name_en'])));
    return preg_match('/20\d\d/', $n) ? $n : $n . ' ' . $s['year'];
}
