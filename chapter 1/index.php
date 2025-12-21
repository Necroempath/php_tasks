<?php

/**
 * Task 1
 */
function custom_str_reverse(string $str)
{
    $reverse = "";
    for ($i = strlen($str) - 1, $j = 0; $i >= 0; $i--, $j++) {
        $reverse[$j] = $str[$i];
    }

    return $reverse;
}

/**
 * Task 2
 */
function custom_array_combine(array $arr1, array $arr2): array | null
{
    if (count($arr1) != count($arr2)) {
        return null;
    }

    $result = [];

    for ($i = 0; $i < count($arr1); $i++) {
        $result[$arr1[$i]] = $arr2[$i];
    }

    return $result;
}

/**
 * Task 3
 */

function make_str_from_digit(int ...$params): string
{
    $res = "";

    for ($i = 0; $i < count($params); $i++) {
        print_r(chr($params[$i]));
        $res[$i] = chr($params[$i] + 96);
    }

    return $res;
}

/**
 * Task 4
 */

function date_converter(string $date, string $lang): string | null
{
    $tokens = explode('/', $date);

    if (count($tokens) != 3) {
        return null;
    }

    $months = [
        ['names' => ['january', 'yanvar'], 'days' => 31],
        ['names' => ['february', 'fevral'], 'days' => 29],
        ['names' => ['march', 'mart'], 'days' => 31],
        ['names' => ['april', 'aprel'], 'days' => 30],
        ['names' => ['may', 'may'], 'days' => 31],
        ['names' => ['june', 'iyun'], 'days' => 30],
        ['names' => ['july', 'iyul'], 'days' => 31],
        ['names' => ['august', 'avgust'], 'days' => 31],
        ['names' => ['september', 'sentyabr'], 'days' => 30],
        ['names' => ['october', 'oktyabr'], 'days' => 31],
        ['names' => ['november', 'noyabr'], 'days' => 30],
        ['names' => ['december', 'dekabr'], 'days' => 31],
    ];
    if (!(ctype_digit($tokens[1]) && $tokens[1] <= count($months))) {
        return null;
    }

    $month = $months[$tokens[1]]['names'];

    if (!(ctype_digit($tokens[0]) && $tokens[1] < $months[$tokens[1]]['days'])) {
        return null;
    }

    $day = (int)$tokens[0];

    if (!(ctype_digit($tokens[2]))) {
        return null;
    }

    $year = (int)$tokens[2];

    switch ($lang) {
        case "en":
            return "{$day} {$month[0]} {$year}";
            break;
        case "az":
            return "{$day} {$month[1]} {$year}";
            break;
        default:
            return null;
    }
}

/**
 * Task 5
 */

function to_objeact_array(array $arr): array
{
    $result = [];

    foreach ($arr as &$item) {
        $result[$item['id']] = &$item;
    }

    return $result;
}

function to_tree(array $arr): array
{
    $arr = to_objeact_array($arr);

    foreach ($arr as &$item) {
        if ($item['parent_id']) {
            $arr[$item['parent_id']]['children'][] = &$item;
        }
    }

    $result = array_filter($arr, fn($item) => $item['parent_id'] == null);

    return $result;
}

/**
 * Task 6
 */

function custom_array_queue(array &$arr, $value)
{
    if (count($arr) == 10) {
        array_shift($arr);
    }

    $arr[] = $value;
}


/**
 * Task 7
 */

function string_format(string $str): string
{
    $to_lower = strtolower($str);

    return str_replace(' ', '_', $to_lower);
}

/**
 * Task 8
 */

function count_items(array $arr): array
{
    $result = [];

    foreach ($arr as &$item) {
        if (isset($result[$item])) {
            $result[$item] += 1;
        } else {
            $result[$item] = 1;
        }
    }

    return $result;
}

/**
 * Task 9
 */

function define_region(string $plate): string
{
    $matches = preg_match("/^(\d{2})-[A-Z]{2}-\d{3}$/", $plate);

    if ($matches) {
        $map = [
            '01' => 'Abşeron',
            '02' => 'Ağdam',
            '03' => 'Ağdaş',
            '04' => 'Ağcabədi',
            '05' => 'Ağstafa',
            '06' => 'Ağsu',
            '07' => 'Astara',
            '08' => 'Balakən',
            '09' => 'Bərdə',
            '10' => 'Bakı'
        ];
        $number = explode('-', $plate)[0];

        return $map[$number] ?? 'undefined plate';
    }

    return 'Wrong plate format';
}

/**
 * Task 10
 */

function custom_array_getter(string $value, array $user) : string {

    $tokens = explode('.', $value);

    if(count($tokens) != 3){
        return 'Wrong format';
    }

    list($key, $index, $inner_key) = $tokens;

    return $user[$key][$index][$inner_key] ?? 'Wrong format';
}
