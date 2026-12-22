<?php
/** KRISHNA TOOLS — maths, statistics, science & student pack (batch Dec 2026). */

// shared JS snippets (kept on one line each)
$gcd = 'function g(a,b){a=Math.abs(a);b=Math.abs(b);while(b){var t=b;b=a%b;a=t;}return a;}';
$isP = 'function isP(n){if(n<2)return false;if(n<4)return true;if(n%2===0||n%3===0)return false;for(var i=5;i*i<=n;i+=6){if(n%i===0||n%(i+2)===0)return false;}return true;}';
$spf = 'function spf(n){if(n%2===0)return 2;for(var i=3;i*i<=n;i+=2){if(n%i===0)return i;}return n;}';
$fm = 'function fm(x){return String(+(+x).toFixed(4));}';
$sorted = 'var a=nums(v.t).slice().sort(function(x,y){return x-y;});';
$pctInc = 'function pc(a,p){if(!a.length)return NaN;var r=p/100*(a.length-1),lo=Math.floor(r),hi=Math.ceil(r);return a[lo]+(r-lo)*(a[hi]-a[lo]);}';
$phi = 'function Phi(z){var t=1/(1+0.2316419*Math.abs(z));var d=0.3989422804014327*Math.exp(-z*z/2);var p=d*t*(0.319381530+t*(-0.356563782+t*(1.781477937+t*(-1.821255978+t*1.330274429))));return z>0?1-p:p;}';
$binom = 'function lf(n){var s=0;for(var i=2;i<=n;i++)s+=Math.log(i);return s;}function pm(n,k,p){if(k<0||k>n)return 0;if(p<=0)return k===0?1:0;if(p>=1)return k===n?1:0;return Math.exp(lf(n)-lf(k)-lf(n-k)+k*Math.log(p)+(n-k)*Math.log(1-p));}';
$dice = 'function dist(n,s){n=Math.max(1,Math.min(20,Math.round(n)));s=Math.max(2,Math.min(100,Math.round(s)));var w=[1];for(var d=0;d<n;d++){var nw=new Array(w.length+s).fill(0);for(var i=0;i<w.length;i++){if(!w[i])continue;for(var f=1;f<=s;f++)nw[i+f]+=w[i];}w=nw;}return {w:w,tot:Math.pow(s,n)};}';
$sig = 'function sf(t){var s=String(t).trim().replace(/,/g,"").replace(/^[+-]/,"");s=s.split(/[eE]/)[0];if(!/^\\d*\\.?\\d*$/.test(s)||!/\\d/.test(s))return NaN;if(s.indexOf(".")>=0){var d=s.replace(".","").replace(/^0+/,"");return d.length;}var d2=s.replace(/^0+/,"").replace(/0+$/,"");return d2.length;}';
$toPlain = 'function pl(x){if(!isFinite(x))return "—";return x.toLocaleString("en-US",{maximumFractionDigits:20,useGrouping:false});}';
$sci = 'function sp(x){if(x===0)return {m:0,e:0};var s=x.toExponential();var p=s.split("e");return {m:+p[0],e:+p[1]};}';
$frac = $gcd . 'function fr(t){var s=String(t).trim().replace(/,/g,"");var m=/^([+-]?)(\\d*)(?:\\.(\\d*))?$/.exec(s);if(!m||(m[2]===""&&!(m[3]||"")))return null;var dec=m[3]||"";var den=Math.pow(10,dec.length);var num=Number((m[2]||"0")+dec);var k=g(num,den)||1;return {s:m[1]==="-"&&num?-1:1,n:num/k,d:den/k};}';
$atoms = '{H:1.008,He:4.0026,Li:6.94,Be:9.0122,B:10.81,C:12.011,N:14.007,O:15.999,F:18.998,Ne:20.180,Na:22.990,Mg:24.305,Al:26.982,Si:28.085,P:30.974,S:32.06,Cl:35.45,Ar:39.948,K:39.098,Ca:40.078,Sc:44.956,Ti:47.867,V:50.942,Cr:51.996,Mn:54.938,Fe:55.845,Co:58.933,Ni:58.693,Cu:63.546,Zn:65.38,Ga:69.723,Ge:72.630,As:74.922,Se:78.971,Br:79.904,Kr:83.798,Rb:85.468,Sr:87.62,Y:88.906,Zr:91.224,Nb:92.906,Mo:95.95,Ru:101.07,Rh:102.91,Pd:106.42,Ag:107.87,Cd:112.41,In:114.82,Sn:118.71,Sb:121.76,Te:127.60,I:126.90,Xe:131.29,Cs:132.91,Ba:137.33,La:138.91,Ce:140.12,Nd:144.24,Sm:150.36,Gd:157.25,Hf:178.49,Ta:180.95,W:183.84,Re:186.21,Os:190.23,Ir:192.22,Pt:195.08,Au:196.97,Hg:200.59,Tl:204.38,Pb:207.2,Bi:208.98,Th:232.04,U:238.03}';
$mm = 'function mm(f){var W=' . $atoms . ';var parts=String(f).replace(/\\s+/g,"").split(/[·.*]/);var tot={};for(var pi=0;pi<parts.length;pi++){var s=parts[pi];if(!s)continue;var cm=/^(\\d+)/.exec(s);var coef=cm?+cm[1]:1;if(cm)s=s.slice(cm[1].length);var st=[{}];var re=/([A-Z][a-z]?)(\\d*)|([(\\[])|([)\\]])(\\d*)|(.)/g;var m;while((m=re.exec(s))){if(m[6]!==undefined)return {err:"Cannot read \"" + m[6] + "\""};if(m[1]){if(!(m[1] in W))return {err:"Unknown element: "+m[1]};var c=st[st.length-1];c[m[1]]=(c[m[1]]||0)+(m[2]?+m[2]:1);}else if(m[3]){st.push({});}else if(m[4]){if(st.length<2)return {err:"Unmatched bracket"};var top=st.pop(),k=m[5]?+m[5]:1,c2=st[st.length-1];for(var e in top)c2[e]=(c2[e]||0)+top[e]*k;}}if(st.length!==1)return {err:"Unmatched bracket"};for(var e2 in st[0])tot[e2]=(tot[e2]||0)+st[0][e2]*coef;}var M=0,n=0;for(var e3 in tot){M+=tot[e3]*W[e3];n+=tot[e3];}if(!n)return {err:"Enter a formula like H2SO4"};return {M:M,tot:tot,W:W,n:n};}';
$unitPick = 'function up(x,u){var L=u==="m"?[[1e3,"km"],[1,"m"],[1e-2,"cm"],[1e-3,"mm"],[1e-6,"µm"],[1e-9,"nm"],[1e-12,"pm"]]:[[1e12,"THz"],[1e9,"GHz"],[1e6,"MHz"],[1e3,"kHz"],[1,"Hz"]];for(var i=0;i<L.length;i++){if(Math.abs(x)>=L[i][0]||i===L.length-1)return String(+(x/L[i][0]).toPrecision(5))+" "+L[i][1];}}';

$t = [];

/* ---------------- number theory ---------------- */
$t[] = ['slug' => 'prime-number-checker', 'cat' => 'student', 'type' => 'calc', 'icon' => 'hash',
  'en' => 'Prime Number Checker (Is It Prime? + Next Prime)',
  'de' => 'Check whether any whole number is prime or composite, see its smallest factor, and find the next and previous prime numbers.',
  'kw' => ['prime number checker', 'is it a prime number', 'prime number calculator', 'next prime number', 'check prime number online', 'prime or composite number checker'],
  'in' => [['k' => 'n', 'en' => 'Whole number', 'v' => 97]],
  'out' => [
    ['en' => 'Result', 'f' => '(function(){' . $isP . $spf . 'var n=Math.round(v.n);if(n<2)return "Not prime (prime numbers start at 2)";return isP(n)?"Prime number":"Not prime — composite (divisible by "+spf(n)+")";})()', 'big' => 1],
    ['en' => 'Smallest prime factor', 'f' => '(function(){' . $spf . 'var n=Math.round(v.n);return n<2?"None":String(spf(n));})()'],
    ['en' => 'Next prime number', 'f' => '(function(){' . $isP . 'var n=Math.max(1,Math.round(v.n))+1;while(!isP(n))n++;return n;})()', 'fmt' => 'int'],
    ['en' => 'Previous prime number', 'f' => '(function(){' . $isP . 'var n=Math.round(v.n)-1;while(n>=2&&!isP(n))n--;return n<2?"None":String(n);})()'],
  ],
  'how_en' => 'A prime has exactly two factors, 1 and itself. The number is divided by 2, 3 and every 6k ± 1 up to its square root; if none divides it, it is prime.',
  'faq' => [['Is 1 a prime number?', 'No. 1 has only one factor, so it is neither prime nor composite. The smallest prime is 2, the only even prime.']],
  'tests' => [[['n' => 97], [0 => 'Prime number', 2 => 101, 3 => '89']], [['n' => 91], [0 => 'composite', 1 => '7', 2 => 97]], [['n' => 1], [0 => 'Not prime', 2 => 2]], [['n' => 2], [0 => 'Prime number', 2 => 3, 3 => 'None']]],
];

$t[] = ['slug' => 'prime-factorization-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'hash',
  'en' => 'Prime Factorization Calculator (Factor Tree Result)',
  'de' => 'Break any whole number into its prime factors in power form (like 2^3 × 3^2 × 5), with the number of divisors and their sum.',
  'kw' => ['prime factorization calculator', 'prime factors of a number', 'prime factorisation', 'factor tree calculator', 'prime factorization of 360', 'number of divisors calculator'],
  'in' => [['k' => 'n', 'en' => 'Whole number (2 or more)', 'v' => 360]],
  'out' => [
    ['en' => 'Prime factorization (power form)', 'f' => '(function(){var n=Math.round(v.n);if(n<2)return "No prime factors (enter 2 or more)";var r=[];for(var p=2;p*p<=n;p++){var e=0;while(n%p===0){n/=p;e++;}if(e)r.push(p+(e>1?"^"+e:""));}if(n>1)r.push(String(n));return r.join(" × ");})()', 'big' => 1],
    ['en' => 'As a product of primes', 'f' => '(function(){var n=Math.round(v.n);if(n<2)return "—";var r=[];for(var p=2;p*p<=n;p++){while(n%p===0){n/=p;r.push(p);}}if(n>1)r.push(n);return r.join(" × ");})()'],
    ['en' => 'Distinct prime factors', 'f' => '(function(){var n=Math.round(v.n);if(n<2)return "None";var r=[];for(var p=2;p*p<=n;p++){if(n%p===0){r.push(p);while(n%p===0)n/=p;}}if(n>1)r.push(n);return r.join(", ");})()'],
    ['en' => 'Number of divisors', 'f' => '(function(){var n=Math.round(v.n);if(n<1)return 0;var c=1;for(var p=2;p*p<=n;p++){var e=0;while(n%p===0){n/=p;e++;}c*=e+1;}if(n>1)c*=2;return c;})()', 'fmt' => 'int'],
    ['en' => 'Sum of all divisors', 'f' => '(function(){var n=Math.round(v.n);if(n<1)return 0;var s=1;for(var p=2;p*p<=n;p++){var e=0,t=1,pw=1;while(n%p===0){n/=p;pw*=p;t+=pw;e++;}s*=t;}if(n>1)s*=1+n;return s;})()', 'fmt' => 'int'],
  ],
  'how_en' => 'The number is divided by the smallest prime that fits (2, 3, 5, 7 …) again and again until 1 is left. If n = p^a × q^b …, it has (a+1)(b+1)… divisors.',
  'faq' => [['What is the prime factorization of 360?', '360 = 2^3 × 3^2 × 5 = 2 × 2 × 2 × 3 × 3 × 5. It has (3+1)(2+1)(1+1) = 24 divisors.']],
  'tests' => [[['n' => 360], [0 => '2^3 × 3^2 × 5', 1 => '2 × 2 × 2 × 3 × 3 × 5', 2 => '2, 3, 5', 3 => 24, 4 => 1170]], [['n' => 97], [0 => '97', 3 => 2, 4 => 98]], [['n' => 1024], [0 => '2^10', 3 => 11]]],
];

$t[] = ['slug' => 'factors-of-a-number-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'list-ordered',
  'en' => 'Factors of a Number Calculator (All Factors & Factor Pairs)',
  'de' => 'List every factor (divisor) of a whole number, its factor pairs, how many factors it has and their sum — handy for HCF and maths homework.',
  'kw' => ['factors of a number', 'factor calculator', 'find all factors', 'factors of 36', 'factor pairs calculator', 'divisors of a number'],
  'in' => [['k' => 'n', 'en' => 'Whole number', 'v' => 36]],
  'out' => [
    ['en' => 'All factors', 'f' => '(function(){var n=Math.round(Math.abs(v.n));if(n<1)return "Enter a whole number above 0";var lo=[],hi=[];for(var i=1;i*i<=n;i++){if(n%i===0){lo.push(i);if(i!==n/i)hi.unshift(n/i);}}return lo.concat(hi).join(", ");})()', 'big' => 1],
    ['en' => 'Number of factors', 'f' => '(function(){var n=Math.round(Math.abs(v.n)),c=0;for(var i=1;i*i<=n;i++){if(n%i===0)c+=(i===n/i)?1:2;}return c;})()', 'fmt' => 'int'],
    ['en' => 'Factor pairs', 'f' => '(function(){var n=Math.round(Math.abs(v.n));if(n<1)return "—";var r=[];for(var i=1;i*i<=n;i++){if(n%i===0)r.push(i+" × "+(n/i));}return r.join(", ");})()'],
    ['en' => 'Sum of factors', 'f' => '(function(){var n=Math.round(Math.abs(v.n)),s=0;for(var i=1;i*i<=n;i++){if(n%i===0){s+=i;if(i!==n/i)s+=n/i;}}return s;})()', 'fmt' => 'int'],
  ],
  'how_en' => 'Every number from 1 up to the square root of n is tried; when i divides n, both i and n ÷ i are factors. A perfect square has an odd number of factors.',
  'tests' => [[['n' => 36], [0 => '1, 2, 3, 4, 6, 9, 12, 18, 36', 1 => 9, 2 => '6 × 6', 3 => 91]], [['n' => 13], [0 => '1, 13', 1 => 2, 3 => 14]], [['n' => 100], [1 => 9, 3 => 217]]],
];

$t[] = ['slug' => 'factorial-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'calculator',
  'en' => 'Factorial Calculator (n!) – Exact Value & Digits',
  'de' => 'Find n! (n factorial) exactly for n up to 1000, with the number of digits, trailing zeros and the value in scientific notation.',
  'kw' => ['factorial calculator', 'n factorial', 'factorial of 100', 'factorial formula', 'trailing zeros in factorial', 'how to calculate factorial'],
  'in' => [['k' => 'n', 'en' => 'n (whole number, 0 to 1000)', 'v' => 10]],
  'out' => [
    ['en' => 'n! (exact)', 'f' => '(function(){var n=Math.round(v.n);if(n<0)return "Factorial is not defined for negative numbers";if(n>1000)return "Too large to show — see digits below";var f=BigInt(1);for(var i=2;i<=n;i++)f*=BigInt(i);return f.toString().replace(/\\B(?=(\\d{3})+(?!\\d))/g,",");})()', 'big' => 1],
    ['en' => 'Number of digits', 'f' => '(function(){var n=Math.round(v.n),s=0;for(var i=2;i<=n;i++)s+=Math.log10(i);return Math.floor(s+1e-9)+1;})()', 'fmt' => 'int'],
    ['en' => 'Trailing zeros', 'f' => '(function(){var n=Math.max(0,Math.round(v.n)),z=0;for(var p=5;p<=n;p*=5)z+=Math.floor(n/p);return z;})()', 'fmt' => 'int'],
    ['en' => 'Scientific notation', 'f' => '(function(){var n=Math.max(0,Math.round(v.n)),s=0;for(var i=2;i<=n;i++)s+=Math.log10(i);var e=Math.floor(s+1e-9);return (Math.pow(10,s-e)).toFixed(6)+" × 10^"+e;})()'],
  ],
  'how_en' => 'n! = 1 × 2 × 3 × … × n, and 0! = 1. Trailing zeros = ⌊n/5⌋ + ⌊n/25⌋ + ⌊n/125⌋ + …; digits = ⌊log10(n!)⌋ + 1.',
  'faq' => [['Why is 0! equal to 1?', 'There is exactly one way to arrange zero objects, and keeping 0! = 1 makes formulas like n! = n × (n−1)! and nCr work for every n.']],
  'tests' => [[['n' => 10], [0 => '3,628,800', 1 => 7, 2 => 2]], [['n' => 25], [0 => '15,511,210,043,330,985,984,000,000', 1 => 26, 2 => 6]], [['n' => 0], [0 => '1', 1 => 1, 2 => 0]], [['n' => 100], [1 => 158, 2 => 24, 3 => '9.332622 × 10^157']]],
];

