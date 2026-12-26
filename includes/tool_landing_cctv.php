<?php
/**
 * KRISHNA TOOLS — formula, worked example and reference table for the CCTV installer tools and Compress PDF.
 * Every table is calculated here with the same formula and planning figures as the calculators
 * (MP_KBPS in assets/js/app.js), so the page and the tool can never disagree.
 */

/** HTML table from a header row and data rows. */
function kt_ltable(array $head, array $rows): string {
    $h = '<div class="overflow-x-auto"><table class="w-full text-sm mt-2"><thead><tr class="opacity-70 text-left">';
    foreach ($head as $c) $h .= '<th class="py-2 pr-3">' . $c . '</th>';
    $h .= '</tr></thead><tbody>';
    foreach ($rows as $r) { $h .= '<tr class="border-t" style="border-color:var(--border)">'; foreach ($r as $c) $h .= '<td class="py-2 pr-3">' . $c . '</td>'; $h .= '</tr>'; }
    return $h . '</tbody></table></div>';
}

function kt_lformula(string $f): string {
    return '<p class="mt-2 p-3 rounded-lg font-mono text-center text-sm" style="background:rgba(0,0,0,.04)">' . $f . '</p>';
}

function kt_tool_landing_cctv(string $slug): ?array {
    $u = SITE_URL;
    $a = fn(string $s, string $l) => '<a class="underline" href="' . $u . '/tool/' . $s . '">' . $l . '</a>';
    $mbps = ['2 MP' => 1.5, '4 MP' => 2.5, '5 MP' => 3.0, '8 MP (4K)' => 5.0];   // H.265, 15 fps
    $gb = fn(float $m) => $m * 86400 / 8 / 1000;                                 // GB per camera per day
    $size = fn(float $g) => $g >= 1000 ? round($g / 1000, 1) . ' TB' : round($g) . ' GB';
    $days = fn(float $d) => $d >= 10 ? (string) floor($d) : (string) round($d, 1);

    switch ($slug) {
    case 'cctv-storage-calculator':
        $r1 = []; foreach ($mbps as $k => $m) $r1[] = [$k, "$m Mbps", round($gb($m)) . ' GB', $size($gb($m) * 15), $size($gb($m) * 30)];
        $r2 = []; foreach ([2, 4, 8, 16] as $c) $r2[] = ["$c cameras", $size($gb(1.5) * $c * 15), $size($gb(1.5) * $c * 30), $size($gb(2.5) * $c * 15), $size($gb(2.5) * $c * 30)];
        return ['updated' => '2026-12-26', 'faq' => [], 'sections' => [
            ['CCTV storage formula', '<p>A camera sends video at a fixed rate, the bitrate. The hard disk space it needs is:</p>'
                . kt_lformula('GB per day = bitrate (Mbps) × 86,400 seconds ÷ 8 ÷ 1,000')
                . '<p class="mt-2">Multiply by the number of cameras and by the days you want to keep. At 1 Mbps one camera uses 10.8 GB in 24 hours. If the camera records only 12 hours, take half.</p>'],
            ['Worked example: four 2 MP cameras for 30 days', '<ol class="list-decimal ml-6 space-y-1"><li>One 2 MP camera on H.265 at 1.5 Mbps: 1.5 × 86,400 ÷ 8 ÷ 1,000 = <b>16.2 GB a day</b>.</li><li>Four cameras: 16.2 × 4 = <b>64.8 GB a day</b>.</li><li>30 days: 64.8 × 30 = <b>1,944 GB</b>, about 1.9 TB.</li><li>Add 10% for busy scenes: about 2.1 TB. A 2 TB disk is slightly short, so fit the next size, 4 TB, or keep 28 days on 2 TB.</li></ol>'],
            ['Storage for one camera by resolution', '<p>24-hour recording, H.265, 15 frames per second. H.264 needs about twice as much.</p>' . kt_ltable(['Camera', 'Bitrate', 'Per day', '15 days', '30 days'], $r1)],
            ['Total storage for 2, 4, 8 and 16 cameras', kt_ltable(['Set', '2 MP, 15 days', '2 MP, 30 days', '4 MP, 15 days', '4 MP, 30 days'], $r2)
                . '<p class="mt-2 text-sm opacity-80">These are planning figures. A road or shop counter with constant movement needs more, an empty store room less.</p>'],
            ['Where to find the real bitrate', '<p>In the DVR or NVR menu open the encode or video settings of the channel (the name differs by brand: <i>Encode</i>, <i>Video</i> or <i>Recording parameters</i>). The bitrate is shown in Kbps for the main stream; divide by 1,000 and type it in the bitrate box above. 2048 Kbps is 2.05 Mbps. With your own bitrate the answer no longer depends on our estimate.</p><p class="mt-2">Have a disk already? Use the ' . $a('reverse-storage-calculator', 'reverse storage calculator') . ' to see how many days it holds.</p>'],
        ]];

    case 'reverse-storage-calculator':
        $rows = []; foreach ([2, 4, 8, 16] as $c) { $r = ["$c cameras"]; foreach ([1, 2, 4, 6] as $tb) $r[] = $days($tb * 930 / ($gb(1.5) * $c)) . ' days'; $rows[] = $r; }
        $rows4 = []; foreach ([2, 4, 8, 16] as $c) { $r = ["$c cameras"]; foreach ([1, 2, 4, 6] as $tb) $r[] = $days($tb * 930 / ($gb(2.5) * $c)) . ' days'; $rows4[] = $r; }
        return ['updated' => '2026-12-26', 'faq' => [], 'sections' => [
            ['Formula: days of recording from disk size', kt_lformula('Days = usable GB ÷ (bitrate in Mbps × 10.8 × cameras)') . '<p class="mt-2">A 1 TB disk shows about 930 GB in the recorder, so count 930 GB per TB. One Mbps uses 10.8 GB in 24 hours.</p>'],
            ['Worked example: 1 TB with four 2 MP cameras', '<p>Four cameras at 1.5 Mbps use 1.5 × 10.8 × 4 = 64.8 GB a day. 930 ÷ 64.8 = <b>about 14 days</b>. After that the recorder deletes the oldest day by itself and goes on.</p>'],
            ['Recording days with 2 MP cameras (H.265, 24 hours)', kt_ltable(['Set', '1 TB', '2 TB', '4 TB', '6 TB'], $rows)],
            ['Recording days with 4 MP cameras (H.265, 24 hours)', kt_ltable(['Set', '1 TB', '2 TB', '4 TB', '6 TB'], $rows4)],
        ]];

    case 'cctv-bandwidth-calculator':
        $rows = []; foreach ([4, 8, 16] as $c) $rows[] = ["$c cameras", round(1.5 * $c, 1) . ' Mbps', round(2.5 * $c, 1) . ' Mbps', round(0.5 * $c, 1) . ' Mbps'];
        return ['updated' => '2026-12-26', 'faq' => [], 'sections' => [
            ['Formula for CCTV upload speed', kt_lformula('Upload needed (Mbps) = bitrate per camera × cameras viewed together × viewers') . '<p class="mt-2">What counts is the <b>upload</b> speed at the place where the cameras are, not the download speed in the plan name. Keep about 30% spare for other use of the line.</p>'],
            ['Worked example: watching 4 cameras on a phone', '<p>In the phone app a four-camera grid normally uses the small sub-stream, about 0.5 Mbps per camera: 0.5 × 4 = <b>2 Mbps upload</b>. If you open one 2 MP camera in full quality it takes about 1.5 Mbps by itself. Two people opening the same four-camera grid need twice as much, 4 Mbps.</p>'],
            ['Upload speed for 4, 8 and 16 cameras', kt_ltable(['Cameras viewed together', 'Main stream, 2 MP H.265', 'Main stream, 4 MP H.265', 'Sub-stream (about 0.5 Mbps)'], $rows)],
            ['If the live view keeps buffering', '<ul class="list-disc ml-6 space-y-1"><li>Run the ' . $a('internet-speed-test', 'internet speed test') . ' at the camera site and look at the upload figure.</li><li>Set the mobile app to sub-stream for the grid and use the main stream only for one camera at a time.</li><li>Connect the recorder to the router with a cable instead of Wi-Fi.</li><li>Recording goes on during an internet cut, because the disk is inside the recorder.</li></ul>'],
        ]];

    case 'cctv-smps-power-supply-calculator':
        $next = fn(float $x) => $x <= 2 ? '2 A' : ($x <= 5 ? '5 A' : ($x <= 10 ? '10 A' : ($x <= 20 ? '20 A' : '30 A')));
        $rows = []; foreach ([4, 8, 16, 24] as $c) $rows[] = ["$c cameras", round($c * .3 * 1.3, 1) . ' A → <b>12 V ' . $next($c * .3 * 1.3) . '</b>', round($c * .5 * 1.3, 1) . ' A → <b>12 V ' . $next($c * .5 * 1.3) . '</b>'];
        return ['updated' => '2026-12-26', 'sections' => [
            ['Formula for SMPS size', kt_lformula('SMPS amperes = cameras × current per camera × 1.3') . '<p class="mt-2">Take the current with the infrared LEDs on, because at night a camera draws much more than in the day. The factor 1.3 is a 30% margin so the supply does not run hot at full load.</p>'],
            ['Worked example: 8 cameras', '<p>8 cameras × 0.5 A = 4 A. With 30% margin: 4 × 1.3 = <b>5.2 A</b>. A 5 A supply is just too small, so fit a <b>12 V 10 A SMPS</b>. It draws 4 × 12 = 48 W from the cameras at night.</p>'],
            ['SMPS size chart', kt_ltable(['Set', '0.3 A per camera', '0.5 A per camera'], $rows) . '<p class="mt-2 text-sm opacity-80">Read the real figure from the label or data sheet of your camera: a rating of 6 W at 12 V means 0.5 A.</p>'],
            ['Before you connect', '<ul class="list-disc ml-6 space-y-1"><li>Long cables lose voltage. Check the run with the ' . $a('cctv-12v-dc-voltage-drop-calculator', '12 V voltage drop calculator') . '; a bigger SMPS does not cure voltage drop.</li><li>Use a supply with a separate output and fuse for each camera, so one short circuit does not switch off the whole set.</li><li>IP cameras on a PoE switch do not need an SMPS; check the ' . $a('poe-calculator', 'PoE power budget') . ' instead.</li></ul>'],
        ], 'faq' => [['How many amp SMPS is needed for 8 CCTV cameras?', 'For 8 cameras that draw 0.5 A each at night, use a 12 V 10 A SMPS: 8 × 0.5 = 4 A, plus 30% margin is 5.2 A. If each camera draws only 0.3 A, the total with margin is about 3.1 A and a 12 V 5 A supply is enough.']]];

    case 'cctv-12v-dc-voltage-drop-calculator':
        $len = fn(float $mm, float $amp, float $rho) => floor(1.2 * $mm / (2 * $amp * $rho)) . ' m';
        $rows = []; foreach ([0.5, 0.75, 1.0, 1.5] as $mm) $rows[] = ["$mm sq mm", $len($mm, .3, .0175), $len($mm, .5, .0175), $len($mm, .5, .028)];
        return ['updated' => '2026-12-26', 'sections' => [
            ['Voltage drop formula', kt_lformula('Drop (V) = 2 × length (m) × current (A) × 0.0175 ÷ wire area (sq mm)') . '<p class="mt-2">The length counts twice because the current goes to the camera and comes back. 0.0175 is the resistivity of pure copper; for CCA (copper-clad aluminium) use about 0.028.</p>'],
            ['Worked example: 60 m of 3+1 cable', '<p>A camera that draws 0.5 A at the end of 60 m of cable with 0.5 sq mm copper cores: 2 × 60 × 0.5 × 0.0175 ÷ 0.5 = <b>2.1 V</b>. The camera gets 12 − 2.1 = 9.9 V. That is below 10.8 V, so the picture may shake or go black when the infrared LEDs switch on at night.</p>'],
            ['Maximum cable length for a 12 V camera', '<p>Longest one-way run that keeps the drop within 10% (1.2 V).</p>' . kt_ltable(['Core size', 'Copper, 0.3 A camera', 'Copper, 0.5 A camera', 'CCA, 0.5 A camera'], $rows)],
            ['What to do when the run is too long', '<ul class="list-disc ml-6 space-y-1"><li>Put the power supply near the camera and carry only video over the long distance.</li><li>Use thicker copper cores; double the area halves the drop.</li><li>Use IP cameras on PoE. PoE works at about 48 V, so the same cable loses far less, up to 100 m.</li><li>Do not simply raise the supply to 15 V for all cameras: the ones near the SMPS can be damaged.</li></ul>'],
        ], 'faq' => [['What is the maximum 12 V cable length for a CCTV camera?', 'With 0.5 sq mm copper cores it is about ' . $len(.5, .5, .0175) . ' for a camera that draws 0.5 A and about ' . $len(.5, .3, .0175) . ' for one that draws 0.3 A. This keeps the drop within 10%, so the camera still gets 10.8 V. CCA cable reaches only about two thirds of that.']]];

    case 'cctv-installation-labour-cost-calculator':
        return ['updated' => '2026-12-26', 'faq' => [], 'sections' => [
            ['How the labour bill is worked out', kt_lformula('Labour = cameras × fitting + metres × cabling + setup + height + travel, then GST') . '<p class="mt-2">Splitting the bill this way shows the customer what he pays for, and shows you which part takes the time. In most houses it is the cabling, not the cameras.</p>'],
            ['Worked example: 8 cameras with 150 m of cable', '<p>The rates here are only sample numbers to show the method. Put in your own.</p>' . kt_ltable(['Work', 'Calculation', 'Amount'], [['Camera fitting', '8 × ₹400', '₹3,200'], ['Cabling with conduit', '150 m × ₹12', '₹1,800'], ['DVR/NVR and mobile app setup', 'fixed', '₹800'], ['Travel', 'fixed', '₹300'], ['Before GST', '', '<b>₹6,100</b>'], ['GST 18%', '', '₹1,098'], ['Total', '₹7,198 ÷ 8 = ₹900 per camera', '<b>₹7,198</b>']])],
            ['What changes the rate', '<ul class="list-disc ml-6 space-y-1"><li><b>Hidden or open wiring.</b> Pulling cable through old conduit or cutting a wall takes far longer than clipping it along a wall.</li><li><b>Height.</b> Poles, warehouse roofs and the outside of tall buildings need a ladder or scaffolding and a second person.</li><li><b>Distance.</b> Long runs need joints, junction boxes and sometimes a second power supply.</li><li><b>Existing set.</b> Replacing cameras on good old cable costs much less than new work.</li></ul>'],
            ['Write it in the quotation', '<p>Mention whether cable and casing are included, how many metres are counted, and how many free visits come after fitting. The ' . $a('cctv-quotation', 'CCTV quotation maker') . ' has separate lines for material and labour.</p>'],
        ]];

    case 'pdf-compress':
        return ['updated' => '2026-12-26', 'faq' => [], 'sections' => [
            ['Compress a PDF to 100 KB, 200 KB or 500 KB', '<p>Many online forms refuse a file above a fixed size. Choose that size in the list. The tool saves the pages at several settings and keeps the <b>best quality that still fits</b>, so you do not have to guess a level and try again.</p>'],
            ['How many pages fit?', '<p>Pages that fit at the strongest setting. Measured with this tool on scanned A4 pages full of typed text:</p>' . kt_ltable(['Limit', 'Pages that fit'], [['100 KB', '1 page'], ['200 KB', 'about 3 pages'], ['500 KB', 'about 8 pages'], ['1 MB', 'about 17 pages']]) . '<p class="mt-2 text-sm opacity-80">Half-empty pages take less space, colour photos and coloured backgrounds more. If the pages do not fit, the tool says how many would.</p>'],
            ['What happens to the text', '<p>This tool turns each page into a JPEG picture. The page looks the same, but the text can no longer be selected, searched or read by a screen reader. That is fine for a scanned certificate. For a typed document that must stay searchable, keep the original, or save it again from Word or Google Docs with smaller pictures.</p>'],
            ['If the file is still too big', '<ul class="list-disc ml-6 space-y-1"><li>Upload only the pages that are asked for: ' . $a('pdf-split', 'split the PDF') . ' first.</li><li>Scan in black and white or grey at 150 DPI instead of colour at 300 DPI.</li><li>Crop dark borders and the table around the paper before making the PDF.</li></ul>'],
        ]];
    }
    return null;
}
