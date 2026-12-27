<?php
/**
 * KRISHNA TOOLS — tables and worked answers for tools that already show in Google near the first page
 * (Search Console, 27 Dec 2026). Same format as tool_landing.php. Every number is computed here with
 * the tool's own formula, so the page and the tool can never disagree.
 */
require_once __DIR__ . '/tool_landing_cctv.php';   // kt_ltable(), kt_lformula()

function kt_tool_landing_search(string $slug): ?array {
    $a = fn(string $s, string $l) => '<a class="underline" href="' . SITE_URL . '/tool/' . $s . '">' . $l . '</a>';
    $rs = function (float $n, int $d = 0): string {   // ₹1,02,240
        $f = number_format($n, $d, '.', ''); [$i, $dec] = explode('.', $f . '.');
        $i = strlen($i) > 3 ? preg_replace('/\B(?=(\d{2})+$)/', ',', substr($i, 0, -3)) . ',' . substr($i, -3) : $i;
        return '₹' . $i . ($dec !== '' ? '.' . $dec : '');
    };
    $mk = fn(array $sections, array $faq) => ['updated' => '2026-12-27', 'sections' => $sections, 'faq' => $faq];

    switch ($slug) {
    case 'gujarati-hindi-number-converter':
        $gu = fn($n) => strtr((string) $n, ['0' => '૦', '1' => '૧', '2' => '૨', '3' => '૩', '4' => '૪', '5' => '૫', '6' => '૬', '7' => '૭', '8' => '૮', '9' => '૯']);
        $hi = fn($n) => strtr((string) $n, ['0' => '०', '1' => '१', '2' => '२', '3' => '३', '4' => '४', '5' => '५', '6' => '६', '7' => '७', '8' => '८', '9' => '९']);
        $w = [0 => ['શૂન્ય', 'शून्य'], 1 => ['એક', 'एक'], ['બે', 'दो'], ['ત્રણ', 'तीन'], ['ચાર', 'चार'], ['પાંચ', 'पाँच'], ['છ', 'छह'], ['સાત', 'सात'], ['આઠ', 'आठ'], ['નવ', 'नौ'], ['દસ', 'दस'],
            ['અગિયાર', 'ग्यारह'], ['બાર', 'बारह'], ['તેર', 'तेरह'], ['ચૌદ', 'चौदह'], ['પંદર', 'पंद्रह'], ['સોળ', 'सोलह'], ['સત્તર', 'सत्रह'], ['અઢાર', 'अठारह'], ['ઓગણીસ', 'उन्नीस'], ['વીસ', 'बीस'],
            30 => ['ત્રીસ', 'तीस'], 40 => ['ચાલીસ', 'चालीस'], 50 => ['પચાસ', 'पचास'], 60 => ['સાઠ', 'साठ'], 70 => ['સિત્તેર', 'सत्तर'], 80 => ['એંસી', 'अस्सी'], 90 => ['નેવું', 'नब्बे'], 100 => ['સો', 'सौ']];
        $rows = []; foreach ($w as $n => [$g, $h]) $rows[] = [$n, '<b class="text-lg">' . $gu($n) . '</b>', $g, '<b class="text-lg">' . $hi($n) . '</b>', $h];
        $grid = '<div class="grid grid-cols-5 sm:grid-cols-10 gap-1 text-center text-sm mt-2">';
        for ($i = 1; $i <= 100; $i++) $grid .= '<div class="p-1 rounded border" style="border-color:var(--border)"><span class="opacity-60 text-xs">' . $i . '</span><br><b>' . $gu($i) . '</b></div>';
        return $mk([
            ['English to Gujarati numbers: 0 to 20 with names', '<p>Only the shape of the digit changes. The place value stays the same, so 2026 is written ' . $gu(2026) . ' in Gujarati and ' . $hi(2026) . ' in Hindi.</p>' . kt_ltable(['English', 'Gujarati', 'Name', 'Hindi', 'Name'], $rows)],
            ['Gujarati numbers 1 to 100', $grid . '</div>'],
            ['Examples', kt_ltable(['What you write', 'Gujarati', 'Hindi'], array_map(fn($x) => [$x, $gu($x), $hi($x)], ['15-08-2026', '9876543210', '₹1,25,000', '7:30', '361335']))
                . '<p class="mt-2">Wedding cards, school certificates and Gujarati letters often use Gujarati digits. For bank forms, cheques and online forms keep English digits, because most systems accept only those. To write an amount in words, use ' . $a('number-to-words-converter', 'number to words') . '.</p>'],
        ], [
            ['How do you write 1 to 10 in Gujarati?', '૧, ૨, ૩, ૪, ૫, ૬, ૭, ૮, ૯, ૧૦. The names are એક, બે, ત્રણ, ચાર, પાંચ, છ, સાત, આઠ, નવ, દસ.'],
            ['Can I convert Gujarati numbers back to English?', 'Yes. Paste the text and choose “English digits (0123)”. Gujarati and Hindi digits both change to 0–9 and the other words stay as they are.'],
            ['How is 2027 written in Gujarati numbers?', '2027 is written ૨૦૨૭ in Gujarati and २०२७ in Hindi.'],
        ]);

    case 'savings-challenge-calculator':
        $tot = fn($n, $f, $d) => $n * $f + $d * $n * ($n - 1) / 2;
        $r1 = []; foreach ([5, 10, 20, 50, 100] as $x) $r1[] = ["₹$x, then ₹$x more each week", $rs($x * 52), $rs($tot(52, $x, $x)), $rs($tot(52, $x, $x) / 12)];
        $r2 = []; foreach ([4, 8, 13, 26, 39, 52] as $k) $r2[] = ["Week $k", $rs(10 * $k), $rs($tot($k, 10, 10))];
        $r3 = []; foreach ([[365, 1, 1, 'Daily, from ₹1, ₹1 more each day'], [365, 10, 0, 'Daily, ₹10 every day'], [365, 50, 0, 'Daily, ₹50 every day'], [12, 500, 500, 'Monthly, from ₹500, ₹500 more each month'], [12, 1000, 1000, 'Monthly, from ₹1,000, ₹1,000 more each month']] as [$n, $f, $d, $l]) $r3[] = [$l, $rs($tot($n, $f, $d))];
        return $mk([
            ['52-week savings challenge in rupees', '<p>Save a small amount in week 1 and raise it by the same amount every week. Starting at ₹10 you put aside ' . $rs($tot(52, 10, 10)) . ' in one year.</p>' . kt_ltable(['Plan', 'Last week', 'Total in 52 weeks', 'Average per month'], $r1)],
            ['Week by week: the ₹10 plan', kt_ltable(['Week', 'Save this week', 'Total so far'], $r2) . '<p class="mt-2">Half of the year brings only about a quarter of the money. The last weeks are the hard part, so many people do the plan in reverse and start with ' . $rs(520) . '.</p>'],
            ['Daily and monthly plans', kt_ltable(['Plan', 'Total in one year'], $r3)],
            ['Formula', kt_lformula('Total = n × first amount + increase × n × (n − 1) ÷ 2') . '<p class="mt-2">n is 365, 52 or 12. For ₹10 a week with a ₹10 increase: 52 × 10 + 10 × 52 × 51 ÷ 2 = ' . $rs($tot(52, 10, 10)) . '. To see how long a fixed goal takes, use ' . $a('time-to-reach-savings-goal-calculator', 'time to reach a savings goal') . '.</p>'],
        ], [
            ['How much money do you save in the 52-week challenge?', 'Starting at ₹10 and adding ₹10 every week you save ' . $rs($tot(52, 10, 10)) . '. With ₹50 it is ' . $rs($tot(52, 50, 50)) . ' and with ₹100 it is ' . $rs($tot(52, 100, 100)) . '.'],
            ['How much is ₹1 a day, raised by ₹1 every day, for a year?', 'On day 365 you save ₹365 and the total for the year is ' . $rs($tot(365, 1, 1)) . '.'],
        ]);

    case 'fuel-amount-for-litres-calculator':
        $P = [90, 95, 100, 105, 110]; $r = [];
        foreach ([1, 2, 3, 5, 10, 15, 20, 30, 40, 50] as $l) $r[] = array_merge(["<b>$l litre" . ($l > 1 ? 's' : '') . '</b>'], array_map(fn($p) => $rs($l * $p), $P));
        $q = []; foreach ([100, 200, 500, 1000, 2000] as $m) $q[] = array_merge(['<b>' . $rs($m) . '</b>'], array_map(fn($p) => number_format($m / $p, 2) . ' L', $P));
        $H = array_map(fn($p) => "at ₹$p", $P);
        return $mk([
            ['Petrol or diesel amount for litres', '<p>Pick the column nearest to your pump\'s price per litre. For the exact price, type it in the calculator above.</p>' . kt_ltable(array_merge(['Litres'], $H), $r)],
            ['How many litres for ₹100, ₹500 or ₹1,000?', kt_ltable(array_merge(['Money'], $H), $q) . '<p class="mt-2">For any other amount use ' . $a('petrol-litres-for-amount-calculator', 'petrol litres for amount') . '.</p>'],
            ['Formula', kt_lformula('Amount = litres × price per litre') . '<p class="mt-2">20 litres at ₹95.50 = 20 × 95.50 = ' . $rs(1910) . '. The price is different in every state because of VAT, so read it on the pump display. Check that the meter shows 0 before filling starts.</p>'],
        ], [
            ['How much does 5 litres of petrol cost?', 'Multiply the price per litre by 5. At ₹95 per litre it is ₹475, and at ₹105 per litre it is ₹525.'],
            ['How much petrol comes in ₹500?', 'Divide 500 by the price per litre. At ₹100 per litre you get 5 litres; at ₹95 you get about 5.26 litres.'],
        ]);

    case 'hotel-stay-checkout-date-calculator':
        $r = []; foreach ([1, 2, 3, 4, 5, 6, 7, 10, 14] as $n) $r[] = ["$n night" . ($n > 1 ? 's' : ''), ($n + 1) . ' days', date('D, j M Y', strtotime("2027-01-10 +$n days")), $rs(2000 * $n)];
        return $mk([
            ['Nights, days and checkout date', '<p>Example: check-in on Sunday, 10 January 2027, one room at ₹2,000 a night. Tax is not included.</p>' . kt_ltable(['Stay', 'Counted as', 'Checkout', 'Room cost'], $r)],
            ['How hotel nights are counted', kt_lformula('Checkout date = check-in date + nights') . '<p class="mt-2">You pay for nights, not days. “3 nights / 4 days” means you sleep three times and leave on the fourth day. Check-in is usually in the early afternoon and checkout before noon. Leaving late may be charged as a half day or a full night, so ask the hotel first.</p>'],
        ], [
            ['If I check in on the 10th for 3 nights, when do I check out?', 'You check out on the 13th. Add the number of nights to the check-in date.'],
            ['Is 3 nights the same as 3 days?', 'No. 3 nights is counted as 4 days, because the arrival day and the leaving day both count.'],
        ]);

    case 'percentile-to-rank-calculator':
        $rank = fn($p, $n) => number_format(max(1, floor(round((100 - $p) / 100 * $n, 6)) + 1));
        $r = []; foreach ([99.9, 99.5, 99, 98, 97, 95, 90, 85, 80, 70, 60, 50] as $p) $r[] = ["<b>$p</b>", $rank($p, 1000000), $rank($p, 1200000), $rank($p, 1500000)];
        return $mk([
            ['Percentile to rank table', '<p>Find the column nearest to the number of candidates who actually appeared.</p>' . kt_ltable(['Percentile', '10 lakh candidates', '12 lakh candidates', '15 lakh candidates'], $r)],
            ['Formula with an example', kt_lformula('Rank ≈ (100 − percentile) ÷ 100 × candidates + 1') . '<p class="mt-2">95 percentile with 12 lakh candidates: (100 − 95) ÷ 100 × 12,00,000 = 60,000, so the rank is about 60,001. In other words, about 60,000 students scored more.</p>'],
            ['Why the official rank can differ', '<p>This is an estimate. In JEE Main the better NTA score of the two sessions counts, ties are broken by subject scores, and category ranks are made separately. In NEET the rank follows your marks out of 720. Use the official score card for counselling and this page only for planning.</p>'],
        ], [
            ['What rank is 90 percentile in JEE Main?', 'With 12 lakh candidates, 90 percentile is about rank 1,20,001. With 15 lakh candidates it is about 1,50,001.'],
            ['What rank is 99 percentile?', 'About 10,001 with 10 lakh candidates, 12,001 with 12 lakh and 15,001 with 15 lakh.'],
            ['Is percentile the same as percentage?', 'No. Percentage is your marks out of the total. 95 percentile means that 95% of the candidates scored the same as you or less.'],
        ]);

    case 'cups-to-grams-converter':
        $I = ['Wheat flour (atta)' => 120, 'Maida' => 125, 'Besan' => 92, 'Sugar' => 200, 'Powdered sugar' => 120, 'Rice (raw)' => 185, 'Dal' => 200, 'Rava / sooji' => 160, 'Poha' => 90, 'Oil' => 218, 'Butter / ghee' => 227, 'Milk / water' => 240, 'Honey' => 340, 'Salt' => 288];
        $r = []; foreach ($I as $n => $g) $r[] = [$n, "<b>$g g</b>", round($g / 2) . ' g', round($g / 3) . ' g', round($g / 4) . ' g', round($g / 16, 1) . ' g'];
        return $mk([
            ['Cups to grams chart for Indian kitchens', '<p>One cup here is 240 ml, filled and levelled, not pressed down.</p>' . kt_ltable(['Ingredient', '1 cup', '½ cup', '⅓ cup', '¼ cup', '1 tbsp'], $r)],
            ['Why one cup is not one weight', '<p>A cup measures space, and grams measure weight. A cup of poha is 90 g while a cup of honey is 340 g. Flour also changes with how you fill the cup: a pressed cup of atta can weigh 20 g more than a spooned one. For cakes and mithai, a kitchen scale is safer.</p>'],
        ], [
            ['How many grams is 1 cup of atta?', 'About 120 g for a 240 ml cup, spooned in and levelled.'],
            ['How many grams is 1 cup of sugar?', '1 cup of normal sugar is about 200 g. Powdered sugar is lighter, about 120 g.'],
            ['How many grams is 1 cup of rice?', 'About 185 g of raw rice.'],
        ]);

    case 'happy-new-year-wishes-gujarati':
        $y = (int) date('Y') + ((int) date('n') >= 3 ? 1 : 0);
        $li = fn(array $x) => '<ul class="list-disc ml-6 space-y-1 mt-2"><li>' . implode('</li><li>', $x) . '</li></ul>';
        return $mk([
            ["Short New Year $y status lines", '<p>One line each, for WhatsApp status, Instagram bio or a photo caption:</p>' . $li(["નવું વર્ષ, નવી શરૂઆત. Happy New Year $y ✨", "$y મુબારક! 🎉", 'જૂની યાદો દિલમાં, નવા સપના આંખોમાં 🌅', 'આજથી 365 નવી તકો 📖', "બાય બાય " . ($y - 1) . ", વેલકમ $y 👋", "Hello $y, be kind to us 😊", 'New year, same people, more laughter 🥂'])],
            ['Which message to send to whom', '<p><b>Parents and elders:</b> ask for blessings and keep emojis few. <b>Boss or teacher:</b> use a full sentence with “આપ”. <b>Customers:</b> thank them for last year and add your shop name; do not add an offer to the same message. <b>Friends:</b> one short line works better than a long forward.</p><p class="mt-2">Send it with the person\'s name at the start. A message with a name gets more replies than a forwarded one. To send a picture, make one with the ' . $a('new-year-greeting-card-maker', 'New Year greeting card maker') . '.</p>'],
        ], [
            ['How do you say Happy New Year in Gujarati?', '“નવા વર્ષની હાર્દિક શુભેચ્છાઓ” (Nava varshni hardik shubhechchhao). “હેપ્પી ન્યૂ યર” is also used for 1 January.'],
            ['Is “Saal Mubarak” right for 1 January?', '“સાલ મુબારક” is the greeting for the Gujarati New Year (Bestu Varas), the day after Diwali. For 1 January most people say “Happy New Year” or “નવા વર્ષની શુભેચ્છા”.'],
        ]);

    case 'uttarayan-makar-sankranti-wishes':
        $li = fn(array $x) => '<ul class="list-disc ml-6 space-y-1 mt-2"><li>' . implode('</li><li>', $x) . '</li></ul>';
        return $mk([
            ['Short Uttarayan status lines', $li(['કાઈપો છે! 🪁 હેપ્પી ઉત્તરાયણ', 'આકાશમાં પતંગ, ધાબે દોસ્તો, હાથમાં ચીકી 🪁', 'પતંગની જેમ ઊંચે ઊડો, દોરીની જેમ જોડાયેલા રહો 🧵', 'તલ-ગોળ જેવી મીઠાશ સંબંધોમાં રહે 🙏', 'Kai Po Che! Happy Uttarayan 🪁'])],
            ['Uttarayan and Vasi Uttarayan', '<p>In Gujarat, Uttarayan is on 14 January and Vasi Uttarayan on 15 January. People fly kites from the terrace on both days and eat undhiyu, jalebi and tal chikki. Send your wish on the evening of 13 January or early on the 14th, before everyone goes to the terrace. To send a picture, use the ' . $a('uttarayan-kite-festival-card-maker', 'Uttarayan card maker') . '.</p>'],
            ['Fly kites safely', $li(['Use cotton thread. Chinese (nylon) thread is banned and it injures people and birds.', 'Avoid flying early in the morning and at sunset, when birds are in the air.', 'On a two-wheeler, wear a helmet and cover your neck.', 'Never pull a kite or thread off an electric wire.'])],
        ], [
            ['What does “Kai Po Che” mean?', '“કાઈપો છે” means “I have cut it”. It is shouted when you cut another kite\'s thread.'],
        ]);

    case 'birth-year-from-age-calculator':
        $y = (int) date('Y'); $r = [];
        foreach ([5, 10, 15, 18, 20, 21, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 80] as $g) $r[] = ["<b>$g years</b>", $y - $g, $y - $g - 1];
        return $mk([
            ["Birth year by age in $y", kt_ltable(['Age now', "Birthday already passed in $y", 'Birthday still to come'], $r)],
            ['Formula', kt_lformula('Birth year = current year − age') . '<p class="mt-2">Take away one more year if the birthday has not come yet this year. If you know the full date of birth, use the ' . $a('age-calculator', 'age calculator') . ' for years, months and days.</p>'],
        ], [
            ["If I am 30 in $y, what year was I born?", 'You were born in ' . ($y - 30) . " if your birthday has already passed in $y, otherwise in " . ($y - 31) . '.'],
        ]);

    case 'news-anchor-outro-script':
        $li = fn(array $x) => '<ul class="list-disc ml-6 space-y-1 mt-2"><li>' . implode('</li><li>', $x) . '</li></ul>';
        return $mk([
            ['How a news anchor ends a bulletin', '<p>A good ending takes 10 to 15 seconds and has four parts, always in the same order:</p>'
                . '<ol class="list-decimal ml-6 space-y-1 mt-2"><li><b>Close:</b> “Those were the main stories of the day.”</li><li><b>Next time:</b> “Join us again tomorrow at 9 pm.”</li><li><b>One request:</b> subscribe, or send local news on WhatsApp. Ask for one thing only.</li><li><b>Name and goodbye:</b> “I am Kiran. Thank you for watching. Good night.”</li></ol>'],
            ['Ending lines for different programmes', '<h3 class="font-bold mt-2">TV or YouTube news</h3>' . $li(['“That brings us to the end of this bulletin. For more on these stories, visit our website. I am Kiran, good night.”', '“We will keep following this story and bring you every update. Until then, take care and stay informed.”'])
                . '<h3 class="font-bold mt-3">School assembly news</h3>' . $li(['“With this, we come to the end of today\'s news. Thank you, and have a wonderful day ahead.”', '“These were the headlines for today. I am Riya from class 8, handing over to my friend for the thought of the day.”'])
                . '<h3 class="font-bold mt-3">After serious or sad news</h3>' . $li(['“Our thoughts are with the families tonight. We will be back with more details as they come in. Thank you for being with us.”'])
                . '<h3 class="font-bold mt-3">Handing over to another anchor</h3>' . $li(['“That is all from me. Amit will have the sports news after this short break. Stay with us.”'])],
            ['Common mistakes', '<p>Do not add a new story in the ending, do not ask viewers to like, share, subscribe, comment and follow all together, and do not smile through the goodbye after a tragic story. Read the lines aloud once: if you need a second breath, the sentence is too long. You can time it with the ' . $a('script-speaking-time-calculator', 'script speaking time calculator') . ' and write the opening with the ' . $a('news-anchor-intro-script', 'news anchor intro script') . '.</p>'],
        ], [
            ['What does a news anchor say at the end?', 'Usually a closing line, the time of the next bulletin, their name and a thank you: “Those were today\'s top stories. Join us again at 9 pm. I am Kiran, thank you for watching.”'],
            ['How do you end a school news reading?', 'Say “With this, we come to the end of today\'s news. Thank you, and have a wonderful day ahead.” Then hand over to the next student by name.'],
            ['How long should a news closing be?', 'About 10 to 15 seconds, or 25 to 40 words.'],
        ]);
    }
    return null;
}