$t[] = ['slug' => 'permutation-combination-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'shapes',
  'en' => 'Permutation & Combination Calculator (nPr and nCr)',
  'de' => 'Find nPr (arrangements) and nCr (selections) for any n and r, plus the counts when repetition is allowed — for maths, probability and lottery odds.',
  'kw' => ['ncr calculator', 'npr calculator', 'permutation and combination calculator', 'combination calculator', 'permutation calculator', 'ncr formula class 11'],
  'in' => [['k' => 'n', 'en' => 'Total items (n)', 'v' => 10], ['k' => 'r', 'en' => 'Items chosen (r)', 'v' => 3]],
  'out' => [
    ['en' => 'Combinations nCr (order does not matter)', 'f' => '(function(){var n=Math.round(v.n),r=Math.round(v.r);if(r<0||n<0||r>n)return 0;r=Math.min(r,n-r);var c=1;for(var i=1;i<=r;i++)c=c*(n-r+i)/i;return Math.round(c);})()', 'fmt' => 'int', 'big' => 1],
    ['en' => 'Permutations nPr (order matters)', 'f' => '(function(){var n=Math.round(v.n),r=Math.round(v.r);if(r<0||n<0||r>n)return 0;var p=1;for(var i=0;i<r;i++)p*=n-i;return p;})()', 'fmt' => 'int'],
    ['en' => 'Permutations with repetition (n^r)', 'f' => 'pow(Math.max(0,round(v.n)), Math.max(0,round(v.r)))', 'fmt' => 'int'],
    ['en' => 'Combinations with repetition', 'f' => '(function(){var n=Math.round(v.n),r=Math.round(v.r);if(n<1||r<0)return 0;var N=n+r-1,k=Math.min(r,N-r),c=1;for(var i=1;i<=k;i++)c=c*(N-k+i)/i;return Math.round(c);})()', 'fmt' => 'int'],
  ],
  'how_en' => 'nPr = n! ÷ (n − r)! and nCr = n! ÷ (r! × (n − r)!). With repetition: n^r arrangements and (n + r − 1)C r selections.',
  'faq' => [['How many ways can 5 cards be drawn from 52?', '52C5 = 2,598,960 different hands when order does not matter; 52P5 = 311,875,200 when it does.']],
  'tests' => [[['n' => 10, 'r' => 3], [0 => 120, 1 => 720, 2 => 1000, 3 => 220]], [['n' => 52, 'r' => 5], [0 => 2598960, 1 => 311875200]], [['n' => 5, 'r' => 0], [0 => 1, 1 => 1]], [['n' => 3, 'r' => 5], [0 => 0, 1 => 0]]],
];

/* ---------------- statistics ---------------- */
$t[] = ['slug' => 'standard-deviation-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'sigma',
  'en' => 'Standard Deviation Calculator (Population & Sample)',
  'de' => 'Paste a list of numbers to get the standard deviation and variance for both population (σ) and sample (s), with the mean and count.',
  'kw' => ['standard deviation calculator', 'variance calculator', 'sample standard deviation', 'population standard deviation', 'how to find standard deviation', 'sd calculator statistics'],
  'in' => [['k' => 't', 'en' => 'Numbers (separated by commas, spaces or new lines)', 't' => 'textarea', 'full' => 1, 'v' => '2, 4, 4, 4, 5, 5, 7, 9']],
  'out' => [
    ['en' => 'Population standard deviation (σ)', 'f' => '(function(){var a=nums(v.t),n=a.length;if(!n)return 0;var m=a.reduce(function(s,x){return s+x;},0)/n;return Math.sqrt(a.reduce(function(s,x){return s+(x-m)*(x-m);},0)/n);})()', 'd' => 4, 'big' => 1],
    ['en' => 'Sample standard deviation (s)', 'f' => '(function(){var a=nums(v.t),n=a.length;if(n<2)return 0;var m=a.reduce(function(s,x){return s+x;},0)/n;return Math.sqrt(a.reduce(function(s,x){return s+(x-m)*(x-m);},0)/(n-1));})()', 'd' => 4],
    ['en' => 'Population variance (σ²)', 'f' => '(function(){var a=nums(v.t),n=a.length;if(!n)return 0;var m=a.reduce(function(s,x){return s+x;},0)/n;return a.reduce(function(s,x){return s+(x-m)*(x-m);},0)/n;})()', 'd' => 4],
    ['en' => 'Sample variance (s²)', 'f' => '(function(){var a=nums(v.t),n=a.length;if(n<2)return 0;var m=a.reduce(function(s,x){return s+x;},0)/n;return a.reduce(function(s,x){return s+(x-m)*(x-m);},0)/(n-1);})()', 'd' => 4],
    ['en' => 'Mean', 'f' => '(function(){var a=nums(v.t);return a.length?a.reduce(function(s,x){return s+x;},0)/a.length:0;})()', 'd' => 4],
    ['en' => 'Count of numbers', 'f' => 'nums(v.t).length', 'fmt' => 'int'],
  ],
  'how_en' => 'Find the mean, add up the squared differences from the mean, then divide by n (population) or n − 1 (sample) to get the variance. Standard deviation is its square root.',
  'faq' => [['Should I use population or sample standard deviation?', 'Use population (σ) when your list is the whole group. Use sample (s, divide by n − 1) when the numbers are a sample drawn from a bigger group — most school and lab data.']],
  'tests' => [[['t' => '2, 4, 4, 4, 5, 5, 7, 9'], [0 => 2, 1 => 2.13809, 2 => 4, 3 => 4.571429, 4 => 5, 5 => 8]], [['t' => '10 10 10'], [0 => 0, 1 => 0, 4 => 10]], [['t' => '1, 2, 3, 4'], [0 => 1.118034, 1 => 1.290994]]],
];

$t[] = ['slug' => 'weighted-average-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'scale',
  'en' => 'Weighted Average Calculator (Values & Weights)',
  'de' => 'Enter a list of values and their weights to get the weighted average (weighted mean), the total weight and the plain average for comparison.',
  'kw' => ['weighted average calculator', 'weighted mean calculator', 'how to calculate weighted average', 'weighted average formula', 'weighted average marks', 'weighted score calculator'],
  'in' => [
    ['k' => 'x', 'en' => 'Values (comma separated)', 't' => 'text', 'v' => '80, 90, 70'],
    ['k' => 'w', 'en' => 'Weights in the same order', 't' => 'text', 'v' => '20, 30, 50'],
  ],
  'out' => [
    ['en' => 'Weighted average', 'f' => '(function(){var x=nums(v.x),w=nums(v.w),n=Math.min(x.length,w.length),s=0,sw=0;for(var i=0;i<n;i++){s+=x[i]*w[i];sw+=w[i];}return sw?s/sw:0;})()', 'd' => 4, 'big' => 1],
    ['en' => 'Total of weights', 'f' => '(function(){var x=nums(v.x),w=nums(v.w),n=Math.min(x.length,w.length),sw=0;for(var i=0;i<n;i++)sw+=w[i];return sw;})()'],
    ['en' => 'Simple (unweighted) average', 'f' => '(function(){var x=nums(v.x);return x.length?x.reduce(function(s,y){return s+y;},0)/x.length:0;})()', 'd' => 4],
    ['en' => 'Pairs used', 'f' => 'Math.min(nums(v.x).length, nums(v.w).length)', 'fmt' => 'int'],
  ],
  'how_en' => 'Weighted average = Σ(value × weight) ÷ Σ(weight). Weights can be percentages, credits, quantities or any numbers — they do not need to add up to 100.',
  'tests' => [[['x' => '80, 90, 70', 'w' => '20, 30, 50'], [0 => 78, 1 => 100, 2 => 80, 3 => 3]], [['x' => '4, 3', 'w' => '3, 1'], [0 => 3.75]], [['x' => '5', 'w' => '0'], [0 => 0]]],
];

$t[] = ['slug' => 'percentage-error-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'percent',
  'en' => 'Percentage Error Calculator (Measured vs True Value)',
  'de' => 'Find the percentage error between a measured (experimental) value and the true (accepted) value, with absolute and relative error — for physics and chemistry practicals.',
  'kw' => ['percentage error calculator', 'percent error formula', 'percent error calculator', 'experimental error calculator', 'relative error calculator', 'how to calculate percentage error'],
  'in' => [['k' => 'm', 'en' => 'Measured / experimental value', 'v' => 9.6], ['k' => 'a', 'en' => 'True / accepted value', 'v' => 9.81]],
  'out' => [
    ['en' => 'Percentage error', 'f' => 'v.a ? abs(v.m - v.a) / abs(v.a) * 100 : 0', 'fmt' => 'pct', 'd' => 3, 'big' => 1],
    ['en' => 'Absolute error', 'f' => 'abs(v.m - v.a)', 'd' => 4],
    ['en' => 'Relative error', 'f' => 'v.a ? abs(v.m - v.a) / abs(v.a) : 0', 'd' => 5],
    ['en' => 'Direction', 'f' => 'v.m > v.a ? "Measured value is higher than true value" : (v.m < v.a ? "Measured value is lower than true value" : "Exact match")'],
  ],
  'how_en' => 'Percentage error = |measured − true| ÷ |true| × 100. Absolute error is |measured − true|; relative error is the same ratio without × 100.',
  'tests' => [[['m' => 9.6, 'a' => 9.81], [0 => 2.14067, 1 => 0.21, 2 => 0.0214067]], [['m' => 105, 'a' => 100], [0 => 5, 3 => 'higher']], [['m' => 5, 'a' => 0], [0 => 0]]],
];

$t[] = ['slug' => 'z-score-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'chart-line',
  'en' => 'Z-Score Calculator (with Percentile & Probability)',
  'de' => 'Find the z-score (standard score) of a value from the mean and standard deviation, with its percentile and the area to the left and right on the normal curve.',
  'kw' => ['z score calculator', 'z score formula', 'standard score calculator', 'z score to percentile', 'normal distribution calculator', 'z table calculator'],
  'in' => [['k' => 'x', 'en' => 'Value (x)', 'v' => 85], ['k' => 'm', 'en' => 'Mean (μ)', 'v' => 70], ['k' => 's', 'en' => 'Standard deviation (σ)', 'v' => 10]],
  'out' => [
    ['en' => 'Z-score', 'f' => 'v.s ? (v.x - v.m) / v.s : 0', 'd' => 4, 'big' => 1],
    ['en' => 'Percentile (area to the left)', 'f' => '(function(){' . $phi . 'return v.s ? Phi((v.x - v.m) / v.s) * 100 : 50;})()', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'Area to the right P(X > x)', 'f' => '(function(){' . $phi . 'return v.s ? (1 - Phi((v.x - v.m) / v.s)) * 100 : 50;})()', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'Two-tailed probability', 'f' => '(function(){' . $phi . 'return v.s ? 2 * (1 - Phi(Math.abs(v.x - v.m) / v.s)) * 100 : 100;})()', 'fmt' => 'pct', 'd' => 3],
  ],
  'how_en' => 'z = (x − μ) ÷ σ. The percentile is the area under the standard normal curve to the left of z (computed with a high-accuracy approximation, error below 0.00001%).',
  'faq' => [['What does a z-score of 1.5 mean?', 'The value is 1.5 standard deviations above the mean, higher than about 93.3% of values in a normal distribution.']],
  'tests' => [[['x' => 85, 'm' => 70, 's' => 10], [0 => 1.5, 1 => 93.3193, 2 => 6.6807, 3 => 13.3614]], [['x' => 70, 'm' => 70, 's' => 10], [0 => 0, 1 => 50]], [['x' => 61.6, 'm' => 70, 's' => 10], [0 => -0.84, 1 => 20.0454]]],
];

$t[] = ['slug' => 'percentile-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'chart-column',
  'en' => 'Percentile Calculator (Pth Percentile of a Data Set)',
  'de' => 'Find any percentile (like the 90th) of a list of numbers using the same method as Excel PERCENTILE.INC, with the sorted data shown.',
  'kw' => ['percentile calculator', 'how to calculate percentile', '90th percentile calculator', 'percentile formula statistics', 'find percentile of data set', 'percentile excel formula'],
  'in' => [
    ['k' => 't', 'en' => 'Numbers', 't' => 'textarea', 'full' => 1, 'v' => '15, 20, 35, 40, 50'],
    ['k' => 'p', 'en' => 'Percentile wanted (0 to 100)', 'v' => 40],
  ],
  'out' => [
    ['en' => 'Percentile value', 'f' => '(function(){' . $sorted . $pctInc . 'if(!a.length)return 0;return pc(a,Math.max(0,Math.min(100,v.p)));})()', 'd' => 4, 'big' => 1],
    ['en' => 'Sorted data', 'f' => '(function(){' . $sorted . 'return a.length?a.join(", "):"Enter some numbers";})()'],
    ['en' => 'Count of numbers', 'f' => 'nums(v.t).length', 'fmt' => 'int'],
  ],
  'how_en' => 'Sort the data, find the position r = P/100 × (n − 1) counting from 0, and interpolate between the two nearest values (Excel PERCENTILE.INC method).',
  'faq' => [['Why does my textbook give a slightly different answer?', 'There are several percentile methods (e.g. P/100 × (n + 1)). They agree on large data sets but can differ slightly on short lists.']],
  'tests' => [[['t' => '15, 20, 35, 40, 50', 'p' => 40], [0 => 29, 1 => '15, 20, 35, 40, 50', 2 => 5]], [['t' => '1 2 3 4 5 6 7 8 9 10', 'p' => 90], [0 => 9.1]], [['t' => '50, 10, 30', 'p' => 50], [0 => 30, 1 => '10, 30, 50']]],
];

$t[] = ['slug' => 'quartile-iqr-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'chart-column',
  'en' => 'Quartile & IQR Calculator (Q1, Q3, Interquartile Range, Outliers)',
  'de' => 'Get the first quartile, median, third quartile, interquartile range and outlier fences (1.5 × IQR) of a list of numbers, with any outliers listed.',
  'kw' => ['quartile calculator', 'iqr calculator', 'interquartile range calculator', 'q1 q3 calculator', 'outlier calculator', 'five number summary calculator'],
  'in' => [['k' => 't', 'en' => 'Numbers', 't' => 'textarea', 'full' => 1, 'v' => '1, 3, 5, 7, 9, 11, 13, 15, 17']],
  'out' => [
    ['en' => 'Interquartile range (IQR)', 'f' => '(function(){' . $sorted . $pctInc . 'if(!a.length)return 0;return pc(a,75)-pc(a,25);})()', 'd' => 4, 'big' => 1],
    ['en' => 'Q1 (first quartile)', 'f' => '(function(){' . $sorted . $pctInc . 'return a.length?pc(a,25):0;})()', 'd' => 4],
    ['en' => 'Median (Q2)', 'f' => '(function(){' . $sorted . $pctInc . 'return a.length?pc(a,50):0;})()', 'd' => 4],
    ['en' => 'Q3 (third quartile)', 'f' => '(function(){' . $sorted . $pctInc . 'return a.length?pc(a,75):0;})()', 'd' => 4],
    ['en' => 'Five-number summary (min, Q1, median, Q3, max)', 'f' => '(function(){' . $sorted . $pctInc . $fm . 'if(!a.length)return "Enter some numbers";return [a[0],pc(a,25),pc(a,50),pc(a,75),a[a.length-1]].map(fm).join(", ");})()'],
    ['en' => 'Outlier fences (Q1 − 1.5×IQR, Q3 + 1.5×IQR)', 'f' => '(function(){' . $sorted . $pctInc . $fm . 'if(!a.length)return "—";var q1=pc(a,25),q3=pc(a,75),i=q3-q1;return fm(q1-1.5*i)+" to "+fm(q3+1.5*i);})()'],
    ['en' => 'Outliers', 'f' => '(function(){' . $sorted . $pctInc . 'if(!a.length)return "—";var q1=pc(a,25),q3=pc(a,75),i=q3-q1,o=a.filter(function(x){return x<q1-1.5*i||x>q3+1.5*i;});return o.length?o.join(", "):"None";})()'],
  ],
  'how_en' => 'Quartiles use the inclusive method (Excel QUARTILE.INC): Q1 is the 25th percentile and Q3 the 75th. IQR = Q3 − Q1; values beyond 1.5 × IQR from the quartiles are outliers.',
  'faq' => [['Why do quartile answers differ between books?', 'Some books split the data into halves and take medians (exclusive method). That can shift Q1 and Q3 a little on short lists; the median is the same.']],
  'tests' => [[['t' => '1, 3, 5, 7, 9, 11, 13, 15, 17'], [0 => 8, 1 => 5, 2 => 9, 3 => 13, 6 => 'None']], [['t' => '2, 4, 4, 5, 6, 7, 8'], [0 => 2.5, 1 => 4, 2 => 5, 3 => 6.5]], [['t' => '1, 2, 3, 4, 100'], [0 => 2, 5 => '-1 to 7', 6 => '100']]],
];

