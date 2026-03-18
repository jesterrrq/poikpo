<?php
    //print_r($_REQUEST);
// session_start();
// $param1 = $_GET["param1"];
// $param2 = $_GET["param2"];
// $res = $param1 + $param2;
// $res2 = $param1 - $param2;
// $res3 = $param1 * $param2;
// $res4 = $param1 / $param2;
// $data = array('p1'=>$param1,'p2'=>$param2,'res'=>$res,'res2'=>$res2,'res3'=>$res3,'res4'=>$res4);
// $jsonString = json_encode($data);
// echo $jsonString;
/**
 * Задача 1
 * Создать функцию вычисления квадрата числа, без использования встроенной функции
 */
//function a($a,$b) {
//    return $a * $b;
//}
//
///**
// * Задача 2
// * Создать функцию, которая определяет наибольшее значение из двух чисел, без использования встроенной функции
// */
//function b($c, $d) {
//    if ($c > $d) {
//        return $c;
//    }
//    return $d;
//}
//$c = 10;
//$d = 20;
//echo b($c, $d);
//
///**
// * Задача 3
// * Создать функцию,которая принимает в аргументе массив, определяет максимальный элемент и возвращает его
// */
//function c($a1,$b1){
//    if ($a1 < $b1){
//        return $b1;
//    }
//}
//$a1 = 4;
//$b1 = 7;
//echo c($a1,$b1);
///**
// * Задача 4
// * Создать функцию, которая вычисляет площадь круга или квадрата, по заданным парамерам
// *
// */
//function pl_clycle_ahd_kv($r)
//{
//    return M_PI*($r*$r);
//}
//
///**
// * Задача 5
// * Создать функцию, которая определяет длину ассоциативного массива
// */

//class Test{
//    public $name;
//    public $fam;
//    public $ote;
//    public $rost;
//    public $ves;
//    public function __construct($rost, $ves,$name,$fam,$ote)
//    {
//        $this -> name = $name;
//        $this -> fam = $fam;
//        $this -> ote = $ote;
//        $this -> rost = $rost;
//        $this -> ves = $ves;
//    }
//    public function ind()
//    {
//        return
//    }
//    }
//    $obj = new Test(164,67,"Саша","Александров","Алексанрович");

//class PLcyler{
//    public $r;
//    const PI = 3.14;
//    public function __construct($r)
//    {
//        $this->r =$r;
//    }
//    public function v()
//    {
//        print $this ->r;
//        return self::PI*($this->r*$this->r);
//    }
//}
//$obj = new PLcyler("3");
//print $obj->v();

