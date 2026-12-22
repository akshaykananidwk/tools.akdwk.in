<?php
/** KRISHNA TOOLS — computer, IT, network, web design, photo/video & print pack (batch 2, Dec 2026). */

// shared JS snippets (each kept on one line)
$sh = 'function sh(s){s=String(s).trim();var p=s.split("/");return p.length===2?(+p[0])/(+p[1]):+s;}';
$shf = 'function shf(t){if(!(t>0))return "—";return t<1?"1/"+Math.round(1/t)+" s":String(+t.toFixed(1))+" s";}';
$lum = 'function hx(h){h=String(h).trim().replace(/^#/,"");if(h.length===3)h=h.split("").map(function(c){return c+c;}).join("");if(!/^[0-9a-fA-F]{6}$/.test(h))return NaN;var c=[0,2,4].map(function(i){var x=parseInt(h.substr(i,2),16)/255;return x<=0.04045?x/12.92:Math.pow((x+0.055)/1.055,2.4);});return 0.2126*c[0]+0.7152*c[1]+0.0722*c[2];}function cr(a,b){a=hx(a);b=hx(b);if(isNaN(a)||isNaN(b))return NaN;return (Math.max(a,b)+0.05)/(Math.min(a,b)+0.05);}';
$du = 'function du(m){var s=Math.round(m*60),d=Math.floor(s/86400),h=Math.floor(s%86400/3600),mi=Math.floor(s%3600/60),se=s%60,o=[];if(d)o.push(d+" d");if(h)o.push(h+" h");if(mi)o.push(mi+" min");if(se||!o.length)o.push(se+" s");return o.join(" ");}';
$com = 'function cm(x){return String(x).replace(/\B(?=(\d{3})+(?!\d))/g,",");}';
$tc = 'function tc(n,f){n=Math.max(0,Math.round(n));var ff=n%f,s=Math.floor(n/f),p=function(x){return String(x).padStart(2,"0");};return p(Math.floor(s/3600))+":"+p(Math.floor(s/60)%60)+":"+p(s%60)+":"+p(ff);}';
$mac = 'var r=String(v.m).trim().replace(/[\s:.\-]/g,"");var ok=/^[0-9a-fA-F]{12}$/.test(r);var u=r.toUpperCase(),l=r.toLowerCase(),pr=function(x,sep){return x.match(/.{2}/g).join(sep);};';
$sensor = '{1:[36,24],2:[23.5,15.6],3:[22.3,14.9],4:[17.3,13],5:[13.2,8.8]}';
$paper = '{0:[841,1189,"A0"],1:[594,841,"A1"],2:[420,594,"A2"],3:[297,420,"A3"],4:[210,297,"A4"],5:[148,210,"A5"],6:[105,148,"A6"],7:[74,105,"A7"],10:[215.9,279.4,"Letter"],11:[215.9,355.6,"Legal"],12:[101.6,152.4,"4×6 in photo"],13:[127,177.8,"5×7 in photo"]}';

$t = [];

/* ================= storage, files & media sizes ================= */
$t[] = ['slug' => 'nas-storage-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'server',
  'en' => 'NAS Storage Calculator (How Much Capacity Do I Need?)',
  'de' => 'Estimate the usable NAS or server storage you need after a few years of data growth, with room for snapshots and free-space headroom.',
  'kw' => ['nas storage calculator', 'how much nas storage do i need', 'server storage requirement calculator', 'storage growth calculator', 'nas capacity planning', 'office server hard disk size calculator'],
  'in' => [
    ['k' => 'd', 'en' => 'Data you have today', 'v' => 4, 'u' => 'TB'],
    ['k' => 'g', 'en' => 'Yearly data growth', 'v' => 30, 'u' => '%'],
    ['k' => 'y', 'en' => 'Plan for', 'v' => 3, 'u' => 'years'],
    ['k' => 's', 'en' => 'Extra for snapshots / versions', 'v' => 10, 'u' => '%'],
    ['k' => 'r', 'en' => 'Keep free (headroom)', 'v' => 20, 'u' => '%'],
  ],
  'out' => [
    ['en' => 'Usable capacity needed', 'f' => 'v.r < 100 ? v.d * pow(1 + v.g / 100, v.y) * (1 + v.s / 100) / (1 - v.r / 100) : "—"', 'd' => 2, 'u' => 'TB', 'big' => 1],
    ['en' => 'Data after the plan period', 'f' => 'v.d * pow(1 + v.g / 100, v.y)', 'd' => 2, 'u' => 'TB'],
    ['en' => 'Including snapshots', 'f' => 'v.d * pow(1 + v.g / 100, v.y) * (1 + v.s / 100)', 'd' => 2, 'u' => 'TB'],
  ],
  'how_en' => 'Future data = today × (1 + growth)^years. Snapshots add their share, and the total is divided by (1 − free %) so the volume is not filled to the brim. This is usable space — add RAID overhead on top.',
  'faq' => [['Why keep 20% of a NAS free?', 'Most file systems slow down and fragment when nearly full, and copy-on-write systems such as ZFS and Btrfs need free space to work well, so planning 15–20% headroom is common practice.']],
  'tests' => [[['d' => 4, 'g' => 30, 'y' => 3, 's' => 10, 'r' => 20], [0 => 12.0835, 1 => 8.788]], [['d' => 2, 'g' => 20, 'y' => 5, 's' => 0, 'r' => 20], [0 => 6.2208, 1 => 4.97664]]],
];

$t[] = ['slug' => 'audio-file-size-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'music',
  'en' => 'Audio File Size Calculator (MP3 Bitrate to MB)',
  'de' => 'Find how many MB an MP3, AAC or podcast file will be from its bitrate (kbps) and length, plus the size of one hour of audio.',
  'kw' => ['audio file size calculator', 'mp3 file size calculator', 'mp3 size per minute', 'bitrate to file size audio', '320 kbps file size', 'podcast file size calculator'],
  'in' => [
    ['k' => 'b', 'en' => 'Bitrate', 'v' => 320, 'u' => 'kbps'],
    ['k' => 'm', 'en' => 'Length — minutes', 'v' => 4, 'u' => 'min'],
    ['k' => 's', 'en' => 'Length — seconds', 'v' => 0, 'u' => 's'],
  ],
  'out' => [
    ['en' => 'File size', 'f' => 'v.b * 1000 * (v.m * 60 + v.s) / 8 / 1e6', 'd' => 2, 'u' => 'MB', 'big' => 1],
    ['en' => 'File size (binary MiB, as Windows shows)', 'f' => 'v.b * 1000 * (v.m * 60 + v.s) / 8 / 1048576', 'd' => 2, 'u' => 'MiB'],
    ['en' => 'Size of one hour at this bitrate', 'f' => 'v.b * 1000 * 3600 / 8 / 1e6', 'd' => 1, 'u' => 'MB'],
  ],
  'how_en' => 'Size in bytes = bitrate (bits per second) × seconds ÷ 8. 1 MB = 1,000,000 bytes; Windows divides by 1,048,576 (MiB), so its number looks smaller.',
  'faq' => [['How big is a 4-minute song at 320 kbps?', '320,000 × 240 s ÷ 8 = 9.6 MB (about 9.16 MiB). At 128 kbps the same song is about 3.84 MB.']],
  'tests' => [[['b' => 320, 'm' => 4, 's' => 0], [0 => 9.6, 1 => 9.155, 2 => 144]], [['b' => 128, 'm' => 60, 's' => 0], [0 => 57.6]], [['b' => 128, 'm' => 3, 's' => 30], [0 => 3.36]]],
];

$t[] = ['slug' => 'wav-audio-bitrate-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'mic',
  'en' => 'WAV / PCM Audio Bitrate & File Size Calculator',
  'de' => 'Work out the bitrate and file size of uncompressed WAV or PCM audio from sample rate, bit depth, channels and recording length.',
  'kw' => ['wav file size calculator', 'pcm bitrate calculator', 'audio bitrate calculator sample rate bit depth', 'wav size per minute', '44.1 khz 16 bit bitrate', 'uncompressed audio size calculator'],
  'in' => [
    ['k' => 'sr', 'en' => 'Sample rate', 'v' => 44100, 'opts' => [[44100, '44.1 kHz (CD)'], [48000, '48 kHz (video)'], [96000, '96 kHz'], [192000, '192 kHz']]],
    ['k' => 'bd', 'en' => 'Bit depth', 'v' => 16, 'opts' => [[16, '16-bit'], [24, '24-bit'], [32, '32-bit']]],
    ['k' => 'ch', 'en' => 'Channels', 'v' => 2, 'opts' => [[1, 'Mono'], [2, 'Stereo'], [6, '5.1 surround']]],
    ['k' => 'm', 'en' => 'Recording length', 'v' => 1, 'u' => 'min'],
  ],
  'out' => [
    ['en' => 'Bitrate', 'f' => 'v.sr * v.bd * v.ch / 1000', 'd' => 1, 'u' => 'kbps', 'big' => 1],
    ['en' => 'Size per minute', 'f' => 'v.sr * v.bd * v.ch * 60 / 8 / 1e6', 'd' => 3, 'u' => 'MB'],
    ['en' => 'Total file size', 'f' => 'v.sr * v.bd * v.ch * v.m * 60 / 8 / 1e6', 'd' => 2, 'u' => 'MB'],
  ],
  'how_en' => 'PCM bitrate = sample rate × bit depth × channels. File size = bitrate × seconds ÷ 8 bytes (the small WAV header is ignored).',
  'faq' => [['What is the bitrate of CD audio?', '44,100 samples × 16 bits × 2 channels = 1,411.2 kbps, which is about 10.58 MB per minute of stereo audio.']],
  'tests' => [[['sr' => 44100, 'bd' => 16, 'ch' => 2, 'm' => 1], [0 => 1411.2, 1 => 10.584, 2 => 10.584]], [['sr' => 48000, 'bd' => 24, 'ch' => 2, 'm' => 10], [0 => 2304, 2 => 172.8]]],
];

$t[] = ['slug' => 'video-bitrate-for-target-file-size', 'cat' => 'media', 'type' => 'calc', 'icon' => 'film',
  'en' => 'Video Bitrate Calculator for a Target File Size',
  'de' => 'Find the video bitrate to set in your encoder so a clip fits a size limit (like 25 MB or 100 MB) for its length, after leaving room for audio.',
  'kw' => ['video bitrate calculator', 'bitrate for file size', 'target file size bitrate calculator', 'compress video to 25mb bitrate', 'handbrake bitrate calculator', 'video size to bitrate'],
  'in' => [
    ['k' => 'size', 'en' => 'Target file size', 'v' => 25, 'u' => 'MB'],
    ['k' => 'm', 'en' => 'Video length — minutes', 'v' => 2, 'u' => 'min'],
    ['k' => 's', 'en' => 'Video length — seconds', 'v' => 0, 'u' => 's'],
    ['k' => 'a', 'en' => 'Audio bitrate', 'v' => 128, 'u' => 'kbps'],
  ],
  'out' => [
    ['en' => 'Video bitrate to set', 'f' => '(v.m * 60 + v.s) > 0 ? max(0, v.size * 8000 / (v.m * 60 + v.s) - v.a) : "—"', 'd' => 0, 'u' => 'kbps', 'big' => 1],
    ['en' => 'Total bitrate (video + audio)', 'f' => '(v.m * 60 + v.s) > 0 ? v.size * 8000 / (v.m * 60 + v.s) : "—"', 'd' => 0, 'u' => 'kbps'],
    ['en' => 'Video bitrate in Mbps', 'f' => '(v.m * 60 + v.s) > 0 ? max(0, v.size * 8000 / (v.m * 60 + v.s) - v.a) / 1000 : "—"', 'd' => 2, 'u' => 'Mbps'],
  ],
  'how_en' => 'Total kbps = size (MB) × 8,000 ÷ seconds. Subtract the audio bitrate to get the video bitrate. Aim 3–5% lower, because the container adds a little overhead.',
  'faq' => [['What bitrate makes a 2-minute video fit in 25 MB?', '25 × 8,000 ÷ 120 s ≈ 1,667 kbps in total; with 128 kbps audio, set the video to about 1,500 kbps to stay safely under the limit.']],
  'tests' => [[['size' => 25, 'm' => 2, 's' => 0, 'a' => 128], [0 => 1538.67, 1 => 1666.67]], [['size' => 100, 'm' => 10, 's' => 0, 'a' => 160], [0 => 1173.33, 2 => 1.17333]]],
];

$t[] = ['slug' => 'image-file-size-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'file-image',
  'en' => 'Image File Size Calculator (Resolution & Bit Depth)',
  'de' => 'Calculate the uncompressed size of a photo or scan in MB from its pixel width, height and colour depth, plus its megapixels.',
  'kw' => ['image file size calculator', 'image size calculator mb', 'uncompressed image size', 'bit depth file size calculator', 'scan file size calculator', 'how big is a raw image'],
  'in' => [
    ['k' => 'w', 'en' => 'Width', 'v' => 6000, 'u' => 'px'],
    ['k' => 'h', 'en' => 'Height', 'v' => 4000, 'u' => 'px'],
    ['k' => 'bpp', 'en' => 'Colour depth', 'v' => 24, 'opts' => [[1, '1-bit black & white'], [8, '8-bit grayscale'], [24, '24-bit RGB (8 bits per channel)'], [32, '32-bit RGBA / CMYK'], [48, '48-bit RGB (16 bits per channel)']]],
  ],
  'out' => [
    ['en' => 'Uncompressed size', 'f' => 'v.w * v.h * v.bpp / 8 / 1e6', 'd' => 2, 'u' => 'MB', 'big' => 1],
    ['en' => 'In binary MiB', 'f' => 'v.w * v.h * v.bpp / 8 / 1048576', 'd' => 2, 'u' => 'MiB'],
    ['en' => 'Megapixels', 'f' => 'v.w * v.h / 1e6', 'd' => 2, 'u' => 'MP'],
  ],
  'how_en' => 'Bytes = width × height × bits per pixel ÷ 8. This is the raw bitmap (TIFF/BMP without compression); JPEG and PNG files are usually much smaller.',
  'faq' => [['Why is my JPEG smaller than this?', 'JPEG compresses the pixels, typically to a tenth or less of the raw size. A 24 MP RGB image is 72 MB uncompressed but often only 6–12 MB as a JPEG.']],
  'tests' => [[['w' => 6000, 'h' => 4000, 'bpp' => 24], [0 => 72, 1 => 68.66, 2 => 24]], [['w' => 1920, 'h' => 1080, 'bpp' => 32], [0 => 8.2944]], [['w' => 2550, 'h' => 3300, 'bpp' => 1], [0 => 1.0519]]],
];