$t[] = ['slug' => 'correlation-coefficient-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'chart-line',
  'en' => 'Correlation Coefficient & Linear Regression Calculator',
  'de' => 'Paste X and Y values to get Pearson\'s correlation coefficient r, r², the regression line y = a + bx and how strong the relationship is.',
  'kw' => ['correlation coefficient calculator', 'pearson correlation calculator', 'linear regression calculator', 'regression line calculator', 'r squared calculator', 'line of best fit calculator'],
  'in' => [
    ['k' => 'x', 'en' => 'X values', 't' => 'text', 'v' => '1, 2, 3, 4, 5'],
    ['k' => 'y', 'en' => 'Y values (same order)', 't' => 'text', 'v' => '2, 4, 5, 4, 5'],
  ],
  'out' => [
    ['en' => 'Correlation coefficient (r)', 'f' => '(function(){var x=nums(v.x),y=nums(v.y),n=Math.min(x.length,y.length);if(n<2)return 0;var mx=0,my=0;for(var i=0;i<n;i++){mx+=x[i];my+=y[i];}mx/=n;my/=n;var sxy=0,sxx=0,syy=0;for(i=0;i<n;i++){sxy+=(x[i]-mx)*(y[i]-my);sxx+=(x[i]-mx)*(x[i]-mx);syy+=(y[i]-my)*(y[i]-my);}return (sxx&&syy)?sxy/Math.sqrt(sxx*syy):0;})()', 'd' => 4, 'big' => 1],
    ['en' => 'r² (coefficient of determination)', 'f' => '(function(){var x=nums(v.x),y=nums(v.y),n=Math.min(x.length,y.length);if(n<2)return 0;var mx=0,my=0;for(var i=0;i<n;i++){mx+=x[i];my+=y[i];}mx/=n;my/=n;var sxy=0,sxx=0,syy=0;for(i=0;i<n;i++){sxy+=(x[i]-mx)*(y[i]-my);sxx+=(x[i]-mx)*(x[i]-mx);syy+=(y[i]-my)*(y[i]-my);}return (sxx&&syy)?sxy*sxy/(sxx*syy):0;})()', 'd' => 4],
    ['en' => 'Regression line', 'f' => '(function(){' . $fm . 'var x=nums(v.x),y=nums(v.y),n=Math.min(x.length,y.length);if(n<2)return "Enter at least 2 pairs";var mx=0,my=0;for(var i=0;i<n;i++){mx+=x[i];my+=y[i];}mx/=n;my/=n;var sxy=0,sxx=0;for(i=0;i<n;i++){sxy+=(x[i]-mx)*(y[i]-my);sxx+=(x[i]-mx)*(x[i]-mx);}if(!sxx)return "All X values are equal";var b=sxy/sxx,a=my-b*mx;return "y = "+fm(a)+(b<0?" − "+fm(-b):" + "+fm(b))+"x";})()'],
    ['en' => 'Strength', 'f' => '(function(){var x=nums(v.x),y=nums(v.y),n=Math.min(x.length,y.length);if(n<2)return "—";var mx=0,my=0;for(var i=0;i<n;i++){mx+=x[i];my+=y[i];}mx/=n;my/=n;var sxy=0,sxx=0,syy=0;for(i=0;i<n;i++){sxy+=(x[i]-mx)*(y[i]-my);sxx+=(x[i]-mx)*(x[i]-mx);syy+=(y[i]-my)*(y[i]-my);}if(!sxx||!syy)return "Not defined (no variation)";var r=sxy/Math.sqrt(sxx*syy),q=Math.abs(r),d=r>0?" positive":" negative";return q>=0.7?"Strong"+d:q>=0.4?"Moderate"+d:q>=0.2?"Weak"+d:"Very weak / none";})()'],
    ['en' => 'Pairs used', 'f' => 'Math.min(nums(v.x).length, nums(v.y).length)', 'fmt' => 'int'],
  ],
  'how_en' => 'r = Sxy ÷ √(Sxx × Syy), where Sxy = Σ(x − x̄)(y − ȳ). The least-squares line has slope b = Sxy ÷ Sxx and intercept a = ȳ − b·x̄.',
  'tests' => [[['x' => '1, 2, 3, 4, 5', 'y' => '2, 4, 5, 4, 5'], [0 => 0.774597, 1 => 0.6, 2 => 'y = 2.2 + 0.6x', 3 => 'Strong positive', 4 => 5]], [['x' => '1, 2, 3', 'y' => '6, 4, 2'], [0 => -1, 2 => 'y = 8 − 2x', 3 => 'Strong negative']]],
];

/* ---------------- ratios, logs, notation, fractions ---------------- */
$t[] = ['slug' => 'ratio-simplifier-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'ratio',
  'en' => 'Ratio Simplifier – Simplify Ratios to Lowest Terms',
  'de' => 'Simplify any ratio like 12:18 or 1.5:2.5:4 to its lowest whole-number form, the 1:n form and each part\'s share of the total.',
  'kw' => ['ratio simplifier', 'simplify ratio calculator', 'ratio in simplest form', 'reduce ratio calculator', 'ratio calculator', 'ratio to percentage'],
  'in' => [['k' => 't', 'en' => 'Ratio (e.g. 12:18 or 2:3:5)', 't' => 'text', 'v' => '12 : 18']],
  'out' => [
    ['en' => 'Simplest form', 'f' => '(function(){' . $gcd . 'var a=nums(v.t).map(Math.abs);if(a.length<2)return "Enter at least two numbers, like 12:18";var dp=0;a.forEach(function(x){var s=String(x).split(".")[1];if(s)dp=Math.max(dp,s.length);});dp=Math.min(dp,8);var k=Math.pow(10,dp),b=a.map(function(x){return Math.round(x*k);}),h=b.reduce(function(p,x){return g(p,x);},0)||1;return b.map(function(x){return x/h;}).join(" : ");})()', 'big' => 1],
    ['en' => '1 : n form', 'f' => '(function(){' . $fm . 'var a=nums(v.t).map(Math.abs);if(a.length<2||!a[0])return "—";return a.map(function(x){return fm(x/a[0]);}).join(" : ");})()'],
    ['en' => 'Share of total', 'f' => '(function(){' . $fm . 'var a=nums(v.t).map(Math.abs),s=a.reduce(function(p,x){return p+x;},0);if(a.length<2||!s)return "—";return a.map(function(x){return fm(x/s*100)+"%";}).join(" : ");})()'],
  ],
  'how_en' => 'Decimals are first turned into whole numbers (multiply every part by the same power of 10), then every part is divided by the HCF of all parts.',
  'faq' => [['How do I split an amount in a ratio?', 'Divide the amount by the total parts and multiply by each part. ₹10,000 in 2:3 → ₹4,000 and ₹6,000 (the "share of total" line gives 40% : 60%).']],
  'tests' => [[['t' => '12 : 18'], [0 => '2 : 3', 1 => '1 : 1.5', 2 => '40% : 60%']], [['t' => '1.5:2.5'], [0 => '3 : 5']], [['t' => '12:18:30'], [0 => '2 : 3 : 5']], [['t' => '7'], [0 => 'Enter at least two']]],
];

$t[] = ['slug' => 'logarithm-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'sigma',
  'en' => 'Logarithm Calculator (Log Base 10, ln, log2, Any Base)',
  'de' => 'Find the logarithm of a number to any base, along with the common log (base 10), natural log (ln) and log base 2 in one go.',
  'kw' => ['log calculator', 'logarithm calculator', 'log base 2 calculator', 'ln calculator', 'log base 10 calculator', 'log table online'],
  'in' => [['k' => 'x', 'en' => 'Number (x)', 'v' => 1000], ['k' => 'b', 'en' => 'Base (b)', 'v' => 10]],
  'out' => [
    ['en' => 'log base b of x', 'f' => 'v.x > 0 && v.b > 0 && v.b != 1 ? log(v.x) / log(v.b) : "Undefined (x and base must be > 0, base ≠ 1)"', 'd' => 6, 'big' => 1],
    ['en' => 'Common log (log₁₀ x)', 'f' => 'v.x > 0 ? log10(v.x) : "Undefined"', 'd' => 6],
    ['en' => 'Natural log (ln x)', 'f' => 'v.x > 0 ? log(v.x) : "Undefined"', 'd' => 6],
    ['en' => 'Log base 2 (log₂ x)', 'f' => 'v.x > 0 ? log(v.x) / log(2) : "Undefined"', 'd' => 6],
  ],
  'how_en' => 'log_b(x) = ln(x) ÷ ln(b) (change of base). It answers "b to what power gives x?" — e.g. log₂ 8 = 3 because 2³ = 8.',
  'tests' => [[['x' => 1000, 'b' => 10], [0 => 3, 1 => 3, 2 => 6.907755, 3 => 9.965784]], [['x' => 8, 'b' => 2], [0 => 3]], [['x' => 81, 'b' => 3], [0 => 4]], [['x' => 0, 'b' => 10], [0 => 'Undefined']]],
];

$t[] = ['slug' => 'antilog-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'sigma',
  'en' => 'Antilog Calculator (Inverse Log, Base 10 & e)',
  'de' => 'Find the antilog (inverse logarithm) of a number to base 10, base e or any base — the value whose log you already have.',
  'kw' => ['antilog calculator', 'antilog of a number', 'inverse log calculator', 'antilog table', 'antilog base 10', 'how to find antilog'],
  'in' => [['k' => 'x', 'en' => 'Log value (x)', 'v' => 2.5], ['k' => 'b', 'en' => 'Base (b)', 'v' => 10]],
  'out' => [
    ['en' => 'Antilog = b^x', 'f' => 'v.b > 0 ? pow(v.b, v.x) : "Base must be above 0"', 'd' => 6, 'big' => 1],
    ['en' => 'Antilog base 10 (10^x)', 'f' => 'pow(10, v.x)', 'd' => 6],
    ['en' => 'Natural antilog (e^x)', 'f' => 'exp(v.x)', 'd' => 6],
  ],
  'how_en' => 'If log_b(y) = x then y = b^x. For base 10, antilog(2.5) = 10^2.5 ≈ 316.23.',
  'tests' => [[['x' => 2.5, 'b' => 10], [0 => 316.227766, 2 => 12.182494]], [['x' => 3, 'b' => 2], [0 => 8]], [['x' => -1, 'b' => 10], [0 => 0.1]]],
];

$t[] = ['slug' => 'scientific-notation-converter', 'cat' => 'student', 'type' => 'calc', 'icon' => 'calculator',
  'en' => 'Scientific Notation Converter (Standard Form & E-Notation)',
  'de' => 'Convert any number to scientific notation (a × 10^n), E-notation and engineering notation, or turn 6.022e23 back into a normal number.',
  'kw' => ['scientific notation converter', 'scientific notation calculator', 'standard form calculator', 'convert to scientific notation', 'e notation converter', 'engineering notation calculator'],
  'in' => [['k' => 't', 'en' => 'Number (e.g. 0.000045 or 6.022e23)', 't' => 'text', 'v' => '0.000045']],
  'out' => [
    ['en' => 'Scientific notation', 'f' => '(function(){' . $sci . 'var x=parseFloat(String(v.t).replace(/,/g,""));if(isNaN(x))return "Enter a number";var p=sp(x);return p.m+" × 10^"+p.e;})()', 'big' => 1],
    ['en' => 'E-notation', 'f' => '(function(){var x=parseFloat(String(v.t).replace(/,/g,""));return isNaN(x)?"—":x.toExponential().replace("e+","e");})()'],
    ['en' => 'Engineering notation', 'f' => '(function(){' . $sci . 'var x=parseFloat(String(v.t).replace(/,/g,""));if(isNaN(x))return "—";var p=sp(x),e3=Math.floor(p.e/3)*3;return String(+(p.m*Math.pow(10,p.e-e3)).toPrecision(12))+" × 10^"+e3;})()'],
    ['en' => 'Decimal (normal) form', 'f' => '(function(){var x=parseFloat(String(v.t).replace(/,/g,""));if(isNaN(x))return "—";return x.toLocaleString("en-US",{maximumFractionDigits:20});})()'],
  ],
  'how_en' => 'Move the decimal point until one non-zero digit is left of it; the number of places moved is the power of 10 (negative when moving right). Engineering notation keeps the power a multiple of 3.',
  'tests' => [[['t' => '0.000045'], [0 => '4.5 × 10^-5', 1 => '4.5e-5', 2 => '45 × 10^-6']], [['t' => '602200000000000000000000'], [0 => '6.022 × 10^23', 2 => '602.2 × 10^21']], [['t' => '6.022e23'], [3 => '602,200,000,000,000,000,000,000']], [['t' => '1234.5'], [0 => '1.2345 × 10^3', 2 => '1.2345 × 10^3']]],
];

$t[] = ['slug' => 'significant-figures-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'hash',
  'en' => 'Significant Figures Calculator (Count & Round Sig Figs)',
  'de' => 'Count the significant figures in a number and round it to any number of significant figures, with the result in scientific notation too.',
  'kw' => ['significant figures calculator', 'sig fig calculator', 'round to significant figures', 'how many significant figures', 'sig fig counter', 'significant figures rules'],
  'in' => [['k' => 't', 'en' => 'Number (type it exactly, e.g. 0.004560)', 't' => 'text', 'v' => '0.004560'], ['k' => 'n', 'en' => 'Round to how many significant figures', 'v' => 2]],
  'out' => [
    ['en' => 'Significant figures in your number', 'f' => '(function(){' . $sig . 'var c=sf(v.t);return isNaN(c)?"Enter a number":String(c);})()', 'big' => 1],
    ['en' => 'Rounded', 'f' => '(function(){var x=parseFloat(String(v.t).replace(/,/g,"")),n=Math.max(1,Math.min(21,Math.round(v.n)));if(isNaN(x))return "—";var s=x.toPrecision(n);if(/e\\+/.test(s))return Number(s).toLocaleString("en-US",{useGrouping:false,maximumFractionDigits:0});return s;})()'],
    ['en' => 'Rounded, in scientific notation', 'f' => '(function(){var x=parseFloat(String(v.t).replace(/,/g,"")),n=Math.max(1,Math.min(21,Math.round(v.n)));if(isNaN(x))return "—";var p=x.toExponential(n-1).split("e");return p[0]+" × 10^"+(+p[1]);})()'],
  ],
  'how_en' => 'Non-zero digits always count; zeros between them count; leading zeros never count; trailing zeros count only when there is a decimal point (1200 has 2, 1200. and 1200.0 have 4 and 5).',
  'faq' => [['How many significant figures does 0.004560 have?', 'Four: 4, 5, 6 and the final 0. The zeros before 4 only place the decimal point.']],
  'tests' => [[['t' => '0.004560', 'n' => 2], [0 => '4', 1 => '0.0046', 2 => '4.6 × 10^-3']], [['t' => '1200', 'n' => 1], [0 => '2', 1 => '1000']], [['t' => '100.020', 'n' => 3], [0 => '6', 1 => '100']], [['t' => '123456', 'n' => 3], [1 => '123000']], [['t' => '2.5', 'n' => 3], [0 => '2', 1 => '2.50']], [['t' => '3.0e8', 'n' => 2], [0 => '2']]],
];

$t[] = ['slug' => 'decimal-to-fraction-converter', 'cat' => 'student', 'type' => 'calc', 'icon' => 'divide',
  'en' => 'Decimal to Fraction Converter (with Mixed Number)',
  'de' => 'Turn any decimal like 0.75 or 2.125 into a fraction in lowest terms, a mixed number, the closest simple fraction and a percentage.',
  'kw' => ['decimal to fraction', 'decimal to fraction calculator', 'convert decimal to fraction', '0.75 as a fraction', 'decimal to mixed number', 'decimal to fraction converter'],
  'in' => [['k' => 't', 'en' => 'Decimal number', 't' => 'text', 'v' => '0.75']],
  'out' => [
    ['en' => 'Fraction (lowest terms)', 'f' => '(function(){' . $frac . 'var f=fr(v.t);if(!f)return "Enter a decimal like 0.75";return (f.s<0?"-":"")+(f.d===1?String(f.n):f.n+"/"+f.d);})()', 'big' => 1],
    ['en' => 'Mixed number', 'f' => '(function(){' . $frac . 'var f=fr(v.t);if(!f)return "—";var w=Math.floor(f.n/f.d),r=f.n%f.d,s=f.s<0?"-":"";if(!r)return s+w;return s+(w?w+" ":"")+r+"/"+f.d;})()'],
    ['en' => 'Closest simple fraction (denominator up to 100)', 'f' => '(function(){var x=parseFloat(String(v.t).replace(/,/g,""));if(isNaN(x))return "—";var best=1,be=Infinity;for(var d=1;d<=100;d++){var e=Math.abs(Math.round(x*d)/d-x);if(e<be-1e-12){be=e;best=d;}}var n=Math.round(x*best);return (best===1?String(n):n+"/"+best)+(be<1e-12?" (exact)":" (≈ "+(n/best).toFixed(6)+")");})()'],
    ['en' => 'As a percentage', 'f' => 'parseFloat(String(v.t).replace(/,/g,"")) * 100 || 0', 'fmt' => 'pct', 'd' => 4],
  ],
  'how_en' => 'Write the decimal over 10, 100, 1000 … (one zero per decimal place), then divide top and bottom by their HCF: 0.75 = 75/100 = 3/4.',
  'faq' => [['How do I write 0.333… (recurring) as a fraction?', 'A recurring 0.333… equals 1/3. Type 0.333 and use the "closest simple fraction" line, which finds 1/3.']],
  'tests' => [[['t' => '0.75'], [0 => '3/4', 1 => '3/4', 2 => '3/4 (exact)', 3 => 75]], [['t' => '2.125'], [0 => '17/8', 1 => '2 1/8']], [['t' => '0.333'], [0 => '333/1000', 2 => '1/3']], [['t' => '-0.5'], [0 => '-1/2']], [['t' => '4'], [0 => '4', 1 => '4']]],
];

$t[] = ['slug' => 'simplify-fraction-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'divide',
  'en' => 'Simplify Fraction Calculator (Lowest Terms, Decimal, %)',
  'de' => 'Reduce any fraction like 18/24 to lowest terms, see it as a mixed number, decimal and percentage, and the HCF used to simplify it.',
  'kw' => ['simplify fraction calculator', 'reduce fraction', 'fraction in simplest form', 'fraction to decimal', 'fraction to percentage', 'lowest terms calculator'],
  'in' => [['k' => 'a', 'en' => 'Numerator (top)', 'v' => 18], ['k' => 'b', 'en' => 'Denominator (bottom)', 'v' => 24]],
  'out' => [
    ['en' => 'Simplified fraction', 'f' => '(function(){' . $gcd . 'var a=Math.round(v.a),b=Math.round(v.b);if(!b)return "Undefined (denominator is 0)";var h=g(a,b)||1,s=(a<0)!==(b<0)&&a!==0?"-":"";a=Math.abs(a)/h;b=Math.abs(b)/h;return s+(b===1?String(a):a+"/"+b);})()', 'big' => 1],
    ['en' => 'Mixed number', 'f' => '(function(){' . $gcd . 'var a=Math.round(v.a),b=Math.round(v.b);if(!b)return "—";var h=g(a,b)||1,s=(a<0)!==(b<0)&&a!==0?"-":"";a=Math.abs(a)/h;b=Math.abs(b)/h;var w=Math.floor(a/b),r=a%b;if(!r)return s+w;return s+(w?w+" ":"")+r+"/"+b;})()'],
    ['en' => 'Decimal', 'f' => 'v.b ? v.a / v.b : 0', 'd' => 6],
    ['en' => 'Percentage', 'f' => 'v.b ? v.a / v.b * 100 : 0', 'fmt' => 'pct', 'd' => 4],
    ['en' => 'HCF used', 'f' => '(function(){' . $gcd . 'return g(Math.round(v.a),Math.round(v.b));})()', 'fmt' => 'int'],
  ],
  'how_en' => 'Find the HCF of the numerator and denominator and divide both by it: 18/24 → HCF 6 → 3/4. Decimal = numerator ÷ denominator.',
  'tests' => [[['a' => 18, 'b' => 24], [0 => '3/4', 1 => '3/4', 2 => 0.75, 3 => 75, 4 => 6]], [['a' => 45, 'b' => 12], [0 => '15/4', 1 => '3 3/4', 2 => 3.75]], [['a' => -6, 'b' => 8], [0 => '-3/4']], [['a' => 10, 'b' => 5], [0 => '2', 1 => '2']], [['a' => 1, 'b' => 0], [0 => 'Undefined']]],
];

