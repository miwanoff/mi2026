<?php
session_start();

require_once "db.php";

function get_users()
{
    static $users = null;
    if ($users !== null) {
        return $users;
    }

    $filename = "db.txt";
    if (!file_exists($filename) || filesize($filename) === 0) {
        $users = [];
        return $users;
    }

    $content = file_get_contents($filename);
    $data = @unserialize($content);
    $users = is_array($data) ? $data : [];
    return $users;
}

function check_log($log)
{
    $users = get_users();
    return array_key_exists($log, $users);
}

function check_user($log)
{
    return check_log($log);
}

function check_autorize($log, $pass)
{
    $users = get_users();
    return isset($users[$log]) && ($users[$log]['pass'] ?? null) === $pass;
}

function check_admin($log)
{
    $users = get_users();
    return isset($users[$log]) && ($users[$log]['role'] ?? '') === 'admin';
}

function check_role($log)
{
    $users = get_users();
    return isset($users[$log]) ? ($users[$log]['role'] ?? false) : false;
}

function add_user($login, $password)
{
    $login = trim((string)$login);
    $password = (string)$password;

    if ($login === '' || $password === '') {
        return false;
    }

    $users = get_users();
    if (check_log($login)) {
        return false;
    }

    $users[$login] = ["pass" => $password, 'role' => 'user'];
    if (!update_users($users)) {
        return false;
    }

    $_SESSION['authorized'] = 1;
    $_SESSION['login'] = $login;
    return true;
}

function update_users($users)
{
    $su = serialize($users);
    return file_put_contents("db.txt", $su, LOCK_EX) !== false;
}

function test_input($data)
{
    return htmlspecialchars(stripslashes(trim((string)$data)), ENT_QUOTES, 'UTF-8');
}

function capital($a, $b)
{ // функція, що визначає спосіб сортування (за назвою столиці)
    $ca = $a["capital"] ?? '';
    $cb = $b["capital"] ?? '';
    return strcmp($ca, $cb);
}

function name($a, $b)
{ // функція, що визначає спосіб сортування (за назвою країни)
    $na = $a["name"] ?? '';
    $nb = $b["name"] ?? '';
    return strcmp($na, $nb);
}

function area($a, $b)
{ // функція, що визначає спосіб сортування (за площею)
    $aa = $a["area"] ?? 0;
    $ab = $b["area"] ?? 0;
    return $aa <=> $ab;
}

function population($a, $b)
{ // функція, що визначає спосіб сортування (за населенням)
    $pa = array_sum(($a["population"] ?? []));
    $pb = array_sum(($b["population"] ?? []));
    return $pa <=> $pb;
}

function sorting($how_to_sort)
{
    global $countries;
    $allowed = ['name', 'capital', 'area', 'population'];
    if (!in_array($how_to_sort, $allowed, true)) {
        return;
    }
    uasort($countries, $how_to_sort);
}

function out_arr(array $arr_index = null)
{
    global $countries;
    // робимо змінну $countries глобальною
    $arr_out = [];
    $arr_out[] = "<table>";
    $arr_out[] = "<tr><td>№</td><td>Країна</td><td>Столиця</td><td>Площа</td><td>Населення за 2000 рік</td><td>Населення за 2010 рік</td><td>Середнє населення</td></tr>";
    $i = 1;
    // локальна змінна-лічильник
    foreach ($countries as $index => $country) {
        if ($arr_index !== null && !in_array($index, $arr_index, true)) {
            continue;
        }
        $str = "<tr>";
        $str .= "<td>" . $i . "</td>";
        foreach ($country as $value) {
            if (!is_array($value)) {
                $str .= "<td>" . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . "</td>";
            } else {
                foreach ($value as $v) {
                    $str .= "<td>" . htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8') . "</td>";
                }
            }
        }
        $population = $country['population'] ?? [];
        $avg = count($population) ? (array_sum($population) / count($population)) : 0;
        $str .= "<td>" . $avg . "</td>";
        $str .= "</tr>";
        $arr_out[] = $str;
        $i++;
    }
    $arr_out[] = "</table>";
    return $arr_out;
}

function out_arr_search(array $arr_index = null)
{
    return out_arr($arr_index);
}

function out_search($data)
{
    global $countries; // робимо змінну $countries глобальною
    $data = trim((string)$data);
    if ($data === '') {
        return [];
    }

    $arr_index = [];
    foreach ($countries as $country_number => $country) {
        foreach ($country as $key => $value) {
            if (!is_array($value)) {
                if (stripos((string)$value, $data) !== false) {
                    $arr_index[] = $country_number;
                }
            } else {
                foreach ($value as $k => $v) {
                    if (stripos((string)$v, $data) !== false || stripos((string)$k, $data) !== false) {
                        $arr_index[] = $country_number;
                    }
                }
            }
        }
    }

    $arr_index = array_values(array_unique($arr_index));
    if (count($arr_index) === 0) {
        return [];
    }
    return out_arr($arr_index);
}