$t[] = ['slug' => 'megapixels-to-print-size-calculator', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'camera',
  'en' => 'Megapixels to Print Size Calculator (MP to Inches)',
  'de' => 'Find the pixel dimensions of a camera megapixel count and how large it prints at 300 DPI or any DPI, in inches and cm.',
  'kw' => ['megapixels to print size', 'megapixel calculator', 'how big can i print 12mp', 'mp to inches', 'megapixels print size chart', 'camera megapixel print size calculator'],
  'in' => [
    ['k' => 'mp', 'en' => 'Camera resolution', 'v' => 24, 'u' => 'MP'],
    ['k' => 'ar', 'en' => 'Aspect ratio', 'v' => 1, 'opts' => [[1, '3:2 (DSLR / mirrorless)'], [2, '4:3 (phone / compact)'], [3, '16:9'], [4, '1:1 square']]],
    ['k' => 'dpi', 'en' => 'Print resolution', 'v' => 300, 'u' => 'DPI'],
  ],
  'out' => [
    ['en' => 'Print width', 'f' => '(function(){var A={1:[3,2],2:[4,3],3:[16,9],4:[1,1]}[v.ar];var w=sqrt(v.mp*1e6*A[0]/A[1]);return v.dpi>0?w/v.dpi:"—";})()', 'd' => 2, 'u' => 'in', 'big' => 1],
    ['en' => 'Print height', 'f' => '(function(){var A={1:[3,2],2:[4,3],3:[16,9],4:[1,1]}[v.ar];var h=sqrt(v.mp*1e6*A[1]/A[0]);return v.dpi>0?h/v.dpi:"—";})()', 'd' => 2, 'u' => 'in'],
    ['en' => 'Print size in cm', 'f' => '(function(){var A={1:[3,2],2:[4,3],3:[16,9],4:[1,1]}[v.ar];var w=sqrt(v.mp*1e6*A[0]/A[1]),h=sqrt(v.mp*1e6*A[1]/A[0]);return v.dpi>0?round(w/v.dpi*2.54,1)+" × "+round(h/v.dpi*2.54,1)+" cm":"—";})()'],
    ['en' => 'Approx. pixel dimensions', 'f' => '(function(){var A={1:[3,2],2:[4,3],3:[16,9],4:[1,1]}[v.ar];return Math.round(sqrt(v.mp*1e6*A[0]/A[1]))+" × "+Math.round(sqrt(v.mp*1e6*A[1]/A[0]))+" px";})()'],
  ],
  'how_en' => 'Width in pixels = √(MP × 1,000,000 × W/H) and height = √(MP × 1,000,000 × H/W). Print inches = pixels ÷ DPI; × 2.54 for cm.',
  'faq' => [['How big can I print a 12 MP photo?', 'A 12 MP 4:3 photo is about 4000 × 3000 px, so it prints 13.3 × 10 inches at 300 DPI, or about twice that size at 150 DPI for a poster seen from further away.']],
  'tests' => [[['mp' => 24, 'ar' => 1, 'dpi' => 300], [0 => 20, 1 => 13.333, 2 => '50.8 × 33.9 cm', 3 => '6000 × 4000']], [['mp' => 12, 'ar' => 2, 'dpi' => 300], [0 => 13.333, 1 => 10, 3 => '4000 × 3000']]],
];

$t[] = ['slug' => 'print-size-to-pixels-calculator', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'ruler',
  'en' => 'Print Size to Pixels Calculator (Inch, cm, mm, Feet at DPI)',
  'de' => 'Find the pixel width and height a design needs for any print size in inches, cm, mm or feet at the DPI you choose — for photos, posters and banners.',
  'kw' => ['print size to pixels', 'inches to pixels at 300 dpi', 'cm to pixels calculator', 'feet to pixels for banner', 'mm to pixels 300 dpi', 'poster size in pixels'],
  'in' => [
    ['k' => 'w', 'en' => 'Print width', 'v' => 8],
    ['k' => 'h', 'en' => 'Print height', 'v' => 10],
    ['k' => 'un', 'en' => 'Unit', 'v' => 1, 'opts' => [[1, 'Inches'], [0.3937007874, 'Centimetres'], [0.03937007874, 'Millimetres'], [12, 'Feet']]],
    ['k' => 'dpi', 'en' => 'Resolution', 'v' => 300, 'u' => 'DPI'],
  ],
  'out' => [
    ['en' => 'Pixel size needed', 'f' => 'Math.round(v.w * v.un * v.dpi) + " × " + Math.round(v.h * v.un * v.dpi) + " px"', 'big' => 1],
    ['en' => 'Width in pixels', 'f' => 'Math.round(v.w * v.un * v.dpi)', 'fmt' => 'int', 'u' => 'px'],
    ['en' => 'Height in pixels', 'f' => 'Math.round(v.h * v.un * v.dpi)', 'fmt' => 'int', 'u' => 'px'],
    ['en' => 'Megapixels', 'f' => 'Math.round(v.w * v.un * v.dpi) * Math.round(v.h * v.un * v.dpi) / 1e6', 'd' => 1, 'u' => 'MP'],
  ],
  'how_en' => 'Pixels = size in inches × DPI. Centimetres are divided by 2.54, millimetres by 25.4, and feet multiplied by 12 to get inches first.',
  'faq' => [['What DPI should a big flex banner be?', 'Large banners are seen from far away, so 72–100 DPI at full size is usually enough; a 6 × 3 ft banner at 72 DPI is 5184 × 2592 px. Use 300 DPI for photos and small prints held in hand.']],
  'tests' => [[['w' => 8, 'h' => 10, 'un' => 1, 'dpi' => 300], [1 => 2400, 2 => 3000, 3 => 7.2, 0 => '2400 × 3000']], [['w' => 210, 'h' => 297, 'un' => 0.03937007874, 'dpi' => 300], [1 => 2480, 2 => 3508]], [['w' => 6, 'h' => 3, 'un' => 12, 'dpi' => 72], [1 => 5184, 2 => 2592]]],
];

$t[] = ['slug' => 'paper-size-in-pixels-calculator', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'file',
  'en' => 'Paper Size in Pixels (A4, A3, Letter) at Any DPI',
  'de' => 'Get the exact size of A0 to A7, Letter, Legal and photo paper in mm, inches and pixels at 72, 150, 300 or any DPI — ready for Photoshop or Canva.',
  'kw' => ['a4 size in pixels', 'a4 size in pixels 300 dpi', 'a3 size in pixels', 'paper size in pixels', 'letter size in pixels', 'a4 size in inches'],
  'in' => [
    ['k' => 'p', 'en' => 'Paper size', 'v' => 4, 'opts' => [[0, 'A0'], [1, 'A1'], [2, 'A2'], [3, 'A3'], [4, 'A4'], [5, 'A5'], [6, 'A6'], [7, 'A7'], [10, 'US Letter'], [11, 'US Legal'], [12, '4×6 in photo (4R)'], [13, '5×7 in photo (5R)']]],
    ['k' => 'dpi', 'en' => 'Resolution', 'v' => 300, 'u' => 'DPI'],
  ],
  'out' => [
    ['en' => 'Size in pixels (portrait)', 'f' => '(function(){var P=' . $paper . '[v.p];return Math.round(P[0]/25.4*v.dpi)+" × "+Math.round(P[1]/25.4*v.dpi)+" px";})()', 'big' => 1],
    ['en' => 'Size in mm', 'f' => '(function(){var P=' . $paper . '[v.p];return P[0]+" × "+P[1]+" mm";})()'],
    ['en' => 'Size in inches', 'f' => '(function(){var P=' . $paper . '[v.p];return round(P[0]/25.4,2)+" × "+round(P[1]/25.4,2)+" in";})()'],
    ['en' => 'Megapixels at this DPI', 'f' => '(function(){var P=' . $paper . '[v.p];return Math.round(P[0]/25.4*v.dpi)*Math.round(P[1]/25.4*v.dpi)/1e6;})()', 'd' => 1, 'u' => 'MP'],
  ],
  'how_en' => 'ISO A sizes are fixed in millimetres (A4 = 210 × 297 mm, each size half of the one before). Pixels = mm ÷ 25.4 × DPI, rounded to whole pixels.',
  'faq' => [['What is A4 size in pixels at 300 DPI?', '2480 × 3508 pixels. At 150 DPI it is 1240 × 1754 px and at 72 DPI 595 × 842 px.']],
  'tests' => [[['p' => 4, 'dpi' => 300], [0 => '2480 × 3508', 1 => '210 × 297 mm', 2 => '8.27 × 11.69 in']], [['p' => 3, 'dpi' => 300], [0 => '3508 × 4961']], [['p' => 10, 'dpi' => 150], [0 => '1275 × 1650', 2 => '8.5 × 11 in']], [['p' => 4, 'dpi' => 72], [0 => '595 × 842']]],
];

/* ================= web design ================= */
$t[] = ['slug' => 'px-to-rem-converter', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'type',
  'en' => 'PX to REM Converter (and REM to PX) for CSS',
  'de' => 'Convert pixels to rem or em units and rem back to pixels for CSS, using a 16 px root font size or your own base size.',
  'kw' => ['px to rem', 'px to rem converter', 'rem to px', 'px to em converter', 'rem calculator css', 'convert pixels to rem'],
  'in' => [
    ['k' => 'px', 'en' => 'Pixels to convert', 'v' => 24, 'u' => 'px'],
    ['k' => 'rem', 'en' => 'REM to convert', 'v' => 1.5, 'u' => 'rem'],
    ['k' => 'base', 'en' => 'Root font size', 'v' => 16, 'u' => 'px'],
  ],
  'out' => [
    ['en' => 'Pixels in rem / em', 'f' => 'v.base > 0 ? v.px / v.base : "—"', 'd' => 4, 'u' => 'rem', 'big' => 1],
    ['en' => 'REM in pixels', 'f' => 'v.rem * v.base', 'd' => 2, 'u' => 'px'],
    ['en' => 'As a percentage of base', 'f' => 'v.base > 0 ? v.px / v.base * 100 : "—"', 'd' => 2, 'u' => '%'],
  ],
  'how_en' => 'rem = px ÷ root font size, and px = rem × root font size. Browsers use 16 px as the default root size. em works the same but relative to the parent element font size.',
  'faq' => [['How many pixels is 1rem?', '16 px by default. If you set html { font-size: 62.5% }, 1rem becomes 10 px, so 24 px = 2.4rem.']],
  'tests' => [[['px' => 24, 'rem' => 1.5, 'base' => 16], [0 => 1.5, 1 => 24, 2 => 150]], [['px' => 14, 'rem' => 2.5, 'base' => 10], [0 => 1.4, 1 => 25]]],
];

$t[] = ['slug' => 'px-to-pt-converter', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'text',
  'en' => 'PX to PT Converter (Pixels, Points, Inches & mm)',
  'de' => 'Convert font sizes between pixels and points, and pixels to inches and millimetres, at the standard 96 DPI CSS screen resolution or any DPI.',
  'kw' => ['px to pt', 'pt to px', 'pixels to points converter', 'font size px to pt', '12pt in px', 'pixels to mm converter'],
  'in' => [
    ['k' => 'px', 'en' => 'Pixels', 'v' => 16, 'u' => 'px'],
    ['k' => 'pt', 'en' => 'Points to convert', 'v' => 12, 'u' => 'pt'],
    ['k' => 'dpi', 'en' => 'Screen resolution', 'v' => 96, 'u' => 'DPI'],
  ],
  'out' => [
    ['en' => 'Pixels in points', 'f' => 'v.dpi > 0 ? v.px * 72 / v.dpi : "—"', 'd' => 2, 'u' => 'pt', 'big' => 1],
    ['en' => 'Points in pixels', 'f' => 'v.pt * v.dpi / 72', 'd' => 2, 'u' => 'px'],
    ['en' => 'Pixels in inches', 'f' => 'v.dpi > 0 ? v.px / v.dpi : "—"', 'd' => 4, 'u' => 'in'],
    ['en' => 'Pixels in millimetres', 'f' => 'v.dpi > 0 ? v.px / v.dpi * 25.4 : "—"', 'd' => 2, 'u' => 'mm'],
  ],
  'how_en' => 'A point is 1/72 inch. At 96 DPI (the CSS reference), pt = px × 72 ÷ 96 = px × 0.75, and px = pt × 96 ÷ 72.',
  'faq' => [['What is 12pt in pixels?', '16 px at 96 DPI. This is why Word 12pt text and a 16px web font look about the same size.']],
  'tests' => [[['px' => 16, 'pt' => 12, 'dpi' => 96], [0 => 12, 1 => 16, 2 => 0.1667, 3 => 4.2333]], [['px' => 96, 'pt' => 72, 'dpi' => 96], [0 => 72, 1 => 96, 2 => 1, 3 => 25.4]]],
];

$t[] = ['slug' => 'vw-to-px-converter', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'monitor-smartphone',
  'en' => 'VW to PX Converter (Viewport Units vw & vh)',
  'de' => 'Convert CSS viewport units vw and vh to pixels for a given screen size, and pixels back to vw — for responsive layouts.',
  'kw' => ['vw to px', 'px to vw', 'vw calculator', 'viewport width to pixels', 'vh to px converter', 'css viewport units calculator'],
  'in' => [
    ['k' => 'vw', 'en' => 'Viewport width (screen)', 'v' => 1440, 'u' => 'px'],
    ['k' => 'vh', 'en' => 'Viewport height (screen)', 'v' => 900, 'u' => 'px'],
    ['k' => 'a', 'en' => 'Value in vw', 'v' => 5, 'u' => 'vw'],
    ['k' => 'px', 'en' => 'Pixels to convert to vw', 'v' => 24, 'u' => 'px'],
    ['k' => 'b', 'en' => 'Value in vh', 'v' => 10, 'u' => 'vh'],
  ],
  'out' => [
    ['en' => 'vw in pixels', 'f' => 'v.a * v.vw / 100', 'd' => 2, 'u' => 'px', 'big' => 1],
    ['en' => 'Pixels in vw', 'f' => 'v.vw > 0 ? v.px / v.vw * 100 : "—"', 'd' => 4, 'u' => 'vw'],
    ['en' => 'vh in pixels', 'f' => 'v.b * v.vh / 100', 'd' => 2, 'u' => 'px'],
  ],
  'how_en' => '1vw is 1% of the viewport width and 1vh is 1% of the viewport height. px = vw × width ÷ 100, and vw = px ÷ width × 100.',
  'faq' => [['Does 100vw include the scrollbar?', 'Yes. On desktop browsers with a visible scrollbar, 100vw is slightly wider than the visible page, which can cause a horizontal scroll; use 100% for full-width blocks.']],
  'tests' => [[['vw' => 1440, 'vh' => 900, 'a' => 5, 'px' => 24, 'b' => 10], [0 => 72, 1 => 1.6667, 2 => 90]], [['vw' => 375, 'vh' => 812, 'a' => 100, 'px' => 375, 'b' => 50], [0 => 375, 1 => 100, 2 => 406]]],
];