$t[] = ['slug' => 'mixed-number-to-improper-fraction-converter', 'cat' => 'student', 'type' => 'calc', 'icon' => 'divide',
  'en' => 'Mixed Number to Improper Fraction Converter',
  'de' => 'Convert a mixed number like 2 3/4 into an improper fraction (11/4) in lowest terms, with its decimal and percentage value.',
  'kw' => ['mixed number to improper fraction', 'mixed fraction calculator', 'convert mixed number to fraction', 'improper fraction calculator', 'mixed number to decimal', 'mixed fraction to improper fraction'],
  'in' => [['k' => 'w', 'en' => 'Whole number part', 'v' => 2], ['k' => 'a', 'en' => 'Numerator', 'v' => 3], ['k' => 'b', 'en' => 'Denominator', 'v' => 4]],
  'out' => [
    ['en' => 'Improper fraction (lowest terms)', 'f' => '(function(){' . $gcd . 'var w=Math.round(v.w),a=Math.abs(Math.round(v.a)),b=Math.abs(Math.round(v.b));if(!b)return "Denominator cannot be 0";var n=Math.abs(w)*b+a,h=g(n,b)||1,s=w<0&&n?"-":"";return s+(b/h===1?String(n/h):(n/h)+"/"+(b/h));})()', 'big' => 1],
    ['en' => 'Before simplifying', 'f' => '(function(){var w=Math.round(v.w),a=Math.abs(Math.round(v.a)),b=Math.abs(Math.round(v.b));if(!b)return "—";return (w<0?"-":"")+(Math.abs(w)*b+a)+"/"+b;})()'],
    ['en' => 'Decimal', 'f' => 'v.b ? (v.w < 0 ? -1 : 1) * (abs(round(v.w)) + abs(v.a) / abs(v.b)) : 0', 'd' => 6],
    ['en' => 'Percentage', 'f' => 'v.b ? (v.w < 0 ? -1 : 1) * (abs(round(v.w)) + abs(v.a) / abs(v.b)) * 100 : 0', 'fmt' => 'pct'],
  ],
  'how_en' => 'Improper numerator = whole × denominator + numerator, over the same denominator: 2 3/4 = (2 × 4 + 3)/4 = 11/4.',
  'tests' => [[['w' => 2, 'a' => 3, 'b' => 4], [0 => '11/4', 1 => '11/4', 2 => 2.75, 3 => 275]], [['w' => 3, 'a' => 2, 'b' => 4], [0 => '7/2', 1 => '14/4', 2 => 3.5]], [['w' => -1, 'a' => 1, 'b' => 2], [0 => '-3/2', 2 => -1.5]]],
];

/* ---------------- geometry ---------------- */
$t[] = ['slug' => 'rhombus-area-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'square',
  'en' => 'Rhombus Area Calculator (from Diagonals)',
  'de' => 'Find the area of a rhombus from its two diagonals, plus the side length, perimeter and the interior angles.',
  'kw' => ['area of rhombus', 'rhombus area calculator', 'area of rhombus formula', 'rhombus perimeter calculator', 'rhombus side from diagonals', 'area of rhombus with diagonals'],
  'in' => [['k' => 'p', 'en' => 'Diagonal 1 (d₁)', 'v' => 10, 'u' => 'cm'], ['k' => 'q', 'en' => 'Diagonal 2 (d₂)', 'v' => 24, 'u' => 'cm']],
  'out' => [
    ['en' => 'Area', 'f' => 'v.p * v.q / 2', 'u' => 'sq units', 'big' => 1],
    ['en' => 'Side length', 'f' => 'sqrt(v.p * v.p + v.q * v.q) / 2', 'd' => 4],
    ['en' => 'Perimeter', 'f' => '2 * sqrt(v.p * v.p + v.q * v.q)', 'd' => 4],
    ['en' => 'Acute angle', 'f' => 'v.p > 0 && v.q > 0 ? deg(2 * atan(min(v.p, v.q) / max(v.p, v.q))) : 0', 'u' => '°', 'd' => 3],
    ['en' => 'Obtuse angle', 'f' => 'v.p > 0 && v.q > 0 ? 180 - deg(2 * atan(min(v.p, v.q) / max(v.p, v.q))) : 0', 'u' => '°', 'd' => 3],
  ],
  'how_en' => 'Area = (d₁ × d₂) ÷ 2. The diagonals bisect each other at right angles, so side = √((d₁/2)² + (d₂/2)²) and perimeter = 4 × side.',
  'tests' => [[['p' => 10, 'q' => 24], [0 => 120, 1 => 13, 2 => 52, 3 => 45.2397, 4 => 134.7603]], [['p' => 6, 'q' => 6], [0 => 18, 3 => 90]]],
];

$t[] = ['slug' => 'parallelogram-area-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'square',
  'en' => 'Parallelogram Area & Perimeter Calculator',
  'de' => 'Find the area of a parallelogram from base and height, the perimeter from both sides, and the angle between the sides.',
  'kw' => ['area of parallelogram', 'parallelogram area calculator', 'area of parallelogram formula', 'parallelogram perimeter', 'base times height', 'parallelogram calculator'],
  'in' => [['k' => 'b', 'en' => 'Base', 'v' => 12, 'u' => 'cm'], ['k' => 'h', 'en' => 'Height (perpendicular)', 'v' => 8, 'u' => 'cm'], ['k' => 's', 'en' => 'Slanted side', 'v' => 10, 'u' => 'cm']],
  'out' => [
    ['en' => 'Area', 'f' => 'v.b * v.h', 'u' => 'sq units', 'big' => 1],
    ['en' => 'Perimeter', 'f' => '2 * (v.b + v.s)'],
    ['en' => 'Acute angle between sides', 'f' => 'v.s > 0 && v.h <= v.s ? fix(deg(Math.asin(v.h / v.s)), 3) + "°" : "Height cannot be more than the slanted side"'],
  ],
  'how_en' => 'Area = base × perpendicular height. Perimeter = 2 × (base + side). The angle θ between the sides satisfies sin θ = height ÷ side.',
  'tests' => [[['b' => 12, 'h' => 8, 's' => 10], [0 => 96, 1 => 44, 2 => '53.130°']], [['b' => 5, 'h' => 5, 's' => 5], [0 => 25, 2 => '90.000°']], [['b' => 5, 'h' => 6, 's' => 5], [2 => 'cannot']]],
];

$t[] = ['slug' => 'ellipse-area-perimeter-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'circle',
  'en' => 'Ellipse Area & Perimeter Calculator (Oval)',
  'de' => 'Find the area, perimeter (circumference) and eccentricity of an ellipse or oval from its semi-major and semi-minor axes.',
  'kw' => ['area of ellipse', 'ellipse calculator', 'ellipse perimeter calculator', 'oval area calculator', 'circumference of ellipse', 'eccentricity of ellipse'],
  'in' => [['k' => 'a', 'en' => 'Semi-major axis (a)', 'v' => 10, 'u' => 'cm'], ['k' => 'b', 'en' => 'Semi-minor axis (b)', 'v' => 6, 'u' => 'cm']],
  'out' => [
    ['en' => 'Area', 'f' => 'PI * v.a * v.b', 'u' => 'sq units', 'd' => 4, 'big' => 1],
    ['en' => 'Perimeter (Ramanujan)', 'f' => '(function(){var a=Math.abs(v.a),b=Math.abs(v.b);if(a+b===0)return 0;var h=Math.pow((a-b)/(a+b),2);return Math.PI*(a+b)*(1+3*h/(10+Math.sqrt(4-3*h)));})()', 'd' => 4],
    ['en' => 'Eccentricity', 'f' => '(function(){var a=Math.max(Math.abs(v.a),Math.abs(v.b)),b=Math.min(Math.abs(v.a),Math.abs(v.b));return a?Math.sqrt(1-b*b/(a*a)):0;})()', 'd' => 4],
  ],
  'how_en' => 'Area = π × a × b. The perimeter has no simple exact formula; Ramanujan\'s approximation π(a+b)(1 + 3h/(10 + √(4 − 3h))), h = ((a−b)/(a+b))², is accurate to a tiny fraction of a percent.',
  'tests' => [[['a' => 10, 'b' => 6], [0 => 188.4956, 1 => 51.054, 2 => 0.8]], [['a' => 5, 'b' => 5], [0 => 78.5398, 1 => 31.4159, 2 => 0]]],
];

$t[] = ['slug' => 'regular-polygon-area-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'hexagon',
  'en' => 'Regular Polygon Area Calculator (Hexagon, Pentagon, Octagon)',
  'de' => 'Find the area, perimeter, apothem and circumradius of any regular polygon — pentagon, hexagon, octagon and more — from the number of sides and side length.',
  'kw' => ['regular polygon area calculator', 'area of hexagon', 'hexagon area calculator', 'area of pentagon', 'octagon area calculator', 'apothem calculator'],
  'in' => [['k' => 'n', 'en' => 'Number of sides', 'v' => 6], ['k' => 's', 'en' => 'Side length', 'v' => 10, 'u' => 'cm']],
  'out' => [
    ['en' => 'Area', 'f' => 'round(v.n) >= 3 ? round(v.n) * v.s * v.s / (4 * tan(PI / round(v.n))) : 0', 'u' => 'sq units', 'd' => 4, 'big' => 1],
    ['en' => 'Perimeter', 'f' => 'round(v.n) * v.s', 'd' => 4],
    ['en' => 'Apothem (centre to middle of a side)', 'f' => 'round(v.n) >= 3 ? v.s / (2 * tan(PI / round(v.n))) : 0', 'd' => 4],
    ['en' => 'Circumradius (centre to a corner)', 'f' => 'round(v.n) >= 3 ? v.s / (2 * sin(PI / round(v.n))) : 0', 'd' => 4],
  ],
  'how_en' => 'Area = n × s² ÷ (4 × tan(180°/n)) = ½ × perimeter × apothem. Apothem = s ÷ (2 tan(180°/n)); circumradius = s ÷ (2 sin(180°/n)).',
  'tests' => [[['n' => 6, 's' => 10], [0 => 259.8076, 1 => 60, 2 => 8.66025, 3 => 10]], [['n' => 5, 's' => 10], [0 => 172.0477, 2 => 6.88191, 3 => 8.50651]], [['n' => 4, 's' => 3], [0 => 9]]],
];

$t[] = ['slug' => 'pyramid-volume-surface-area-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'triangle',
  'en' => 'Square Pyramid Volume & Surface Area Calculator',
  'de' => 'Find the volume, slant height, lateral area and total surface area of a square-based pyramid from its base side and height.',
  'kw' => ['pyramid volume calculator', 'volume of pyramid', 'surface area of square pyramid', 'slant height of pyramid', 'square pyramid calculator', 'pyramid formula'],
  'in' => [['k' => 'a', 'en' => 'Base side', 'v' => 10, 'u' => 'cm'], ['k' => 'h', 'en' => 'Vertical height', 'v' => 12, 'u' => 'cm']],
  'out' => [
    ['en' => 'Volume', 'f' => 'v.a * v.a * v.h / 3', 'u' => 'cubic units', 'd' => 4, 'big' => 1],
    ['en' => 'Slant height', 'f' => 'sqrt(v.h * v.h + v.a * v.a / 4)', 'd' => 4],
    ['en' => 'Lateral (side) surface area', 'f' => '2 * v.a * sqrt(v.h * v.h + v.a * v.a / 4)', 'd' => 4],
    ['en' => 'Total surface area', 'f' => 'v.a * v.a + 2 * v.a * sqrt(v.h * v.h + v.a * v.a / 4)', 'd' => 4],
  ],
  'how_en' => 'Volume = ⅓ × base area × height = a²h/3. Slant height l = √(h² + (a/2)²); lateral area = 2al; total = a² + 2al.',
  'tests' => [[['a' => 10, 'h' => 12], [0 => 400, 1 => 13, 2 => 260, 3 => 360]], [['a' => 6, 'h' => 4], [0 => 48, 1 => 5, 3 => 96]]],
];

$t[] = ['slug' => 'triangle-angle-calculator-from-sides', 'cat' => 'student', 'type' => 'calc', 'icon' => 'triangle',
  'en' => 'Triangle Angle Calculator (from 3 Sides, Law of Cosines)',
  'de' => 'Find all three angles of a triangle from its three sides using the cosine rule, and see whether it is right, acute or obtuse and scalene, isosceles or equilateral.',
  'kw' => ['triangle angle calculator', 'find angles of a triangle from sides', 'law of cosines calculator', 'cosine rule calculator', 'sss triangle calculator', 'type of triangle checker'],
  'in' => [['k' => 'a', 'en' => 'Side a', 'v' => 4], ['k' => 'b', 'en' => 'Side b', 'v' => 5], ['k' => 'c', 'en' => 'Side c', 'v' => 6]],
  'out' => [
    ['en' => 'Angle A (opposite a)', 'f' => '(v.a + v.b > v.c && v.a + v.c > v.b && v.b + v.c > v.a) ? fix(deg(Math.acos((v.b*v.b + v.c*v.c - v.a*v.a) / (2*v.b*v.c))), 3) + "°" : "Not a valid triangle"', 'big' => 1],
    ['en' => 'Angle B (opposite b)', 'f' => '(v.a + v.b > v.c && v.a + v.c > v.b && v.b + v.c > v.a) ? fix(deg(Math.acos((v.a*v.a + v.c*v.c - v.b*v.b) / (2*v.a*v.c))), 3) + "°" : "—"'],
    ['en' => 'Angle C (opposite c)', 'f' => '(v.a + v.b > v.c && v.a + v.c > v.b && v.b + v.c > v.a) ? fix(deg(Math.acos((v.a*v.a + v.b*v.b - v.c*v.c) / (2*v.a*v.b))), 3) + "°" : "—"'],
    ['en' => 'Type of triangle', 'f' => '(function(){var s=[v.a,v.b,v.c].sort(function(x,y){return x-y;});if(!(s[0]>0&&s[0]+s[1]>s[2]))return "Not a valid triangle (each side must be less than the sum of the other two)";var d=s[0]*s[0]+s[1]*s[1]-s[2]*s[2],e=1e-9*s[2]*s[2];var k=Math.abs(d)<=e?"Right-angled":d>0?"Acute":"Obtuse";var q=(s[0]===s[2])?"equilateral":(s[0]===s[1]||s[1]===s[2])?"isosceles":"scalene";return k+", "+q;})()'],
  ],
  'how_en' => 'Cosine rule: cos A = (b² + c² − a²) ÷ (2bc), and similarly for B and C. The three angles always add up to 180°.',
  'tests' => [[['a' => 4, 'b' => 5, 'c' => 6], [0 => '41.410°', 1 => '55.771°', 2 => '82.819°', 3 => 'Acute, scalene']], [['a' => 3, 'b' => 4, 'c' => 5], [2 => '90.000°', 3 => 'Right-angled, scalene']], [['a' => 1, 'b' => 2, 'c' => 5], [0 => 'Not a valid', 3 => 'Not a valid']], [['a' => 7, 'b' => 7, 'c' => 7], [0 => '60.000°', 3 => 'equilateral']]],
];

/* ---------------- coordinate geometry & algebra ---------------- */
$t[] = ['slug' => 'distance-between-two-points-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'move-diagonal',
  'en' => 'Distance Between Two Points Calculator (Distance Formula)',
  'de' => 'Find the distance between two points (x₁, y₁) and (x₂, y₂) with the distance formula — works in 3D too if you add z values.',
  'kw' => ['distance between two points', 'distance formula calculator', 'distance formula', 'coordinate distance calculator', 'distance between two points 3d', 'distance formula class 10'],
  'in' => [
    ['k' => 'a', 'en' => 'x₁', 'v' => 1], ['k' => 'b', 'en' => 'y₁', 'v' => 2], ['k' => 'e', 'en' => 'z₁ (leave 0 for 2D)', 'v' => 0],
    ['k' => 'c', 'en' => 'x₂', 'v' => 4], ['k' => 'd', 'en' => 'y₂', 'v' => 6], ['k' => 'f', 'en' => 'z₂ (leave 0 for 2D)', 'v' => 0],
  ],
  'out' => [
    ['en' => 'Distance', 'f' => 'sqrt(pow(v.c - v.a, 2) + pow(v.d - v.b, 2) + pow(v.f - v.e, 2))', 'd' => 4, 'big' => 1],
    ['en' => 'Distance squared', 'f' => 'pow(v.c - v.a, 2) + pow(v.d - v.b, 2) + pow(v.f - v.e, 2)', 'd' => 4],
    ['en' => 'Δx (x₂ − x₁)', 'f' => 'v.c - v.a', 'd' => 4],
    ['en' => 'Δy (y₂ − y₁)', 'f' => 'v.d - v.b', 'd' => 4],
  ],
  'how_en' => 'd = √((x₂ − x₁)² + (y₂ − y₁)²), which is Pythagoras applied to the horizontal and vertical gaps. In 3D add (z₂ − z₁)² under the root.',
  'tests' => [[['a' => 1, 'b' => 2, 'c' => 4, 'd' => 6], [0 => 5, 1 => 25, 2 => 3, 3 => 4]], [['a' => 0, 'b' => 0, 'e' => 0, 'c' => 1, 'd' => 2, 'f' => 2], [0 => 3]], [['a' => -3, 'b' => 5, 'c' => 2, 'd' => -7], [0 => 13]]],
];

