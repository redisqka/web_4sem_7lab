<!DOCTYPE html>
<html>
<head>
    <title>Ввод массива</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script>
        // универсальная установка HTML-содержимого
        function setHTML(element, txt) {
            if (element.innerHTML) element.innerHTML = txt;
            else {
                var range = document.createRange();
                range.selectNodeContents(element);
                range.deleteContents();
                var fragment = range.createContextualFragment(txt);
                element.appendChild(fragment);
            }
        }

        // добавление одной строки с полем ввода
        function addElement(table_id) {
            var t = document.getElementById(table_id);
            var index = t.rows.length;               // номер новой строки
            var row = t.insertRow(index);            // добавляем строку
            var cellNum = row.insertCell(0);          // ячейка для номера
            cellNum.className = 'element_index';
            setHTML(cellNum, index);                  // выводим номер
            var cellInput = row.insertCell(1);        // ячейка для поля
            cellInput.className = 'element_field';
            setHTML(cellInput, '<input type="text" name="element' + index + '">');
            // обновляем скрытое поле с длиной массива
            document.getElementById('arrLength').value = t.rows.length;
        }
    </script>
</head>
<body>
    <h1>Ввод элементов массива</h1>
    <form method="POST" action="sort.php" target="_blank">
        <table id="elements">
            <!-- одна статическая строка с нулевым элементом -->
            <tr>
                <td class="element_index">0</td>
                <td class="element_field"><input type="text" name="element0"></td>
            </tr>
        </table>
        <!-- скрытое поле для передачи количества элементов -->
        <input type="hidden" id="arrLength" name="arrLength" value="1">

        <p>
            <label>Выберите алгоритм сортировки:</label>
            <select name="algorithm">
                <option value="selection">Сортировка выбором</option>
                <option value="bubble">Пузырьковый алгоритм</option>
                <option value="shell">Алгоритм Шелла</option>
                <option value="gnome">Алгоритм садового гнома</option>
                <option value="quick">Быстрая сортировка</option>
                <option value="php">Встроенная функция PHP sort()</option>
            </select>
        </p>
        <p>
            <input type="button" value="Добавить еще один элемент" onClick="addElement('elements');">
            <input type="submit" value="Сортировать массив">
        </p>
    </form>
</body>
</html>