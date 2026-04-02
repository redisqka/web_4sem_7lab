<?php
//проверка на число
function isNotNumber($arg) {
    if ($arg === '') return true;               // пустая строка
    for ($i = 0; $i < strlen($arg); $i++) {
        $ch = $arg[$i];
        if ($ch !== '0' && $ch !== '1' && $ch !== '2' && $ch !== '3' &&
            $ch !== '4' && $ch !== '5' && $ch !== '6' && $ch !== '7' &&
            $ch !== '8' && $ch !== '9') {
            return true;                         
        }
    }
    return false;                                
}

//Сортировки

// сортировка выбором
function selectionSort(&$arr, &$iter) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        $minIdx = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$minIdx]) $minIdx = $j;
        }
        if ($minIdx != $i) {                      // нужен обмен
            $temp = $arr[$i];
            $arr[$i] = $arr[$minIdx];
            $arr[$minIdx] = $temp;
            $iter++;
            echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
        }
    }
}

// пузырьковая
function bubbleSort(&$arr, &$iter) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {        // обмен
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $iter++;
                echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
            }
        }
    }
}

//Шелла
function shellSort(&$arr, &$iter) {
    $n = count($arr);
    $k = ceil($n / 2);
    while ($k >= 1) {
        for ($i = $k; $i < $n; $i++) {
            $val = $arr[$i];
            $j = $i - $k;
            while ($j >= 0 && $arr[$j] > $val) {
                $arr[$j + $k] = $arr[$j];
                $j -= $k;
                $iter++;
                echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
            }
            if ($j + $k != $i) {                  // вставляем на освободившееся место
                $arr[$j + $k] = $val;
                $iter++;
                echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
            }
        }
        $k = ceil($k / 2);
    }
}

//гнома
function gnomeSort(&$arr, &$iter) {
    $n = count($arr);
    $i = 1;
    while ($i < $n) {
        if ($i == 0 || $arr[$i - 1] <= $arr[$i]) {
            $i++;
        } else {
            $temp = $arr[$i];
            $arr[$i] = $arr[$i - 1];
            $arr[$i - 1] = $temp;
            $iter++;
            echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
            $i--;
        }
    }
}

// рекрсия
function quickSort(&$arr, $left, $right, &$iter) {
    if ($left >= $right) return;
    $l = $left;
    $r = $right;
    $pivot = $arr[floor(($left + $right) / 2)];
    while ($l <= $r) {
        while ($arr[$l] < $pivot) $l++;
        while ($arr[$r] > $pivot) $r--;
        if ($l <= $r) {
            $temp = $arr[$l];
            $arr[$l] = $arr[$r];
            $arr[$r] = $temp;
            $iter++;
            echo "Итерация $iter: " . implode(', ', $arr) . "<br>\n";
            $l++;
            $r--;
        }
    }
    if ($left < $r) quickSort($arr, $left, $r, $iter);
    if ($l < $right) quickSort($arr, $l, $right, $iter);
}
function quickSortWrapper(&$arr, &$iter) {
    quickSort($arr, 0, count($arr) - 1, $iter);
}

// Встроенная
function phpSortWrapper(&$arr, &$iter) {
    sort($arr);
    echo "Результат сортировки: " . implode(', ', $arr) . "<br>\n";
    // $iter остаётся 0
}


echo "<!DOCTYPE html>
<html>
<head>
    <title>Результат сортировки</title>
    <link rel='stylesheet' type='text/css' href='style.css'>
</head>
<body>
";

if (!isset($_POST['element0'])) {
    echo "<p class='error'>Массив не задан, сортировка невозможна</p>";
    echo "</body></html>";
    exit();
}

$length = isset($_POST['arrLength']) ? (int)$_POST['arrLength'] : 0;
if ($length == 0) {
    echo "<p class='error'>Длина массива не определена</p>";
    echo "</body></html>";
    exit();
}

// проверка каждого элемента и формирование массива
$arr = [];
for ($i = 0; $i < $length; $i++) {
    $key = 'element' . $i;
    if (!isset($_POST[$key])) {
        echo "<p class='error'>Элемент с индексом $i отсутствует</p>";
        echo "</body></html>";
        exit();
    }
    $val = $_POST[$key];
    if (isNotNumber($val)) {
        echo "<p class='error'>Элемент массива '$val' (индекс $i) – не число</p>";
        echo "</body></html>";
        exit();
    }
    $arr[] = (int)$val;      // преобразуем в целое число
}

$algo = $_POST['algorithm'];
$algoNames = [
    'selection' => 'Сортировка выбором',
    'bubble'    => 'Пузырьковый алгоритм',
    'shell'     => 'Алгоритм Шелла',
    'gnome'     => 'Алгоритм садового гнома',
    'quick'     => 'Быстрая сортировка',
    'php'       => 'Встроенная функция PHP sort()'
];
$algoName = isset($algoNames[$algo]) ? $algoNames[$algo] : 'Неизвестный алгоритм';
echo "<h1>$algoName</h1>";


echo "<p>Исходный массив:<br>";
for ($i = 0; $i < $length; $i++) {
    echo "<span class='arr_element'>$i: {$arr[$i]}</span>";
}
echo "</p>";

echo "<p class='success'>Массив проверен, сортировка возможна</p>";

// засекаем время и запускаем сортировку
$start = microtime(true);
$iterations = 0;

switch ($algo) {
    case 'selection': selectionSort($arr, $iterations); break;
    case 'bubble':    bubbleSort($arr, $iterations);    break;
    case 'shell':     shellSort($arr, $iterations);     break;
    case 'gnome':     gnomeSort($arr, $iterations);     break;
    case 'quick':     quickSortWrapper($arr, $iterations); break;
    case 'php':       phpSortWrapper($arr, $iterations);   break;
    default:
        echo "<p class='error'>Неизвестный алгоритм</p>";
        echo "</body></html>";
        exit();
}

$time = microtime(true) - $start;
echo "<p>Сортировка завершена, проведено $iterations итераций. ";
echo "Затрачено " . number_format($time, 6, '.','') . " секунд.</p>";

echo "</body></html>";
?>