$t[] = ['slug' => 'midpoint-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'move-diagonal',
  'en' => 'Midpoint Calculator (Midpoint Formula)',
  'de' => 'Find the midpoint of the line segment joining two points with the midpoint formula, plus the segment length.',
  'kw' => ['midpoint calculator', 'midpoint formula', 'find the midpoint', 'midpoint of a line segment', 'midpoint formula calculator', 'section formula midpoint'],
  'in' => [['k' => 'a', 'en' => 'x₁', 'v' => 2], ['k' => 'b', 'en' => 'y₁', 'v' => 4], ['k' => 'c', 'en' => 'x₂', 'v' => 8], ['k' => 'd', 'en' => 'y₂', 'v' => 10]],
  'out' => [
    ['en' => 'Midpoint', 'f' => '"(" + String(+((v.a + v.c) / 2).toFixed(6)) + ", " + String(+((v.b + v.d) / 2).toFixed(6)) + ")"', 'big' => 1],
    ['en' => 'x of midpoint', 'f' => '(v.a + v.c) / 2', 'd' => 4],
    ['en' => 'y of midpoint', 'f' => '(v.b + v.d) / 2', 'd' => 4],
    ['en' => 'Length of the segment', 'f' => 'sqrt(pow(v.c - v.a, 2) + pow(v.d - v.b, 2))', 'd' => 4],
  ],
  'how_en' => 'Midpoint M = ((x₁ + x₂)/2, (y₁ + y₂)/2) — the average of the x values and the average of the y values.',
  'tests' => [[['a' => 2, 'b' => 4, 'c' => 8, 'd' => 10], [0 => '(5, 7)', 1 => 5, 2 => 7, 3 => 8.485281]], [['a' => -1, 'b' => 3, 'c' => 4, 'd' => -2], [0 => '(1.5, 0.5)']]],
];

$t[] = ['slug' => 'slope-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'trending-up',
  'en' => 'Slope Calculator (Rise over Run from Two Points)',
  'de' => 'Find the slope (gradient) m of the line through two points, its angle with the x-axis, rise, run and percentage grade.',
  'kw' => ['slope calculator', 'slope formula', 'find slope from two points', 'gradient calculator', 'rise over run calculator', 'slope of a line'],
  'in' => [['k' => 'a', 'en' => 'x₁', 'v' => 1], ['k' => 'b', 'en' => 'y₁', 'v' => 2], ['k' => 'c', 'en' => 'x₂', 'v' => 4], ['k' => 'd', 'en' => 'y₂', 'v' => 8]],
  'out' => [
    ['en' => 'Slope (m)', 'f' => 'v.c !== v.a ? (v.d - v.b) / (v.c - v.a) : "Undefined (vertical line)"', 'd' => 6, 'big' => 1],
    ['en' => 'Angle with the x-axis', 'f' => 'v.c !== v.a ? deg(atan((v.d - v.b) / (v.c - v.a))) : 90', 'u' => '°', 'd' => 4],
    ['en' => 'Rise (Δy)', 'f' => 'v.d - v.b', 'd' => 4],
    ['en' => 'Run (Δx)', 'f' => 'v.c - v.a', 'd' => 4],
    ['en' => 'Grade (slope × 100)', 'f' => 'v.c !== v.a ? (v.d - v.b) / (v.c - v.a) * 100 : "Undefined"', 'fmt' => 'pct'],
  ],
  'how_en' => 'm = (y₂ − y₁) ÷ (x₂ − x₁) = rise ÷ run. The angle is tan⁻¹(m). A horizontal line has slope 0; a vertical line has no defined slope.',
  'tests' => [[['a' => 1, 'b' => 2, 'c' => 4, 'd' => 8], [0 => 2, 1 => 63.4349, 2 => 6, 3 => 3, 4 => 200]], [['a' => 0, 'b' => 0, 'c' => 4, 'd' => -4], [0 => -1, 1 => -45]], [['a' => 3, 'b' => 1, 'c' => 3, 'd' => 9], [0 => 'Undefined']]],
];

$t[] = ['slug' => 'equation-of-a-line-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'trending-up',
  'en' => 'Equation of a Line from Two Points (y = mx + c)',
  'de' => 'Get the equation of the straight line through two points in slope-intercept form (y = mx + c) and standard form (ax + by = c), with both intercepts.',
  'kw' => ['equation of a line calculator', 'line equation from two points', 'y = mx + c calculator', 'two point form calculator', 'slope intercept form calculator', 'standard form of a line'],
  'in' => [['k' => 'a', 'en' => 'x₁', 'v' => 1], ['k' => 'b', 'en' => 'y₁', 'v' => 3], ['k' => 'c', 'en' => 'x₂', 'v' => 3], ['k' => 'd', 'en' => 'y₂', 'v' => 7]],
  'out' => [
    ['en' => 'Slope-intercept form', 'f' => '(function(){' . $fm . 'if(v.a===v.c)return v.b===v.d?"Both points are the same — enter two different points":"x = "+fm(v.a);var m=(v.d-v.b)/(v.c-v.a),c=v.b-m*v.a;m=+m.toFixed(10);c=+c.toFixed(10);var s="y = ";if(m!==0)s+=(m===1?"":m===-1?"-":fm(m))+"x";if(m===0)s+=fm(c);else if(c!==0)s+=(c<0?" - "+fm(-c):" + "+fm(c));return s;})()', 'big' => 1],
    ['en' => 'Standard form (ax + by = c)', 'f' => '(function(){' . $gcd . $fm . 'if(v.a===v.c&&v.b===v.d)return "—";var A=v.d-v.b,B=v.a-v.c,C=A*v.a+B*v.b;if([A,B,C].every(function(x){return Math.abs(x-Math.round(x))<1e-9;})){A=Math.round(A);B=Math.round(B);C=Math.round(C);var h=g(g(A,B),C)||1;A/=h;B/=h;C/=h;}if(A<0||(A===0&&B<0)){A=-A;B=-B;C=-C;}var s="";if(A)s+=(A===1?"":A===-1?"-":fm(A))+"x";if(B){var bb=Math.abs(B);s+=(s?(B<0?" - ":" + "):(B<0?"-":""))+(bb===1?"":fm(bb))+"y";}return s+" = "+fm(C+0);})()'],
    ['en' => 'Slope (m)', 'f' => 'v.c !== v.a ? (v.d - v.b) / (v.c - v.a) : "Undefined (vertical line)"', 'd' => 6],
    ['en' => 'y-intercept', 'f' => 'v.c !== v.a ? v.b - (v.d - v.b) / (v.c - v.a) * v.a : "None (vertical line)"', 'd' => 6],
    ['en' => 'x-intercept', 'f' => '(function(){if(v.a===v.c)return v.a;var m=(v.d-v.b)/(v.c-v.a),c=v.b-m*v.a;return m?-c/m:(c?"None (horizontal line)":"Every x (line is the x-axis)");})()', 'd' => 6],
  ],
  'how_en' => 'm = (y₂ − y₁)/(x₂ − x₁) and c = y₁ − m·x₁, giving y = mx + c. Standard form uses a = y₂ − y₁, b = x₁ − x₂, c = a·x₁ + b·y₁, reduced by their HCF.',
  'tests' => [[['a' => 1, 'b' => 3, 'c' => 3, 'd' => 7], [0 => 'y = 2x + 1', 1 => '2x - y = -1', 2 => 2, 3 => 1, 4 => -0.5]], [['a' => 0, 'b' => 5, 'c' => 2, 'd' => 5], [0 => 'y = 5', 1 => 'y = 5']], [['a' => 2, 'b' => 1, 'c' => 2, 'd' => 9], [0 => 'x = 2', 1 => 'x = 2']], [['a' => 0, 'b' => 0, 'c' => 2, 'd' => -2], [0 => 'y = -x', 1 => 'x + y = 0']]],
];

$t[] = ['slug' => 'linear-equations-two-variables-solver', 'cat' => 'student', 'type' => 'calc', 'icon' => 'variable',
  'en' => 'Linear Equations in Two Variables Solver (x and y)',
  'de' => 'Solve a pair of linear equations a₁x + b₁y = c₁ and a₂x + b₂y = c₂ for x and y, and find out whether there is one, none or infinitely many solutions.',
  'kw' => ['linear equation solver', 'solve for x and y', 'simultaneous equations calculator', 'pair of linear equations in two variables', 'cramers rule calculator', 'system of equations solver'],
  'in' => [
    ['k' => 'a', 'en' => 'a₁ (x coefficient, eq. 1)', 'v' => 2], ['k' => 'b', 'en' => 'b₁ (y coefficient, eq. 1)', 'v' => 3], ['k' => 'c', 'en' => 'c₁ (right side, eq. 1)', 'v' => 13],
    ['k' => 'd', 'en' => 'a₂ (x coefficient, eq. 2)', 'v' => 1], ['k' => 'e', 'en' => 'b₂ (y coefficient, eq. 2)', 'v' => -1], ['k' => 'f', 'en' => 'c₂ (right side, eq. 2)', 'v' => -1],
  ],
  'out' => [
    ['en' => 'x', 'f' => '(v.a*v.e - v.b*v.d) ? (v.c*v.e - v.b*v.f) / (v.a*v.e - v.b*v.d) : "No unique value"', 'd' => 6, 'big' => 1],
    ['en' => 'y', 'f' => '(v.a*v.e - v.b*v.d) ? (v.a*v.f - v.c*v.d) / (v.a*v.e - v.b*v.d) : "No unique value"', 'd' => 6],
    ['en' => 'Type of solution', 'f' => '(function(){var D=v.a*v.e-v.b*v.d;if(Math.abs(D)>1e-12)return "One unique solution (lines intersect)";var Dx=v.c*v.e-v.b*v.f,Dy=v.a*v.f-v.c*v.d;return (Math.abs(Dx)<1e-12&&Math.abs(Dy)<1e-12)?"Infinitely many solutions (same line)":"No solution (parallel lines)";})()'],
    ['en' => 'Determinant (a₁b₂ − a₂b₁)', 'f' => 'v.a*v.e - v.b*v.d', 'd' => 4],
  ],
  'how_en' => 'Cramer\'s rule: D = a₁b₂ − a₂b₁, x = (c₁b₂ − b₁c₂)/D, y = (a₁c₂ − c₁a₂)/D. If D = 0 the lines are parallel (no solution) or the same line (infinitely many).',
  'tests' => [[['a' => 2, 'b' => 3, 'c' => 13, 'd' => 1, 'e' => -1, 'f' => -1], [0 => 2, 1 => 3, 2 => 'One unique', 3 => -5]], [['a' => 1, 'b' => 1, 'c' => 2, 'd' => 2, 'e' => 2, 'f' => 5], [0 => 'No unique', 2 => 'No solution']], [['a' => 1, 'b' => 1, 'c' => 2, 'd' => 2, 'e' => 2, 'f' => 4], [2 => 'Infinitely many']]],
];

$t[] = ['slug' => 'three-variable-equation-solver', 'cat' => 'student', 'type' => 'calc', 'icon' => 'variable',
  'en' => 'System of 3 Equations Solver (x, y, z)',
  'de' => 'Solve three linear equations in three unknowns x, y and z using Cramer\'s rule, with the determinant and a check for no or infinite solutions.',
  'kw' => ['3 variable equation solver', 'system of equations calculator 3x3', 'solve for x y z', 'cramers rule 3x3', 'three equations three unknowns', 'linear equations in three variables'],
  'in' => [
    ['k' => 'a', 'en' => 'Eq. 1: x coefficient', 'v' => 1], ['k' => 'b', 'en' => 'Eq. 1: y coefficient', 'v' => 1], ['k' => 'c', 'en' => 'Eq. 1: z coefficient', 'v' => 1], ['k' => 'd', 'en' => 'Eq. 1: right side', 'v' => 6],
    ['k' => 'e', 'en' => 'Eq. 2: x coefficient', 'v' => 2], ['k' => 'f', 'en' => 'Eq. 2: y coefficient', 'v' => -1], ['k' => 'g', 'en' => 'Eq. 2: z coefficient', 'v' => 1], ['k' => 'h', 'en' => 'Eq. 2: right side', 'v' => 3],
    ['k' => 'i', 'en' => 'Eq. 3: x coefficient', 'v' => 1], ['k' => 'j', 'en' => 'Eq. 3: y coefficient', 'v' => 2], ['k' => 'k', 'en' => 'Eq. 3: z coefficient', 'v' => -1], ['k' => 'l', 'en' => 'Eq. 3: right side', 'v' => 2],
  ],
  'out' => [
    ['en' => 'x', 'f' => '(function(){function D3(a,b,c,d,e,f,g,h,i){return a*(e*i-f*h)-b*(d*i-f*g)+c*(d*h-e*g);}var D=D3(v.a,v.b,v.c,v.e,v.f,v.g,v.i,v.j,v.k);return Math.abs(D)>1e-12?D3(v.d,v.b,v.c,v.h,v.f,v.g,v.l,v.j,v.k)/D:"No unique solution";})()', 'd' => 6, 'big' => 1],
    ['en' => 'y', 'f' => '(function(){function D3(a,b,c,d,e,f,g,h,i){return a*(e*i-f*h)-b*(d*i-f*g)+c*(d*h-e*g);}var D=D3(v.a,v.b,v.c,v.e,v.f,v.g,v.i,v.j,v.k);return Math.abs(D)>1e-12?D3(v.a,v.d,v.c,v.e,v.h,v.g,v.i,v.l,v.k)/D:"No unique solution";})()', 'd' => 6],
    ['en' => 'z', 'f' => '(function(){function D3(a,b,c,d,e,f,g,h,i){return a*(e*i-f*h)-b*(d*i-f*g)+c*(d*h-e*g);}var D=D3(v.a,v.b,v.c,v.e,v.f,v.g,v.i,v.j,v.k);return Math.abs(D)>1e-12?D3(v.a,v.b,v.d,v.e,v.f,v.h,v.i,v.j,v.l)/D:"No unique solution";})()', 'd' => 6],
    ['en' => 'Determinant of coefficients', 'f' => 'v.a*(v.f*v.k - v.g*v.j) - v.b*(v.e*v.k - v.g*v.i) + v.c*(v.e*v.j - v.f*v.i)', 'd' => 4],
  ],
  'how_en' => 'Cramer\'s rule: x = Dx/D, y = Dy/D, z = Dz/D, where D is the 3×3 determinant of the coefficients and Dx, Dy, Dz replace one column with the right-hand sides. D = 0 means no unique solution.',
  'tests' => [[[], [0 => 1, 1 => 2, 2 => 3, 3 => 7]], [['a' => 2, 'b' => 1, 'c' => -1, 'd' => 8, 'e' => -3, 'f' => -1, 'g' => 2, 'h' => -11, 'i' => -2, 'j' => 1, 'k' => 2, 'l' => -3], [0 => 2, 1 => 3, 2 => -1]], [['a' => 1, 'b' => 1, 'c' => 1, 'd' => 1, 'e' => 2, 'f' => 2, 'g' => 2, 'h' => 2, 'i' => 1, 'j' => 0, 'k' => 0, 'l' => 0], [0 => 'No unique']]],
];

$t[] = ['slug' => 'arithmetic-progression-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'list-ordered',
  'en' => 'Arithmetic Progression (AP) Calculator – nth Term & Sum',
  'de' => 'Find the nth term and the sum of the first n terms of an arithmetic progression (AP) from the first term and common difference, with the first few terms listed.',
  'kw' => ['ap calculator', 'arithmetic progression calculator', 'nth term of ap', 'sum of n terms of ap', 'arithmetic sequence calculator', 'ap formula class 10'],
  'in' => [['k' => 'a', 'en' => 'First term (a)', 'v' => 3], ['k' => 'd', 'en' => 'Common difference (d)', 'v' => 4], ['k' => 'n', 'en' => 'Number of terms (n)', 'v' => 10]],
  'out' => [
    ['en' => 'nth term (aₙ)', 'f' => 'v.a + (round(v.n) - 1) * v.d', 'd' => 4, 'big' => 1],
    ['en' => 'Sum of first n terms (Sₙ)', 'f' => 'round(v.n) / 2 * (2 * v.a + (round(v.n) - 1) * v.d)', 'd' => 4],
    ['en' => 'First terms', 'f' => '(function(){' . $fm . 'var n=Math.max(1,Math.min(8,Math.round(v.n))),r=[];for(var i=0;i<n;i++)r.push(fm(v.a+i*v.d));return r.join(", ")+(Math.round(v.n)>8?", …":"");})()'],
  ],
  'how_en' => 'aₙ = a + (n − 1)d and Sₙ = n/2 × (2a + (n − 1)d), which is also n/2 × (first term + last term).',
  'tests' => [[['a' => 3, 'd' => 4, 'n' => 10], [0 => 39, 1 => 210, 2 => '3, 7, 11, 15, 19, 23, 27, 31, …']], [['a' => 1, 'd' => 1, 'n' => 100], [0 => 100, 1 => 5050]], [['a' => 10, 'd' => -2.5, 'n' => 5], [0 => 0, 1 => 25, 2 => '10, 7.5, 5, 2.5, 0']]],
];