$t[] = ['slug' => 'css-clamp-generator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'code',
  'en' => 'CSS clamp() Generator for Fluid Font Size',
  'de' => 'Generate a ready-to-paste CSS clamp() value that scales a font size smoothly between a minimum and maximum screen width.',
  'kw' => ['css clamp generator', 'clamp font size calculator', 'fluid typography calculator', 'responsive font size css', 'clamp calculator css', 'fluid type scale clamp'],
  'in' => [
    ['k' => 'minf', 'en' => 'Font size on small screens', 'v' => 16, 'u' => 'px'],
    ['k' => 'maxf', 'en' => 'Font size on large screens', 'v' => 24, 'u' => 'px'],
    ['k' => 'minw', 'en' => 'Small screen width', 'v' => 320, 'u' => 'px'],
    ['k' => 'maxw', 'en' => 'Large screen width', 'v' => 1280, 'u' => 'px'],
    ['k' => 'root', 'en' => 'Root font size', 'v' => 16, 'u' => 'px'],
  ],
  'out' => [
    ['en' => 'CSS value', 'f' => '(function(){if(v.maxw===v.minw||!(v.root>0))return "Screen widths must differ";var f=function(x){return String(+x.toFixed(4));};var s=(v.maxf-v.minf)/(v.maxw-v.minw),b=v.minf-s*v.minw;var mid=b<0?f(s*100)+"vw - "+f(-b/v.root)+"rem":f(b/v.root)+"rem + "+f(s*100)+"vw";return "clamp("+f(Math.min(v.minf,v.maxf)/v.root)+"rem, "+mid+", "+f(Math.max(v.minf,v.maxf)/v.root)+"rem)";})()', 'big' => 1],
    ['en' => 'Slope (px per px of width)', 'f' => 'v.maxw !== v.minw ? (v.maxf - v.minf) / (v.maxw - v.minw) : "—"', 'd' => 5],
    ['en' => 'Font size at 768 px width', 'f' => 'v.maxw !== v.minw ? min(max(v.minf, v.maxf), max(min(v.minf, v.maxf), v.minf + (v.maxf - v.minf) / (v.maxw - v.minw) * (768 - v.minw))) : "—"', 'd' => 2, 'u' => 'px'],
  ],
  'how_en' => 'Slope = (max size − min size) ÷ (max width − min width). Preferred value = (min size − slope × min width) in rem + slope × 100 vw, clamped between the two sizes.',
  'faq' => [['Why use rem in clamp() instead of px?', 'A rem part lets the text still grow when a visitor raises the browser font size, which helps accessibility; the vw part alone would ignore their setting.']],
  'tests' => [[['minf' => 16, 'maxf' => 24, 'minw' => 320, 'maxw' => 1280, 'root' => 16], [0 => 'clamp(1rem, 0.8333rem + 0.8333vw, 1.5rem)', 1 => 0.0083333, 2 => 19.7333]], [['minf' => 32, 'maxf' => 48, 'minw' => 375, 'maxw' => 1440, 'root' => 16], [0 => 'clamp(2rem, 1.6479rem + 1.5023vw, 3rem)']]],
];

$t[] = ['slug' => 'color-contrast-checker', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'palette',
  'en' => 'Color Contrast Checker (WCAG Contrast Ratio AA / AAA)',
  'de' => 'Enter text and background colours as hex codes to get the WCAG contrast ratio and see if they pass AA and AAA for normal and large text.',
  'kw' => ['color contrast checker', 'contrast ratio calculator', 'wcag contrast checker', 'hex color contrast', 'accessibility color checker', 'text background contrast checker'],
  'in' => [
    ['k' => 'a', 'en' => 'Text colour (hex)', 'v' => '#777777', 't' => 'text'],
    ['k' => 'b', 'en' => 'Background colour (hex)', 'v' => '#ffffff', 't' => 'text'],
  ],
  'out' => [
    ['en' => 'Contrast ratio', 'f' => '(function(){' . $lum . 'var r=cr(v.a,v.b);return isNaN(r)?"Enter hex colours like #1a73e8":r;})()', 'd' => 2, 'u' => ': 1', 'big' => 1],
    ['en' => 'AA — normal text (needs 4.5)', 'f' => '(function(){' . $lum . 'var r=cr(v.a,v.b);return isNaN(r)?"—":(r>=4.5?"Pass":"Fail");})()'],
    ['en' => 'AA — large text 18pt+/14pt bold (needs 3)', 'f' => '(function(){' . $lum . 'var r=cr(v.a,v.b);return isNaN(r)?"—":(r>=3?"Pass":"Fail");})()'],
    ['en' => 'AAA — normal text (needs 7)', 'f' => '(function(){' . $lum . 'var r=cr(v.a,v.b);return isNaN(r)?"—":(r>=7?"Pass":"Fail");})()'],
    ['en' => 'AAA — large text (needs 4.5)', 'f' => '(function(){' . $lum . 'var r=cr(v.a,v.b);return isNaN(r)?"—":(r>=4.5?"Pass":"Fail");})()'],
  ],
  'how_en' => 'Each colour is turned into relative luminance L (sRGB channels linearised, then 0.2126 R + 0.7152 G + 0.0722 B). Ratio = (L lighter + 0.05) ÷ (L darker + 0.05), from 1:1 to 21:1.',
  'faq' => [['Does #777777 grey on white pass WCAG AA?', 'No — it is about 4.48:1, just under the 4.5:1 needed for normal text. #767676 is the lightest grey that passes on white.']],
  'tests' => [[['a' => '#000000', 'b' => '#ffffff'], [0 => 21, 1 => 'Pass', 3 => 'Pass']], [['a' => '#777777', 'b' => '#ffffff'], [0 => 4.48, 1 => 'Fail', 2 => 'Pass', 4 => 'Fail']], [['a' => 'f00', 'b' => 'fff'], [0 => 4.0, 1 => 'Fail', 2 => 'Pass']]],
];

$t[] = ['slug' => 'golden-ratio-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'ratio',
  'en' => 'Golden Ratio Calculator (1.618) for Design & Layout',
  'de' => 'Find the golden-ratio partner of any length, or split a width into golden sections — for layouts, logos, font sizes and photo composition.',
  'kw' => ['golden ratio calculator', '1.618 calculator', 'golden ratio layout', 'golden section calculator', 'phi ratio calculator', 'golden ratio for web design'],
  'in' => [['k' => 'a', 'en' => 'Length or size', 'v' => 100]],
  'out' => [
    ['en' => 'Longer side (× 1.618)', 'f' => 'v.a * (1 + sqrt(5)) / 2', 'd' => 3, 'big' => 1],
    ['en' => 'Shorter side (÷ 1.618)', 'f' => 'v.a / ((1 + sqrt(5)) / 2)', 'd' => 3],
    ['en' => 'Split this length — larger part', 'f' => 'v.a / ((1 + sqrt(5)) / 2)', 'd' => 3],
    ['en' => 'Split this length — smaller part', 'f' => 'v.a - v.a / ((1 + sqrt(5)) / 2)', 'd' => 3],
  ],
  'how_en' => 'φ = (1 + √5) ÷ 2 ≈ 1.6180. Longer = a × φ and shorter = a ÷ φ. Splitting a length gives a ÷ φ (61.8%) and the rest (38.2%).',
  'faq' => [['How do I use the golden ratio for a website layout?', 'For a 1200 px wide page, a main column of about 742 px (1200 ÷ 1.618) and a sidebar of about 458 px gives a golden split.']],
  'tests' => [[['a' => 100], [0 => 161.803, 1 => 61.803, 2 => 61.803, 3 => 38.197]], [['a' => 1200], [2 => 741.64]]],
];

$t[] = ['slug' => 'css-grid-column-width-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'columns-3',
  'en' => 'Grid Column Width Calculator (12-Column Layout & Gutters)',
  'de' => 'Work out the width of each column and of any span in a 12-column (or any) grid from the container width and gutter size.',
  'kw' => ['grid column width calculator', '12 column grid calculator', 'grid gutter calculator', 'css grid calculator', 'layout grid calculator', 'column width formula'],
  'in' => [
    ['k' => 'c', 'en' => 'Container width', 'v' => 1200, 'u' => 'px'],
    ['k' => 'n', 'en' => 'Number of columns', 'v' => 12],
    ['k' => 'g', 'en' => 'Gutter (gap) width', 'v' => 24, 'u' => 'px'],
    ['k' => 's', 'en' => 'Columns to span', 'v' => 4],
  ],
  'out' => [
    ['en' => 'Single column width', 'f' => 'v.n > 0 ? (v.c - (v.n - 1) * v.g) / v.n : "—"', 'd' => 2, 'u' => 'px', 'big' => 1],
    ['en' => 'Width of the span', 'f' => 'v.n > 0 ? v.s * (v.c - (v.n - 1) * v.g) / v.n + (v.s - 1) * v.g : "—"', 'd' => 2, 'u' => 'px'],
    ['en' => 'Column as % of container', 'f' => 'v.n > 0 && v.c > 0 ? (v.c - (v.n - 1) * v.g) / v.n / v.c * 100 : "—"', 'd' => 4, 'u' => '%'],
    ['en' => 'Gutter as % of container', 'f' => 'v.c > 0 ? v.g / v.c * 100 : "—"', 'd' => 4, 'u' => '%'],
  ],
  'how_en' => 'Column = (container − (columns − 1) × gutter) ÷ columns. A span of s columns = s × column + (s − 1) × gutter.',
  'faq' => [['What is the column width of a 1200 px 12-column grid with 24 px gutters?', '(1200 − 11 × 24) ÷ 12 = 78 px; a 4-column card spans 4 × 78 + 3 × 24 = 384 px.']],
  'tests' => [[['c' => 1200, 'n' => 12, 'g' => 24, 's' => 4], [0 => 78, 1 => 384, 2 => 6.5, 3 => 2]], [['c' => 960, 'n' => 12, 'g' => 20, 's' => 12], [0 => 61.6667, 1 => 960]]],
];

$t[] = ['slug' => 'type-scale-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'case-sensitive',
  'en' => 'Type Scale Calculator (Modular Font Sizes h1–h6)',
  'de' => 'Build a modular type scale from a base font size and ratio (major third, perfect fourth, golden ratio) to get harmonious sizes for headings h1 to h6.',
  'kw' => ['type scale calculator', 'modular scale calculator', 'font size scale generator', 'typography scale', 'heading font sizes h1 h6', 'major third type scale'],
  'in' => [
    ['k' => 'b', 'en' => 'Base (body) font size', 'v' => 16, 'u' => 'px'],
    ['k' => 'r', 'en' => 'Scale ratio', 'v' => 1.25, 'opts' => [[1.067, '1.067 Minor second'], [1.125, '1.125 Major second'], [1.2, '1.2 Minor third'], [1.25, '1.25 Major third'], [1.333, '1.333 Perfect fourth'], [1.414, '1.414 Augmented fourth'], [1.5, '1.5 Perfect fifth'], [1.618, '1.618 Golden ratio']]],
  ],
  'out' => [
    ['en' => 'h1 size (base × ratio^5)', 'f' => 'v.b * pow(v.r, 5)', 'd' => 2, 'u' => 'px', 'big' => 1],
    ['en' => 'Full scale', 'f' => '["h1",5,"h2",4,"h3",3,"h4",2,"h5",1,"body",0,"small",-1,"x-small",-2].reduce(function(a,x,i,arr){if(i%2)return a;a.push(arr[i]+" "+(+(v.b*Math.pow(v.r,arr[i+1])).toFixed(2))+"px");return a;},[]).join(" · ")'],
    ['en' => 'h2 size', 'f' => 'v.b * pow(v.r, 4)', 'd' => 2, 'u' => 'px'],
    ['en' => 'h3 size', 'f' => 'v.b * pow(v.r, 3)', 'd' => 2, 'u' => 'px'],
  ],
  'how_en' => 'Each step multiplies the previous size by the ratio: size(n) = base × ratio^n. Headings use positive steps and small text uses negative steps.',
  'faq' => [['Which ratio should I pick?', 'Smaller ratios (1.125–1.2) suit dense apps and mobile; larger ones (1.333–1.618) give dramatic headings for landing pages and blogs.']],
  'tests' => [[['b' => 16, 'r' => 1.25], [0 => 48.83, 1 => 'small 12.8px', 2 => 39.0625, 3 => 31.25]], [['b' => 16, 'r' => 1.333], [3 => 37.8975]]],
];

$t[] = ['slug' => 'css-aspect-ratio-padding-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'rectangle-horizontal',
  'en' => 'CSS Aspect Ratio Calculator (Padding-Top % & Height)',
  'de' => 'Get the padding-top percentage and the aspect-ratio CSS for a responsive video or image box, plus its height for any width.',
  'kw' => ['css aspect ratio calculator', 'padding top aspect ratio', '16:9 padding top percentage', 'responsive video embed css', 'aspect-ratio css', 'height from width aspect ratio'],
  'in' => [
    ['k' => 'w', 'en' => 'Ratio width', 'v' => 16],
    ['k' => 'h', 'en' => 'Ratio height', 'v' => 9],
    ['k' => 'px', 'en' => 'Box width', 'v' => 640, 'u' => 'px'],
  ],
  'out' => [
    ['en' => 'padding-top', 'f' => 'v.w > 0 ? v.h / v.w * 100 : "—"', 'd' => 4, 'u' => '%', 'big' => 1],
    ['en' => 'Height for this width', 'f' => 'v.w > 0 ? v.px * v.h / v.w : "—"', 'd' => 2, 'u' => 'px'],
    ['en' => 'Modern CSS', 'f' => '"aspect-ratio: " + v.w + " / " + v.h + ";"'],
  ],
  'how_en' => 'Vertical padding in % is measured against the width, so padding-top = height ÷ width × 100 keeps the box at that ratio. Modern browsers also support aspect-ratio directly.',
  'faq' => [['What padding-top gives 16:9?', '9 ÷ 16 = 56.25%. For 4:3 use 75%, for 1:1 use 100% and for 9:16 vertical video use 177.78%.']],
  'tests' => [[['w' => 16, 'h' => 9, 'px' => 640], [0 => 56.25, 1 => 360, 2 => 'aspect-ratio: 16 / 9;']], [['w' => 4, 'h' => 3, 'px' => 800], [0 => 75, 1 => 600]]],
];

$t[] = ['slug' => 'base64-size-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'binary',
  'en' => 'Base64 Size Calculator (Encoded Size & Overhead)',
  'de' => 'Find how large a file or string becomes after Base64 encoding — useful for data URIs, email attachments and API payload limits.',
  'kw' => ['base64 size calculator', 'base64 encoded size', 'base64 overhead', 'data uri size calculator', 'base64 increase size', 'email attachment base64 size'],
  'in' => [
    ['k' => 'n', 'en' => 'Original size', 'v' => 100],
    ['k' => 'u', 'en' => 'Unit', 'v' => 1, 'opts' => [[1, 'Bytes'], [1000, 'KB (1000 bytes)'], [1000000, 'MB (1,000,000 bytes)'], [1024, 'KiB (1024 bytes)'], [1048576, 'MiB (1,048,576 bytes)']]],
  ],
  'out' => [
    ['en' => 'Base64 size', 'f' => '4 * ceil(Math.round(v.n * v.u) / 3)', 'fmt' => 'int', 'u' => 'bytes', 'big' => 1],
    ['en' => 'Base64 size in the same unit', 'f' => '4 * ceil(Math.round(v.n * v.u) / 3) / v.u', 'd' => 3],
    ['en' => 'Size increase', 'f' => 'v.n > 0 ? (4 * ceil(Math.round(v.n * v.u) / 3) / Math.round(v.n * v.u) - 1) * 100 : 0', 'd' => 2, 'u' => '%'],
  ],
  'how_en' => 'Base64 turns every 3 bytes into 4 characters and pads the last group, so encoded size = 4 × ceil(bytes ÷ 3) — about 33% bigger. MIME email adds a line break every 76 characters on top.',
  'faq' => [['Why is my 1 MB image 1.33 MB as a data URI?', 'Base64 needs 4 characters for every 3 bytes, so 1,000,000 bytes become 1,333,336 characters before the "data:image/…;base64," prefix.']],
  'tests' => [[['n' => 100, 'u' => 1], [0 => 136, 2 => 36]], [['n' => 1, 'u' => 1000000], [0 => 1333336, 1 => 1.333336]], [['n' => 2, 'u' => 1048576], [0 => 2796204]]],
];

