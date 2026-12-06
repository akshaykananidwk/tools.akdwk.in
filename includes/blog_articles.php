<?php
/**
 * KRISHNA TOOLS — blog articles kept in code (HTML with links to the tools), so they go live with a
 * normal update and need no database step. blog/index.php, blog/post.php, the sitemap and the SEO
 * report read them together with any posts in the database. A database post with the same slug is
 * replaced by the article here.
 *
 * Topics chosen from Search Console (Nov 2026): queries Google's own answer box does not cover —
 * quintal / maund prices, tola, UPSC & SSC age limits, bigha by state, CCTV hard disk, PDF for forms.
 */

function kt_blog_articles(): array {
    $S = SITE_URL;
    $a = [];

    /* ------------------------------------------------------------------ 1 */
    $a['quintal-to-kg-price-per-kg'] = [
        'seo' => '1 Quintal = How Many Kg? Price per Kg, Maund & Ton Rates',
        'title' => '1 Quintal = How Many Kg? Quintal, Maund and Ton Rates Explained (with Price per Kg)',
        'desc' => '1 quintal = 100 kg. How to turn a mandi rate per quintal into the price per kg, per 20 kg maund and per ton — with worked examples.',
        'date' => '2026-12-06',
        'tools' => ['/convert/quintal-to-kilogram', '/tool/apmc-mandi-net-amount-calculator'],
        'html' => <<<HTML
<p><b>1 quintal = 100 kilograms.</b> Ten quintals make one metric ton (1,000 kg). That one fact is enough for most market-yard calculations, but prices are quoted in several units — per quintal, per 20 kg maund, per kg and per ton — and mixing them up is the most common reason a farmer or trader gets a different total from the bill. This guide shows how to move between them quickly, with examples you can check on our <a href="{$S}/convert/quintal-to-kilogram">quintal to kg converter</a>.</p>

<h2>The units used in Indian mandis</h2>
<ul>
<li><b>Quintal (qtl or q)</b> — exactly 100 kg. Government minimum support prices (MSP) and most APMC rate boards are quoted in rupees per quintal.</li>
<li><b>Maund (man)</b> — a traditional unit whose size depends on the region. In Gujarat market yards 1 maund = 20 kg, so groundnut, cotton, cumin and castor are often quoted "per man" meaning per 20 kg. The Indian standard maund of the 1956 Weights and Measures Act is 37.3242 kg, and in some places people round it to 40 kg. Always ask which one a price means.</li>
<li><b>Metric ton (t)</b> — 1,000 kg = 10 quintals. Sugarcane, cement, steel and truck loads are priced per ton.</li>
<li><b>Kilogram (kg)</b> — what the retail shop and the weighing scale show.</li>
</ul>

<h2>Quick conversion table</h2>
<table>
<tr><th>Quintal</th><th>Kilogram</th><th>Gujarat maund (20 kg)</th><th>Metric ton</th></tr>
<tr><td>1</td><td>100</td><td>5</td><td>0.1</td></tr>
<tr><td>5</td><td>500</td><td>25</td><td>0.5</td></tr>
<tr><td>10</td><td>1,000</td><td>50</td><td>1</td></tr>
<tr><td>25</td><td>2,500</td><td>125</td><td>2.5</td></tr>
<tr><td>50</td><td>5,000</td><td>250</td><td>5</td></tr>
<tr><td>100</td><td>10,000</td><td>500</td><td>10</td></tr>
</table>
<p>For any other number, open a ready page such as <a href="{$S}/convert/30-quintal-to-kilogram">30 quintal to kg</a> or <a href="{$S}/convert/5-quintal-to-kilogram">5 quintal to kg</a>, or type it into the converter. Going the other way, divide kilograms by 100: 2,350 kg = 23.5 quintals (<a href="{$S}/convert/kilogram-to-quintal">kg to quintal</a>).</p>

<h2>From a rate per quintal to the price per kg</h2>
<p>Because a quintal is 100 kg, <b>divide the quintal rate by 100</b> to get the rate per kg. The examples below use round prices only to show the arithmetic — check the day's real rate at your market yard.</p>
<ul>
<li>Cotton at ₹7,500 per quintal → ₹7,500 ÷ 100 = <b>₹75 per kg</b>.</li>
<li>The same cotton per Gujarat maund (20 kg) → ₹75 × 20 = <b>₹1,500 per man</b>. A quick shortcut: divide the quintal rate by 5.</li>
<li>Per metric ton → ₹7,500 × 10 = <b>₹75,000 per ton</b>.</li>
</ul>
<p>And the other way: if a trader offers ₹1,300 per 20 kg maund, the quintal rate is ₹1,300 × 5 = ₹6,500, and the kg rate is ₹65.</p>

<h2>Working out what you will receive</h2>
<p>Suppose you bring 42 quintals 60 kg of wheat and the agreed rate is ₹2,400 per quintal.</p>
<ol>
<li>Convert the weight into quintals: 60 kg = 0.6 quintal, so the lot is 42.6 quintals.</li>
<li>Multiply by the rate: 42.6 × ₹2,400 = ₹1,02,240 gross.</li>
<li>Subtract the deductions written on the patti — commission, hamali (loading), weighing charges, market fee. Our <a href="{$S}/tool/apmc-mandi-net-amount-calculator">mandi net amount calculator</a> does these steps for you.</li>
</ol>
<p>If the bags were weighed in kg, enter the total kg and divide by 100 first; never multiply the number of bags by the quintal rate unless every bag is exactly 100 kg.</p>

<h2>Common mistakes to avoid</h2>
<ul>
<li><b>Mixing maunds.</b> A "₹1,500 per man" rate is per 20 kg in Gujarat but would mean a very different price if someone assumed a 40 kg maund. Confirm the unit before you agree.</li>
<li><b>Hundredweight is not a quintal.</b> The old British hundredweight (about 50.8 kg) appears in some imported price lists; the Indian quintal is always 100 kg.</li>
<li><b>Moisture and tare.</b> Many yards deduct a few kg per bag for the bag itself or for moisture. Check whether the rate is on gross or net weight.</li>
</ul>

<h2>Frequently asked questions</h2>
<h3>Is 1 quintal always 100 kg?</h3>
<p>Yes. The quintal used in Indian markets, MSP notices and government crop data is the metric quintal of exactly 100 kg.</p>
<h3>How many quintals are in 1 ton?</h3>
<p>10 quintals = 1 metric ton = 1,000 kg. See <a href="{$S}/convert/metric-ton-to-quintal">ton to quintal</a> and <a href="{$S}/convert/quintal-to-metric-ton">quintal to ton</a>.</p>
<h3>1 quintal kitna kg hota hai?</h3>
<p>1 quintal = 100 kg. 5 quintal = 500 kg, 10 quintal = 1,000 kg and 20 quintal = 2,000 kg.</p>
<h3>How many kg is one maund?</h3>
<p>In Gujarat market yards, 20 kg. The Indian standard maund is 37.3242 kg, and 40 kg is also heard. Our <a href="{$S}/convert/maund-to-kilogram">maund to kg converter</a> lets you pick the region.</p>
HTML,
    ];

    /* ------------------------------------------------------------------ 2 */
    $a['tola-to-gram-gold-guide'] = [
        'seo' => '1 Tola in Grams: 11.66 g or 10 g? Tola to Gram for Gold',
        'title' => '1 Tola in Grams: 11.66 g or 10 g? Tola to Gram Guide for Gold and Silver Buyers',
        'desc' => '1 tola = 11.6638 grams, but many jewellers quote gold per 10 g. How to compare tola and 10-gram prices, with a ready table and examples.',
        'date' => '2026-12-06',
        'tools' => ['/convert/tola-to-gram', '/tool/gold-jewellery-price-calculator'],
        'html' => <<<HTML
<p><b>1 tola = 11.6638 grams</b> (180 grains). That is the standard value fixed by India's Standards of Weights and Measures Act, 1956, and it is still how old jewellery bills, family records and gold markets in Nepal and the Gulf count gold. Today, however, most Indian jewellers quote the gold rate <b>per 10 grams</b>, and many people loosely call 10 g "one tola". The difference is 1.66 g — about 16.6% — so it matters which one a price or a weight refers to. Use our <a href="{$S}/convert/tola-to-gram">tola to gram converter</a> to check any amount.</p>

<h2>Tola to gram table</h2>
<table>
<tr><th>Tola</th><th>Grams (standard tola)</th></tr>
<tr><td>1</td><td>11.66 g</td></tr>
<tr><td>2</td><td>23.33 g</td></tr>
<tr><td>5</td><td>58.32 g</td></tr>
<tr><td>10</td><td>116.64 g</td></tr>
<tr><td>20</td><td>233.28 g</td></tr>
<tr><td>50</td><td>583.19 g</td></tr>
<tr><td>100</td><td>1,166.38 g (1.166 kg)</td></tr>
</table>
<p>Ready pages: <a href="{$S}/convert/2-tola-to-gram">2 tola to gram</a>, <a href="{$S}/convert/20-tola-to-gram">20 tola to gram</a>, <a href="{$S}/convert/100-tola-to-gram">100 tola to gram</a>. The other way, divide grams by 11.6638: 10 g = 0.857 tola, and <b>1 kg of gold = 85.74 tola</b> (<a href="{$S}/convert/gram-to-tola">gram to tola</a>).</p>

<h2>Comparing a tola price with a 10-gram price</h2>
<p>To turn a rate per 10 g into a rate per standard tola, multiply by 1.16638. To go from a tola rate to a 10 g rate, divide by 1.16638. The figures below are only to show the arithmetic — use the day's real rate.</p>
<ul>
<li>Gold at ₹1,00,000 per 10 g → per tola: ₹1,00,000 × 1.16638 = <b>₹1,16,638</b>.</li>
<li>A quote of ₹1,15,000 per tola → per 10 g: ₹1,15,000 ÷ 1.16638 = <b>₹98,596</b>.</li>
</ul>
<p>So when one shop says "per tola" and another says "per 10 grams", convert both to the same unit before you decide which is cheaper.</p>

<h2>Purity: 24K, 22K and 18K</h2>
<p>The weight is only half of the price; purity is the other half. Karat tells how much of the metal is pure gold: 24K is about 99.9%, 22K is 91.6% (often stamped 916) and 18K is 75%. Jewellery is usually 22K or 18K, so its gold value is lower than the 24K rate shown on news channels. Look for the BIS hallmark with the HUID code on the piece, and use our <a href="{$S}/tool/gold-karat-price-calculator">gold karat price calculator</a> to work out the value for any purity.</p>

<h2>What a jewellery bill adds</h2>
<ol>
<li><b>Gold value</b> = weight in grams × rate per gram for that purity.</li>
<li><b>Making charges</b> — a percentage of the gold value or a fixed amount per gram.</li>
<li><b>GST</b> on gold and on making charges, as shown on the bill.</li>
<li>Any stone or enamel charges, which are not gold and should not be weighed as gold.</li>
</ol>
<p>Our <a href="{$S}/tool/gold-jewellery-price-calculator">gold jewellery price calculator</a> puts these together so you can check a bill in a minute.</p>

<h2>Old family gold in tola: how to value it</h2>
<p>Many families have bills or diaries that record gold in tola — "5 tola necklace", "2 tola bangles". To know what such a piece is worth today, first turn the weight into grams (5 tola = 58.32 g), then check the purity: old ornaments are often 22K, but some are lower, so a jeweller's purity test (or the hallmark, if it has one) matters more than the weight alone. Multiply the gram weight by the day's rate for that purity to get the metal value. Remember that the price you get when selling is usually the metal value minus a small deduction, and that stones, lac or enamel inside the piece are not gold. If you plan a <a href="{$S}/tool/gold-loan-calculator">gold loan</a>, banks also value the gold by its net weight and purity in grams, not by tola.</p>

<h2>Silver</h2>
<p>The tola is used for silver too, with the same 11.6638 g. Silver rates are mostly quoted per kg, so 1 kg of silver = 85.74 tola.</p>

<h2>Frequently asked questions</h2>
<h3>2 tola kitne gram ka hota hai?</h3>
<p>2 tola = 23.33 grams (standard tola of 11.6638 g). If someone means a 10-gram "tola", 2 of them are 20 g — ask which one.</p>
<h3>Is 1 tola 10 grams or 11.66 grams?</h3>
<p>The official tola is 11.6638 g. "10 grams" is the unit jewellers use for quoting rates today, sometimes casually called a tola.</p>
<h3>How many tola is 1 kg of gold?</h3>
<p>1 kg = 1,000 g ÷ 11.6638 = 85.74 tola.</p>
<h3>How many grams is 1 tola of silver?</h3>
<p>The same as gold: 11.6638 grams.</p>
HTML,
    ];

    /* ------------------------------------------------------------------ 3 */
    $a['upsc-ssc-cgl-age-limit-2026'] = [
        'seo' => 'UPSC & SSC CGL 2026 Age Limit: Relaxation & Attempts',
        'title' => 'UPSC and SSC CGL 2026 Age Limit Explained: Relaxation, Cut-off Date and Attempts',
        'desc' => 'UPSC CSE 2026: 21–32 years on 1 August 2026. SSC CGL 2026: 18–27 to 18–32 by post. Relaxation for OBC, SC/ST and PwBD, with examples.',
        'date' => '2026-12-06',
        'tools' => ['/tool/upsc-age-calculator', '/tool/ssc-cgl-age-calculator'],
        'html' => <<<HTML
<p>Every year thousands of applications are rejected for one reason: the candidate was a few days over the age limit on the cut-off date. This guide explains the age rules for the two most popular central exams — <b>UPSC Civil Services 2026</b> and <b>SSC CGL 2026</b> — using the official notifications, and shows how to check your own eligibility with our <a href="{$S}/tool/upsc-age-calculator">UPSC age calculator</a> and <a href="{$S}/tool/ssc-cgl-age-calculator">SSC CGL age calculator</a>.</p>
<p><i>Sources: UPSC Examination Notice No. 05/2026-CSE dated 04.02.2026, and the SSC notice "Combined Graduate Level Examination, 2026" (F. No. HQ-C11018/1/2026-C-1) dated 21.05.2026. Always read the latest official notification before applying.</i></p>

<h2>How age is counted</h2>
<p>Your age is counted on the <b>cut-off date printed in the notification</b>, not on the day you fill the form. Both exams use <b>1 August 2026</b>. The rule is written as "must have attained X years and must not have attained Y years": you must have had your X-th birthday by the cut-off date, and your Y-th birthday must not have come yet. The date of birth that counts is the one in your 10th (matriculation) certificate.</p>

<h2>UPSC Civil Services 2026</h2>
<p>Candidates must be at least <b>21</b> and must not have reached <b>32</b> on 1 August 2026 — in other words, born between <b>2 August 1994 and 1 August 2005</b>.</p>
<table>
<tr><th>Category</th><th>Upper age limit</th><th>Attempts</th></tr>
<tr><td>General / EWS</td><td>32</td><td>6</td></tr>
<tr><td>OBC (+3 years)</td><td>35</td><td>9</td></tr>
<tr><td>SC / ST (+5 years)</td><td>37</td><td>No limit</td></tr>
<tr><td>PwBD (+10 years)</td><td>42 / 45 / 47 (Gen-EWS / OBC / SC-ST)</td><td>9 (no limit for SC/ST)</td></tr>
<tr><td>Ex-servicemen, ECOs/SSCOs with 5 years' service (+5 years)</td><td>37, plus category relaxation</td><td>As per category</td></tr>
</table>
<p>A candidate who is SC/ST/OBC and also PwBD or an ex-serviceman gets both relaxations added together. Appearing in even one paper of the Preliminary examination counts as an attempt.</p>

<h2>SSC CGL 2026</h2>
<p>SSC CGL fills many posts, and the age limit depends on the post. The cut-off date is 1 August 2026.</p>
<table>
<tr><th>Age</th><th>Born between</th><th>Example posts</th></tr>
<tr><td>18–27</td><td>02.08.1999 – 01.08.2008</td><td>Auditor, Accountant, Postal / Sorting Assistant, UDC, Tax Assistant</td></tr>
<tr><td>18–30</td><td>02.08.1996 – 01.08.2008</td><td>Income Tax Inspector, Central Excise / Preventive Officer Inspector, AAO, Inspector of Posts</td></tr>
<tr><td>20–30</td><td>02.08.1996 – 01.08.2006</td><td>Assistant Section Officer in CSS, Railways, MEA, AFHQ; Sub-Inspector in CBI</td></tr>
<tr><td>18–32</td><td>02.08.1994 – 01.08.2008</td><td>Junior Statistical Officer (MoSPI)</td></tr>
</table>
<p>Relaxation in the upper limit: SC/ST 5 years, OBC 3 years, PwBD 10 years (13 for OBC, 15 for SC/ST). Ex-servicemen get 3 years after deducting their military service from their actual age. There is no limit on the number of attempts in SSC CGL.</p>

<h2>Worked examples</h2>
<ul>
<li><b>Born 10 January 1994, General, UPSC:</b> on 1 August 2026 the age is 32 years 6 months 22 days. The 32nd birthday has passed, so the candidate is <b>not eligible</b>. As an OBC candidate (limit 35) the same person <b>would be eligible</b>.</li>
<li><b>Born 15 May 1998, General, SSC CGL:</b> age 28 years 2 months 17 days. Too old for Tax Assistant (18–27), but <b>eligible</b> for Income Tax Inspector (18–30). An OBC candidate could apply for both, since 27 + 3 = 30.</li>
</ul>

<h2>Other common age rules</h2>
<p>State commissions and other recruiting bodies follow similar ideas but with their own numbers. State public service commissions often allow a higher upper limit and extra relaxation for women and for candidates from reserved categories of that state; police recruitment usually has lower limits for constable posts than for sub-inspector posts; and banks and railways each publish their own limits in every notification. Government employees applying for another post sometimes get relaxation too. Because these rules change from one advertisement to the next, never rely on last year's figures — open the notification, find the paragraph called "Age limit", note the cut-off date and the relaxation table, and check yourself with the <a href="{$S}/tool/govt-job-age-limit-calculator">government job age calculator</a>.</p>

<h2>Tips before you apply</h2>
<ul>
<li>Check your date of birth in the 10th certificate — that is the only one the commission accepts, and it cannot be changed after you apply.</li>
<li>If you are close to the limit, put posts with a higher limit (18–30, 18–32) in your SSC preference list.</li>
<li>Keep your caste, EWS or PwBD certificate in the format the notification asks for; relaxation is given only with a valid certificate.</li>
<li>For other exams — GPSC, state police, banks, railways — use the general <a href="{$S}/tool/govt-job-age-limit-calculator">government job age calculator</a> and type the limits from that notification.</li>
</ul>

<h2>Frequently asked questions</h2>
<h3>What is the age limit for UPSC 2026?</h3>
<p>21 to 32 years on 1 August 2026 for General and EWS candidates, with 3 extra years for OBC, 5 for SC/ST and 10 for PwBD.</p>
<h3>Is there a limit on attempts in SSC CGL?</h3>
<p>No. You can appear every year as long as you are within the age limit for the post.</p>
<h3>Which date of birth is used?</h3>
<p>The date recorded in your matriculation (10th) certificate.</p>
HTML,
    ];

    /* ------------------------------------------------------------------ 4 */
    $a['bigha-size-by-state'] = [
        'seo' => 'Bigha Size by State: Bigha to Sq Ft, Acre & Guntha',
        'title' => 'Bigha Size by State: Bigha to Square Feet, Acre and Guntha (Gujarat, Rajasthan, UP, Bihar, Bengal)',
        'desc' => 'A bigha is 17,424 sq ft in Gujarat, about 27,225 sq ft in Rajasthan, UP and Bihar, and 14,400 sq ft in Bengal. Full table with acre and guntha.',
        'date' => '2026-12-06',
        'tools' => ['/convert/bigha-to-square-foot', '/convert/bigha-to-acre'],
        'html' => <<<HTML
<p>"How many square feet is one bigha?" has no single answer, because the bigha (called <i>vigha</i> in Gujarat) is a traditional land unit whose size changes from state to state — and sometimes from district to district. Buying or selling land with the wrong bigha in mind can mean a difference of 50% or more in area. This guide lists the commonly used sizes, explains how to convert them, and links to our <a href="{$S}/convert/bigha-to-square-foot">bigha to square feet converter</a>, where you can choose your state.</p>

<h2>Bigha size in each state</h2>
<table>
<tr><th>State / region</th><th>1 bigha in sq ft</th><th>Sq yard (gaj)</th><th>Acre</th><th>Guntha</th></tr>
<tr><td>Gujarat (Saurashtra) — vigha</td><td>17,424</td><td>1,936</td><td>0.40</td><td>16</td></tr>
<tr><td>Rajasthan (pucca bigha)</td><td>27,225</td><td>3,025</td><td>0.625</td><td>25</td></tr>
<tr><td>Rajasthan (kachha bigha)</td><td>17,424</td><td>1,936</td><td>0.40</td><td>16</td></tr>
<tr><td>Uttar Pradesh (east, Lucknow)</td><td>27,225</td><td>3,025</td><td>0.625</td><td>25</td></tr>
<tr><td>Bihar (Patna)</td><td>27,225</td><td>3,025</td><td>0.625</td><td>25</td></tr>
<tr><td>West Bengal</td><td>14,400</td><td>1,600</td><td>0.33</td><td>13.2</td></tr>
<tr><td>Assam</td><td>14,400</td><td>1,600</td><td>0.33</td><td>13.2</td></tr>
<tr><td>Madhya Pradesh</td><td>12,000</td><td>1,333</td><td>0.28</td><td>11.0</td></tr>
<tr><td>Himachal Pradesh</td><td>8,712</td><td>968</td><td>0.20</td><td>8</td></tr>
<tr><td>Uttarakhand (hills)</td><td>6,806</td><td>756</td><td>0.16</td><td>6.25</td></tr>
</table>
<p><i>Sources: BIS publication SP 4 (1969), which records that bigha sizes across India range from 900 to 3,136 sq yd; Wikipedia's "Bigha" article and bank land-unit guides for the state values. Western UP, Punjab and Haryana use different, smaller bighas and are not listed because sources disagree. Other parts of Gujarat may also differ.</i></p>

<h2>How many bigha make one acre?</h2>
<p>One acre is 43,560 sq ft. So in Gujarat 1 acre = <b>2.5 vigha</b>; in Rajasthan (pucca), eastern UP and Bihar 1 acre ≈ <b>1.6 bigha</b>; in West Bengal and Assam ≈ <b>3 bigha</b>; in Madhya Pradesh ≈ 3.6 bigha; and in Himachal exactly <b>5 bigha</b>. Use <a href="{$S}/convert/bigha-to-acre">bigha to acre</a> or <a href="{$S}/convert/acre-to-bigha">acre to bigha</a> for exact figures.</p>

<h2>Guntha, gaj and hectare</h2>
<ul>
<li><b>Guntha</b> is the same everywhere it is used (Gujarat, Maharashtra, Karnataka): 1 guntha = 1,089 sq ft = 121 sq yd, and 40 guntha = 1 acre. A Gujarat vigha is 16 guntha (<a href="{$S}/convert/bigha-to-guntha">bigha to guntha</a>).</li>
<li><b>Gaj</b> (north India) and <b>var</b> (Gujarat) both mean one square yard = 9 sq ft. A 200 gaj plot is 1,800 sq ft (<a href="{$S}/convert/square-yard-to-square-foot">gaj to sq ft</a>).</li>
<li><b>Hectare</b> is the unit on government land records: 1 hectare = 10,000 m² ≈ 2.47 acre ≈ 6.18 Gujarat vigha (<a href="{$S}/convert/hectare-to-bigha">hectare to bigha</a>).</li>
</ul>

<h2>Worked example</h2>
<p>A farmer in Saurashtra is selling 7.5 vigha. In square feet: 7.5 × 17,424 = 1,30,680 sq ft. In acres: 7.5 ÷ 2.5 = 3 acres. In guntha: 7.5 × 16 = 120 guntha. If a buyer from Rajasthan reads the same "7.5 bigha" as pucca bigha, he would expect 7.5 × 27,225 = 2,04,188 sq ft — over 56% more land. That is why every deal should state the area in square metres or acres as well.</p>

<h2>Other local units you may hear</h2>
<p>Along with the bigha, land is measured in smaller local units that also change by state. In Bihar and Bengal a bigha is divided into <b>katha</b> (20 katha to a bigha in Patna and Bengal, though the size of a katha differs by district). In Rajasthan and Uttar Pradesh the bigha is divided into <b>biswa</b> (20 biswa to a bigha). Bengal also uses the <b>decimal</b> (1/100 acre = 435.6 sq ft; a Bengal bigha is about 33 decimal), and Punjab and Haryana use the <b>kanal</b> and <b>marla</b> instead of the bigha. If a document mixes these units, convert everything to square feet or square metres first, then compare. Our <a href="{$S}/convert/acre-to-square-foot">acre to square feet</a> and <a href="{$S}/convert/square-meter-to-square-foot">square metre to square feet</a> converters help with that step.</p>

<h2>Before a land deal</h2>
<ul>
<li>Check the area on the official record — the 7/12 extract in Gujarat and Maharashtra, the khatauni or jamabandi in north India. Records show hectare-are or square metres, not bigha.</li>
<li>Ask the talati, patwari or a local surveyor which bigha the village uses.</li>
<li>Write the area in square metres in the agreement, next to the bigha figure.</li>
</ul>

<h2>Frequently asked questions</h2>
<h3>1 bigha in Gujarat is how many square feet?</h3>
<p>17,424 sq ft, which is 16 guntha or 0.4 acre.</p>
<h3>1 bigha in Rajasthan is how many square feet?</h3>
<p>A pucca bigha is 27,225 sq ft (3,025 sq yd); a kachha bigha is 17,424 sq ft.</p>
<h3>1 bigha me kitne square feet hote hain?</h3>
<p>It depends on the state — 17,424 in Gujarat, about 27,225 in Rajasthan (pucca), UP and Bihar, and 14,400 in Bengal and Assam.</p>
HTML,
    ];

    /* ------------------------------------------------------------------ 5 */
    $a['cctv-hard-disk-size-guide'] = [
        'seo' => 'CCTV Hard Disk Size: Storage for 2, 4, 8 & 16 Cameras',
        'title' => 'How Much Hard Disk Do I Need for CCTV? Storage for 2, 4, 8 and 16 Cameras',
        'desc' => 'Four 2 MP cameras recording 24 hours on H.265 fill about 1 TB in two weeks. Tables for 2–16 cameras, 2 MP and 4 MP, and how to get more days.',
        'date' => '2026-12-06',
        'tools' => ['/tool/cctv-storage-calculator', '/tool/cctv-hdd-cost-calculator'],
        'html' => <<<HTML
<p>The most common question we hear in our CCTV shop in Dwarka is: "How many days of recording will I get?" The answer depends on four things — how many cameras, their resolution, the video codec, and whether they record all the time or only on motion. This guide gives ready tables for typical setups and explains how to plan the hard disk, so you buy neither too little nor too much. For your exact cameras, use our <a href="{$S}/tool/cctv-storage-calculator">CCTV storage calculator</a>.</p>

<h2>How storage is calculated</h2>
<p>A camera sends video at a certain bitrate, measured in megabits per second (Mbps). Storage per day = bitrate × 86,400 seconds ÷ 8 (bits to bytes). A camera at 1 Mbps uses about <b>10.8 GB per day</b>. Typical values with the modern H.265 codec at 15 frames per second:</p>
<ul>
<li>2 MP (1080p) camera: about 1.5 Mbps → <b>about 16 GB per day</b></li>
<li>4 MP camera: about 2.5 Mbps → <b>about 27 GB per day</b></li>
</ul>
<p>The older H.264 codec needs roughly 1.5–2 times as much space, and a busy scene (a road or a shop counter) needs more than a quiet room. These are planning figures — check the bitrate set in your DVR or NVR for exact numbers.</p>

<h2>Recording days — 2 MP cameras, 24-hour recording, H.265</h2>
<table>
<tr><th>Cameras</th><th>Per day</th><th>1 TB</th><th>2 TB</th><th>4 TB</th></tr>
<tr><td>2</td><td>32 GB</td><td>28 days</td><td>57 days</td><td>114 days</td></tr>
<tr><td>4</td><td>65 GB</td><td>14 days</td><td>28 days</td><td>57 days</td></tr>
<tr><td>8</td><td>130 GB</td><td>7 days</td><td>14 days</td><td>28 days</td></tr>
<tr><td>16</td><td>259 GB</td><td>3.5 days</td><td>7 days</td><td>14 days</td></tr>
</table>

<h2>Recording days — 4 MP cameras, 24-hour recording, H.265</h2>
<table>
<tr><th>Cameras</th><th>Per day</th><th>1 TB</th><th>2 TB</th><th>4 TB</th></tr>
<tr><td>2</td><td>54 GB</td><td>17 days</td><td>34 days</td><td>68 days</td></tr>
<tr><td>4</td><td>108 GB</td><td>8.5 days</td><td>17 days</td><td>34 days</td></tr>
<tr><td>8</td><td>216 GB</td><td>4 days</td><td>8.5 days</td><td>17 days</td></tr>
<tr><td>16</td><td>432 GB</td><td>2 days</td><td>4 days</td><td>8.5 days</td></tr>
</table>
<p>The tables use about 930 GB of usable space per "1 TB" disk, because the DVR shows the disk in binary units and keeps some space for itself. See our <a href="{$S}/tool/hdd-real-capacity">real hard disk capacity calculator</a> for why a 1 TB disk shows less.</p>

<h2>How to get more days from the same disk</h2>
<ul>
<li><b>Motion recording.</b> Recording only when something moves can cut storage by half or more in a home or office that is empty at night. Keep 24-hour recording on cameras that watch entrances and cash counters.</li>
<li><b>H.265 / H.265+.</b> If your cameras and recorder support it, switch from H.264.</li>
<li><b>Lower frame rate.</b> 12–15 fps is enough for most security footage; 25–30 fps uses more space for little benefit.</li>
<li><b>Sub-stream for less important cameras.</b> Some recorders can record a lower-resolution stream for cameras such as a parking area.</li>
</ul>

<h2>Which disk to buy</h2>
<p>Choose a <b>surveillance-grade</b> hard disk made for 24×7 writing, not a desktop disk. Check how many disks your DVR/NVR supports and its maximum size per bay. For a shop or home with four cameras, 1–2 TB is usually right; for eight cameras, plan 2–4 TB; for 16 cameras, 4 TB or more. Compare prices per day of recording with our <a href="{$S}/tool/cctv-hdd-cost-calculator">CCTV hard disk cost calculator</a>, and if you want a fixed number of days, the <a href="{$S}/tool/reverse-storage-calculator">reverse storage calculator</a> tells you the disk size you need.</p>

<h2>A quick way to estimate it yourself</h2>
<p>If you remember just one number, make it this: <b>one 2 MP camera on H.265 uses roughly 16 GB a day</b>. Multiply by the number of cameras and by the days you want to keep, and add about 10% for safety. For four cameras and 30 days: 16 × 4 × 30 = 1,920 GB, plus 10% ≈ 2.1 TB — so a 2 TB disk is slightly short and many installers would fit 3 TB or 4 TB. For 4 MP cameras use 27 GB a day instead. Shops and offices that need footage for insurance or police complaints usually keep at least 15–30 days; homes often manage with 7–15 days. When you buy a recorder, check that it can hold the disk size this calculation gives you.</p>

<h2>Mobile viewing and internet</h2>
<p>Recording does not use the internet — the disk is inside the recorder. Watching live on your phone does: each camera on the mobile (sub) stream needs roughly 0.5–1 Mbps of upload at the site. Check your connection with the <a href="{$S}/tool/cctv-bandwidth-calculator">CCTV bandwidth calculator</a>.</p>

<h2>Frequently asked questions</h2>
<h3>How many days will 1 TB record for 4 cameras?</h3>
<p>About 14 days for 2 MP cameras recording 24 hours on H.265, and about 8–9 days for 4 MP cameras.</p>
<h3>Is 500 GB enough for CCTV?</h3>
<p>For 2–4 cameras it gives roughly one week of continuous 2 MP recording. Most installers now start at 1 TB.</p>
<h3>What happens when the disk is full?</h3>
<p>The recorder overwrites the oldest footage automatically, so you always have the most recent days.</p>
HTML,
    ];

    /* ------------------------------------------------------------------ 6 */
    $a['merge-pdf-for-government-forms'] = [
        'seo' => 'Merge PDF for Govt Forms (Under 2 MB) – Step by Step',
        'title' => 'How to Merge PDF Files for Online Government Forms (and Keep Them Under 2 MB)',
        'desc' => 'Combine Aadhaar, marksheets and certificates into one PDF, in the right order and under the size limit — on a phone, without uploading your files.',
        'date' => '2026-12-06',
        'tools' => ['/tool/pdf-merge', '/tool/pdf-compress'],
        'html' => <<<HTML
<p>Recruitment portals, scholarship forms, university admissions and many government services ask for "all documents in a single PDF" — often with a size limit such as 2 MB or 5 MB. People at our counter in Dwarka bring this request every day. You can do it yourself on a phone in a few minutes, without installing an app and without uploading personal documents to an unknown website. This guide walks through the whole process with our free tools.</p>

<h2>Step 1: Get every document as a clear PDF or photo</h2>
<ul>
<li>Scan in good light, flat on a table, with the whole page visible. A phone camera is fine; avoid shadows and tilted pages.</li>
<li>If a document is a photo (JPG), turn it into a PDF with <a href="{$S}/tool/image-to-pdf">image to PDF</a>. You can add several photos at once — each becomes a page.</li>
<li>If a page is sideways, fix it with <a href="{$S}/tool/pdf-rotate">rotate PDF</a> before merging.</li>
<li>Unlock password-protected PDFs (for example some e-Aadhaar files) with <a href="{$S}/tool/pdf-unlock">unlock PDF</a>, using the password you know. Merging tools cannot read locked files.</li>
</ul>

<h2>Step 2: Merge the files in the right order</h2>
<ol>
<li>Open <a href="{$S}/tool/pdf-merge">Merge PDF</a>.</li>
<li>Select all the PDFs. On Android they are usually in Downloads or WhatsApp Documents; on iPhone, in the Files app.</li>
<li>Drag them into the order the form asks for — usually identity proof first, then educational certificates from 10th upwards, then caste / income / domicile certificates, then experience letters.</li>
<li>Tap Merge. The single PDF downloads to your phone.</li>
</ol>
<p>The merge runs inside your browser, so your Aadhaar, PAN and marksheets are not uploaded to any server. Tip: name the files 1, 2, 3… before selecting them, and most phones will keep that order automatically.</p>

<h2>Step 3: Bring it under the size limit</h2>
<p>Scanned pages are big. If the merged file is larger than the limit, open <a href="{$S}/tool/pdf-compress">compress PDF</a> and choose a stronger setting until it fits. A clear A4 scan at about 150–200 DPI is readable and small. If one page is the problem (a huge photo), compress that image first with the <a href="{$S}/tool/image-compressor">image compressor</a> and merge again.</p>
<p>Many forms also ask for a separate <b>photo and signature</b> of a fixed size, such as 20–50 KB. Use the <a href="{$S}/tool/photo-kb-resizer">photo KB resizer</a> for the exact size and the <a href="{$S}/tool/signature-cleaner">signature cleaner</a> to make a scanned signature crisp on a white background.</p>

<h2>Step 4: Check before you upload</h2>
<ul>
<li>Open the merged PDF and scroll through every page — the page count should equal the total of all files.</li>
<li>Zoom in on important numbers (roll number, date of birth, certificate number) to make sure they are readable after compression.</li>
<li>Check the file name if the portal asks for a format, for example <i>Name_Documents.pdf</i>.</li>
<li>Keep a copy on your phone and in your email — you may need it again for document verification.</li>
</ul>

<h2>A checklist most forms ask for</h2>
<p>Every portal is different, so always follow its own instructions, but these documents come up again and again: identity proof (Aadhaar, PAN or voter ID), date-of-birth proof (10th certificate), marksheets and passing certificates for each qualification, a caste, EWS or non-creamy-layer certificate if you claim a reservation, a domicile certificate for state jobs, a disability certificate for PwBD relaxation, experience letters, and sometimes a recent income certificate. Keep each one as a separate PDF in a folder on your phone named after the exam, and make the merged file from that folder each time — then a new form takes minutes instead of an hour. Many portals also ask for the same documents again at verification, so keep the originals and two photocopies ready.</p>

<h2>Common problems and fixes</h2>
<ul>
<li><b>"File size exceeds limit"</b> — compress again with a stronger setting, or reduce the scan resolution.</li>
<li><b>"Invalid file format"</b> — the portal may want PDF only; convert photos with image to PDF first.</li>
<li><b>Pages in the wrong order</b> — use <a href="{$S}/tool/pdf-reorder">reorder PDF pages</a> instead of starting again.</li>
<li><b>One extra or blank page</b> — remove it with <a href="{$S}/tool/pdf-delete-pages">delete PDF pages</a>.</li>
</ul>

<h2>Frequently asked questions</h2>
<h3>Is it safe to merge Aadhaar and marksheets online?</h3>
<p>With our Merge PDF tool the files are processed inside your own browser and are not uploaded. Avoid websites that ask you to upload ID documents without saying what happens to them.</p>
<h3>Can I merge PDFs on a mobile phone?</h3>
<p>Yes. It works in Chrome on Android and Safari on iPhone, with no app and no login.</p>
<h3>How do I make a PDF smaller than 2 MB?</h3>
<p>Use compress PDF and check the new size; if it is still too big, scan at a lower resolution or compress the largest images first.</p>
HTML,
    ];

    return $a;
}

/** One article by slug (with 'slug' added), or null. */
function kt_blog_article(string $slug): ?array {
    $a = kt_blog_articles()[$slug] ?? null;
    return $a ? ['slug' => $slug] + $a : null;
}

/** Guides that link to a page ("/tool/pdf-merge", "/convert/quintal-to-kilogram"), for a "Read the guide" box there. */
function kt_articles_for(string $path): array {
    $out = [];
    foreach (kt_blog_articles() as $s => $a) {
        foreach ($a['tools'] as $t) if ($t === $path) { $out[] = ['slug' => $s, 'title' => $a['title']]; break; }
    }
    return $out;
}

/** The "Read the guide" box (empty string when no guide covers the page). */
function kt_guide_box(string $path): string {
    $g = kt_articles_for($path);
    if (!$g) return '';
    $h = '<div class="kt-card p-4 mb-6 text-sm" style="background:rgba(245,158,11,.08)">📖 <b>Read the guide:</b> ';
    foreach ($g as $i => $x) $h .= ($i ? ' · ' : '') . '<a class="underline font-semibold" href="' . SITE_URL . '/blog/' . e($x['slug']) . '">' . e($x['title']) . '</a>';
    return $h . '</div>';
}