$t[] = ['slug' => 'geometric-progression-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'list-ordered',
  'en' => 'Geometric Progression (GP) Calculator – nth Term & Sum',
  'de' => 'Find the nth term, the sum of n terms and the sum to infinity of a geometric progression (GP) from the first term and common ratio.',
  'kw' => ['gp calculator', 'geometric progression calculator', 'nth term of gp', 'sum of gp formula', 'geometric sequence calculator', 'sum to infinity calculator'],
  'in' => [['k' => 'a', 'en' => 'First term (a)', 'v' => 2], ['k' => 'r', 'en' => 'Common ratio (r)', 'v' => 3], ['k' => 'n', 'en' => 'Number of terms (n)', 'v' => 6]],
  'out' => [
    ['en' => 'nth term (aₙ)', 'f' => 'v.a * pow(v.r, round(v.n) - 1)', 'd' => 6, 'big' => 1],
    ['en' => 'Sum of first n terms (Sₙ)', 'f' => 'v.r === 1 ? v.a * round(v.n) : v.a * (pow(v.r, round(v.n)) - 1) / (v.r - 1)', 'd' => 6],
    ['en' => 'Sum to infinity', 'f' => 'abs(v.r) < 1 ? v.a / (1 - v.r) : "Does not exist (|r| must be less than 1)"', 'd' => 6],
    ['en' => 'First terms', 'f' => '(function(){var n=Math.max(1,Math.min(8,Math.round(v.n))),r=[];for(var i=0;i<n;i++)r.push(String(+(v.a*Math.pow(v.r,i)).toPrecision(10)));return r.join(", ")+(Math.round(v.n)>8?", …":"");})()'],
  ],
  'how_en' => 'aₙ = a × rⁿ⁻¹ and Sₙ = a(rⁿ − 1)/(r − 1) for r ≠ 1. When |r| < 1 the sum to infinity is a/(1 − r).',
  'tests' => [[['a' => 2, 'r' => 3, 'n' => 6], [0 => 486, 1 => 728, 2 => 'Does not exist', 3 => '2, 6, 18, 54, 162, 486']], [['a' => 1, 'r' => 0.5, 'n' => 4], [0 => 0.125, 1 => 1.875, 2 => 2]], [['a' => 5, 'r' => 1, 'n' => 4], [1 => 20]]],
];

/* ---------------- probability ---------------- */
$t[] = ['slug' => 'probability-calculator-two-events', 'cat' => 'student', 'type' => 'calc', 'icon' => 'dice-5',
  'en' => 'Probability Calculator (Two Independent Events A and B)',
  'de' => 'Enter the chances of two independent events to get P(A and B), P(A or B), P(not A), P(neither) and P(exactly one) as percentages.',
  'kw' => ['probability calculator', 'probability of a and b', 'probability of a or b', 'independent events probability', 'compound probability calculator', 'probability formula'],
  'in' => [['k' => 'a', 'en' => 'P(A) — chance of event A', 'v' => 50, 'u' => '%'], ['k' => 'b', 'en' => 'P(B) — chance of event B', 'v' => 30, 'u' => '%']],
  'out' => [
    ['en' => 'P(A and B) — both happen', 'f' => 'v.a * v.b / 100', 'fmt' => 'pct', 'd' => 3, 'big' => 1],
    ['en' => 'P(A or B) — at least one happens', 'f' => 'v.a + v.b - v.a * v.b / 100', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'P(exactly one happens)', 'f' => 'v.a + v.b - 2 * v.a * v.b / 100', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'P(neither happens)', 'f' => '(100 - v.a) * (100 - v.b) / 100', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'P(not A)', 'f' => '100 - v.a', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'P(not B)', 'f' => '100 - v.b', 'fmt' => 'pct', 'd' => 3],
  ],
  'how_en' => 'For independent events: P(A and B) = P(A) × P(B); P(A or B) = P(A) + P(B) − P(A and B); P(neither) = (1 − P(A)) × (1 − P(B)).',
  'tests' => [[['a' => 50, 'b' => 30], [0 => 15, 1 => 65, 2 => 50, 3 => 35, 4 => 50, 5 => 70]], [['a' => 100, 'b' => 20], [0 => 20, 1 => 100, 3 => 0]]],
];

$t[] = ['slug' => 'odds-to-probability-converter', 'cat' => 'student', 'type' => 'calc', 'icon' => 'dice-5',
  'en' => 'Odds to Probability Converter (Odds For / Against)',
  'de' => 'Convert odds like 1:4 (for or against) into a probability percentage, the chance of the opposite outcome and decimal odds.',
  'kw' => ['odds to probability', 'odds calculator', 'convert odds to percentage', 'odds in favour and against', 'odds probability converter', 'odds ratio to probability'],
  'in' => [
    ['k' => 'm', 'en' => 'The odds are', 'v' => 1, 'opts' => [[1, 'In favour (for)'], [2, 'Against']]],
    ['k' => 'a', 'en' => 'First number (a in a : b)', 'v' => 1], ['k' => 'b', 'en' => 'Second number (b in a : b)', 'v' => 4],
  ],
  'out' => [
    ['en' => 'Probability of the event', 'f' => '(v.a + v.b) > 0 ? (v.m === 1 ? v.a : v.b) / (v.a + v.b) * 100 : 0', 'fmt' => 'pct', 'd' => 3, 'big' => 1],
    ['en' => 'Probability it does not happen', 'f' => '(v.a + v.b) > 0 ? (v.m === 1 ? v.b : v.a) / (v.a + v.b) * 100 : 0', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'Decimal odds (total return per 1 staked)', 'f' => '(function(){var w=v.m===1?v.a:v.b;return w>0?(v.a+v.b)/w:0;})()', 'd' => 3],
    ['en' => 'As a fraction', 'f' => '(function(){' . $gcd . 'var w=Math.round(v.m===1?v.a:v.b),t=Math.round(v.a+v.b);if(!t)return "—";var h=g(w,t)||1;return (w/h)+"/"+(t/h);})()'],
  ],
  'how_en' => 'Odds in favour a : b mean a chances for and b against, so probability = a ÷ (a + b). Odds against a : b give probability b ÷ (a + b).',
  'tests' => [[['m' => 1, 'a' => 1, 'b' => 4], [0 => 20, 1 => 80, 2 => 5, 3 => '1/5']], [['m' => 2, 'a' => 1, 'b' => 4], [0 => 80, 1 => 20, 2 => 1.25]], [['m' => 1, 'a' => 3, 'b' => 2], [0 => 60, 3 => '3/5']]],
];

$t[] = ['slug' => 'dice-probability-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'dice-5',
  'en' => 'Dice Probability Calculator (Chance of Rolling a Sum)',
  'de' => 'Find the probability of rolling an exact total, at least or at most a total with 1 to 20 dice of any number of sides — for games, Ludo and maths homework.',
  'kw' => ['dice probability calculator', 'probability of rolling a 7 with two dice', 'dice odds calculator', 'two dice probability', 'dice sum probability', 'probability of getting a sum'],
  'in' => [['k' => 'n', 'en' => 'Number of dice', 'v' => 2], ['k' => 's', 'en' => 'Sides on each die', 'v' => 6], ['k' => 't', 'en' => 'Target total', 'v' => 7]],
  'out' => [
    ['en' => 'P(total exactly = target)', 'f' => '(function(){' . $dice . 'var r=dist(v.n,v.s),t=Math.round(v.t);return (r.w[t]||0)/r.tot*100;})()', 'fmt' => 'pct', 'd' => 4, 'big' => 1],
    ['en' => 'P(total at least target)', 'f' => '(function(){' . $dice . 'var r=dist(v.n,v.s),t=Math.round(v.t),c=0;for(var i=Math.max(0,t);i<r.w.length;i++)c+=r.w[i];return c/r.tot*100;})()', 'fmt' => 'pct', 'd' => 4],
    ['en' => 'P(total at most target)', 'f' => '(function(){' . $dice . 'var r=dist(v.n,v.s),t=Math.round(v.t),c=0;for(var i=0;i<=Math.min(t,r.w.length-1);i++)c+=r.w[i];return c/r.tot*100;})()', 'fmt' => 'pct', 'd' => 4],
    ['en' => 'Ways to roll exactly the target', 'f' => '(function(){' . $dice . 'var r=dist(v.n,v.s);return r.w[Math.round(v.t)]||0;})()', 'fmt' => 'int'],
    ['en' => 'Total possible outcomes', 'f' => '(function(){' . $dice . 'return dist(v.n,v.s).tot;})()', 'fmt' => 'int'],
  ],
  'how_en' => 'Every combination of faces is equally likely. The tool counts how many of the sⁿ outcomes give each total (by adding one die at a time) and divides by sⁿ.',
  'faq' => [['What is the most likely total with two dice?', '7 — six of the 36 outcomes give 7 (1+6, 2+5, 3+4, 4+3, 5+2, 6+1), a 16.67% chance.']],
  'tests' => [[['n' => 2, 's' => 6, 't' => 7], [0 => 16.6667, 1 => 58.3333, 2 => 58.3333, 3 => 6, 4 => 36]], [['n' => 3, 's' => 6, 't' => 10], [0 => 12.5, 3 => 27, 4 => 216]], [['n' => 3, 's' => 6, 't' => 15], [1 => 9.25926]], [['n' => 1, 's' => 6, 't' => 9], [0 => 0, 2 => 100]]],
];

$t[] = ['slug' => 'binomial-probability-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'chart-column',
  'en' => 'Binomial Probability Calculator (Coin Toss, k Successes in n Trials)',
  'de' => 'Find the chance of exactly k successes in n trials (like 5 heads in 10 coin tosses), plus at most and at least k, the mean and standard deviation.',
  'kw' => ['binomial probability calculator', 'binomial distribution calculator', 'coin toss probability calculator', 'probability of k successes in n trials', 'probability of getting heads', 'bernoulli trials calculator'],
  'in' => [['k' => 'n', 'en' => 'Number of trials (n)', 'v' => 10], ['k' => 'k', 'en' => 'Number of successes (k)', 'v' => 5], ['k' => 'p', 'en' => 'Chance of success in one trial', 'v' => 50, 'u' => '%']],
  'out' => [
    ['en' => 'P(exactly k)', 'f' => '(function(){' . $binom . 'return pm(Math.round(v.n),Math.round(v.k),v.p/100)*100;})()', 'fmt' => 'pct', 'd' => 4, 'big' => 1],
    ['en' => 'P(at most k)', 'f' => '(function(){' . $binom . 'var n=Math.round(v.n),k=Math.round(v.k),s=0;for(var i=0;i<=Math.min(k,n);i++)s+=pm(n,i,v.p/100);return Math.min(1,s)*100;})()', 'fmt' => 'pct', 'd' => 4],
    ['en' => 'P(at least k)', 'f' => '(function(){' . $binom . 'var n=Math.round(v.n),k=Math.round(v.k),s=0;for(var i=Math.max(0,k);i<=n;i++)s+=pm(n,i,v.p/100);return Math.min(1,s)*100;})()', 'fmt' => 'pct', 'd' => 4],
    ['en' => 'Mean (expected successes)', 'f' => 'round(v.n) * v.p / 100', 'd' => 4],
    ['en' => 'Standard deviation', 'f' => 'sqrt(max(0, round(v.n) * v.p / 100 * (1 - v.p / 100)))', 'd' => 4],
  ],
  'how_en' => 'P(X = k) = nCk × pᵏ × (1 − p)ⁿ⁻ᵏ. "At most" and "at least" add these terms; mean = np and standard deviation = √(np(1 − p)).',
  'tests' => [[['n' => 10, 'k' => 5, 'p' => 50], [0 => 24.6094, 1 => 62.3047, 2 => 62.3047, 3 => 5, 4 => 1.58114]], [['n' => 20, 'k' => 6, 'p' => 30], [0 => 19.1639, 3 => 6, 4 => 2.04939]], [['n' => 20, 'k' => 4, 'p' => 30], [2 => 89.2913]], [['n' => 5, 'k' => 0, 'p' => 0], [0 => 100]]],
];

/* ---------------- student grades ---------------- */
$g4 = [[4, 'A / A+ (4.0)'], [3.7, 'A− (3.7)'], [3.3, 'B+ (3.3)'], [3, 'B (3.0)'], [2.7, 'B− (2.7)'], [2.3, 'C+ (2.3)'], [2, 'C (2.0)'], [1.7, 'C− (1.7)'], [1.3, 'D+ (1.3)'], [1, 'D (1.0)'], [0, 'F (0.0)']];
$gpaIn = []; $defG = [4, 3.3, 3.7, 3, 4, 4]; $defC = [3, 4, 3, 3, 0, 0];
for ($i = 1; $i <= 6; $i++) {
  $gpaIn[] = ['k' => 'g' . $i, 'en' => "Course $i grade", 'v' => $defG[$i - 1], 'opts' => $g4];
  $gpaIn[] = ['k' => 'c' . $i, 'en' => "Course $i credits (0 = skip)", 'v' => $defC[$i - 1]];
}
$qp = '(v.g1*v.c1+v.g2*v.c2+v.g3*v.c3+v.g4*v.c4+v.g5*v.c5+v.g6*v.c6)';
$cr = '(v.c1+v.c2+v.c3+v.c4+v.c5+v.c6)';
$t[] = ['slug' => 'gpa-calculator-4-scale', 'cat' => 'student', 'type' => 'calc', 'icon' => 'graduation-cap',
  'en' => 'GPA Calculator (4.0 Scale, Letter Grades & Credits)',
  'de' => 'Work out your semester GPA on the 4.0 scale from letter grades (A to F) and credit hours for up to six courses, with total quality points.',
  'kw' => ['gpa calculator', 'gpa calculator 4.0 scale', 'college gpa calculator', 'semester gpa calculator', 'letter grade to gpa', 'how to calculate gpa'],
  'in' => $gpaIn,
  'out' => [
    ['en' => 'GPA', 'f' => $cr . ' > 0 ? ' . $qp . ' / ' . $cr . ' : 0', 'd' => 2, 'big' => 1],
    ['en' => 'Total credits', 'f' => $cr],
    ['en' => 'Total quality points', 'f' => $qp, 'd' => 2],
  ],
  'how_en' => 'Each letter grade has points (A = 4.0, A− = 3.7, B+ = 3.3 … F = 0). GPA = Σ(points × credits) ÷ Σ(credits). Some colleges use slightly different points for + and − grades.',
  'tests' => [[[], [0 => 3.4846, 1 => 13, 2 => 45.3]], [['g1' => 4, 'c1' => 3, 'g2' => 0, 'c2' => 3, 'c3' => 0, 'c4' => 0], [0 => 2, 1 => 6]], [['c1' => 0, 'c2' => 0, 'c3' => 0, 'c4' => 0], [0 => 0]]],
];

$wgIn = []; $defS = [90, 80, 75, 85, 0]; $defW = [20, 20, 25, 35, 0];
for ($i = 1; $i <= 5; $i++) {
  $wgIn[] = ['k' => 's' . $i, 'en' => "Part $i score", 'v' => $defS[$i - 1], 'u' => '%'];
  $wgIn[] = ['k' => 'w' . $i, 'en' => "Part $i weight (0 = skip)", 'v' => $defW[$i - 1], 'u' => '%'];
}
$ws = '(v.s1*v.w1+v.s2*v.w2+v.s3*v.w3+v.s4*v.w4+v.s5*v.w5)';
$ww = '(v.w1+v.w2+v.w3+v.w4+v.w5)';
$t[] = ['slug' => 'weighted-grade-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'graduation-cap',
  'en' => 'Weighted Grade Calculator (Course Grade from Assignments & Exams)',
  'de' => 'Combine homework, quiz, project and exam scores with their weights to get your overall course grade and letter grade (A to F).',
  'kw' => ['grade calculator', 'weighted grade calculator', 'course grade calculator', 'class grade calculator', 'final grade calculator weighted', 'how to calculate weighted grade'],
  'in' => $wgIn,
  'out' => [
    ['en' => 'Overall grade', 'f' => $ww . ' > 0 ? ' . $ws . ' / ' . $ww . ' : 0', 'fmt' => 'pct', 'big' => 1],
    ['en' => 'Letter grade (90/80/70/60 scale)', 'f' => '(function(){var w=' . $ww . ';if(w<=0)return "—";var g=' . $ws . '/w;return g>=90?"A":g>=80?"B":g>=70?"C":g>=60?"D":"F";})()'],
    ['en' => 'Total weight entered', 'f' => $ww, 'fmt' => 'pct', 'd' => 1],
    ['en' => 'Points earned towards 100', 'f' => $ws . ' / 100', 'd' => 2],
  ],
  'how_en' => 'Overall grade = Σ(score × weight) ÷ Σ(weight). If your weights add up to less than 100, the result is your grade so far on the work already marked.',
  'tests' => [[[], [0 => 82.5, 1 => 'B', 2 => 100, 3 => 82.5]], [['s1' => 95, 'w1' => 50, 's2' => 85, 'w2' => 30, 'w3' => 0, 'w4' => 0], [0 => 91.25, 1 => 'A', 2 => 80]], [['w1' => 0, 'w2' => 0, 'w3' => 0, 'w4' => 0], [0 => 0]]],
];

/* ---------------- everyday maths ---------------- */
$t[] = ['slug' => 'multiplication-table-generator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'x',
  'en' => 'Multiplication Table Generator (Table of Any Number)',
  'de' => 'Get the multiplication table (pahada) of any number from 1 to 20 — great for kids learning tables like 13, 17 or 19, and for decimals too.',
  'kw' => ['multiplication table', 'table of 17', 'times table generator', 'pahada', 'maths tables 1 to 20', 'multiplication chart'],
  'in' => [['k' => 'n', 'en' => 'Table of', 'v' => 17]],
  'out' => array_merge(
    array_map(fn($i) => ['en' => "× $i", 'f' => '(function(){var n=+(+v.n).toFixed(6);return n+" × ' . $i . ' = "+String(+(n*' . $i . ').toFixed(6));})()', 'big' => $i === 1 ? 1 : 0], range(1, 10)),
    [['en' => '× 11 to × 20', 'f' => '(function(){var n=+(+v.n).toFixed(6),r=[];for(var i=11;i<=20;i++)r.push(String(+(n*i).toFixed(6)));return r.join(", ");})()']]
  ),
  'how_en' => 'Each line is the number multiplied by 1, 2, 3 … 20. Tip: n × 11 to n × 20 = n × 10 plus n × 1 to n × 10.',
  'tests' => [[['n' => 17], [0 => '17 × 1 = 17', 6 => '17 × 7 = 119', 9 => '17 × 10 = 170', 10 => '187, 204, 221, 238, 255, 272, 289, 306, 323, 340']], [['n' => 2.5], [3 => '2.5 × 4 = 10']]],
];

