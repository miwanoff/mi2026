<?php
session_start();

require_once "db.php";

function check_autorize($log, $pass) 
{ 
    //global $users;
    $users = get_users();
    return array_key_exists($log, $users) && $pass == $users[$log]['pass'];
}

// if (check_autorize('admin', 'admin123')) {
//     echo "Yes";
// } else {
//     echo "No";
// }
function check_user($log) 
{ 
    //global $users; 
    $users = get_users(); 
    //echo $users[$log]['role'];
    return $users[$log]  ?true : false;
}
function check_admin($log) 
{ 
    //global $users; 
    $users = get_users(); 
    //echo $users[$log]['role'];
    return $users[$log]['role'] == 'admin';
}

// if (check_admin('alex', 'admin2233')) {
//     echo "Yes";
// } else {
//     echo "No";
// }

function check_role($log) 
{ 
    //global $users;
    $users = get_users();
    return check_user($log) ? $users[$log]['role'] : false;
}

function check_log($log) 
{
    $users = get_users();
    return array_key_exists($log, $users);
}

function add_user($login, $password) 
{
    $users = get_users();
    if (check_log($login)) {
        return false;
    } else { 
        $users[$login] = ["pass" => $password, 'role' => 'user']; 
        update_users($users); 
        $_SESSION['authorized'] = 1; 
        $_SESSION['login']      = $login;
        return true;
    }
}

function update_users($users) 
{
    $su   = serialize($users); 
    $file = fopen("db.txt", "w");
    if (fwrite($file, $su)) {
        fclose($file);
        return true;
    }
    fclose($file);
    return false;
}

// update_users($users);

function get_users() 
{ 
    // global $users;
    // return $users;
    $filename = "db.txt"; 
    $file     = fopen($filename, "r"); 
    $users    = fread($file, filesize($filename)); 
    fclose($file);
    return unserialize($users);
}

function test_input($data) 
{
    return htmlspecialchars(stripslashes(trim($data)));
}

function capital($a, $b) 
{ // функція, що визначає спосіб сортування (за назвою столиці)
    $ca = $a["capital"] ?? ''; 
    $cb = $b["capital"] ?? '';
    if ($ca < $cb) {
        return -1;
    } elseif ($ca == $cb) {
        return 0;
    } else {
        return 1;
    }

}

function name($a, $b) 
{ // функція, що визначає спосіб сортування (за назвою країни)
    $na = $a["name"] ?? ''; 
    $nb = $b["name"] ?? '';
    if ($na < $nb) {
        return -1;
    } elseif ($na == $nb) {
        return 0;
    } else {
        return 1;
    }

}

function area($a, $b) 
{ // функція, що визначає спосіб сортування (за площею)
    if ($a["area"] < $b["area"]) {
        return -1;
    } elseif ($a["area"] == $b["area"]) {
        return 0;
    } else {
        return 1;
    }
}

function population($a, $b) 
{ // функція, що визначає спосіб сортування (за населенням)
    if ($a["population"]["2000"] + $a["population"]["2010"] < $b["population"]["2000"] + $b["population"]["2010"]) {
        return -1;
    } elseif ($a["population"]["2000"] + $a["population"]["2010"] == $b["population"]["2000"] + $b["population"]["2010"]) {
        return 0;
    } else {
        return 1;
    }

}

function sorting($how_to_sort) 
{
    global $countries; 
    uasort($countries, $how_to_sort);
}

function out_arr() 
{
    global $countries; 
    // робимо змінну $countries глобальною
    $arr_out   = []; 
    $arr_out[] = "<table>"; 
    $arr_out[] = "<tr><td>№</td><td>Країна</td><td>Столиця</td><td>Площа</td><td>Населення за 2000 рік</td><td>Населення за 2010 рік</td><td>Середнє населення</td></tr>";
    foreach ($countries as $country) {
        static $i  = 1; 
        // статична глобальна змінна-лічильник
        $str  = "<tr>"; 
        $str .= "<td>" . $i . "</td>";
        foreach ($country as $key => $value) {
            if (! is_array($value)) {
                $str .= "<td>$value</td>";
            } else {
                foreach ($value as $k => $v) {
                    $str .= "<td>$v</td>";
                }
            
            }
        
        }
        $str       .= "<td>" . (array_sum($country['population']) / count($country['population'])) . "</td>"; 
        $str       .= "</tr>"; 
        $arr_out[] = $str; 
        $i++;
    }
    $arr_out[] = "</table>";
    return $arr_out;
}

function out_arr_search(array $arr_index = null) 
{
    global $countries; // робимо змінну $countries глобальною
    $arr_out   = []; 
    $arr_out[] = "<table  class=\"table table-hover text-white-50\">"; 
    $arr_out[] = "<tr><td>№</td><td>Країна</td><td>Столиця</td><td>Площа</td><td>Населення за 2000 рік</td><td>Населення за 2010 рік</td><td>Середнє населення</td></tr>";
    foreach ($countries as $index => $country) {
        if ($arr_index != null && in_array($index, $arr_index)) {
            static $i = 1; 
            $str      = "<tr>" . "<td>" . $i . "</td>";
            foreach ($country as $key => $value) {
                if (! is_array($value)) {
                    $str .= "<td>$value</td>";
                } else {
                    foreach ($value as $k => $v) {
                        $str .= "<td>$v</td>";
                    }
                }
            }
            $str       .= "<td>" . (array_sum($country['population']) / count($country['population'])) . "</td></tr>"; 
            $arr_out[] = $str; 
            $i++;
        }
    }
    $arr_out[] = "</table>";
    return $arr_out;
}

function out_search($data) 
{
    global $countries; // робимо змінну $countries глобальною
    $arr_index = [];
    foreach ($countries as $country_number => $country) {
        foreach ($country as $key => $value) {
            if (! is_array($value)) {
                if (stristr($value, $data)) {
                    $arr_index[] = $country_number;
                }
            } else {
                foreach ($value as $k => $v) {
                    if (stristr($v, $data) || strstr($k, $data)) {
                        $arr_index[] = $country_number;
                    }
                }
            }
        }
    }
    return out_arr_search(array_unique($arr_index));
}