/* ================= IT & network ================= */
$t[] = ['slug' => 'uptime-sla-downtime-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'activity',
  'en' => 'Uptime / SLA Calculator (99.9% Allowed Downtime)',
  'de' => 'Convert an uptime SLA like 99.9% or 99.99% into the downtime it allows per year, month, week and day.',
  'kw' => ['uptime calculator', 'sla calculator', '99.9 uptime downtime', 'sla downtime calculator', 'nines of availability', 'allowed downtime per month'],
  'in' => [['k' => 's', 'en' => 'Uptime / SLA', 'v' => 99.9, 'u' => '%']],
  'out' => [
    ['en' => 'Allowed downtime per year', 'f' => '(function(){' . $du . 'return du((1-v.s/100)*525600);})()', 'big' => 1],
    ['en' => 'Per month (avg)', 'f' => '(function(){' . $du . 'return du((1-v.s/100)*43800);})()'],
    ['en' => 'Per week', 'f' => '(function(){' . $du . 'return du((1-v.s/100)*10080);})()'],
    ['en' => 'Per day', 'f' => '(function(){' . $du . 'return du((1-v.s/100)*1440);})()'],
    ['en' => 'Downtime per year in minutes', 'f' => '(1 - v.s / 100) * 525600', 'd' => 2, 'u' => 'min'],
  ],
  'how_en' => 'Downtime = (1 − SLA%) × period. A year is taken as 365 days (525,600 minutes) and a month as one-twelfth of that (30.4 days).',
  'faq' => [['How much downtime is 99.9% uptime?', 'About 8 h 46 min a year, 43 min 48 s a month, or 1 min 26 s a day. 99.99% ("four nines") allows only about 52.6 minutes a year.']],
  'tests' => [[['s' => 99.9], [0 => '8 h 45 min 36 s', 1 => '43 min 48 s', 3 => '1 min 26 s', 4 => 525.6]], [['s' => 99.99], [4 => 52.56, 1 => '4 min 23 s']], [['s' => 99], [0 => '3 d 15 h 36 min']]],
];

$t[] = ['slug' => 'mtbf-availability-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'gauge',
  'en' => 'MTBF & Availability Calculator (MTTR, AFR, Downtime)',
  'de' => 'Calculate system availability from MTBF and MTTR, the expected downtime per year, failures per year and the annualised failure rate (AFR).',
  'kw' => ['mtbf calculator', 'availability calculator mtbf mttr', 'mtbf to afr', 'annualized failure rate calculator', 'system availability formula', 'mttr calculator'],
  'in' => [
    ['k' => 'b', 'en' => 'MTBF (mean time between failures)', 'v' => 1000, 'u' => 'hours'],
    ['k' => 'r', 'en' => 'MTTR (mean time to repair)', 'v' => 2, 'u' => 'hours'],
  ],
  'out' => [
    ['en' => 'Availability', 'f' => 'v.b + v.r > 0 ? v.b / (v.b + v.r) * 100 : "—"', 'd' => 4, 'u' => '%', 'big' => 1],
    ['en' => 'Expected downtime per year', 'f' => 'v.b + v.r > 0 ? v.r / (v.b + v.r) * 8760 : "—"', 'd' => 2, 'u' => 'hours'],
    ['en' => 'Expected failures per year', 'f' => 'v.b + v.r > 0 ? 8760 / (v.b + v.r) : "—"', 'd' => 2],
    ['en' => 'Annualised failure rate (AFR)', 'f' => 'v.b > 0 ? (1 - exp(-8760 / v.b)) * 100 : "—"', 'd' => 3, 'u' => '%'],
  ],
  'how_en' => 'Availability = MTBF ÷ (MTBF + MTTR). Yearly downtime = (1 − availability) × 8,760 h. AFR = 1 − e^(−8760 ÷ MTBF), assuming a constant failure rate.',
  'faq' => [['What AFR does a 1,000,000-hour MTBF hard disk have?', '1 − e^(−8760/1,000,000) ≈ 0.87% a year, so in a group of 100 such drives you would expect roughly one failure per year.']],
  'tests' => [[['b' => 1000, 'r' => 2], [0 => 99.8004, 1 => 17.485, 2 => 8.7425]], [['b' => 1000000, 'r' => 4], [3 => 0.87217]], [['b' => 5000, 'r' => 4], [0 => 99.92006, 1 => 7.0024]]],
];

$t[] = ['slug' => 'cloud-server-cost-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'cloud',
  'en' => 'Cloud Server Cost Calculator (Hourly Price to Monthly ₹)',
  'de' => 'Turn a cloud VM or VPS hourly price in dollars into monthly and yearly cost in rupees for one or more servers, at your exchange rate.',
  'kw' => ['cloud server cost calculator', 'aws ec2 monthly cost calculator', 'vps cost per month', 'hourly to monthly server cost', 'cloud cost calculator india', 'server cost in rupees'],
  'in' => [
    ['k' => 'p', 'en' => 'Price per hour (per server)', 'v' => 0.0416, 'u' => 'USD'],
    ['k' => 'n', 'en' => 'Number of servers', 'v' => 1],
    ['k' => 'h', 'en' => 'Running hours per month', 'v' => 730, 'u' => 'h'],
    ['k' => 'x', 'en' => 'Exchange rate (₹ per 1 USD)', 'v' => 85, 'u' => '₹'],
  ],
  'out' => [
    ['en' => 'Monthly cost in rupees', 'f' => 'v.p * v.h * v.n * v.x', 'fmt' => 'inr', 'big' => 1],
    ['en' => 'Monthly cost in USD', 'f' => '"$" + (v.p * v.h * v.n).toFixed(2)'],
    ['en' => 'Yearly cost in rupees', 'f' => 'v.p * v.h * v.n * v.x * 12', 'fmt' => 'inr'],
  ],
  'how_en' => 'Monthly cost = hourly price × hours × servers. Cloud providers bill an always-on month as about 730 hours (8,760 ÷ 12). Storage, bandwidth and taxes are extra.',
  'faq' => [['Why 730 hours a month?', 'A year has 8,760 hours; divided by 12 that is 730, which AWS, Azure and Google use for monthly estimates of always-on servers.']],
  'tests' => [[['p' => 0.0416, 'n' => 1, 'h' => 730, 'x' => 85], [0 => 2581.28, 1 => '$30.37', 2 => 30975.36]], [['p' => 0.1, 'n' => 3, 'h' => 730, 'x' => 83], [0 => 18177, 1 => '$219.00']]],
];

$t[] = ['slug' => 'website-bandwidth-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'globe',
  'en' => 'Website Bandwidth Calculator (GB per Month for Hosting)',
  'de' => 'Estimate the monthly data transfer your website hosting needs from page views and average page size, with a safety margin.',
  'kw' => ['website bandwidth calculator', 'hosting bandwidth calculator', 'how much bandwidth does my website need', 'monthly data transfer calculator', 'page views to bandwidth', 'web hosting gb per month'],
  'in' => [
    ['k' => 'pv', 'en' => 'Page views per month', 'v' => 100000],
    ['k' => 's', 'en' => 'Average page size', 'v' => 2, 'u' => 'MB'],
    ['k' => 'm', 'en' => 'Safety margin', 'v' => 0, 'u' => '%'],
  ],
  'out' => [
    ['en' => 'Bandwidth per month', 'f' => 'v.pv * v.s / 1000 * (1 + v.m / 100)', 'd' => 1, 'u' => 'GB', 'big' => 1],
    ['en' => 'Average speed needed', 'f' => 'v.pv * v.s / 1000 * (1 + v.m / 100) * 8000 / 2592000', 'd' => 3, 'u' => 'Mbps'],
    ['en' => 'Per day', 'f' => 'v.pv * v.s / 1000 * (1 + v.m / 100) / 30', 'd' => 2, 'u' => 'GB'],
  ],
  'how_en' => 'GB per month = page views × page size (MB) ÷ 1,000, plus your margin. Average Mbps = GB × 8,000 ÷ seconds in a 30-day month (2,592,000). Peaks can be many times the average.',
  'faq' => [['Does browser caching reduce bandwidth?', 'Yes. Returning visitors reuse cached images, CSS and JS, so real transfer is often lower than page views × full page size; a CDN also takes much of the load off your server.']],
  'tests' => [[['pv' => 100000, 's' => 2, 'm' => 0], [0 => 200, 1 => 0.6173, 2 => 6.667]], [['pv' => 500000, 's' => 1.5, 'm' => 20], [0 => 900]]],
];

$t[] = ['slug' => 'web-page-load-time-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'timer',
  'en' => 'Page Load Time Calculator (Page Size & Connection Speed)',
  'de' => 'Estimate how long a web page takes to download on a given connection from its size, speed, latency and number of round trips.',
  'kw' => ['page load time calculator', 'website load time calculator', 'page size load time', 'how long to load web page on 4g', 'page weight calculator', 'download time of webpage'],
  'in' => [
    ['k' => 's', 'en' => 'Page weight (all files)', 'v' => 3, 'u' => 'MB'],
    ['k' => 'sp', 'en' => 'Connection speed', 'v' => 10, 'u' => 'Mbps'],
    ['k' => 'rtt', 'en' => 'Latency (round-trip time)', 'v' => 100, 'u' => 'ms'],
    ['k' => 'rt', 'en' => 'Sequential round trips (DNS, TLS, requests)', 'v' => 6],
  ],
  'out' => [
    ['en' => 'Estimated load time', 'f' => 'v.sp > 0 ? v.s * 8 / v.sp + v.rtt * v.rt / 1000 : "—"', 'd' => 2, 'u' => 's', 'big' => 1],
    ['en' => 'Pure download time', 'f' => 'v.sp > 0 ? v.s * 8 / v.sp : "—"', 'd' => 2, 'u' => 's'],
    ['en' => 'Time lost to latency', 'f' => 'v.rtt * v.rt / 1000', 'd' => 2, 'u' => 's'],
  ],
  'how_en' => 'Download time = size (MB) × 8 ÷ speed (Mbps). Latency time = round-trip time × number of back-to-back round trips. Real browsers overlap requests, so treat this as a rough estimate.',
  'faq' => [['How do I make my page load faster on mobile?', 'Shrink the page weight (compress images to WebP/AVIF, minify CSS and JS) and cut round trips (fewer third-party scripts, a CDN close to users, HTTP/2 or HTTP/3).']],
  'tests' => [[['s' => 3, 'sp' => 10, 'rtt' => 100, 'rt' => 6], [0 => 3.0, 1 => 2.4, 2 => 0.6]], [['s' => 5, 'sp' => 2, 'rtt' => 300, 'rt' => 8], [0 => 22.4]]],
];

$t[] = ['slug' => 'ipv6-subnet-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'network',
  'en' => 'IPv6 Subnet Calculator (How Many /64 in a /48)',
  'de' => 'Find how many IPv6 subnets of a smaller prefix fit inside your allocation, how many addresses each holds, and the count of /64 networks.',
  'kw' => ['ipv6 subnet calculator', 'how many /64 in a /48', 'ipv6 prefix calculator', 'ipv6 address count', 'ipv6 cidr calculator', 'ipv6 subnetting'],
  'in' => [
    ['k' => 'p', 'en' => 'Your allocation prefix (e.g. 48)', 'v' => 48, 'u' => '/'],
    ['k' => 'q', 'en' => 'Subnet prefix (e.g. 64)', 'v' => 64, 'u' => '/'],
  ],
  'out' => [
    ['en' => 'Number of subnets', 'f' => '(function(){' . $com . 'var p=Math.round(v.p),q=Math.round(v.q);if(p<0||q>128||q<p)return "Subnet prefix must be between allocation and 128";return cm((BigInt(2)**BigInt(q-p)).toString());})()', 'big' => 1],
    ['en' => 'Addresses in each subnet', 'f' => '(function(){' . $com . 'var q=Math.round(v.q);if(q<0||q>128)return "—";return cm((BigInt(2)**BigInt(128-q)).toString());})()'],
    ['en' => 'Number of /64 networks in your allocation', 'f' => '(function(){' . $com . 'var p=Math.round(v.p);if(p<0||p>64)return "Allocation is smaller than a /64";return cm((BigInt(2)**BigInt(64-p)).toString());})()'],
  ],
  'how_en' => 'Subnets = 2^(subnet prefix − allocation prefix). Addresses per subnet = 2^(128 − subnet prefix). Every LAN segment normally gets a /64.',
  'faq' => [['How many /64 subnets are in a /56?', '2^(64 − 56) = 256. A /48 holds 65,536 /64 networks.']],
  'tests' => [[['p' => 48, 'q' => 64], [0 => '65,536', 1 => '18,446,744,073,709,551,616', 2 => '65,536']], [['p' => 56, 'q' => 64], [0 => '256']], [['p' => 32, 'q' => 48], [0 => '65,536', 2 => '4,294,967,296']]],
];

$t[] = ['slug' => 'mac-address-formatter', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'router',
  'en' => 'MAC Address Formatter & Validator (Colon, Dash, Cisco)',
  'de' => 'Convert a MAC address to colon, dash, Cisco dot or plain format, check that it is valid, and see its OUI prefix and unicast or multicast type.',
  'kw' => ['mac address formatter', 'mac address converter', 'mac address format colon', 'cisco mac address format', 'validate mac address', 'mac address validator'],
  'in' => [['k' => 'm', 'en' => 'MAC address (any format)', 'v' => '00-1A-2B-3C-4D-5E', 't' => 'text']],
  'out' => [
    ['en' => 'Colon format', 'f' => '(function(){' . $mac . 'return ok?pr(u,":"):"Not a valid MAC address (need 12 hex digits)";})()', 'big' => 1],
    ['en' => 'Dash format (Windows)', 'f' => '(function(){' . $mac . 'return ok?pr(u,"-"):"—";})()'],
    ['en' => 'Cisco dot format', 'f' => '(function(){' . $mac . 'return ok?l.match(/.{4}/g).join("."):"—";})()'],
    ['en' => 'Plain (no separators)', 'f' => '(function(){' . $mac . 'return ok?u:"—";})()'],
    ['en' => 'OUI (vendor prefix)', 'f' => '(function(){' . $mac . 'return ok?pr(u.slice(0,6),":"):"—";})()'],
    ['en' => 'Type', 'f' => '(function(){' . $mac . 'if(!ok)return "—";var b=parseInt(u.slice(0,2),16);return (b&1?"Multicast":"Unicast")+", "+(b&2?"locally administered":"globally unique (vendor assigned)");})()'],
  ],
  'how_en' => 'Separators (colons, dashes, dots, spaces) are removed; a valid MAC has exactly 12 hex digits. In the first byte, bit 1 marks multicast and bit 2 marks a locally administered address.',
  'faq' => [['What is the OUI in a MAC address?', 'The first 3 bytes (6 hex digits) are the Organizationally Unique Identifier assigned by the IEEE to the maker — look it up in the IEEE registry to see the vendor.']],
  'tests' => [[['m' => '00-1A-2B-3C-4D-5E'], [0 => '00:1A:2B:3C:4D:5E', 2 => '001a.2b3c.4d5e', 3 => '001A2B3C4D5E', 4 => '00:1A:2B', 5 => 'Unicast, globally unique']], [['m' => '01:00:5e:00:00:fb'], [5 => 'Multicast']], [['m' => '1234.5678.9abg'], [0 => 'Not a valid MAC']], [['m' => '02 42 ac 11 00 02'], [1 => '02-42-AC-11-00-02', 5 => 'locally administered']]],
];