//class People
//{
//    public $name;
//    public $health;
//    public $isAlive;
//
//    public function __construct($name) {
//        $this->name = $name;
//        $this->health = 100;
//        $this->isAlive = true;
//    }
//
//    public function getName() {
//        return $this->name;
//    }
//
//    public function getHealth() {
//        return $this->health;
//    }
//
//    public function checkIsAlive() {
//        return $this->isAlive;
//    }
//
//    public function takeDamage($damage) {
//        $this->health -= $damage;
//        if ($this->health <= 0) {
//            $this->health = 0;
//            $this->isAlive = false;
//        }
//    }
//
//    public function heal($amount) {
//        if ($this->checkIsAlive()) {
//            $this->health += $amount;
//            if ($this->health > 100) {
//                $this->health = 100;
//            }
//        }
//    }
//
//    public function attack($target) {
//        // Общий метод, переопределяется в дочерних классах
//    }
//}
//
//class Villager extends People {
//    public function __construct($name) {
//        parent::__construct($name);
//    }
//
//    public function attack($target) {
//        // Вариант атаки для жителя или оставить пустым
//    }
//}
//
//class Voin extends People {
//    public function __construct($name){
//        parent::__construct($name);
//    }
//
//    public function attack($target) {
//        if ($this->checkIsAlive() && $target->checkIsAlive()) {
//            $damage = 10; // урон воина
//            $target->takeDamage($damage);
//            echo "{$this->name} атакует {$target->getName()} и наносит {$damage} урона.\n";
//        }
//    }
//}
//
//class Healer extends People {
//    public function __construct($name){
//        parent::__construct($name);
//    }
//
//    public function healTarget($target) {
//        if ($this->checkIsAlive() && $target->checkIsAlive()) {
//            $heal_amount = 5;
//            $target->heal($heal_amount);
//            echo "{$this->name} лечит {$target->getName()} на {$heal_amount}.\n";
//        }
//    }
//}
//
//class Settlement {
//    public $name;
//    public $people;
//
//    public function __construct($name) {
//        $this->name = $name;
//        $this->people = [];
//    }
//
//    public function addPerson($person) {
//        $this->people[] = $person;
//    }
//
//    public function getAlivePeople() {
//        return array_filter($this->people, function($p) {
//            return $p->checkIsAlive();
//        });
//    }
//
//    public function getPeopleByType($type) {
//        return array_filter($this->people, function($p) use ($type) {
//            return ($p instanceof $type);
//        });
//    }
//}
//
//// Создаем поселение и добавляем персонажей
//$settlement = new Settlement('Маленькая деревня');
//
//$posel1 = [
//    new Voin('Воин 1'),
//    new Villager('Житель 1'),
//    new Healer('Лекарь 1')
//];
//
//$posel2 = [
//    new Voin('Воин 2'),
//    new Villager('Житель 2'),
//    new Healer('Лекарь 2')
//];
//
//// Добавляем их в поселение
//foreach ($posel1 as $person) {
//    $settlement->addPerson($person);
//}
//foreach ($posel2 as $person) {
//    $settlement->addPerson($person);
//}
//
//// Пример взаимодействия
//$voin1 = $posel1[0];
//$voin2 = $posel2[0];
//$healer1 = $posel1[2];
//$healer2 = $posel1[2];
//$villager2 = $posel2[1];
//$villager1 = $posel2[1];
//$villager1 = $posel2[1];
//
//
//// Войны атакуют друг друга
//$voin1->attack($voin2);
//$voin1->attack($villager2);
//$voin2->attack($voin1);
//$voin2->attack($villager1);
//
//
//// Лекарь лечит жителя
//$healer1->healTarget($villager2);
//
//// Вывод текущего состояния
//foreach ($settlement->people as $person) {
//    echo "{$person->getName()}: Здоровье = {$person->getHealth()}, Жив = " . ($person->checkIsAlive() ? 'да' : 'нет') . "\n";
//}


//try {
//    $host = '127.0.0.1';
//    $db = 'pdo';
//    $user = 'root';
//    $pass = '';
//    $charset = 'utf8';
//
//    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
//    $opt = [
//        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//        PDO::ATTR_EMULATE_PREPARES => false,
//    ];
//    // Получение объекта PDO
//    $pdo = new PDO($dsn, $user, $pass, $opt);
//    var_dump($pdo);
//    echo "<br/>";
//
//    $stmt = $pdo->query('SELECT * FROM pd');
//    var_dump($stmt);
//    echo "<br/>";
//    while ($row = $stmt->fetch())
//    {
//        echo $row['name']." ".$row['surname']." ".$row['ote']." ".$row['data'];
//        echo "<br/>";
//    }
//    $stmt = "UPDATE pd SET name='ссылка' WHERE id=6";
//    if(query($dsn, $stmt)){
//        echo "Обновлено сторк:";
//    } else {
//        echo "ERROR: Could not able to execute $stmt. "
//            .query_error($dsn);s
//}
//    $dsn->close();
//
//} catch (PDOException $e) {
//    die('Подключение не удалось: ' . $e->getMessage());
//}

// Взаимодействие с front

//if($_POST !== null){
//
//    $result = json_encode($_POST);
//    echo $result;
//}else{
//    return false;
//}

