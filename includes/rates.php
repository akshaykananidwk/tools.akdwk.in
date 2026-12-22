<?php
/**
 * KRISHNA TOOLS — every rate that depends on a government rule, in one file.
 *
 * Tools read their numbers from here (kt_rate('epf.ceiling')), and each tool listed in kt_rate_tools()
 * shows a "Rates used" box with the official source and the date the values were last checked.
 *
 * When a rule changes: change the value under 'v', update 'summary' (the sentence visitors see),
 * the source if it is a new notification, and 'checked'. 'confirmed' => false means the value could
 * not be read on an official page (only on secondary sites); the box then asks visitors to verify it.
 */

function kt_rates(): array {
    static $r = null;
    if ($r !== null) return $r;
    $act = ['Income-tax Act, 2025 (Gazette of India)', 'https://egazette.gov.in/WriteReadData/2025/265620.pdf'];
    $memo = ['Finance Bill 2026 memorandum – rates of tax for FY 2026-27', 'https://www.indiabudget.gov.in/doc/memo.pdf'];
    $gst = ['GST Council (56th meeting) – new GST rates from 22 Sep 2025', 'https://gstcouncil.gov.in/sites/default/files/2025-09/press_release_press_information_bureau.pdf'];
    $gerc = ['GERC tariff schedule FY 2026-27 (DGVCL, MGVCL, PGVCL, UGVCL), see Tariff Schedule', 'https://gercin.org/'];
    return $r = [
        'income_tax' => [
            'title' => 'Income tax, tax year 2026-27 (FY 2026-27)',
            'summary' => 'New regime: up to ₹4 lakh nil, 5% to ₹8 lakh, 10% to ₹12 lakh, 15% to ₹16 lakh, 20% to ₹20 lakh, 25% to ₹24 lakh, 30% above; no tax up to ₹12 lakh taxable income (rebate, section 156 – earlier 87A) with marginal relief; standard deduction ₹75,000 (old regime ₹50,000). Old regime: ₹2.5 lakh nil (₹3 lakh at 60+, ₹5 lakh at 80+), 5%, 20%, 30%, rebate up to ₹5 lakh; 80C limit ₹1.5 lakh (now section 123); home-loan interest ₹2 lakh (now section 22(2), including pre-construction interest). Surcharge above ₹50 lakh, 4% cess. Budget 2026 did not change these.',
            'sources' => [$memo, $act], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => [
                'new_slabs' => [[400000, 0], [800000, .05], [1200000, .10], [1600000, .15], [2000000, .20], [2400000, .25], [1e18, .30]],
                'new_rebate_upto' => 1200000, 'old_rebate_upto' => 500000,
                'std_new' => 75000, 'std_old' => 50000,
                'old_exempt' => [0 => 250000, 60 => 300000, 80 => 500000],
                'old_slabs' => [[500000, .05], [1000000, .20], [1e18, .30]],
                'surcharge_new' => [[2e7, .25], [1e7, .15], [5e6, .10]],             // new regime: highest rate 25%
                'surcharge_old' => [[5e7, .37], [2e7, .25], [1e7, .15], [5e6, .10]],
                'cess' => 4, 'd80c' => 150000, 'd80d_max' => 100000, 'home_loan_interest' => 200000,
            ]],
        'capital_gains' => [
            'title' => 'Capital gains on listed shares and equity mutual funds',
            'summary' => 'Held under 12 months: 20% (section 196, earlier 111A). Held 12 months or more: 12.5% on gains above ₹1.25 lakh a year (section 198, earlier 112A). 4% cess on top.',
            'sources' => [$act], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['stcg' => 20, 'ltcg' => 12.5, 'ltcg_free' => 125000, 'months' => 12]],
        'advance_tax' => [
            'title' => 'Advance tax instalments',
            'summary' => 'Payable when the tax for the year is ₹10,000 or more: 15% by 15 June, 45% by 15 September, 75% by 15 December, 100% by 15 March; presumptive income (44AD/44ADA) all by 15 March (sections 404 and 408).',
            'sources' => [$act], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['min' => 10000, 'q' => [15, 45, 75, 100]]],
        'hra' => [
            'title' => 'HRA exemption (old regime)',
            'summary' => 'Least of: HRA received; rent paid minus 10% of salary; 50% of salary in Mumbai, Kolkata, Delhi, Chennai, Hyderabad, Pune, Ahmedabad and Bengaluru, 40% anywhere else (Income-tax Rules 2026, rule 279 – Hyderabad, Pune, Ahmedabad and Bengaluru were added from tax year 2026-27).',
            'sources' => [['Income-tax Rules, 2026 (rule 279)', 'https://www.incometax.gov.in/iec/foportal/sites/default/files/2026-03/En-Notified-IT-Rules-2026-20-03-2026.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['metro' => 50, 'other' => 40, 'rent_less' => 10, 'cities' => 'Mumbai, Kolkata, Delhi, Chennai, Hyderabad, Pune, Ahmedabad, Bengaluru']],
        'exempt_limits' => [
            'title' => 'Tax-free limits on leaving a job',
            'summary' => 'Leave encashment at retirement or resignation: tax free up to ₹25 lakh in a lifetime for non-government employees (fully free for government employees). Gratuity: tax free up to ₹20 lakh for private employees, ₹25 lakh for central and state government employees.',
            'sources' => [$act], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['leave' => 2500000, 'gratuity' => 2000000, 'gratuity_govt' => 2500000]],
        'tds' => [
            'title' => 'TDS rates (section 393, earlier 194C/194H/194J)',
            'summary' => 'Contractors 1% (individual/HUF) or 2% (others); commission or brokerage 2%; professional fees 10%; technical services 2%; rent 10% (land/building) or 2% (machinery).',
            'sources' => [$act], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['contractor' => 1, 'contractor_co' => 2, 'commission' => 2, 'professional' => 10, 'technical' => 2]],
        'gst' => [
            'title' => 'GST rates',
            'summary' => 'From 22 September 2025 the main rates are 5% and 18%, with 40% for luxury and harmful goods; 3% for gold, silver and jewellery, 1.5% for cut and polished diamonds, 0.25% for rough diamonds. The old 12% and 28% rates no longer apply to new bills.',
            'sources' => [$gst], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['slabs' => [5, 18, 40, 3, 1.5, 0.25], 'old' => [12, 28], 'default' => 18]],
        'gst_hotel' => [
            'title' => 'GST on hotel rooms',
            'summary' => 'Room tariff up to ₹7,500 per night: 5% (without input tax credit). Above ₹7,500: 18%. The rate is decided by the tariff per room per night.',
            'sources' => [$gst], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['limit' => 7500, 'low' => 5, 'high' => 18]],
        'gst_restaurant' => [
            'title' => 'GST on restaurant food',
            'summary' => 'Stand-alone restaurants, takeaway and delivery: 5% without input tax credit. 18% with credit applies only to restaurants inside hotels with room tariffs above ₹7,500.',
            'sources' => [$gst], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['rate' => 5]],
        'gst_gold' => [
            'title' => 'GST on gold and silver jewellery',
            'summary' => '3% on the total bill – metal value plus making charges, whether the making charge is shown separately or not. Job work on your own gold: 5%.',
            'sources' => [['CBIC / GST Council FAQ on gems and jewellery (Q7)', 'https://gstcouncil.gov.in/sites/default/files/2024-02/sectoral-fq-gems-jewellery.pdf'], $gst],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['rate' => 3]],
        'gst_services' => [
            'title' => 'GST on bank, card and commission charges',
            'summary' => 'Credit card interest and fees, processing fees, commissions, brokerage and payment gateway (MDR) fees: 18%, the standard rate.',
            'sources' => [$gst], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['rate' => 18]],
        'epf' => [
            'title' => 'EPF (provident fund)',
            'summary' => 'Wage ceiling ₹25,000 a month from 17 September 2026 (was ₹15,000). Employee 12% (10% in notified establishments); employer 12%, of which 8.33% of wages up to ₹25,000 (at most ₹2,083) goes to EPS pension and the rest to EPF; EDLI 0.5% of wages up to ₹25,000; admin charges 0.5%. EPF interest 8.25% for FY 2025-26.',
            'sources' => [['PIB: EPF wage ceiling raised to ₹25,000 (S.O. 5109(E), 17 Sep 2026)', 'https://www.pib.gov.in/PressReleasePage.aspx?PRID=2310811'],
                          ['PIB: 8.25% EPF interest for FY 2025-26', 'https://www.pib.gov.in/PressReleasePage.aspx?PRID=2234502']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'note' => 'The ₹2,083 EPS maximum is 8.33% of ₹25,000; EPFO had not published a worked table when we checked.',
            'v' => ['ceiling' => 25000, 'rate' => 12, 'eps' => 8.33, 'eps_max' => 2083, 'edli' => 0.5, 'admin' => 0.5, 'interest' => 8.25, 'employer_epf_part' => 3.67]],
        'esic_limit' => [
            'title' => 'ESI coverage limit',
            'summary' => 'Employees whose wages are up to ₹21,000 a month are covered by ESI; for persons with disability the limit is ₹25,000 a month. Set under the Code on Social Security, 2020 by notification S.O. 6339(E) of 20 November 2026, in force from 21 November 2026 (it replaced rule 50 of the ESI (Central) Rules; the amounts did not change).',
            'sources' => [['Gazette of India: S.O. 6339(E), Ministry of Labour and Employment, 20 Nov 2026', 'https://egazette.gov.in/WriteReadData/2026/278112.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['limit' => 21000, 'limit_pwd' => 25000]],
        'esic_rates' => [
            'title' => 'ESI contribution rates',
            'summary' => 'Employee 0.75% and employer 3.25% of gross wages (4% in all).',
            'sources' => [['ESIC – contribution rates', 'https://www.esic.gov.in/contribution']],
            'checked' => '2026-12-22', 'confirmed' => false,
            'note' => 'esic.gov.in could not be opened from our server; these are the rates in force since 1 July 2019 as reported by labour-law firms. S.O. 6339(E) sets only the wage limit, not the rates.',
            'v' => ['employee' => 0.75, 'employer' => 3.25]],
        'bonus' => [
            'title' => 'Statutory bonus (Code on Wages, 2019)',
            'summary' => 'Employees earning up to ₹21,000 a month are eligible. Bonus is worked out on ₹7,000 or the minimum wage, whichever is higher, at 8.33% to 20%.',
            'sources' => [['Ministry of Labour & Employment', 'https://labour.gov.in/']],
            'checked' => '2026-12-22', 'confirmed' => false,
            'note' => 'The notifications (S.O. 4710(E) and 4711(E), 25 Aug 2026) were seen only through labour-law firms; labour.gov.in could not be opened from our server.',
            'v' => ['eligible' => 21000, 'ceiling' => 7000, 'min' => 8.33, 'max' => 20]],
        'age_upsc' => [
            'title' => 'UPSC Civil Services Exam 2026 age limits',
            'summary' => '21 to 32 years on 1 August 2026 (born 2 Aug 1994 – 1 Aug 2005). Upper limit +3 years for OBC, +5 for SC/ST, +10 for PwBD (added to the category relaxation), +5 for ex-servicemen with 5 years\' service; no EWS relaxation. Attempts: 6 General/EWS, 9 OBC and PwBD, unlimited SC/ST. The CSE 2027 notice is due on 13 January 2027.',
            'sources' => [['UPSC CSE 2026 notice No. 05/2026-CSE, para 3', 'https://www.upsc.gov.in/uploads/2026/05/Civil-Services-Preliminary-Examination-2026-Notice-E.pdf'],
                          ['UPSC calendar 2027', 'https://www.upsc.gov.in/uploads/2026/06/Calendar-Year-2027-Engl-200526.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['date' => '2026-08-01', 'min' => 21]],
        'age_ssc' => [
            'title' => 'SSC CGL 2026 age limits',
            'summary' => 'Age on 1 August 2026: 18–27 (Auditor, Accountant, Junior Accountant, Postal/Sorting Assistant, UDC, Tax Assistant, SI Central Bureau of Narcotics), 18–30 (AAO, Income Tax Inspector, Excise/Preventive Inspector, Examiner, AEO, ASO in IB/MeitY/other ministries, Inspector of Posts, Statistical Investigator Gr II and others), 20–30 (ASO in CSS, Railways, MEA, AFHQ; SI in CBI), 18–32 (Junior Statistical Officer). Relaxation: OBC +3, SC/ST +5, PwBD +10/+13/+15.',
            'sources' => [['SSC CGL 2026 notice (21 May 2026), paras 2 and 5', 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Notice_of_adv_cgl_2026.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'note' => 'Read from an exact copy of the notice; ssc.gov.in itself could not be opened from our server.',
            'v' => ['date' => '2026-08-01']],
        'age_central' => [
            'title' => 'Central government age relaxation',
            'summary' => 'Upper age limit +3 years for OBC, +5 for SC/ST, +10 for persons with benchmark disability (+13 OBC, +15 SC/ST); no relaxation for EWS. Ex-servicemen and other groups as stated in each notification – always check the exam notice.',
            'sources' => [['DoPT OM 15012/2/2010-Estt.(D) – consolidated age relaxation orders', 'https://hwb.gov.in/sites/default/files/2025-06/age_relaxation_goi_orders_20180327.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['obc' => 3, 'scst' => 5, 'pwd' => 10]],
        'retirement' => [
            'title' => 'Central government retirement date (FR 56)',
            'summary' => 'Retirement is on the afternoon of the last day of the month in which the employee reaches the retirement age (60 for most central government staff); if the birthday is on the 1st, on the last day of the previous month.',
            'sources' => [['CAG Manual of Administration, para 15.1.2 (FR 56)', 'https://cag.gov.in/uploads/media/Manual-of-Administration-Vol-IV-2ND-edition-20200627105624.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['age' => 60]],
        'small_savings' => [
            'title' => 'Post office / small savings interest rates, October–December 2026',
            'summary' => 'PPF 7.1%, Sukanya Samriddhi 8.2%, NSC 7.7%, Kisan Vikas Patra 7.5% (doubles in 115 months), Monthly Income Scheme 7.4%, Senior Citizens Savings Scheme 8.2%, 5-year RD 6.7%, time deposits 6.9% / 7.0% / 7.1% / 7.5% (1/2/3/5 years). Unchanged all through 2026; rates for January–March 2027 are announced around 31 December.',
            'sources' => [['Ministry of Finance (DEA) – small savings rates, Q3 FY 2026-27', 'https://dea.gov.in/budget-division/475'],
                          ['National Savings Institute – rate table', 'https://www.nsiindia.gov.in/InternalPage.aspx?Id_Pk=132']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['ppf' => 7.1, 'ssy' => 8.2, 'nsc' => 7.7, 'kvp' => 7.5, 'kvp_months' => 115, 'mis' => 7.4, 'scss' => 8.2, 'rd' => 6.7, 'td5' => 7.5]],
        'rbi_msme' => [
            'title' => 'RBI Bank Rate and MSME late payment',
            'summary' => 'RBI Bank Rate 6.25% (repo 6.00%) from 4 December 2026. Under the MSMED Act (sections 15–16) a buyer must pay an MSE supplier within the agreed period, at most 45 days (15 days if nothing was agreed); after that, compound interest with monthly rests at three times the Bank Rate (18.75% a year now).',
            'sources' => [['RBI monetary policy statement, 4 Dec 2026', 'https://www.rbi.org.in/Scripts/BS_PressReleaseDisplay.aspx?prid=64116']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['bank_rate' => 6.25, 'max_days' => 45, 'no_agreement_days' => 15]],
        'power_gujarat' => [
            'title' => 'Gujarat home electricity tariff (DGVCL, MGVCL, PGVCL, UGVCL), FY 2026-27',
            'summary' => 'Residential (RGP, urban) energy charge: first 50 units ₹3.05, next 50 ₹3.50, next 150 ₹4.15, above 250 units ₹5.20. Fixed charge ₹15 (up to 2 kW), ₹25 (2–4 kW), ₹45 (4–6 kW), ₹70 (above 6 kW) a month. Fuel charge (FPPAS) ₹2.45 per unit plus 3.99% from July 2026. Electricity duty 15% in cities, 7.5% in villages. Torrent Power (Ahmedabad, Surat) and RGP rural have their own rates – change the inputs.',
            'sources' => [$gerc, ['GUVNL – fuel and power purchase price adjustment (FPPAS)', 'https://www.guvnl.com/guvnl_fpppa.html']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'note' => 'The electricity duty rates come from the Gujarat Electricity Duty Act text consolidated to 2021.',
            'v' => ['s1' => 50, 'r1' => 3.05, 's2' => 100, 'r2' => 3.50, 's3' => 250, 'r3' => 4.15, 'r4' => 5.20, 'fixed' => 25, 'fuel' => 2.45, 'fuel_pct' => 3.99, 'duty' => 15]],
        'power_agri' => [
            'title' => 'Gujarat farm (agriculture) electricity tariff, FY 2026-27',
            'summary' => 'Metered agriculture connections: 60 paise per unit plus ₹20 per HP per month fixed charge (Tatkal connections 80 paise per unit). Flat-rate option ₹200 per HP per month. No fuel charge is billed to farmers.',
            'sources' => [$gerc], 'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['rate' => 0.60, 'fixed_hp' => 20]],
        'solar_gujarat' => [
            'title' => 'Gujarat rooftop solar – surplus units',
            'summary' => 'Units you export are set off against units you import in each billing cycle; leftover surplus is bought by the DISCOM at ₹2.25 per unit (GERC Grid Interactive Distributed Renewable Energy Regulations, 2026).',
            'sources' => [['Gujarat Electricity Regulatory Commission – regulations', 'https://gercin.org/']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['surplus' => 2.25]],
        'pt_gujarat' => [
            'title' => 'Gujarat professional tax on salary',
            'summary' => 'Monthly salary up to ₹12,000: nil. More than ₹12,000: ₹200 a month (₹2,400 a year). In force from 1 April 2022.',
            'sources' => [['Commercial Tax Department, Gujarat – rate of profession tax', 'https://commercialtax.gujarat.gov.in/vatwebsite/download/schedule/Rate_of_Profession_Tax.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'v' => ['limit' => 12000, 'monthly' => 200]],
        'stamp_gujarat' => [
            'title' => 'Gujarat stamp duty and registration fee',
            'summary' => 'Sale deed: 4.9% stamp duty (3.5% + 1.4% surcharge) on the higher of the deal value and the jantri value, plus 1% registration fee.',
            'sources' => [['Garvi – Department of Stamps and Registration, Gujarat', 'https://garvi.gujarat.gov.in/']],
            'checked' => '2026-12-22', 'confirmed' => false,
            'note' => 'We could not confirm these values on an official Gujarat page; check with the sub-registrar before paying.',
            'v' => ['stamp' => 4.9, 'reg' => 1]],
        'road_tax_gujarat' => [
            'title' => 'Gujarat road tax on new private vehicles',
            'summary' => 'Lifetime road tax of about 6% of the vehicle price for new private cars and two-wheelers. Electric vehicles have had concessions that change often.',
            'sources' => [['Parivahan (Ministry of Road Transport)', 'https://parivahan.gov.in/']],
            'checked' => '2026-12-22', 'confirmed' => false,
            'note' => 'We could not confirm the current rate on an official Gujarat transport page; ask your dealer or RTO.',
            'v' => ['car' => 6]],
        'market' => [
            'title' => 'Stock market charges (equity delivery)',
            'summary' => 'STT 0.1% on buy and sell; stamp duty 0.015% on the buy side (0.005% on mutual fund purchases); NSE transaction charge ₹307 per crore (0.00307%, including the investor protection fund) from 1 March 2026; SEBI fee ₹10 per crore; GST 18% on brokerage and charges.',
            'sources' => [['NSE circular NSE/FA/73061 – transaction charges from 1 Mar 2026', 'https://nsearchives.nseindia.com/content/circulars/FA73061.pdf'],
                          ['NSE circular NSE/FATAX/73524 – STT from 1 Apr 2026', 'https://nsearchives.nseindia.com/content/circulars/FATAX73524.pdf'],
                          ['SEBI FAQ – stamp duty on securities', 'https://www.sebi.gov.in/sebi_data/faqfiles/dec-2021/1639980911330.pdf']],
            'checked' => '2026-12-22', 'confirmed' => true,
            'note' => 'GST of 18% on brokerage is the standard rate; we found no separate official notice for it.',
            'v' => ['stt' => 0.1, 'stamp_buy' => 0.015, 'stamp_mf' => 0.005, 'nse' => 0.00307, 'sebi' => 10, 'gst' => 18]],
    ];
}

/** One value, e.g. kt_rate('epf.ceiling'). Throws on a typo so a wrong key never becomes 0 in a formula. */
function kt_rate(string $path) {
    [$g, $k] = explode('.', $path, 2);
    $r = kt_rates();
    if (!isset($r[$g]['v'][$k])) throw new RuntimeException("Unknown rate $path");
    return $r[$g]['v'][$k];
}

/** Which tools use which rate groups (each one gets the "Rates used" box). */
function kt_rate_tools(): array {
    return [
        'income-tax-calculator' => ['income_tax'], 'salary-in-hand-calculator' => ['income_tax', 'epf'],
        'capital-gains-tax-calculator' => ['capital_gains'], 'advance-tax-calculator' => ['advance_tax'],
        '80c-deduction-calculator' => ['income_tax'], 'home-loan-tax-benefit-calculator' => ['income_tax'],
        'hra-exemption-calculator' => ['hra'], 'leave-encashment-calculator' => ['exempt_limits'],
        'gratuity-calculator' => ['exempt_limits'], 'fd-interest-after-tax-calculator' => ['income_tax'],
        'tds-on-invoice-calculator' => ['tds', 'gst'], 'contractor-bill-retention-tds-calculator' => ['tds', 'gst'],
        'agent-commission-calculator' => ['tds'],
        'gst-calculator' => ['gst'], 'gst-payable-calculator' => ['gst'],
        'hotel-room-tariff-gst-calculator' => ['gst_hotel'], 'menu-price-calculator' => ['gst_restaurant'],
        'gold-jewellery-price-calculator' => ['gst_gold'], 'silver-price-calculator' => ['gst_gold'],
        'credit-card-emi-calculator' => ['gst_services'], 'credit-card-minimum-due-interest-calculator' => ['gst_services'],
        'mdr-charges-calculator' => ['gst_services'], 'food-delivery-app-commission-calculator' => ['gst_services'],
        'pf-contribution-calculator' => ['epf'], 'epf-corpus-calculator' => ['epf'], 'esic-contribution-calculator' => ['esic_limit', 'esic_rates'],
        'salary-calculator' => ['epf', 'esic_limit', 'esic_rates'], 'bonus-calculator' => ['bonus'],
        'govt-job-age-limit-calculator' => ['age_central'], 'upsc-age-calculator' => ['age_upsc'],
        'ssc-cgl-age-calculator' => ['age_ssc'], 'retirement-date-calculator' => ['retirement'],
        'ppf-calculator' => ['small_savings'], 'sukanya-samriddhi-calculator' => ['small_savings'], 'nsc-calculator' => ['small_savings'],
        'kisan-vikas-patra-calculator' => ['small_savings'], 'monthly-interest-income-calculator' => ['small_savings'],
        'rd-maturity-calculator' => ['small_savings'],
        'msme-delayed-payment-interest-calculator' => ['rbi_msme'],
        'electricity-bill-calculator-slab-rate' => ['power_gujarat'], 'farm-pump-electricity-units-calculator' => ['power_agri'],
        'solar-net-metering-bill-calculator' => ['solar_gujarat'],
        'professional-tax-calculator-gujarat' => ['pt_gujarat'], 'stamp-duty-registration-fee-calculator' => ['stamp_gujarat'],
        'vehicle-on-road-price-calculator' => ['road_tax_gujarat'],
        'share-brokerage-charges-calculator' => ['market'], 'mutual-fund-units-calculator' => ['market'],
    ];
}

/** Extra settings for the hand-built JS tools (sent to the browser in data-opt). */
function kt_rates_opt(string $slug): array {
    if ($slug === 'gst-calculator') return ['gst' => kt_rate('gst.slabs'), 'gstOld' => kt_rate('gst.old'), 'gstDef' => kt_rate('gst.default')];
    if ($slug === 'salary-calculator') return ['pf' => kt_rate('epf.rate'), 'esi' => kt_rate('esic_rates.employee'), 'esiLimit' => kt_rate('esic_limit.limit')];
    return [];
}

/** "Rates used" box below a rule-based tool: what the tool assumes, the official source and when we last checked. */
function kt_rates_box(array $tool): string {
    $groups = kt_rate_tools()[$tool['slug'] ?? ''] ?? [];
    if (!$groups) return '';
    $r = kt_rates();
    $h = '<aside class="kt-card p-4 mb-6 text-sm rates-box" aria-label="Rates used in this tool">'
       . '<div class="font-semibold mb-2">Rates used in this tool</div>';
    foreach ($groups as $g) {
        $x = $r[$g];
        $src = implode(' · ', array_map(fn($s) => '<a href="' . e($s[1]) . '" target="_blank" rel="noopener nofollow">' . e($s[0]) . '</a>', $x['sources']));
        $h .= '<div class="rates-item">'
            . '<div class="font-semibold">' . e($x['title']) . '</div>'
            . '<p class="opacity-80 mt-1">' . e($x['summary']) . '</p>'
            . '<p class="text-xs opacity-75 mt-1">Official source: ' . $src . ' · Last checked: <time datetime="' . e($x['checked']) . '">' . e(date('j M Y', strtotime($x['checked']))) . '</time></p>'
            . (empty($x['confirmed']) ? '<p class="text-xs mt-1 rates-warn">⚠ Not confirmed on an official website. ' . e($x['note'] ?? '') . '</p>'
                                      : (!empty($x['note']) ? '<p class="text-xs opacity-70 mt-1">' . e($x['note']) . '</p>' : ''))
            . '</div>';
    }
    return $h . '<p class="text-xs opacity-70 mt-2">Rules change. If a rate here is out of date, please <a href="' . e(SITE_URL) . '/contact.php">tell us</a>.</p></aside>';
}