$t[] = ['slug' => 'bandwidth-delay-product-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'route',
  'en' => 'Bandwidth-Delay Product & TCP Window Throughput Calculator',
  'de' => 'Find the bandwidth-delay product of a link (the TCP window needed to fill it) and the maximum throughput a given window allows at that latency.',
  'kw' => ['bandwidth delay product calculator', 'tcp window size calculator', 'tcp throughput calculator', 'bdp calculator', 'max throughput latency window', 'why is my transfer slow high latency'],
  'in' => [
    ['k' => 'bw', 'en' => 'Link bandwidth', 'v' => 100, 'u' => 'Mbps'],
    ['k' => 'rtt', 'en' => 'Round-trip time', 'v' => 50, 'u' => 'ms'],
    ['k' => 'win', 'en' => 'TCP window size', 'v' => 64, 'u' => 'KiB'],
  ],
  'out' => [
    ['en' => 'Bandwidth-delay product', 'f' => 'v.bw * 1e6 * v.rtt / 1000 / 8', 'fmt' => 'int', 'u' => 'bytes', 'big' => 1],
    ['en' => 'BDP in KiB', 'f' => 'v.bw * 1e6 * v.rtt / 1000 / 8 / 1024', 'd' => 2, 'u' => 'KiB'],
    ['en' => 'Max throughput with this window', 'f' => 'v.rtt > 0 ? min(v.bw, v.win * 1024 * 8 / (v.rtt / 1000) / 1e6) : "—"', 'd' => 2, 'u' => 'Mbps'],
  ],
  'how_en' => 'BDP = bandwidth (bits/s) × RTT (s) ÷ 8 bytes. A single TCP stream cannot exceed window ÷ RTT, so the window must be at least the BDP to use the full link.',
  'faq' => [['Why is a 100 Mbps link slow to a far-away server?', 'With 50 ms RTT and a 64 KiB window, one TCP stream tops out near 10.5 Mbps. Window scaling (on by default in modern systems) or parallel streams fix it.']],
  'tests' => [[['bw' => 100, 'rtt' => 50, 'win' => 64], [0 => 625000, 1 => 610.35, 2 => 10.486]], [['bw' => 1000, 'rtt' => 200, 'win' => 64], [0 => 25000000, 2 => 2.6214]]],
];

$t[] = ['slug' => 'network-latency-distance-calculator', 'cat' => 'devtools', 'type' => 'calc', 'icon' => 'globe',
  'en' => 'Network Latency by Distance Calculator (Fibre Ping Minimum)',
  'de' => 'Estimate the lowest possible one-way delay and ping (round-trip time) over a fibre or radio link from the distance between two places.',
  'kw' => ['latency distance calculator', 'ping by distance', 'speed of light latency', 'fiber latency per km', 'minimum ping calculator', 'network delay calculator'],
  'in' => [
    ['k' => 'd', 'en' => 'Distance (cable route)', 'v' => 7200, 'u' => 'km'],
    ['k' => 'c', 'en' => 'Medium', 'v' => 200000, 'opts' => [[200000, 'Optical fibre (≈ 200,000 km/s)'], [299792, 'Radio / free space (≈ 299,792 km/s)']]],
  ],
  'out' => [
    ['en' => 'Minimum ping (round trip)', 'f' => '2 * v.d / v.c * 1000', 'd' => 2, 'u' => 'ms', 'big' => 1],
    ['en' => 'One-way delay', 'f' => 'v.d / v.c * 1000', 'd' => 2, 'u' => 'ms'],
    ['en' => 'Delay per 1000 km (one way)', 'f' => '1000 / v.c * 1000', 'd' => 3, 'u' => 'ms'],
  ],
  'how_en' => 'Light in glass fibre travels at about two-thirds of its vacuum speed, roughly 200,000 km/s (5 µs per km). RTT = 2 × distance ÷ speed. Real pings are higher because of routing and equipment.',
  'faq' => [['What is the minimum ping from India to Europe?', 'For a cable path of about 7,200 km, physics alone gives about 72 ms round trip; real pings are usually 110–150 ms because cables do not run in straight lines.']],
  'tests' => [[['d' => 7200, 'c' => 200000], [0 => 72, 1 => 36, 2 => 5]], [['d' => 1500, 'c' => 200000], [0 => 15]]],
];

$t[] = ['slug' => 'raid-iops-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'hard-drive',
  'en' => 'RAID IOPS Calculator (Write Penalty for RAID 0, 1, 5, 6, 10)',
  'de' => 'Estimate the usable IOPS of a disk array from disk count, IOPS per disk, read/write mix and the RAID write penalty.',
  'kw' => ['raid iops calculator', 'raid write penalty', 'iops calculator', 'raid 5 iops', 'storage performance calculator', 'functional iops formula'],
  'in' => [
    ['k' => 'n', 'en' => 'Number of disks', 'v' => 8],
    ['k' => 'i', 'en' => 'IOPS per disk', 'v' => 150, 'u' => 'IOPS'],
    ['k' => 'rd', 'en' => 'Read share of workload', 'v' => 70, 'u' => '%'],
    ['k' => 'lv', 'en' => 'RAID level', 'v' => 5, 'opts' => [[0, 'RAID 0 (penalty 1)'], [1, 'RAID 1 (penalty 2)'], [5, 'RAID 5 (penalty 4)'], [6, 'RAID 6 (penalty 6)'], [10, 'RAID 10 (penalty 2)']]],
  ],
  'out' => [
    ['en' => 'Usable (functional) IOPS', 'f' => '(function(){var P={0:1,1:2,5:4,6:6,10:2}[v.lv];var raw=v.n*v.i;return raw*v.rd/100+raw*(100-v.rd)/100/P;})()', 'fmt' => 'int', 'big' => 1],
    ['en' => 'Raw IOPS of all disks', 'f' => 'v.n * v.i', 'fmt' => 'int'],
    ['en' => 'Write penalty', 'f' => '({0:1,1:2,5:4,6:6,10:2})[v.lv]', 'fmt' => 'int'],
  ],
  'how_en' => 'Functional IOPS = raw × read% + raw × write% ÷ write penalty. Each write costs extra disk operations: 2 for mirrors, 4 for RAID 5 and 6 for RAID 6.',
  'faq' => [['How many IOPS does a hard disk give?', 'Rough rule-of-thumb figures: 7,200 rpm SATA ≈ 75–100, 10k SAS ≈ 125–150, 15k SAS ≈ 175–210. SSDs give thousands to hundreds of thousands, so use the figure from the drive datasheet.']],
  'tests' => [[['n' => 8, 'i' => 150, 'rd' => 70, 'lv' => 5], [0 => 930, 1 => 1200, 2 => 4]], [['n' => 8, 'i' => 150, 'rd' => 70, 'lv' => 6], [0 => 900]], [['n' => 8, 'i' => 150, 'rd' => 70, 'lv' => 10], [0 => 1020]], [['n' => 4, 'i' => 150, 'rd' => 50, 'lv' => 5], [0 => 375]]],
];

$t[] = ['slug' => 'server-rack-unit-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'server',
  'en' => 'Server Rack Unit (U) Calculator — Height & Free Space',
  'de' => 'Convert rack units (U) to mm and inches, and see how much space is left in a 6U to 47U network or server rack after your equipment.',
  'kw' => ['rack unit calculator', '1u height in mm', '42u rack height', 'server rack size calculator', 'network rack u calculator', 'how many u rack do i need'],
  'in' => [
    ['k' => 'r', 'en' => 'Rack size', 'v' => 42, 'opts' => [[6, '6U'], [9, '9U'], [12, '12U'], [15, '15U'], [18, '18U'], [22, '22U'], [27, '27U'], [32, '32U'], [36, '36U'], [42, '42U'], [45, '45U'], [47, '47U']]],
    ['k' => 'u', 'en' => 'Equipment you will mount (total)', 'v' => 12, 'u' => 'U'],
  ],
  'out' => [
    ['en' => 'Free rack units', 'f' => 'v.r - v.u', 'fmt' => 'int', 'u' => 'U', 'big' => 1],
    ['en' => 'Space used', 'f' => 'v.u / v.r * 100', 'd' => 1, 'u' => '%'],
    ['en' => 'Height of your equipment', 'f' => 'v.u * 44.45', 'd' => 2, 'u' => 'mm'],
    ['en' => 'Usable mounting height of the rack', 'f' => 'v.r * 44.45', 'd' => 1, 'u' => 'mm'],
    ['en' => 'Usable mounting height in inches', 'f' => 'v.r * 1.75', 'd' => 2, 'u' => 'in'],
  ],
  'how_en' => '1U = 1.75 inches = 44.45 mm of mounting height (EIA-310). The outside height of a rack cabinet is larger because of the top, base and wheels.',
  'faq' => [['How tall is a 42U rack?', 'Its mounting space is 42 × 44.45 = 1,866.9 mm; the cabinet itself is usually about 2,000–2,100 mm tall including top and base. Plan 20–30% free U for growth and airflow.']],
  'tests' => [[['r' => 42, 'u' => 12], [0 => 30, 1 => 28.57, 2 => 533.4, 3 => 1866.9, 4 => 73.5]], [['r' => 9, 'u' => 9], [0 => 0, 1 => 100]]],
];

$t[] = ['slug' => 'voip-bandwidth-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'phone',
  'en' => 'VoIP Bandwidth Calculator (Calls × Codec, G.711 / G.729)',
  'de' => 'Estimate the internet bandwidth needed for simultaneous VoIP or IP phone calls with the G.711 or G.729 codec, including packet overhead.',
  'kw' => ['voip bandwidth calculator', 'bandwidth per voip call', 'g711 bandwidth', 'g729 bandwidth', 'sip trunk bandwidth calculator', 'ip phone bandwidth calculator'],
  'in' => [
    ['k' => 'n', 'en' => 'Simultaneous calls', 'v' => 10],
    ['k' => 'c', 'en' => 'Codec (20 ms packets, Ethernet)', 'v' => 1, 'opts' => [[1, 'G.711 — 87.2 kbps per call'], [2, 'G.729 — 31.2 kbps per call']]],
  ],
  'out' => [
    ['en' => 'Bandwidth needed (each direction)', 'f' => 'v.n * ({1:87.2,2:31.2})[v.c]', 'd' => 1, 'u' => 'kbps', 'big' => 1],
    ['en' => 'In Mbps', 'f' => 'v.n * ({1:87.2,2:31.2})[v.c] / 1000', 'd' => 3, 'u' => 'Mbps'],
    ['en' => 'Per call', 'f' => '({1:87.2,2:31.2})[v.c]', 'd' => 1, 'u' => 'kbps'],
  ],
  'how_en' => 'Per-call figures include RTP, UDP, IP and Ethernet headers at 50 packets per second (G.711 64 kbps payload → 87.2 kbps; G.729 8 kbps → 31.2 kbps). Calls need this both upload and download.',
  'faq' => [['Is upload speed important for VoIP?', 'Yes — voice is symmetric, so 10 G.711 calls need about 0.9 Mbps of upload as well as download, plus headroom for other traffic.']],
  'tests' => [[['n' => 10, 'c' => 1], [0 => 872, 1 => 0.872, 2 => 87.2]], [['n' => 10, 'c' => 2], [0 => 312]], [['n' => 25, 'c' => 1], [1 => 2.18]]],
];

$t[] = ['slug' => 'streaming-data-usage-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'monitor-play',
  'en' => 'Streaming Data Usage Calculator (GB per Hour of Video)',
  'de' => 'Find how many GB video streaming, online classes or video calls use per hour, per day and per month, and how long your daily data pack will last.',
  'kw' => ['streaming data usage calculator', 'how much data does youtube use per hour', 'gb per hour video', 'netflix data usage calculator', 'video call data usage', '1.5 gb data how many hours video'],
  'in' => [
    ['k' => 'b', 'en' => 'Stream bitrate', 'v' => 5, 'u' => 'Mbps'],
    ['k' => 'h', 'en' => 'Watching per day', 'v' => 2, 'u' => 'hours'],
    ['k' => 'd', 'en' => 'Days', 'v' => 30],
    ['k' => 'pk', 'en' => 'Your daily data pack', 'v' => 1.5, 'u' => 'GB'],
  ],
  'out' => [
    ['en' => 'Data per hour', 'f' => 'v.b * 3600 / 8 / 1000', 'd' => 2, 'u' => 'GB', 'big' => 1],
    ['en' => 'Data per day', 'f' => 'v.b * 3600 / 8 / 1000 * v.h', 'd' => 2, 'u' => 'GB'],
    ['en' => 'Data for all days', 'f' => 'v.b * 3600 / 8 / 1000 * v.h * v.d', 'd' => 1, 'u' => 'GB'],
    ['en' => 'Daily pack lasts', 'f' => 'v.b > 0 ? hm(v.pk / (v.b * 3600 / 8 / 1000) * 60) : "—"'],
  ],
  'how_en' => 'GB per hour = Mbps × 3,600 s ÷ 8 ÷ 1,000. Check your app quality setting: lower resolutions use far fewer Mbps, and apps change bitrate with network speed.',
  'faq' => [['How long will 1.5 GB last for 5 Mbps streaming?', '5 Mbps uses 2.25 GB an hour, so a 1.5 GB pack lasts about 40 minutes. At 1 Mbps (about 0.45 GB an hour) it lasts about 3 h 20 min.']],
  'tests' => [[['b' => 5, 'h' => 2, 'd' => 30, 'pk' => 1.5], [0 => 2.25, 1 => 4.5, 2 => 135, 3 => '0 h 40 min']], [['b' => 1, 'h' => 4, 'd' => 30, 'pk' => 1.5], [0 => 0.45, 2 => 54, 3 => '3 h 20 min']]],
];

$t[] = ['slug' => 'display-scaling-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'monitor',
  'en' => 'Display Scaling Calculator (Effective Resolution at 125%, 150%)',
  'de' => 'See the effective “looks like” resolution of your screen at Windows or macOS scaling of 125%, 150%, 200% and more.',
  'kw' => ['display scaling calculator', 'effective resolution calculator', 'windows scaling 125 resolution', 'scaled resolution calculator', '4k at 150 scaling looks like', 'dpi scaling calculator'],
  'in' => [
    ['k' => 'w', 'en' => 'Native width', 'v' => 1920, 'u' => 'px'],
    ['k' => 'h', 'en' => 'Native height', 'v' => 1080, 'u' => 'px'],
    ['k' => 's', 'en' => 'Scaling', 'v' => 125, 'opts' => [[100, '100%'], [125, '125%'], [150, '150%'], [175, '175%'], [200, '200%'], [225, '225%'], [250, '250%'], [300, '300%']]],
  ],
  'out' => [
    ['en' => 'Effective resolution', 'f' => 'Math.round(v.w / v.s * 100) + " × " + Math.round(v.h / v.s * 100)', 'big' => 1],
    ['en' => 'Effective width', 'f' => 'v.w / v.s * 100', 'd' => 0, 'u' => 'px'],
    ['en' => 'Effective height', 'f' => 'v.h / v.s * 100', 'd' => 0, 'u' => 'px'],
    ['en' => 'Content size compared with 100%', 'f' => 'v.s / 100', 'd' => 2, 'u' => '× larger'],
  ],
  'how_en' => 'Effective (logical) resolution = native pixels ÷ scaling factor. At 150%, each logical pixel is drawn with 1.5 physical pixels, so text is larger and sharper than lowering the resolution.',
  'faq' => [['What does 4K at 150% scaling look like?', '3840 × 2160 at 150% gives the workspace of 2560 × 1440, with sharper text than a real 1440p screen.']],
  'tests' => [[['w' => 1920, 'h' => 1080, 's' => 125], [0 => '1536 × 864', 1 => 1536]], [['w' => 3840, 'h' => 2160, 's' => 150], [0 => '2560 × 1440']], [['w' => 2560, 'h' => 1440, 's' => 125], [0 => '2048 × 1152']]],
];

