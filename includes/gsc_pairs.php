<?php
/**
 * KRISHNA TOOLS — single number pages that stay in Google besides the promoted pairs.
 *
 * On 21-22 Dec 2026 the converter pages offered to Google were raised from 6,554 to about 22,000. Clicks did
 * not grow with them, and on 28 Dec visits from Google stopped. So the list is back to the pairs in
 * gen_is_promoted_pair() plus the pages below, which each had at least one click in Search Console
 * (exports of 26-29 Dec 2026). Every other number still works for visitors but is noindex.
 *   full / common — whole pairs with number pages. Leave empty: do not add pages in bulk again.
 */
function gen_gsc_pairs(): array {
    static $d = null;
    return $d ??= [
        'full' => [],
        'common' => [],
        'keep' => array_fill_keys([
            '1-atmosphere-to-bar', '1-bit-to-gigabyte', '1-carat-to-milligram', '1-foot-to-inch', '1-gigabyte-to-kilobyte', '1-grain-to-gram',
            '1-horsepower-to-kilowatt', '1-kilobyte-to-megabyte', '1-meter-to-decimeter', '1-meter-to-foot', '1-meter-to-millimeter', '1-milliliter-to-liter',
            '1-milliwatt-to-watt', '1-nanometer-to-meter', '1-petabyte-to-kibibyte', '1-petabyte-to-megabyte', '1-pound-to-kilogram', '1-quintal-to-milligram',
            '1-stone-to-tola', '1-terabyte-to-megabyte', '2-bigha-to-square-yard', '2-centimeter-to-decimeter', '2-cup-to-teaspoon', '2-decimeter-to-meter',
            '2-fluid-ounce-to-gallon-us', '2-gigabit-per-second-to-megabit-per-second', '2-horsepower-to-kilowatt', '2-inch-to-centimeter', '2-kilobyte-to-bit', '2-kilogram-to-milligram',
            '2-kilometer-to-centimeter', '2-kilowatt-to-horsepower', '2-liter-per-100km-to-mpg-us', '2-megabyte-to-kilobyte', '2-megawatt-to-kilowatt', '2-meter-to-centimeter',
            '2-meter-to-kilometer', '2-metric-horsepower-to-watt', '2-micrometer-to-centimeter', '2-mile-to-kilometer', '2-pound-to-carat', '2-second-to-minute',
            '2-year-to-second', '3-day-to-millisecond', '3-grain-to-gram', '3-horsepower-to-kilowatt', '3-kilocalorie-to-calorie', '3-kilometer-to-foot',
            '3-kilowatt-to-horsepower', '3-kilowatt-to-watt', '3-meter-to-millimeter', '3-month-to-hour', '3-month-to-year', '3-quart-to-milliliter',
            '3-quart-to-pint', '3-square-inch-to-square-centimeter', '3-terabyte-to-megabyte', '3-watt-to-horsepower', '4-nanometer-to-meter', '5-carat-to-milligram',
            '5-centimeter-to-millimeter', '5-gigabyte-to-megabyte', '5-inch-to-centimeter', '5-kelvin-to-celsius', '5-kilometer-to-micrometer', '5-kilowatt-to-watt',
            '5-liter-to-cup', '5-liter-to-milliliter', '5-megawatt-to-kilowatt', '5-meter-to-decimeter', '5-meter-to-kilometer', '5-meter-to-nanometer',
            '5-minute-to-hour', '5-nanosecond-to-day', '5-ounce-to-kilogram', '5-rankine-to-kelvin', '5-revolution-to-radian', '5-square-inch-to-square-foot',
            '10-bar-to-mmhg', '10-gibibyte-to-megabyte', '10-kelvin-to-celsius', '10-kilohertz-to-hertz', '10-kilowatt-to-horsepower', '10-liter-to-milliliter',
            '10-megawatt-to-watt', '10-meter-to-nanometer', '10-micrometer-to-inch', '10-millibar-to-torr', '10-millimeter-to-nanometer', '10-mmhg-to-psi',
            '10-stone-to-kilogram', '10-torr-to-mmhg', '10-year-to-second', '15-decimeter-to-millimeter', '15-gradian-to-degree', '15-kilobyte-to-byte',
            '15-kilobyte-to-megabyte', '15-kilowatt-to-watt', '15-megahertz-to-hertz', '15-megawatt-to-kilowatt', '15-meter-to-inch', '15-nanosecond-to-day',
            '15-pint-to-quart', '15-tola-to-stone', '15-yard-to-foot', '20-centimeter-to-millimeter', '20-day-to-hour', '20-day-to-month',
            '20-gigabyte-to-megabyte', '20-gradian-to-degree', '20-meter-to-yard', '20-millimeter-to-mile', '20-week-to-month', '20-year-to-day',
            '25-degree-to-radian', '25-horsepower-to-kilowatt', '25-kilocalorie-to-kilojoule', '25-kilogram-to-tola', '25-liter-to-milliliter', '25-meter-to-decimeter',
            '25-second-to-minute', '30-cubic-centimeter-to-liter', '30-cup-to-liter', '30-horsepower-to-kilowatt', '30-meter-to-decimeter', '30-meter-to-millimeter',
            '30-mile-to-kilometer', '30-minute-to-millisecond', '30-ounce-to-kilogram', '30-quart-to-pint', '30-quintal-to-ounce', '30-square-foot-to-square-meter',
            '50-celsius-to-fahrenheit', '50-centimeter-to-yard', '50-kilogram-to-milligram', '50-micrometer-to-meter', '50-mile-to-kilometer', '50-millimeter-to-mile',
            '100-acre-to-hectare', '100-carat-to-gram', '100-centimeter-to-decimeter', '100-guntha-to-bigha', '100-inch-to-meter', '100-kelvin-to-celsius',
            '100-kilobyte-to-megabyte', '100-meter-to-yard', '100-microgram-to-gram', '100-micrometer-to-millimeter', '100-microsecond-to-millisecond', '100-mmhg-to-psi',
            '100-watt-to-horsepower', '500-centimeter-to-kilometer', '500-foot-to-mile', '500-gram-to-carat', '500-inch-to-centimeter', '500-kilocalorie-to-calorie',
            '500-mebibyte-to-byte', '500-megawatt-to-horsepower', '500-meter-to-millimeter', '500-mile-to-kilometer', '500-millimeter-to-decimeter', '500-millimeter-to-kilometer',
            '500-nanosecond-to-second', '500-terabyte-to-gigabyte', '500-watt-to-horsepower', '1000-day-to-year',
        ], true),
    ];
}