//if($_GET !== null && ($_GET['param1'] === $_GET['param2'])){
//
//    $txt1 = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident facilis reprehenderit expedita tenetur eligendi perferendis deleniti fugit laborum nisi iusto vitae cum neque cupiditate corrupti, vero obcaecati sunt voluptatem recusandae nobis, consequatur architecto libero eum. Libero rerum distinctio autem amet?';
//    $txt2 = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident facilis reprehenderit expedita tenetur eligendi perferendis deleniti fugit laborum nisi iusto vitae cum neque cupiditate corrupti, vero obcaecati sunt voluptatem recusandae nobis, consequatur architecto libero eum. Libero rerum distinctio autem amet?';
//    $txt3 = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident facilis reprehenderit expedita tenetur eligendi perferendis deleniti fugit laborum nisi iusto vitae cum neque cupiditate corrupti, vero obcaecati sunt voluptatem recusandae nobis, consequatur architecto libero eum. Libero rerum distinctio autem amet?';
//
//
//    $arr = array('txt1' => $txt1, 'txt2' => $txt2, 'txt3' => $txt3);
//    $result = json_encode($arr);
//    echo $result;
//}else{
//    return false;
//}
//
//try {
//    $host = '127.0.0.1';
//    $db = 'pdo';
//    $user = 'root';
//    $pass = '';
//    $charset = 'utf8';
//
//    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
//    $opt = [
//        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//        PDO::ATTR_EMULATE_PREPARES => false,
//    ];
//    // Получение объекта PDO
//    $pdo = new PDO($dsn, $user, $pass, $opt);
//    var_dump($pdo);
//    echo "<br/>";
//
//    $stmt = $pdo->query('SELECT * FROM pd');
//    var_dump($stmt);
//    echo "<br/>";
//    while ($row = $stmt->fetch())
//    {
//        echo $row['name']." ".$row['surname']." ".$row['ote']." ".$row['data'];
//        echo "<br/>";
//    }
//
//    $stmt = $pdo->prepare("INSERT INTO product (name, surname,ote,data) VALUES (?, ?, ?, ?)");
//    $stmt->bindParam(1, $name);
//    $stmt->bindParam(2, $surname);
//    $stmt->bindParam(3, $ote);
//    $stmt->bindParam(4, $data);
//    $stmt->execute();
//
//    // delete
//    $inner_name = "Чайник";
//    $stmt = $pdo->prepare ("DELETE FROM name WHERE title=:name");
//    $stmt -> bindParam(':name', $inner_name);
//    $stmt -> execute();
//
//    // update
//
//    $title_new = "Чайник";
//    $id = 11;
//    $stmt = $pdo->prepare ("UPDATE name SET title = :name WHERE id = :id");
//    $stmt -> bindParam(':name', $title_new);
//    $stmt -> bindParam(':id', $id);
//    $stmt -> execute();
//
//} catch (PDOException $e) {
//    die('Подключение не удалось: ' . $e->getMessage());
//}
//
//catch (PDOException $e) {
//    die('Подключение не удалось_2: ' . $e->getMessage());
//}


// Взаимодействие с front
//
//if ($_GET !== null) {
//
//
//    $host = '127.0.0.1';
//    $db = 'test';
//    $user = 'root';
//    $pass = '';
//    $charset = 'utf8';
//
//    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
//    $opt = [
//        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//        PDO::ATTR_EMULATE_PREPARES => false,
//    ];
//    // Получение объекта PDO
//    $pdo = new PDO($dsn, $user, $pass, $opt);
//
//    //$result = json_encode($_GET );
//    $nickname = htmlspecialchars($_GET['nickname']);
//    $pass = htmlspecialchars($_GET['pass']);
//
//    $stmt = $pdo->prepare("INSERT INTO regbasa (nickname, pass) VALUES (?, ?)");
//    $stmt->bindParam(1, $nickname);
//    $stmt->bindParam(2, $pass);
//    $stmt->execute();
//} else {
//    return false;
//}


//if($_GET !== null && ($_GET['param1'] === $_GET['param2'])){
//
//    try {
//        $host = '127.0.0.1';
//        $db = 'test';
//        $user = 'root';
//        $pass = '';
//        $charset = 'utf8';
//
//        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
//        $opt = [
//            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//            PDO::ATTR_EMULATE_PREPARES => false,
//        ];
//        // Получение объекта PDO
//        $pdo = new PDO($dsn, $user, $pass, $opt);
//
//        // Получение данных из таблицы student по полю name
//        $stmt = $pdo->query('SELECT * FROM student');
//
//    } catch (PDOException $e) {
//        die('Подключение не удалось: ' . $e->getMessage());
//    }
//
//    $results = $stmt->fetchAll();
//    $result = json_encode($results);
//    echo $result;
//}else{
//    return false;
//}


// Взаимодействие с БД

if($_GET !== null){


    $host = '127.0.0.1';
    $db = 'test';
    $user = 'root';
    $pass = '';
    $charset = 'utf8';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $opt = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    // Получение объекта PDO
    $pdo = new PDO($dsn, $user, $pass, $opt);

    //$result = json_encode($_GET );
    $nickname = htmlspecialchars($_GET['nickname']);
    $password = htmlspecialchars($_GET['password']);

    $stmt = $pdo->prepare("INSERT INTO rebasa (nickname, password) VALUES (?, ?)");
    $stmt->bindParam(1, $nickname);
    $stmt->bindParam(2, $password);
    $stmt->execute();
}else{
    return false;
}







?>