$t[] = ['slug' => 'monitor-size-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'tv',
  'en' => 'Monitor & TV Size Calculator (Width & Height from Diagonal)',
  'de' => 'Get the actual width, height and screen area of a monitor or TV in inches and cm from its diagonal size and aspect ratio.',
  'kw' => ['monitor size calculator', 'tv size calculator width height', '27 inch monitor dimensions', '55 inch tv width in cm', 'screen dimensions calculator', 'diagonal to width and height'],
  'in' => [
    ['k' => 'd', 'en' => 'Diagonal size', 'v' => 27, 'u' => 'in'],
    ['k' => 'ar', 'en' => 'Aspect ratio', 'v' => 1, 'opts' => [[1, '16:9'], [2, '16:10'], [3, '21:9 ultrawide'], [4, '4:3'], [5, '32:9 super ultrawide']]],
  ],
  'out' => [
    ['en' => 'Screen width', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[21,9],4:[4,3],5:[32,9]}[v.ar];return v.d*A[0]/Math.hypot(A[0],A[1])*2.54;})()', 'd' => 1, 'u' => 'cm', 'big' => 1],
    ['en' => 'Screen height', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[21,9],4:[4,3],5:[32,9]}[v.ar];return v.d*A[1]/Math.hypot(A[0],A[1])*2.54;})()', 'd' => 1, 'u' => 'cm'],
    ['en' => 'Width × height in inches', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[21,9],4:[4,3],5:[32,9]}[v.ar],k=Math.hypot(A[0],A[1]);return round(v.d*A[0]/k,2)+" × "+round(v.d*A[1]/k,2)+" in";})()'],
    ['en' => 'Screen area', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[21,9],4:[4,3],5:[32,9]}[v.ar],k=Math.hypot(A[0],A[1]);return v.d*v.d*A[0]*A[1]/(k*k);})()', 'd' => 1, 'u' => 'sq in'],
  ],
  'how_en' => 'For aspect W:H, width = diagonal × W ÷ √(W² + H²) and height = diagonal × H ÷ √(W² + H²). The panel only — the bezel and stand add a few cm.',
  'faq' => [['How wide is a 55-inch TV?', 'A 16:9 55-inch screen is about 121.8 cm wide and 68.5 cm tall (47.9 × 27 in), before the frame.']],
  'tests' => [[['d' => 27, 'ar' => 1], [0 => 59.77, 1 => 33.62, 2 => '23.53 × 13.24 in', 3 => 311.5]], [['d' => 55, 'ar' => 1], [0 => 121.76, 1 => 68.49]], [['d' => 32, 'ar' => 3], [2 => '29.41 × 12.61 in']]],
];

$t[] = ['slug' => 'memory-card-capacity-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'memory-stick',
  'en' => 'Memory Card Capacity Calculator (Photos & Video Minutes)',
  'de' => 'Find how many photos and how many minutes of video fit on an SD card, pen drive or phone storage of any size.',
  'kw' => ['memory card capacity calculator', 'how many photos on 64gb', 'sd card video recording time', 'how many minutes of 4k video 128gb', 'photos per gb calculator', 'sd card calculator'],
  'in' => [
    ['k' => 'gb', 'en' => 'Card size', 'v' => 64, 'u' => 'GB'],
    ['k' => 'us', 'en' => 'Usable after formatting', 'v' => 95, 'u' => '%'],
    ['k' => 'ph', 'en' => 'Average photo size', 'v' => 25, 'u' => 'MB'],
    ['k' => 'vb', 'en' => 'Video bitrate', 'v' => 100, 'u' => 'Mbps'],
  ],
  'out' => [
    ['en' => 'Photos that fit', 'f' => 'v.ph > 0 ? floor(v.gb * 1000 * v.us / 100 / v.ph) : "—"', 'fmt' => 'int', 'big' => 1],
    ['en' => 'Video recording time', 'f' => 'v.vb > 0 ? hm(v.gb * 1e9 * v.us / 100 * 8 / (v.vb * 1e6) / 60) : "—"'],
    ['en' => 'Video minutes', 'f' => 'v.vb > 0 ? v.gb * 1e9 * v.us / 100 * 8 / (v.vb * 1e6) / 60 : "—"', 'd' => 1, 'u' => 'min'],
  ],
  'how_en' => 'Usable bytes = card GB × 10^9 × usable %. Photos = usable MB ÷ photo size. Video seconds = usable bits ÷ bitrate. RAW photos are larger than JPEGs, so check your camera’s typical size.',
  'faq' => [['How many minutes of 4K video fit on a 64 GB card?', 'At 100 Mbps (common for 4K), about 81 minutes; at 50 Mbps roughly double that.']],
  'tests' => [[['gb' => 64, 'us' => 95, 'ph' => 25, 'vb' => 100], [0 => 2432, 1 => '1 h 21 min', 2 => 81.07]], [['gb' => 128, 'us' => 95, 'ph' => 8, 'vb' => 50], [0 => 15200, 2 => 324.27]]],
];

$t[] = ['slug' => 'uncompressed-video-data-rate-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'clapperboard',
  'en' => 'Uncompressed Video Data Rate Calculator (Resolution, Bit Depth, fps)',
  'de' => 'Calculate the raw data rate and storage per minute and hour of uncompressed video from resolution, bit depth, chroma subsampling and frame rate.',
  'kw' => ['uncompressed video data rate calculator', 'raw video bitrate calculator', 'video data rate calculator', '4k uncompressed bitrate', 'video storage per minute calculator', 'chroma subsampling data rate'],
  'in' => [
    ['k' => 'w', 'en' => 'Width', 'v' => 1920, 'u' => 'px'],
    ['k' => 'h', 'en' => 'Height', 'v' => 1080, 'u' => 'px'],
    ['k' => 'bd', 'en' => 'Bit depth per channel', 'v' => 8, 'opts' => [[8, '8-bit'], [10, '10-bit'], [12, '12-bit']]],
    ['k' => 'cs', 'en' => 'Chroma subsampling', 'v' => 2, 'opts' => [[3, '4:4:4 / RGB'], [2, '4:2:2'], [1.5, '4:2:0']]],
    ['k' => 'fps', 'en' => 'Frame rate', 'v' => 30, 'u' => 'fps'],
  ],
  'out' => [
    ['en' => 'Data rate', 'f' => 'v.w * v.h * v.bd * v.cs * v.fps / 1e6', 'd' => 1, 'u' => 'Mbps', 'big' => 1],
    ['en' => 'In Gbps', 'f' => 'v.w * v.h * v.bd * v.cs * v.fps / 1e9', 'd' => 3, 'u' => 'Gbps'],
    ['en' => 'Storage per minute', 'f' => 'v.w * v.h * v.bd * v.cs * v.fps / 8 / 1e9 * 60', 'd' => 2, 'u' => 'GB'],
    ['en' => 'Storage per hour', 'f' => 'v.w * v.h * v.bd * v.cs * v.fps / 8 / 1e9 * 3600', 'd' => 1, 'u' => 'GB'],
  ],
  'how_en' => 'Bits per frame = width × height × bit depth × samples per pixel (3 for 4:4:4, 2 for 4:2:2, 1.5 for 4:2:0). Multiply by fps for bits per second. Audio and blanking are not included.',
  'faq' => [['How much data is uncompressed 1080p30 4:2:2 8-bit?', 'About 995 Mbps — roughly 7.5 GB per minute — which is why cameras and editors use codecs like ProRes or H.264 instead.']],
  'tests' => [[['w' => 1920, 'h' => 1080, 'bd' => 8, 'cs' => 2, 'fps' => 30], [0 => 995.33, 2 => 7.465]], [['w' => 3840, 'h' => 2160, 'bd' => 10, 'cs' => 3, 'fps' => 60], [1 => 14.93]], [['w' => 3840, 'h' => 2160, 'bd' => 10, 'cs' => 1.5, 'fps' => 24], [0 => 2985.98]]],
];

/* ================= photography & video ================= */
$t[] = ['slug' => 'exposure-value-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'aperture',
  'en' => 'Exposure Value (EV) Calculator from Aperture, Shutter & ISO',
  'de' => 'Calculate the exposure value (EV) of a camera setting from f-number, shutter speed and ISO, and the EV at ISO 100 that describes the scene light.',
  'kw' => ['exposure value calculator', 'ev calculator', 'ev from aperture shutter iso', 'exposure calculator photography', 'ev100 calculator', 'light value calculator'],
  'in' => [
    ['k' => 'n', 'en' => 'Aperture (f-number)', 'v' => 8, 'u' => 'f/'],
    ['k' => 't', 'en' => 'Shutter speed (e.g. 1/125 or 2)', 'v' => '1/125', 't' => 'text', 'u' => 's'],
    ['k' => 'iso', 'en' => 'ISO', 'v' => 100],
  ],
  'out' => [
    ['en' => 'EV of this setting', 'f' => '(function(){' . $sh . 'var t=sh(v.t);return t>0&&v.n>0?Math.log2(v.n*v.n/t):"Enter a shutter speed like 1/125";})()', 'd' => 2, 'big' => 1],
    ['en' => 'Scene light level (EV at ISO 100)', 'f' => '(function(){' . $sh . 'var t=sh(v.t);return t>0&&v.n>0&&v.iso>0?Math.log2(v.n*v.n/t)-Math.log2(v.iso/100):"—";})()', 'd' => 2],
    ['en' => 'Typical scene at this light level', 'f' => '(function(){' . $sh . 'var t=sh(v.t);if(!(t>0&&v.n>0&&v.iso>0))return "—";var e=Math.log2(v.n*v.n/t)-Math.log2(v.iso/100);return e>=14.5?"Bright sun on sand or snow / full sun":e>=12.5?"Hazy sun to cloudy-bright daylight":e>=10.5?"Overcast or open shade":e>=8?"Dusk, bright indoor or stage lighting":e>=5?"Normal home or office lighting indoors":e>=1?"Night street or candle-lit scene":"Very dark — moonlight or night sky";})()'],
  ],
  'how_en' => 'EV = log2(N² ÷ t), where N is the f-number and t the shutter time in seconds. The scene level at ISO 100 is EV − log2(ISO ÷ 100). Each +1 EV is one stop more light.',
  'faq' => [['What EV is the sunny 16 rule?', 'f/16 at 1/100 s and ISO 100 is about EV 14.6 — typical of bright sunlight.']],
  'tests' => [[['n' => 8, 't' => '1/125', 'iso' => 100], [0 => 12.966, 1 => 12.966, 2 => 'Hazy sun']], [['n' => 8, 't' => '1/125', 'iso' => 400], [1 => 10.966, 2 => 'Overcast']], [['n' => 2.8, 't' => '1/60', 'iso' => 100], [0 => 8.878]]],
];

$t[] = ['slug' => 'camera-field-of-view-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'scan-eye',
  'en' => 'Camera Field of View & Crop Factor Calculator',
  'de' => 'Get the horizontal, vertical and diagonal angle of view of a lens on full-frame, APS-C, Micro Four Thirds or 1-inch sensors, plus crop factor and equivalent focal length.',
  'kw' => ['field of view calculator', 'angle of view calculator', 'crop factor calculator', 'equivalent focal length calculator', 'focal length to fov', 'aps-c crop factor'],
  'in' => [
    ['k' => 'f', 'en' => 'Focal length', 'v' => 50, 'u' => 'mm'],
    ['k' => 's', 'en' => 'Sensor', 'v' => 1, 'opts' => [[1, 'Full frame (36 × 24 mm)'], [2, 'APS-C Nikon/Sony/Fuji (23.5 × 15.6 mm)'], [3, 'APS-C Canon (22.3 × 14.9 mm)'], [4, 'Micro Four Thirds (17.3 × 13 mm)'], [5, '1-inch (13.2 × 8.8 mm)']]],
  ],
  'out' => [
    ['en' => 'Horizontal angle of view', 'f' => 'v.f > 0 ? 2 * deg(atan(' . $sensor . '[v.s][0] / (2 * v.f))) : "—"', 'd' => 1, 'u' => '°', 'big' => 1],
    ['en' => 'Vertical angle of view', 'f' => 'v.f > 0 ? 2 * deg(atan(' . $sensor . '[v.s][1] / (2 * v.f))) : "—"', 'd' => 1, 'u' => '°'],
    ['en' => 'Diagonal angle of view', 'f' => 'v.f > 0 ? 2 * deg(atan(Math.hypot(' . $sensor . '[v.s][0], ' . $sensor . '[v.s][1]) / (2 * v.f))) : "—"', 'd' => 1, 'u' => '°'],
    ['en' => 'Crop factor', 'f' => 'Math.hypot(36, 24) / Math.hypot(' . $sensor . '[v.s][0], ' . $sensor . '[v.s][1])', 'd' => 2, 'u' => '×'],
    ['en' => 'Full-frame equivalent focal length', 'f' => 'v.f * Math.hypot(36, 24) / Math.hypot(' . $sensor . '[v.s][0], ' . $sensor . '[v.s][1])', 'd' => 0, 'u' => 'mm'],
  ],
  'how_en' => 'Angle of view = 2 × arctan(sensor dimension ÷ (2 × focal length)). Crop factor = full-frame diagonal (43.27 mm) ÷ sensor diagonal; equivalent focal length = focal length × crop factor.',
  'faq' => [['What is 35 mm on APS-C equal to?', 'About 52–54 mm on full frame (crop factor about 1.5 for Nikon/Sony/Fuji and 1.6 for Canon), which is why 35 mm is the “normal” lens on APS-C.']],
  'tests' => [[['f' => 50, 's' => 1], [0 => 39.6, 1 => 26.99, 2 => 46.79, 3 => 1, 4 => 50]], [['f' => 35, 's' => 2], [0 => 37.12, 1 => 25.13, 3 => 1.534, 4 => 53.69]], [['f' => 25, 's' => 4], [3 => 1.9994, 0 => 38.17]]],
];