$t[] = ['slug' => 'remainder-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'divide',
  'en' => 'Remainder Calculator (Quotient & Remainder of Division)',
  'de' => 'Divide one whole number by another to get the quotient and remainder, the exact decimal answer, the mixed number and a check line.',
  'kw' => ['remainder calculator', 'quotient and remainder calculator', 'long division calculator', 'division with remainder', 'modulo calculator', 'mod calculator'],
  'in' => [['k' => 'a', 'en' => 'Dividend (number to divide)', 'v' => 125], ['k' => 'b', 'en' => 'Divisor (divide by)', 'v' => 7]],
  'out' => [
    ['en' => 'Quotient', 'f' => '(function(){var a=Math.round(v.a),b=Math.round(v.b);if(!b)return "Cannot divide by 0";var r=((a%b)+Math.abs(b))%Math.abs(b);return String((a-r)/b);})()', 'big' => 1],
    ['en' => 'Remainder', 'f' => '(function(){var a=Math.round(v.a),b=Math.round(v.b);if(!b)return "—";return String(((a%b)+Math.abs(b))%Math.abs(b));})()'],
    ['en' => 'Exact decimal answer', 'f' => 'round(v.b) ? round(v.a) / round(v.b) : 0', 'd' => 6],
    ['en' => 'Check', 'f' => '(function(){var a=Math.round(v.a),b=Math.round(v.b);if(!b)return "—";var r=((a%b)+Math.abs(b))%Math.abs(b),q=(a-r)/b;return b+" × "+q+" + "+r+" = "+a;})()'],
  ],
  'how_en' => 'Dividend = divisor × quotient + remainder, with 0 ≤ remainder < divisor. For 125 ÷ 7: 7 × 17 = 119, remainder 6.',
  'tests' => [[['a' => 125, 'b' => 7], [0 => '17', 1 => '6', 2 => 17.857143, 3 => '7 × 17 + 6 = 125']], [['a' => 100, 'b' => 4], [0 => '25', 1 => '0']], [['a' => -7, 'b' => 3], [0 => '-3', 1 => '2']], [['a' => 5, 'b' => 0], [0 => 'Cannot divide']]],
];

$t[] = ['slug' => 'rounding-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'calculator',
  'en' => 'Rounding Calculator (Round to Nearest 10, 100, Decimal Places)',
  'de' => 'Round any number to the nearest thousand, hundred, ten, whole number or 1–3 decimal places, and see round up, round down and banker\'s rounding.',
  'kw' => ['rounding calculator', 'round to nearest', 'round to 2 decimal places', 'round to nearest 10', 'round to nearest hundred', 'round off calculator'],
  'in' => [
    ['k' => 'x', 'en' => 'Number', 'v' => 1234.5678],
    ['k' => 's', 'en' => 'Round to', 'v' => 0.01, 'opts' => [[1000, 'Nearest 1000'], [100, 'Nearest 100'], [10, 'Nearest 10'], [1, 'Whole number'], [0.1, '1 decimal place'], [0.01, '2 decimal places'], [0.001, '3 decimal places']]],
  ],
  'out' => [
    ['en' => 'Rounded (half away from zero)', 'f' => '(function(){var s=v.s,dp=s<1?Math.round(-Math.log10(s)):0,q=+(Math.abs(v.x)/s).toFixed(9);var r=Math.sign(v.x)*Math.floor(q+0.5)*s;return (r===0?0:r).toFixed(dp);})()', 'big' => 1],
    ['en' => 'Rounded up (ceiling)', 'f' => '(function(){var s=v.s,dp=s<1?Math.round(-Math.log10(s)):0,r=Math.ceil(+(v.x/s).toFixed(9))*s;return (r===0?0:r).toFixed(dp);})()'],
    ['en' => 'Rounded down (floor)', 'f' => '(function(){var s=v.s,dp=s<1?Math.round(-Math.log10(s)):0,r=Math.floor(+(v.x/s).toFixed(9))*s;return (r===0?0:r).toFixed(dp);})()'],
    ['en' => 'Banker\'s rounding (half to even)', 'f' => '(function(){var s=v.s,dp=s<1?Math.round(-Math.log10(s)):0,q=+(v.x/s).toFixed(9),f=Math.floor(q),d=q-f,n=d>0.5?f+1:d<0.5?f:(f%2===0?f:f+1);var r=n*s;return (r===0?0:r).toFixed(dp);})()'],
  ],
  'how_en' => 'Look at the digit just after the place you round to: 5 or more rounds up, less than 5 rounds down. Banker\'s rounding sends an exact half to the nearest even digit (2.5 → 2, 3.5 → 4).',
  'tests' => [[['x' => 1234.5678, 's' => 0.01], [0 => '1234.57', 1 => '1234.57', 2 => '1234.56']], [['x' => 1234.5678, 's' => 100], [0 => '1200', 1 => '1300', 2 => '1200']], [['x' => 2.5, 's' => 1], [0 => '3', 3 => '2']], [['x' => -2.5, 's' => 1], [0 => '-3', 1 => '-2', 2 => '-3']], [['x' => 1.1, 's' => 0.1], [1 => '1.1', 2 => '1.1']]],
];

/* ---------------- science ---------------- */
$t[] = ['slug' => 'lightning-distance-calculator', 'cat' => 'everyday', 'type' => 'calc', 'icon' => 'zap',
  'en' => 'Lightning Distance Calculator (Flash-to-Thunder Seconds)',
  'de' => 'Count the seconds between a lightning flash and the thunder to estimate how far away the storm is, in kilometres, metres and miles.',
  'kw' => ['lightning distance calculator', 'how far away is lightning', 'thunder distance calculator', 'flash to bang calculator', 'count seconds between lightning and thunder', 'storm distance calculator'],
  'in' => [['k' => 's', 'en' => 'Seconds from flash to thunder', 'v' => 6, 'u' => 's'], ['k' => 't', 'en' => 'Air temperature', 'v' => 20, 'u' => '°C']],
  'out' => [
    ['en' => 'Distance to the lightning', 'f' => 'v.s * (331.3 + 0.606 * v.t) / 1000', 'u' => 'km', 'big' => 1],
    ['en' => 'Distance in metres', 'f' => 'v.s * (331.3 + 0.606 * v.t)', 'fmt' => 'int', 'u' => 'm'],
    ['en' => 'Distance in miles', 'f' => 'v.s * (331.3 + 0.606 * v.t) / 1609.344', 'u' => 'miles'],
    ['en' => 'Speed of sound used', 'f' => '331.3 + 0.606 * v.t', 'u' => 'm/s'],
    ['en' => 'Note', 'f' => 'v.s < 30 ? "Under 30 seconds (about 10 km): the storm is close enough for lightning to strike — stay indoors (30-30 rule)" : "Over 30 seconds: storm is farther away, but lightning can still travel far"'],
  ],
  'how_en' => 'Light arrives almost instantly; sound travels about 343 m/s at 20 °C (331.3 + 0.606 × temperature). Distance = seconds × speed of sound — roughly 3 seconds per kilometre.',
  'tests' => [[['s' => 6, 't' => 20], [0 => 2.06052, 1 => 2061, 2 => 1.28035, 3 => 343.42, 4 => 'Under 30']], [['s' => 10, 't' => 30], [0 => 3.4948]], [['s' => 40, 't' => 20], [4 => 'Over 30']]],
];

$t[] = ['slug' => 'half-life-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'atom',
  'en' => 'Half-Life Calculator (Radioactive Decay Remaining Amount)',
  'de' => 'Find how much of a radioactive substance (or a medicine in the body) remains after a given time from its half-life, with the decay constant.',
  'kw' => ['half life calculator', 'radioactive decay calculator', 'half life formula', 'carbon 14 half life calculator', 'decay constant calculator', 'remaining amount after half life'],
  'in' => [
    ['k' => 'n', 'en' => 'Starting amount', 'v' => 100],
    ['k' => 'h', 'en' => 'Half-life', 'v' => 5730, 'u' => 'time units'],
    ['k' => 't', 'en' => 'Time passed (same unit)', 'v' => 11460, 'u' => 'time units'],
  ],
  'out' => [
    ['en' => 'Amount remaining', 'f' => 'v.h > 0 ? v.n * pow(0.5, v.t / v.h) : 0', 'd' => 4, 'big' => 1],
    ['en' => 'Amount decayed', 'f' => 'v.h > 0 ? v.n - v.n * pow(0.5, v.t / v.h) : 0', 'd' => 4],
    ['en' => 'Percentage remaining', 'f' => 'v.h > 0 ? pow(0.5, v.t / v.h) * 100 : 0', 'fmt' => 'pct', 'd' => 3],
    ['en' => 'Number of half-lives passed', 'f' => 'v.h > 0 ? v.t / v.h : 0', 'd' => 4],
    ['en' => 'Decay constant λ (per time unit)', 'f' => 'v.h > 0 ? (Math.LN2 / v.h).toExponential(4) : "—"'],
  ],
  'how_en' => 'N = N₀ × (½)^(t / T½). The decay constant λ = ln 2 ÷ T½, so N = N₀ × e^(−λt) gives the same answer.',
  'tests' => [[['n' => 100, 'h' => 5730, 't' => 11460], [0 => 25, 1 => 75, 2 => 25, 3 => 2, 4 => '1.2097e-4']], [['n' => 80, 'h' => 8, 't' => 24], [0 => 10]], [['n' => 50, 'h' => 10, 't' => 5], [0 => 35.3553]]],
];

$t[] = ['slug' => 'ideal-gas-law-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'flask-conical',
  'en' => 'Ideal Gas Law Calculator (PV = nRT)',
  'de' => 'Solve PV = nRT for pressure, volume, moles or temperature in kPa, litres, mol and kelvin — with the answer in atm and °C too.',
  'kw' => ['ideal gas law calculator', 'pv nrt calculator', 'pv = nrt', 'gas law calculator', 'ideal gas equation', 'find pressure volume temperature of gas'],
  'in' => [
    ['k' => 'm', 'en' => 'Solve for', 'v' => 1, 'opts' => [[1, 'Pressure (P)'], [2, 'Volume (V)'], [3, 'Moles (n)'], [4, 'Temperature (T)']]],
    ['k' => 'p', 'en' => 'Pressure P', 'v' => 101.325, 'u' => 'kPa'],
    ['k' => 'vv', 'en' => 'Volume V', 'v' => 22.414, 'u' => 'L'],
    ['k' => 'n', 'en' => 'Amount n', 'v' => 1, 'u' => 'mol'],
    ['k' => 't', 'en' => 'Temperature T', 'v' => 273.15, 'u' => 'K'],
  ],
  'out' => [
    ['en' => 'Answer', 'f' => '(function(){var R=8.314462618,P=v.p,V=v.vv,n=v.n,T=v.t;if(v.m===1)return V>0?"P = "+(n*R*T/V).toFixed(4)+" kPa":"Volume must be above 0";if(v.m===2)return P>0?"V = "+(n*R*T/P).toFixed(4)+" L":"Pressure must be above 0";if(v.m===3)return T>0?"n = "+(P*V/(R*T)).toFixed(5)+" mol":"Temperature must be above 0 K";return n>0?"T = "+(P*V/(n*R)).toFixed(3)+" K":"Moles must be above 0";})()', 'big' => 1],
    ['en' => 'Pressure in atm', 'f' => '(function(){var R=8.314462618,P=v.m===1&&v.vv>0?v.n*R*v.t/v.vv:v.p;return P/101.325;})()', 'd' => 5, 'u' => 'atm'],
    ['en' => 'Temperature in °C', 'f' => '(function(){var R=8.314462618,T=v.m===4&&v.n>0?v.p*v.vv/(v.n*R):v.t;return T-273.15;})()', 'd' => 3, 'u' => '°C'],
  ],
  'how_en' => 'PV = nRT with R = 8.314 L·kPa/(mol·K). Rearranged: P = nRT/V, V = nRT/P, n = PV/(RT), T = PV/(nR). Temperature must be in kelvin (°C + 273.15).',
  'faq' => [['What volume does 1 mole of gas occupy at STP?', 'About 22.4 L at 0 °C and 1 atm (101.325 kPa); about 22.7 L under the newer IUPAC standard of 100 kPa.']],
  'tests' => [[['m' => 1, 'vv' => 22.414, 'n' => 1, 't' => 273.15], [0 => 101.3249, 1 => 1.0]], [['m' => 2, 'p' => 100, 'n' => 1, 't' => 300], [0 => 24.9434]], [['m' => 3, 'p' => 101.325, 'vv' => 22.414, 't' => 273.15], [0 => 1.0]], [['m' => 4, 'p' => 200, 'vv' => 10, 'n' => 1], [0 => 240.545, 2 => -32.605]]],
];

$t[] = ['slug' => 'wavelength-frequency-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'activity',
  'en' => 'Wavelength & Frequency Calculator (Light and Sound)',
  'de' => 'Convert frequency to wavelength or wavelength to frequency for light, radio waves and sound using wave speed = frequency × wavelength.',
  'kw' => ['wavelength calculator', 'frequency to wavelength', 'wavelength to frequency', 'wave speed formula', 'c = f lambda calculator', 'frequency calculator physics'],
  'in' => [
    ['k' => 'm', 'en' => 'Convert', 'v' => 1, 'opts' => [[1, 'Frequency (Hz) → wavelength'], [2, 'Wavelength (m) → frequency']]],
    ['k' => 'c', 'en' => 'Wave type', 'v' => 299792458, 'opts' => [[299792458, 'Light / radio (vacuum, 299,792,458 m/s)'], [343, 'Sound in air at 20 °C (343 m/s)'], [1482, 'Sound in water (about 1482 m/s)']]],
    ['k' => 'x', 'en' => 'Value (Hz for frequency, metres for wavelength)', 'v' => 100000000],
  ],
  'out' => [
    ['en' => 'Answer', 'f' => '(function(){' . $unitPick . 'if(!(v.x>0))return "Enter a value above 0";return v.m===1?"Wavelength = "+up(v.c/v.x,"m"):"Frequency = "+up(v.c/v.x,"Hz");})()', 'big' => 1],
    ['en' => 'Period (time for one wave)', 'f' => 'v.x > 0 ? (v.m === 1 ? 1 / v.x : v.x / v.c).toExponential(4) + " s" : "—"'],
    ['en' => 'Wave speed used', 'f' => 'v.c', 'fmt' => 'int', 'u' => 'm/s'],
  ],
  'how_en' => 'v = f × λ, so λ = v ÷ f and f = v ÷ λ. Light and radio travel at 299,792,458 m/s; sound is far slower and depends on the medium and temperature.',
  'tests' => [[['m' => 1, 'c' => 299792458, 'x' => 100000000], [0 => 'Wavelength = 2.9979 m', 1 => '1.0000e-8 s']], [['m' => 1, 'c' => 343, 'x' => 440], [0 => '77.955 cm']], [['m' => 2, 'c' => 299792458, 'x' => 0.00000055], [0 => '545.08 THz']], [['m' => 2, 'c' => 343, 'x' => 1], [0 => 'Frequency = 343 Hz']]],
];

$t[] = ['slug' => 'projectile-motion-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'rocket',
  'en' => 'Projectile Motion Calculator (Range, Max Height, Time of Flight)',
  'de' => 'Find the horizontal range, maximum height and time of flight of a projectile from launch speed, angle and launch height (air resistance ignored).',
  'kw' => ['projectile motion calculator', 'range of projectile', 'maximum height of projectile', 'time of flight formula', 'projectile range formula', 'projectile motion class 11'],
  'in' => [
    ['k' => 'u', 'en' => 'Launch speed', 'v' => 20, 'u' => 'm/s'],
    ['k' => 'a', 'en' => 'Launch angle', 'v' => 45, 'u' => '°'],
    ['k' => 'h', 'en' => 'Launch height above ground', 'v' => 0, 'u' => 'm'],
    ['k' => 'g', 'en' => 'Gravity g', 'v' => 9.81, 'u' => 'm/s²'],
  ],
  'out' => [
    ['en' => 'Horizontal range', 'f' => '(function(){var g=v.g,vx=v.u*Math.cos(rad(v.a)),vy=v.u*Math.sin(rad(v.a));if(g<=0)return 0;var d=vy*vy+2*g*v.h;if(d<0)return 0;return vx*(vy+Math.sqrt(d))/g;})()', 'u' => 'm', 'd' => 3, 'big' => 1],
    ['en' => 'Maximum height (above ground)', 'f' => '(function(){var vy=v.u*Math.sin(rad(v.a));return v.g>0?v.h+(vy>0?vy*vy/(2*v.g):0):0;})()', 'u' => 'm', 'd' => 3],
    ['en' => 'Time of flight', 'f' => '(function(){var g=v.g,vy=v.u*Math.sin(rad(v.a));if(g<=0)return 0;var d=vy*vy+2*g*v.h;return d<0?0:(vy+Math.sqrt(d))/g;})()', 'u' => 's', 'd' => 3],
    ['en' => 'Time to reach the top', 'f' => '(function(){var vy=v.u*Math.sin(rad(v.a));return v.g>0&&vy>0?vy/v.g:0;})()', 'u' => 's', 'd' => 3],
  ],
  'how_en' => 'From ground level: T = 2u sinθ/g, H = u² sin²θ/(2g), R = u² sin2θ/g. From height h: T = (u sinθ + √((u sinθ)² + 2gh))/g and R = u cosθ × T.',
  'tests' => [[['u' => 20, 'a' => 45, 'h' => 0, 'g' => 9.81], [0 => 40.7747, 1 => 10.1937, 2 => 2.88321, 3 => 1.4416]], [['u' => 15, 'a' => 30, 'h' => 10, 'g' => 9.81], [0 => 30.9712, 1 => 12.867, 2 => 2.38417]]],
];

