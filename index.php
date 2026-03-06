<?php


class Person {

    
    public $firstName;
    public $lastName;

    
    public function __construct($firstName, $lastName){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    
    public function sayHello($name){
        return "Hello $name, my name is $this->firstName $this->lastName";
    }

    
    public function sayGoodBye($name){
        return "Good Bye $name, from $this->firstName $this->lastName";
    }
}



class Car {

    
    public $name;
    public $brand;

    
    public function __construct($name, $brand){
        $this->name = $name;
        $this->brand = $brand;
    }

    
    public function startEngine(){
        return "Mobil $this->brand $this->name dinyalakan";
    }

    
    public function stopEngine(){
        return "Mobil $this->brand $this->name dimatikan";
    }
}




$eko = new Person("Eko", "Khannedy");
$joko = new Person("Joko", "Nugroho");
$budi = new Person("Budi", "Santoso");

echo "<h2>Class Person</h2>";

echo $eko->sayHello("Joko")."<br>";
echo $joko->sayHello("Budi")."<br>";
echo $budi->sayGoodBye("Eko")."<br>";




$avanza = new Car("Avanza","Toyota");
$almaz = new Car("Almaz","Wuling");
$mobilio = new Car("Mobilio","Honda");

echo "<h2>Class Car</h2>";

echo $avanza->startEngine()."<br>";
echo $avanza->stopEngine()."<br>";

echo $almaz->startEngine()."<br>";
echo $almaz->stopEngine()."<br>";

echo $mobilio->startEngine()."<br>";
echo $mobilio->stopEngine()."<br>";

?>