$t[] = ['slug' => 'timelapse-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'timer',
  'en' => 'Timelapse Calculator (Interval, Frames, Clip Length)',
  'de' => 'Plan a timelapse: get the number of photos, final video length, speed-up and card space from shooting interval, duration and frame rate.',
  'kw' => ['timelapse calculator', 'time lapse interval calculator', 'how many photos for timelapse', 'timelapse video length calculator', 'intervalometer calculator', 'hyperlapse calculator'],
  'in' => [
    ['k' => 'i', 'en' => 'Interval between shots', 'v' => 2, 'u' => 's'],
    ['k' => 'd', 'en' => 'Shooting duration', 'v' => 60, 'u' => 'min'],
    ['k' => 'fps', 'en' => 'Video frame rate', 'v' => 30, 'opts' => [[24, '24 fps'], [25, '25 fps'], [30, '30 fps'], [60, '60 fps']]],
    ['k' => 'mb', 'en' => 'Size of each photo', 'v' => 25, 'u' => 'MB'],
  ],
  'out' => [
    ['en' => 'Final clip length', 'f' => 'v.i > 0 ? floor(v.d * 60 / v.i) / v.fps : "—"', 'd' => 1, 'u' => 's', 'big' => 1],
    ['en' => 'Number of photos', 'f' => 'v.i > 0 ? floor(v.d * 60 / v.i) : "—"', 'fmt' => 'int'],
    ['en' => 'Speed-up factor', 'f' => 'v.i * v.fps', 'd' => 0, 'u' => '×'],
    ['en' => 'Card space needed', 'f' => 'v.i > 0 ? floor(v.d * 60 / v.i) * v.mb / 1000 : "—"', 'd' => 1, 'u' => 'GB'],
  ],
  'how_en' => 'Photos = shooting seconds ÷ interval. Clip length = photos ÷ fps. Each second of real time is sped up interval × fps times.',
  'faq' => [['What interval should I use?', 'Fast clouds or traffic: 1–3 s; sunsets: 3–5 s; stars: shutter time + 1 s; plants or construction: minutes. A 10-second clip at 30 fps needs 300 photos.']],
  'tests' => [[['i' => 2, 'd' => 60, 'fps' => 30, 'mb' => 25], [0 => 60, 1 => 1800, 2 => 60, 3 => 45]], [['i' => 5, 'd' => 180, 'fps' => 25, 'mb' => 10], [0 => 86.4, 1 => 2160]]],
];

$t[] = ['slug' => 'frames-to-timecode-converter', 'cat' => 'media', 'type' => 'calc', 'icon' => 'film',
  'en' => 'Frames to Timecode Converter (and Timecode to Frames)',
  'de' => 'Convert a frame count to SMPTE timecode HH:MM:SS:FF and a timecode back to frames at 24, 25, 30, 50 or 60 fps (non-drop-frame).',
  'kw' => ['frames to timecode', 'timecode to frames', 'timecode calculator', 'frame count to time', 'smpte timecode converter', 'video frames to seconds'],
  'in' => [
    ['k' => 'n', 'en' => 'Frame count', 'v' => 1234],
    ['k' => 'fps', 'en' => 'Frame rate', 'v' => 25, 'opts' => [[24, '24 fps'], [25, '25 fps (PAL)'], [30, '30 fps'], [50, '50 fps'], [60, '60 fps']]],
    ['k' => 'tc', 'en' => 'Timecode to convert (HH:MM:SS:FF)', 'v' => '00:01:00:10', 't' => 'text'],
  ],
  'out' => [
    ['en' => 'Timecode', 'f' => '(function(){' . $tc . 'return tc(v.n,v.fps);})()', 'big' => 1],
    ['en' => 'Duration in seconds', 'f' => 'v.n / v.fps', 'd' => 3, 'u' => 's'],
    ['en' => 'Timecode in frames', 'f' => '(function(){var p=String(v.tc).trim().split(/[:;.]/).map(Number);if(p.length!==4||p.some(isNaN))return "Use HH:MM:SS:FF";return ((p[0]*60+p[1])*60+p[2])*v.fps+p[3];})()', 'fmt' => 'int'],
  ],
  'how_en' => 'Seconds = frames ÷ fps; the leftover frames become FF. Frames = ((HH × 60 + MM) × 60 + SS) × fps + FF. This is non-drop-frame timecode; 29.97 fps drop-frame skips frame numbers and is not covered.',
  'faq' => [['How many frames are in one hour at 25 fps?', '25 × 3,600 = 90,000 frames, which is timecode 01:00:00:00.']],
  'tests' => [[['n' => 90000, 'fps' => 25, 'tc' => '00:01:00:10'], [0 => '01:00:00:00', 1 => 3600, 2 => 1510]], [['n' => 1234, 'fps' => 30, 'tc' => '01:00:00:00'], [0 => '00:00:41:04', 2 => 108000]]],
];

$t[] = ['slug' => 'flash-guide-number-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'zap',
  'en' => 'Flash Guide Number Calculator (Aperture & Flash Distance)',
  'de' => 'Use your flash guide number to find the right aperture for a subject distance, or the farthest distance the flash reaches at an aperture and ISO.',
  'kw' => ['guide number calculator', 'flash guide number', 'flash distance calculator', 'speedlight aperture calculator', 'gn calculator photography', 'manual flash exposure calculator'],
  'in' => [
    ['k' => 'gn', 'en' => 'Guide number (metres, ISO 100)', 'v' => 40],
    ['k' => 'iso', 'en' => 'ISO', 'v' => 100],
    ['k' => 'd', 'en' => 'Subject distance', 'v' => 5, 'u' => 'm'],
    ['k' => 'n', 'en' => 'Aperture you want to use', 'v' => 8, 'u' => 'f/'],
  ],
  'out' => [
    ['en' => 'Aperture for this distance', 'f' => 'v.d > 0 && v.iso > 0 ? v.gn * sqrt(v.iso / 100) / v.d : "—"', 'd' => 1, 'u' => 'f/', 'big' => 1],
    ['en' => 'Max flash distance at your aperture', 'f' => 'v.n > 0 && v.iso > 0 ? v.gn * sqrt(v.iso / 100) / v.n : "—"', 'd' => 2, 'u' => 'm'],
    ['en' => 'Effective guide number at this ISO', 'f' => 'v.iso > 0 ? v.gn * sqrt(v.iso / 100) : "—"', 'd' => 1],
  ],
  'how_en' => 'Guide number = distance × f-number. Raising ISO multiplies GN by √(ISO ÷ 100), so ISO 400 doubles the reach. Works for full-power direct flash in manual mode.',
  'faq' => [['What does GN 40 mean?', 'At ISO 100 the flash correctly lights a subject 5 m away at f/8, or 10 m away at f/4 (5 × 8 = 10 × 4 = 40).']],
  'tests' => [[['gn' => 40, 'iso' => 100, 'd' => 5, 'n' => 8], [0 => 8, 1 => 5, 2 => 40]], [['gn' => 40, 'iso' => 400, 'd' => 5, 'n' => 8], [0 => 16, 1 => 10, 2 => 80]]],
];

$t[] = ['slug' => 'slow-motion-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'clapperboard',
  'en' => 'Slow Motion Calculator (Frame Rate & Playback Duration)',
  'de' => 'Find how much slower a clip plays when shot at 60, 120 or 240 fps and played back at 24, 25 or 30 fps, and how long the final clip becomes.',
  'kw' => ['slow motion calculator', '120fps to 30fps slow motion', 'slow mo frame rate calculator', 'how slow is 240 fps', 'slow motion duration calculator', 'frame rate conversion speed'],
  'in' => [
    ['k' => 'c', 'en' => 'Recorded at', 'v' => 120, 'u' => 'fps'],
    ['k' => 'p', 'en' => 'Played back at', 'v' => 30, 'u' => 'fps'],
    ['k' => 'd', 'en' => 'Real-time length of the action', 'v' => 10, 'u' => 's'],
  ],
  'out' => [
    ['en' => 'Slow-down factor', 'f' => 'v.p > 0 ? v.c / v.p : "—"', 'd' => 2, 'u' => '× slower', 'big' => 1],
    ['en' => 'Final clip length', 'f' => 'v.p > 0 ? v.d * v.c / v.p : "—"', 'd' => 1, 'u' => 's'],
    ['en' => 'Playback speed', 'f' => 'v.c > 0 ? v.p / v.c * 100 : "—"', 'd' => 1, 'u' => '%'],
  ],
  'how_en' => 'Slow-down = recording fps ÷ playback fps. Each real second becomes (recording fps ÷ playback fps) seconds on screen; playback speed = playback fps ÷ recording fps.',
  'faq' => [['How slow is 240 fps on a 24 fps timeline?', '240 ÷ 24 = 10× slower, so speed is 10% and 5 seconds of action fill 50 seconds.']],
  'tests' => [[['c' => 120, 'p' => 30, 'd' => 10], [0 => 4, 1 => 40, 2 => 25]], [['c' => 240, 'p' => 24, 'd' => 5], [0 => 10, 1 => 50, 2 => 10]]],
];

$t[] = ['slug' => 'shutter-angle-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'aperture',
  'en' => 'Shutter Angle Calculator (180° Rule for Video)',
  'de' => 'Convert shutter angle to shutter speed for any frame rate, and check the 180-degree rule for natural motion blur in video.',
  'kw' => ['shutter angle calculator', '180 degree rule calculator', 'shutter speed for 24fps', 'shutter angle to shutter speed', 'video shutter speed calculator', 'motion blur shutter calculator'],
  'in' => [
    ['k' => 'fps', 'en' => 'Frame rate', 'v' => 24, 'u' => 'fps'],
    ['k' => 'a', 'en' => 'Shutter angle', 'v' => 180, 'u' => '°'],
  ],
  'out' => [
    ['en' => 'Shutter speed', 'f' => 'v.fps > 0 && v.a > 0 ? "1/" + round(360 * v.fps / v.a, 1) + " s" : "—"', 'big' => 1],
    ['en' => 'Shutter speed denominator', 'f' => 'v.fps > 0 && v.a > 0 ? 360 * v.fps / v.a : "—"', 'd' => 1],
    ['en' => '180° rule shutter for this frame rate', 'f' => 'v.fps > 0 ? "1/" + (2 * v.fps) + " s" : "—"'],
  ],
  'how_en' => 'Shutter time = (angle ÷ 360) ÷ fps. A 180° shutter is open for half of each frame, giving 1/(2 × fps), the motion blur audiences see as natural.',
  'faq' => [['What shutter speed for 24 fps?', '1/48 s for a 180° shutter; most cameras offer 1/50 s, which is close enough. At 25 fps use 1/50 and at 60 fps 1/120.']],
  'tests' => [[['fps' => 24, 'a' => 180], [0 => '1/48 s', 1 => 48, 2 => '1/48 s']], [['fps' => 25, 'a' => 90], [1 => 100]], [['fps' => 60, 'a' => 180], [1 => 120]]],
];

$t[] = ['slug' => 'nd-filter-exposure-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'sun',
  'en' => 'ND Filter Exposure Calculator (ND8, ND64, ND1000 Shutter)',
  'de' => 'Find the new shutter speed after adding an ND filter (ND2 to ND1000) and how many stops of light it removes — for long exposures and video.',
  'kw' => ['nd filter calculator', 'nd filter exposure calculator', 'nd1000 shutter speed', 'long exposure calculator', 'nd filter stops', 'neutral density filter calculator'],
  'in' => [
    ['k' => 't', 'en' => 'Shutter speed without filter (e.g. 1/125)', 'v' => '1/125', 't' => 'text', 'u' => 's'],
    ['k' => 'nd', 'en' => 'ND filter', 'v' => 1000, 'opts' => [[2, 'ND2 (1 stop)'], [4, 'ND4 (2 stops)'], [8, 'ND8 (3 stops)'], [16, 'ND16 (4 stops)'], [32, 'ND32 (5 stops)'], [64, 'ND64 (6 stops)'], [1000, 'ND1000 (about 10 stops)']]],
  ],
  'out' => [
    ['en' => 'New shutter speed', 'f' => '(function(){' . $sh . $shf . 'var t=sh(v.t);return t>0?shf(t*v.nd):"Enter a shutter speed like 1/125";})()', 'big' => 1],
    ['en' => 'New shutter time in seconds', 'f' => '(function(){' . $sh . 'var t=sh(v.t);return t>0?t*v.nd:"—";})()', 'd' => 3, 'u' => 's'],
    ['en' => 'Light reduction', 'f' => 'Math.log2(v.nd)', 'd' => 2, 'u' => 'stops'],
  ],
  'how_en' => 'An NDx filter passes 1/x of the light, so the shutter must stay open x times longer. Stops = log2(x); ND1000 ≈ 9.97 stops.',
  'faq' => [['What shutter speed with ND1000 if the meter says 1/125?', '1/125 × 1000 = 8 seconds — enough to smooth water and clouds. Use a tripod and cover the viewfinder.']],
  'tests' => [[['t' => '1/125', 'nd' => 1000], [0 => '8 s', 1 => 8, 2 => 9.966]], [['t' => '1/125', 'nd' => 64], [0 => '1/2 s', 1 => 0.512, 2 => 6]], [['t' => '1/60', 'nd' => 8], [0 => '1/8 s']]],
];

$t[] = ['slug' => 'projector-throw-distance-calculator', 'cat' => 'computer', 'type' => 'calc', 'icon' => 'presentation',
  'en' => 'Projector Throw Distance Calculator (Screen Size & Throw Ratio)',
  'de' => 'Find how far to place a projector from the screen for a given screen size and throw ratio, with the screen width and height in metres and feet.',
  'kw' => ['projector throw distance calculator', 'throw ratio calculator', 'projector distance from screen', '100 inch projector distance', 'projector screen size calculator', 'home theatre projector distance'],
  'in' => [
    ['k' => 'd', 'en' => 'Screen diagonal', 'v' => 100, 'u' => 'in'],
    ['k' => 'ar', 'en' => 'Screen format', 'v' => 1, 'opts' => [[1, '16:9'], [2, '16:10'], [3, '4:3']]],
    ['k' => 'tr', 'en' => 'Projector throw ratio', 'v' => 1.5, 'u' => ': 1'],
  ],
  'out' => [
    ['en' => 'Projector distance', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[4,3]}[v.ar];return v.d*A[0]/Math.hypot(A[0],A[1])*0.0254*v.tr;})()', 'd' => 2, 'u' => 'm', 'big' => 1],
    ['en' => 'Distance in feet', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[4,3]}[v.ar];return v.d*A[0]/Math.hypot(A[0],A[1])*v.tr/12;})()', 'd' => 2, 'u' => 'ft'],
    ['en' => 'Screen width', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[4,3]}[v.ar];return v.d*A[0]/Math.hypot(A[0],A[1])*0.0254;})()', 'd' => 2, 'u' => 'm'],
    ['en' => 'Screen height', 'f' => '(function(){var A={1:[16,9],2:[16,10],3:[4,3]}[v.ar];return v.d*A[1]/Math.hypot(A[0],A[1])*0.0254;})()', 'd' => 2, 'u' => 'm'],
  ],
  'how_en' => 'Throw distance = throw ratio × screen width (lens to screen). Screen width = diagonal × W ÷ √(W² + H²). Zoom lenses have a ratio range — check both ends from the manual.',
  'faq' => [['How far should a projector be for a 100-inch screen?', 'A 100-inch 16:9 screen is 2.21 m wide, so a 1.5:1 projector sits about 3.32 m away; a short-throw 0.5:1 model needs only about 1.1 m.']],
  'tests' => [[['d' => 100, 'ar' => 1, 'tr' => 1.5], [0 => 3.3207, 1 => 10.8947, 2 => 2.2138, 3 => 1.2453]], [['d' => 100, 'ar' => 1, 'tr' => 0.5], [0 => 1.1069]]],
];