$t[] = ['slug' => 'free-fall-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'gauge',
  'en' => 'Free Fall Calculator (Fall Time & Impact Speed from Height)',
  'de' => 'Find how long an object takes to fall from a height and how fast it hits the ground, in m/s and km/h, ignoring air resistance.',
  'kw' => ['free fall calculator', 'falling object calculator', 'time to fall from height', 'impact velocity calculator', 'free fall formula', 'velocity of falling object'],
  'in' => [['k' => 'h', 'en' => 'Height', 'v' => 20, 'u' => 'm'], ['k' => 'g', 'en' => 'Gravity g', 'v' => 9.81, 'u' => 'm/s²']],
  'out' => [
    ['en' => 'Time to fall', 'f' => 'v.g > 0 && v.h >= 0 ? sqrt(2 * v.h / v.g) : 0', 'u' => 's', 'd' => 3, 'big' => 1],
    ['en' => 'Impact speed', 'f' => 'v.g > 0 && v.h >= 0 ? sqrt(2 * v.g * v.h) : 0', 'u' => 'm/s', 'd' => 3],
    ['en' => 'Impact speed in km/h', 'f' => 'v.g > 0 && v.h >= 0 ? sqrt(2 * v.g * v.h) * 3.6 : 0', 'u' => 'km/h', 'd' => 2],
  ],
  'how_en' => 'Starting from rest: h = ½gt², so t = √(2h/g), and v = √(2gh). Real objects fall a little slower because of air drag.',
  'tests' => [[['h' => 20, 'g' => 9.81], [0 => 2.01928, 1 => 19.8091, 2 => 71.3127]], [['h' => 4.9, 'g' => 9.8], [0 => 1, 1 => 9.8]]],
];

$t[] = ['slug' => 'gravitational-force-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'globe',
  'en' => 'Gravitational Force Calculator (Newton\'s Law of Gravitation)',
  'de' => 'Find the gravitational pull between two masses at a given distance using Newton\'s law F = G m₁ m₂ / r² — from planets to people.',
  'kw' => ['gravitational force calculator', 'newtons law of gravitation calculator', 'universal gravitation formula', 'force of gravity between two objects', 'f = gm1m2/r2', 'gravity calculator'],
  'in' => [
    ['k' => 'a', 'en' => 'Mass 1 (e-notation allowed, e.g. 5.972e24)', 'v' => 5.972e24, 'u' => 'kg'],
    ['k' => 'b', 'en' => 'Mass 2', 'v' => 7.348e22, 'u' => 'kg'],
    ['k' => 'r', 'en' => 'Distance between centres', 'v' => 384400000, 'u' => 'm'],
  ],
  'out' => [
    ['en' => 'Gravitational force', 'f' => 'v.r > 0 ? (6.6743e-11 * v.a * v.b / (v.r * v.r)).toPrecision(5) + " N" : "Distance must be above 0"', 'big' => 1],
    ['en' => 'Acceleration of mass 2 towards mass 1', 'f' => 'v.r > 0 ? (6.6743e-11 * v.a / (v.r * v.r)).toPrecision(5) + " m/s²" : "—"'],
    ['en' => 'Acceleration of mass 1 towards mass 2', 'f' => 'v.r > 0 ? (6.6743e-11 * v.b / (v.r * v.r)).toPrecision(5) + " m/s²" : "—"'],
  ],
  'how_en' => 'F = G × m₁ × m₂ ÷ r², with G = 6.6743 × 10⁻¹¹ N·m²/kg². Each body accelerates at F ÷ its own mass. Default values are the Earth and the Moon.',
  'tests' => [[['a' => 5.972e24, 'b' => 7.348e22, 'r' => 384400000], [0 => '1.9821e+20 N']], [['a' => 70, 'b' => 70, 'r' => 1], [0 => '3.2704e-7 N']], [['a' => 5.972e24, 'b' => 1, 'r' => 6371000], [0 => '9.8200 N']]],
];

$t[] = ['slug' => 'molar-mass-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'flask-conical',
  'en' => 'Molar Mass Calculator (Molecular Weight from Formula)',
  'de' => 'Type a chemical formula like H2SO4, Ca(OH)2 or CuSO4·5H2O to get its molar mass in g/mol, the atom count and the mass percentage of each element.',
  'kw' => ['molar mass calculator', 'molecular weight calculator', 'molar mass of h2so4', 'gram molecular mass calculator', 'percent composition calculator', 'molecular mass calculator chemistry'],
  'in' => [['k' => 't', 'en' => 'Chemical formula (case matters: Co ≠ CO)', 't' => 'text', 'v' => 'H2SO4']],
  'out' => [
    ['en' => 'Molar mass', 'f' => '(function(){' . $mm . 'var r=mm(v.t);return r.err?r.err:r.M.toFixed(3)+" g/mol";})()', 'big' => 1],
    ['en' => 'Mass % of each element', 'f' => '(function(){' . $mm . 'var r=mm(v.t);if(r.err)return "—";return Object.keys(r.tot).map(function(e){return e+" "+(r.tot[e]*r.W[e]/r.M*100).toFixed(2)+"%";}).join(", ");})()'],
    ['en' => 'Atoms of each element', 'f' => '(function(){' . $mm . 'var r=mm(v.t);if(r.err)return "—";return Object.keys(r.tot).map(function(e){return e+" × "+r.tot[e];}).join(", ");})()'],
    ['en' => 'Total atoms in one formula unit', 'f' => '(function(){' . $mm . 'var r=mm(v.t);return r.err?0:r.n;})()', 'fmt' => 'int'],
  ],
  'how_en' => 'Molar mass = Σ(number of atoms × standard atomic weight) using IUPAC values (H 1.008, C 12.011, O 15.999 …). Brackets multiply everything inside; a · or . separates water of crystallisation.',
  'tests' => [[['t' => 'H2SO4'], [0 => '98.072 g/mol', 1 => 'S 32.69%', 2 => 'H × 2, S × 1, O × 4', 3 => 7]], [['t' => 'Ca(OH)2'], [0 => '74.092 g/mol']], [['t' => 'CuSO4·5H2O'], [0 => '249.677 g/mol', 3 => 21]], [['t' => 'C6H12O6'], [0 => '180.156 g/mol']], [['t' => 'NaCl'], [0 => '58.440 g/mol']], [['t' => 'Xy2'], [0 => 'Unknown element']]],
];

$t[] = ['slug' => 'ph-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'flask-conical',
  'en' => 'pH Calculator (pH, pOH, [H⁺] and [OH⁻])',
  'de' => 'Find pH and pOH from the hydrogen or hydroxide ion concentration, or the concentrations from pH, and see whether the solution is acidic, neutral or basic.',
  'kw' => ['ph calculator', 'how to calculate ph', 'ph from concentration', 'poh calculator', 'hydrogen ion concentration calculator', 'ph formula chemistry'],
  'in' => [
    ['k' => 'm', 'en' => 'I know', 'v' => 1, 'opts' => [[1, '[H⁺] concentration (mol/L)'], [2, '[OH⁻] concentration (mol/L)'], [3, 'pH value']]],
    ['k' => 'x', 'en' => 'Value (e.g. 0.0001 or 1e-4)', 'v' => 0.0001],
  ],
  'out' => [
    ['en' => 'pH', 'f' => '(function(){if(v.m===3)return v.x;if(!(v.x>0))return "Concentration must be above 0";return v.m===1?-log10(v.x):14+log10(v.x);})()', 'd' => 3, 'big' => 1],
    ['en' => 'pOH', 'f' => '(function(){if(v.m===3)return 14-v.x;if(!(v.x>0))return "—";return v.m===1?14+log10(v.x):-log10(v.x);})()', 'd' => 3],
    ['en' => '[H⁺] concentration', 'f' => '(function(){var p=v.m===3?v.x:(v.x>0?(v.m===1?-log10(v.x):14+log10(v.x)):NaN);return isNaN(p)?"—":pow(10,-p).toExponential(3)+" mol/L";})()'],
    ['en' => '[OH⁻] concentration', 'f' => '(function(){var p=v.m===3?v.x:(v.x>0?(v.m===1?-log10(v.x):14+log10(v.x)):NaN);return isNaN(p)?"—":pow(10,p-14).toExponential(3)+" mol/L";})()'],
    ['en' => 'Nature of solution', 'f' => '(function(){var p=v.m===3?v.x:(v.x>0?(v.m===1?-log10(v.x):14+log10(v.x)):NaN);if(isNaN(p))return "—";p=+p.toFixed(6);return p<7?"Acidic":p>7?"Basic (alkaline)":"Neutral";})()'],
  ],
  'how_en' => 'pH = −log₁₀[H⁺] and pOH = −log₁₀[OH⁻]; at 25 °C pH + pOH = 14. Below 7 is acidic, 7 is neutral and above 7 is basic.',
  'tests' => [[['m' => 1, 'x' => 0.0001], [0 => 4, 1 => 10, 3 => '1.000e-10', 4 => 'Acidic']], [['m' => 2, 'x' => 0.01], [0 => 12, 1 => 2, 4 => 'Basic']], [['m' => 3, 'x' => 9], [1 => 5, 2 => '1.000e-9', 4 => 'Basic']], [['m' => 3, 'x' => 7], [4 => 'Neutral']]],
];

$t[] = ['slug' => 'specific-heat-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'thermometer',
  'en' => 'Specific Heat Calculator (Q = mcΔT, Heat Energy Needed)',
  'de' => 'Find the heat energy needed to warm or cool a substance with Q = mcΔT, in joules, kJ, kcal and kWh, plus the ideal heating time for a heater of given wattage.',
  'kw' => ['specific heat calculator', 'q = mc delta t calculator', 'heat energy calculator', 'energy to heat water calculator', 'specific heat capacity formula', 'time to boil water calculator'],
  'in' => [
    ['k' => 'm', 'en' => 'Mass', 'v' => 1, 'u' => 'kg'],
    ['k' => 'c', 'en' => 'Specific heat capacity', 'v' => 4186, 'opts' => [[4186, 'Water (4186 J/kg·°C)'], [2100, 'Ice (2100)'], [900, 'Aluminium (900)'], [385, 'Copper (385)'], [450, 'Iron / steel (450)'], [840, 'Glass (840)'], [1005, 'Air (1005)'], [2000, 'Cooking oil (about 2000)']]],
    ['k' => 'a', 'en' => 'Starting temperature', 'v' => 25, 'u' => '°C'],
    ['k' => 'b', 'en' => 'Final temperature', 'v' => 100, 'u' => '°C'],
    ['k' => 'p', 'en' => 'Heater power (for time estimate)', 'v' => 2000, 'u' => 'W'],
  ],
  'out' => [
    ['en' => 'Heat energy Q', 'f' => 'v.m * v.c * (v.b - v.a) / 1000', 'u' => 'kJ', 'd' => 3, 'big' => 1],
    ['en' => 'In joules', 'f' => 'v.m * v.c * (v.b - v.a)', 'fmt' => 'int', 'u' => 'J'],
    ['en' => 'In kilocalories', 'f' => 'v.m * v.c * (v.b - v.a) / 4184', 'u' => 'kcal', 'd' => 2],
    ['en' => 'In kWh (electricity units)', 'f' => 'v.m * v.c * (v.b - v.a) / 3600000', 'u' => 'kWh', 'd' => 4],
    ['en' => 'Ideal heating time (no heat loss)', 'f' => 'v.p > 0 ? hm(abs(v.m * v.c * (v.b - v.a)) / v.p / 60) + " (" + round(abs(v.m * v.c * (v.b - v.a)) / v.p) + " s)" : "Enter heater power"'],
  ],
  'how_en' => 'Q = m × c × ΔT, where ΔT = final − starting temperature (negative Q means heat is released). Time = Q ÷ power; real kettles take longer because some heat is lost.',
  'tests' => [[['m' => 1, 'c' => 4186, 'a' => 25, 'b' => 100, 'p' => 2000], [0 => 313.95, 1 => 313950, 2 => 75.0359, 3 => 0.0872083, 4 => '(157 s)']], [['m' => 2, 'c' => 385, 'a' => 20, 'b' => 70, 'p' => 1000], [0 => 38.5, 4 => '0 h 1 min']]],
];

$t[] = ['slug' => 'pendulum-period-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'timer',
  'en' => 'Simple Pendulum Period Calculator (T = 2π√(L/g))',
  'de' => 'Find the time period, frequency and swings per minute of a simple pendulum from its length — or check the length of a seconds pendulum.',
  'kw' => ['pendulum period calculator', 'simple pendulum formula', 'time period of pendulum', 't = 2 pi root l by g', 'pendulum length calculator', 'seconds pendulum length'],
  'in' => [['k' => 'l', 'en' => 'Length of the pendulum', 'v' => 1, 'u' => 'm'], ['k' => 'g', 'en' => 'Gravity g', 'v' => 9.81, 'u' => 'm/s²']],
  'out' => [
    ['en' => 'Time period (one full swing)', 'f' => 'v.g > 0 && v.l >= 0 ? 2 * PI * sqrt(v.l / v.g) : 0', 'u' => 's', 'd' => 4, 'big' => 1],
    ['en' => 'Frequency', 'f' => 'v.g > 0 && v.l > 0 ? 1 / (2 * PI * sqrt(v.l / v.g)) : 0', 'u' => 'Hz', 'd' => 4],
    ['en' => 'Full swings per minute', 'f' => 'v.g > 0 && v.l > 0 ? 60 / (2 * PI * sqrt(v.l / v.g)) : 0', 'd' => 2],
    ['en' => 'Length of a seconds pendulum (T = 2 s) at this g', 'f' => 'v.g / (PI * PI)', 'u' => 'm', 'd' => 4],
  ],
  'how_en' => 'For small swings (under about 15°), T = 2π√(L/g). The period does not depend on the mass of the bob, only on length and gravity.',
  'tests' => [[['l' => 1, 'g' => 9.81], [0 => 2.00607, 1 => 0.498488, 2 => 29.9093, 3 => 0.993961]], [['l' => 0.25, 'g' => 9.81], [0 => 1.00303]]],
];

$t[] = ['slug' => 'resistors-in-series-parallel-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'zap',
  'en' => 'Resistors in Series & Parallel Calculator (Equivalent Resistance)',
  'de' => 'Enter any number of resistor values to get the total (equivalent) resistance in series and in parallel — for physics numericals and electronics work.',
  'kw' => ['resistors in parallel calculator', 'resistors in series calculator', 'equivalent resistance calculator', 'parallel resistance formula', 'total resistance calculator', 'series and parallel combination of resistors'],
  'in' => [['k' => 't', 'en' => 'Resistances in ohms (comma separated)', 't' => 'text', 'v' => '100, 220, 330']],
  'out' => [
    ['en' => 'Parallel (equivalent) resistance', 'f' => '(function(){var a=nums(v.t).filter(function(x){return x>0;});if(!a.length)return 0;return 1/a.reduce(function(s,x){return s+1/x;},0);})()', 'u' => 'Ω', 'd' => 4, 'big' => 1],
    ['en' => 'Series resistance', 'f' => 'nums(v.t).filter(function(x){return x>0;}).reduce(function(s,x){return s+x;},0)', 'u' => 'Ω', 'd' => 4],
    ['en' => 'Number of resistors', 'f' => 'nums(v.t).filter(function(x){return x>0;}).length', 'fmt' => 'int'],
  ],
  'how_en' => 'Series: R = R₁ + R₂ + R₃ … Parallel: 1/R = 1/R₁ + 1/R₂ + 1/R₃ … The parallel total is always smaller than the smallest resistor.',
  'faq' => [['What is the total of two equal resistors in parallel?', 'Half of one of them: two 100 Ω resistors in parallel give 50 Ω. For two resistors, R = R₁R₂ ÷ (R₁ + R₂).']],
  'tests' => [[['t' => '100, 220, 330'], [0 => 56.8966, 1 => 650, 2 => 3]], [['t' => '100 100'], [0 => 50, 1 => 200]], [['t' => '6, 3'], [0 => 2, 1 => 9]]],
];

/* ---------------- triangle area (base × height) — Search Console: "triangle area formula" ---------------- */
$t[] = ['slug' => 'triangle-area-calculator', 'cat' => 'student', 'type' => 'calc', 'icon' => 'triangle',
  'en' => 'Triangle Area Calculator (½ × Base × Height)',
  'de' => 'Find the area of any triangle from its base and height with the formula ½ × b × h, plus the area of a right triangle and an equilateral triangle from one side.',
  'kw' => ['triangle area formula', 'area of triangle calculator', 'triangle area calculator', 'half base times height', 'area of right triangle', 'area of equilateral triangle'],
  'in' => [
    ['k' => 'b', 'en' => 'Base', 'v' => 10, 'u' => 'cm'],
    ['k' => 'h', 'en' => 'Height (perpendicular to the base)', 'v' => 6, 'u' => 'cm'],
    ['k' => 's', 'en' => 'Side of an equilateral triangle (optional)', 'v' => 5, 'u' => 'cm'],
  ],
  'out' => [
    ['en' => 'Area of the triangle', 'f' => '0.5 * v.b * v.h', 'u' => 'sq units', 'big' => 1],
    ['en' => 'Hypotenuse if it is a right triangle', 'f' => 'sqrt(v.b * v.b + v.h * v.h)', 'u' => 'units'],
    ['en' => 'Perimeter if it is a right triangle', 'f' => 'v.b + v.h + sqrt(v.b * v.b + v.h * v.h)', 'u' => 'units'],
    ['en' => 'Area of an equilateral triangle with that side', 'f' => 'sqrt(3) / 4 * v.s * v.s', 'u' => 'sq units'],
  ],
  'how_en' => 'Area = ½ × base × height, where the height is the perpendicular distance from the base to the opposite corner. For a right triangle the two shorter sides are the base and height. For an equilateral triangle with side a, area = (√3 ÷ 4) × a². If you know all three sides but not the height, use the Heron\'s formula calculator.',
  'faq' => [['What is the formula for the area of a triangle?', 'Area = ½ × base × height. For example, a triangle with a 10 cm base and 6 cm height has an area of 30 cm².']],
  'tests' => [[['b' => 10, 'h' => 6, 's' => 5], [0 => 30, 1 => 11.6619, 2 => 27.6619, 3 => 10.8253]], [['b' => 3, 'h' => 4, 's' => 2], [0 => 6, 1 => 5, 2 => 12, 3 => 1.7321]]],
];

return ['tools' => $t];