$t[] = ['slug' => 'led-video-wall-resolution-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'layout-grid',
  'en' => 'LED Video Wall Resolution Calculator (Pixel Pitch P2.5, P3.9)',
  'de' => 'Work out the pixel resolution, number of cabinets and rough viewing distance of an LED video wall or display from its size and pixel pitch.',
  'kw' => ['led wall resolution calculator', 'pixel pitch calculator', 'led screen resolution calculator', 'led video wall calculator', 'p3.9 led screen resolution', 'led display size calculator'],
  'in' => [
    ['k' => 'w', 'en' => 'Wall width', 'v' => 4, 'u' => 'm'],
    ['k' => 'h', 'en' => 'Wall height', 'v' => 2.5, 'u' => 'm'],
    ['k' => 'p', 'en' => 'Pixel pitch', 'v' => 3.91, 'u' => 'mm'],
    ['k' => 'cw', 'en' => 'Cabinet width', 'v' => 500, 'u' => 'mm'],
    ['k' => 'ch', 'en' => 'Cabinet height', 'v' => 500, 'u' => 'mm'],
  ],
  'out' => [
    ['en' => 'Resolution', 'f' => 'v.p > 0 ? floor(v.w * 1000 / v.p) + " × " + floor(v.h * 1000 / v.p) + " px" : "—"', 'big' => 1],
    ['en' => 'Total pixels', 'f' => 'v.p > 0 ? floor(v.w * 1000 / v.p) * floor(v.h * 1000 / v.p) : "—"', 'fmt' => 'int'],
    ['en' => 'Cabinets needed', 'f' => 'v.cw > 0 && v.ch > 0 ? ceil(v.w * 1000 / v.cw - 1e-9) * ceil(v.h * 1000 / v.ch - 1e-9) : "—"', 'fmt' => 'int'],
    ['en' => 'Rough minimum viewing distance', 'f' => 'v.p', 'd' => 1, 'u' => 'm'],
  ],
  'how_en' => 'Pixels across = width in mm ÷ pixel pitch (and the same for height). Cabinets = width ÷ cabinet width × height ÷ cabinet height, rounded up. A common rule of thumb: minimum comfortable viewing distance in metres ≈ pitch in mm.',
  'faq' => [['What pixel pitch do I need for a stage LED wall?', 'If the nearest audience is 3–4 m away, about P3–P4 works; for a boardroom seen from 2 m, P2 or finer. Smaller pitch means more pixels and higher cost.']],
  'tests' => [[['w' => 4, 'h' => 2.5, 'p' => 3.91, 'cw' => 500, 'ch' => 500], [0 => '1023 × 639 px', 1 => 653697, 2 => 40, 3 => 3.91]], [['w' => 6, 'h' => 3, 'p' => 2.6, 'cw' => 500, 'ch' => 1000], [0 => '2307 × 1153 px', 2 => 36]]],
];

$t[] = ['slug' => 'letterbox-black-bars-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'rectangle-horizontal',
  'en' => 'Letterbox & Pillarbox Black Bar Calculator',
  'de' => 'Find the size of the black bars when a video of one aspect ratio (2.39:1, 4:3, 9:16) is fitted on a screen or canvas of another.',
  'kw' => ['letterbox calculator', 'black bars calculator', 'pillarbox calculator', 'cinemascope bars 1920x1080', 'aspect ratio black bar size', '2.39 letterbox height'],
  'in' => [
    ['k' => 'w', 'en' => 'Screen / canvas width', 'v' => 1920, 'u' => 'px'],
    ['k' => 'h', 'en' => 'Screen / canvas height', 'v' => 1080, 'u' => 'px'],
    ['k' => 'r', 'en' => 'Video aspect ratio', 'v' => 2.39, 'opts' => [[2.39, '2.39:1 CinemaScope'], [2.35, '2.35:1'], [1.85, '1.85:1 Flat'], [2, '2:1'], [1.7778, '16:9'], [1.3333, '4:3'], [1, '1:1 square'], [0.8, '4:5'], [0.5625, '9:16 vertical']]],
  ],
  'out' => [
    ['en' => 'Each black bar', 'f' => '(function(){if(!(v.w>0&&v.h>0))return "—";var s=v.w/v.h;if(Math.abs(v.r-s)<0.005)return "No bars — ratios match";return v.r>s?round((v.h-v.w/v.r)/2,1)+" px top and bottom (letterbox)":round((v.w-v.h*v.r)/2,1)+" px left and right (pillarbox)";})()', 'big' => 1],
    ['en' => 'Video picture size', 'f' => '(function(){if(!(v.w>0&&v.h>0))return "—";var s=v.w/v.h;return v.r>=s?v.w+" × "+round(v.w/v.r,1)+" px":round(v.h*v.r,1)+" × "+v.h+" px";})()'],
    ['en' => 'Screen area used by picture', 'f' => 'v.w > 0 && v.h > 0 ? (v.r >= v.w / v.h ? (v.w / v.r) / v.h : (v.h * v.r) / v.w) * 100 : "—"', 'd' => 1, 'u' => '%'],
  ],
  'how_en' => 'If the video is wider than the screen, it fills the width: height = width ÷ ratio, and each bar = (screen height − that) ÷ 2. If narrower, it fills the height and bars go on the sides.',
  'faq' => [['How tall are the bars for a 2.39:1 film on a 1080p screen?', 'The picture is 1920 × 803 px, so each bar is about 138 px tall.']],
  'tests' => [[['w' => 1920, 'h' => 1080, 'r' => 2.39], [0 => '138.3 px top and bottom', 1 => '1920 × 803.3', 2 => 74.38]], [['w' => 1920, 'h' => 1080, 'r' => 1.3333], [0 => '240 px left and right']], [['w' => 1920, 'h' => 1080, 'r' => 1.7778], [0 => 'No bars']]],
];

/* ================= print ================= */
$t[] = ['slug' => 'paper-gsm-to-lbs-converter', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'file-text',
  'en' => 'Paper GSM to lb Converter (Bond, Text & Cover Weight)',
  'de' => 'Convert paper weight in GSM to US pounds for bond, text and cover stock, and pounds back to GSM — for comparing printer and card papers.',
  'kw' => ['gsm to lbs', 'paper weight converter', 'gsm to pound paper', '80 gsm in lbs', 'lb to gsm converter', 'cover stock gsm to lb'],
  'in' => [
    ['k' => 'g', 'en' => 'Paper weight', 'v' => 80, 'u' => 'GSM'],
    ['k' => 'lb', 'en' => 'Weight in pounds to convert to GSM', 'v' => 100, 'u' => 'lb'],
    ['k' => 'ty', 'en' => 'Pound type for that weight', 'v' => 2, 'opts' => [[1, 'Bond / writing (17 × 22 in)'], [2, 'Text / book (25 × 38 in)'], [3, 'Cover (20 × 26 in)']]],
  ],
  'out' => [
    ['en' => 'Bond weight', 'f' => 'v.g * 17 * 22 * 0.00064516 * 500 / 453.59237', 'd' => 1, 'u' => 'lb', 'big' => 1],
    ['en' => 'Text / book weight', 'f' => 'v.g * 25 * 38 * 0.00064516 * 500 / 453.59237', 'd' => 1, 'u' => 'lb'],
    ['en' => 'Cover weight', 'f' => 'v.g * 20 * 26 * 0.00064516 * 500 / 453.59237', 'd' => 1, 'u' => 'lb'],
    ['en' => 'Your pound weight in GSM', 'f' => 'v.lb * 453.59237 / ((({1:[17,22],2:[25,38],3:[20,26]})[v.ty][0] * ({1:[17,22],2:[25,38],3:[20,26]})[v.ty][1]) * 0.00064516 * 500)', 'd' => 1, 'u' => 'GSM'],
  ],
  'how_en' => 'US basis weight is the weight in pounds of 500 sheets of the basic sheet size (bond 17 × 22 in, text 25 × 38 in, cover 20 × 26 in). lb = GSM × sheet area (m²) × 500 ÷ 453.59 g.',
  'faq' => [['Is 80 GSM the same as 20 lb?', 'Close: 80 GSM is about 21.3 lb bond, and 20 lb bond is about 75 GSM. Normal Indian copier paper (70–75 GSM) is close to US 20 lb.']],
  'tests' => [[['g' => 80, 'lb' => 100, 'ty' => 2], [0 => 21.28, 1 => 54.05, 2 => 29.58, 3 => 148.01]], [['g' => 300, 'lb' => 20, 'ty' => 1], [2 => 110.94, 3 => 75.19]], [['g' => 80, 'lb' => 80, 'ty' => 3], [3 => 216.33]]],
];

$t[] = ['slug' => 'total-ink-coverage-calculator', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'droplets',
  'en' => 'Total Ink Coverage (TAC) Calculator for CMYK Print',
  'de' => 'Add up the C, M, Y and K percentages of a colour to get total area coverage (TAC) and check it against your press or paper limit before printing.',
  'kw' => ['total ink coverage calculator', 'tac calculator cmyk', 'total area coverage', 'ink limit check', 'rich black cmyk values', 'cmyk ink coverage 300%'],
  'in' => [
    ['k' => 'c', 'en' => 'Cyan', 'v' => 60, 'u' => '%'],
    ['k' => 'm', 'en' => 'Magenta', 'v' => 40, 'u' => '%'],
    ['k' => 'y', 'en' => 'Yellow', 'v' => 40, 'u' => '%'],
    ['k' => 'k', 'en' => 'Black (K)', 'v' => 100, 'u' => '%'],
    ['k' => 'lim', 'en' => 'Ink limit for your paper / press', 'v' => 300, 'u' => '%'],
  ],
  'out' => [
    ['en' => 'Total ink coverage', 'f' => 'v.c + v.m + v.y + v.k', 'd' => 0, 'u' => '%', 'big' => 1],
    ['en' => 'Check', 'f' => 'v.c + v.m + v.y + v.k <= v.lim ? "Within limit (" + (v.lim - v.c - v.m - v.y - v.k) + "% to spare)" : "Over limit by " + (v.c + v.m + v.y + v.k - v.lim) + "% — reduce C, M or Y"'],
  ],
  'how_en' => 'TAC = C% + M% + Y% + K% for the darkest area of the design (maximum 400%). Printers set limits — often around 300% for coated and lower for uncoated or newsprint; ask your press.',
  'faq' => [['What is a safe rich black?', 'A common rich black is C60 M40 Y40 K100 (240%), which stays under typical limits while looking deeper than 100% K alone.']],
  'tests' => [[['c' => 60, 'm' => 40, 'y' => 40, 'k' => 100, 'lim' => 300], [0 => 240, 1 => 'Within limit (60% to spare)']], [['c' => 100, 'm' => 100, 'y' => 100, 'k' => 100, 'lim' => 300], [0 => 400, 1 => 'Over limit by 100%']]],
];

$t[] = ['slug' => 'booklet-page-count-calculator', 'cat' => 'printing', 'type' => 'calc', 'icon' => 'book-open',
  'en' => 'Booklet Page Count Calculator (Saddle Stitch, Multiple of 4)',
  'de' => 'Round a booklet or magazine page count up to a multiple of 4, see how many blank pages to add and how many sheets each copy and the whole order needs.',
  'kw' => ['booklet page calculator', 'saddle stitch page count', 'pages multiple of 4', 'booklet printing sheets calculator', 'magazine page count calculator', 'how many sheets for booklet'],
  'in' => [
    ['k' => 'p', 'en' => 'Pages in your file (including cover)', 'v' => 30],
    ['k' => 'n', 'en' => 'Copies', 'v' => 50],
  ],
  'out' => [
    ['en' => 'Pages to print', 'f' => 'ceil(max(v.p, 1) / 4) * 4', 'fmt' => 'int', 'big' => 1],
    ['en' => 'Blank pages to add', 'f' => 'ceil(max(v.p, 1) / 4) * 4 - v.p', 'fmt' => 'int'],
    ['en' => 'Folded sheets per copy', 'f' => 'ceil(max(v.p, 1) / 4)', 'fmt' => 'int'],
    ['en' => 'Sheets for all copies', 'f' => 'ceil(max(v.p, 1) / 4) * v.n', 'fmt' => 'int'],
  ],
  'how_en' => 'In a saddle-stitched booklet every sheet is folded once and gives 4 pages, so the page count must be a multiple of 4. Sheets per copy = pages ÷ 4 (each sheet as large as two pages side by side).',
  'faq' => [['My file has 30 pages — what do I do?', 'Make it 32 by adding 2 blank or notes pages (often inside the back cover). It then prints on 8 folded sheets per copy.']],
  'tests' => [[['p' => 30, 'n' => 50], [0 => 32, 1 => 2, 2 => 8, 3 => 400]], [['p' => 16, 'n' => 100], [0 => 16, 1 => 0, 2 => 4, 3 => 400]], [['p' => 1, 'n' => 1], [0 => 4, 1 => 3]]],
];

$t[] = ['slug' => 'crop-to-aspect-ratio-calculator', 'cat' => 'media', 'type' => 'calc', 'icon' => 'crop',
  'en' => 'Crop to Aspect Ratio Calculator (Largest Crop Size)',
  'de' => 'Find the largest crop of a photo for a target ratio like 1:1, 4:5, 16:9 or 9:16, and how much of the image is cut away.',
  'kw' => ['crop to aspect ratio calculator', 'crop image to 16:9 size', 'instagram 4:5 crop size', 'largest crop calculator', 'photo crop ratio calculator', 'crop dimensions calculator'],
  'in' => [
    ['k' => 'w', 'en' => 'Image width', 'v' => 4000, 'u' => 'px'],
    ['k' => 'h', 'en' => 'Image height', 'v' => 3000, 'u' => 'px'],
    ['k' => 'a', 'en' => 'Target ratio width', 'v' => 16],
    ['k' => 'b', 'en' => 'Target ratio height', 'v' => 9],
  ],
  'out' => [
    ['en' => 'Largest crop', 'f' => 'v.a > 0 && v.b > 0 && v.h > 0 ? (v.w / v.h > v.a / v.b ? floor(v.h * v.a / v.b) + " × " + v.h : v.w + " × " + floor(v.w * v.b / v.a)) + " px" : "—"', 'big' => 1],
    ['en' => 'Crop width', 'f' => 'v.a > 0 && v.b > 0 && v.h > 0 ? (v.w / v.h > v.a / v.b ? floor(v.h * v.a / v.b) : v.w) : "—"', 'fmt' => 'int', 'u' => 'px'],
    ['en' => 'Crop height', 'f' => 'v.a > 0 && v.b > 0 && v.h > 0 ? (v.w / v.h > v.a / v.b ? v.h : floor(v.w * v.b / v.a)) : "—"', 'fmt' => 'int', 'u' => 'px'],
    ['en' => 'Image area cut away', 'f' => 'v.a > 0 && v.b > 0 && v.w > 0 && v.h > 0 ? (1 - (v.w / v.h > v.a / v.b ? v.h * v.a / v.b / v.w : v.w * v.b / v.a / v.h)) * 100 : "—"', 'd' => 1, 'u' => '%'],
  ],
  'how_en' => 'If the photo is wider than the target ratio, keep the full height and crop the width to height × a/b; otherwise keep the full width and crop the height to width × b/a.',
  'faq' => [['What crop size for an Instagram portrait post?', 'Instagram portrait is 4:5. From a 6000 × 4000 photo the largest 4:5 crop is 3200 × 4000 px, which you can then resize to 1080 × 1350.']],
  'tests' => [[['w' => 4000, 'h' => 3000, 'a' => 16, 'b' => 9], [0 => '4000 × 2250 px', 2 => 2250, 3 => 25]], [['w' => 6000, 'h' => 4000, 'a' => 4, 'b' => 5], [0 => '3200 × 4000 px', 1 => 3200]], [['w' => 1920, 'h' => 1080, 'a' => 1, 'b' => 1], [1 => 1080, 3 => 43.75]]],
];

return ['tools' => $t];
