<?php

//базовые функции для всех
interface Basic_Movement
{
    public function moveForward();
    public function moveBackward();
}

// способность уникальная 
interface Special_Ability
{
    public function useAbility();
}


//доп функции могут быть у многих но не у всех
interface Utility_Features
{
    public function signal();
    public function useWipers();
}


abstract class Transport implements Basic_Movement, Special_Ability, Utility_Features
{
    protected string $name_car;

    protected function __construct(string $name_car)
    {
        $this->name_car = $name_car;
    }

    // Basic_Movement (общая для всех)
    public function moveForward(): string
    {
        return "{$this->name_car} едет вперед.<br>";
    }

    public function moveBackward(): string
    {
        return "{$this->name_car} едет назад.<br>";
    }

    // Utility_Features доп функции могут быть у многих но не у всех 
    //допустим дворник у танка
    public function signal(): string
    {
        return "{$this->name_car} сигналит<br>";
    }

    public function useWipers(): string
    {
        return "{$this->name_car} включает дворники.<br>";
    }


    // Special_Ability обязателен для реализации в дочерних классах
    // способность уникальная 
    abstract public function useAbility(): string;

    // Метод для отображения индивидуальных характеристик (ковщ, салон и т.п)
    abstract public function getIndividualDetails(): string;
}


// Легковой автомобиль
// TODO 
class Car extends Transport
{
    // Индивидуализм: Отделка салона
    private string $interiorTrim;
    //нитро
    private bool $nitroEnabled = false;

    public function __construct(string $model, string $trim = "кожа")
    {
        parent::__construct($model);
        $this->interiorTrim = $trim;
    }

    // Реализация уникальной способности
    public function useAbility(): string
    {
        if (!$this->nitroEnabled) {
            $this->nitroEnabled = true;
            return "{$this->name_car} активировали азот!<br>";
        }
        return "{$this->name_car} уже использует азот!<br>";
    }

    // ундивидуальная
    public function getIndividualDetails(): string
    {
        return "{$this->name_car}: Отделка салона: {$this->interiorTrim}.<br>";
    }

    public function isNitroEnabled(): bool
    {
        return $this->nitroEnabled;
    }
}

// Бульдозер
class Bulldozer extends Transport
{
    // Уникальная способность: Управление ковшом
    private bool $scoopRaised = true;

    public function __construct(string $model)
    {
        parent::__construct($model);
    }

    // Реализация уникальной способности
    public function useAbility(): string
    {
        if ($this->scoopRaised) {
            $this->scoopRaised = false;
            return "{$this->name_car} опускает ковш.<br>";
        } else {
            $this->scoopRaised = true;
            return "{$this->name_car} поднимает ковш.<br>";
        }
    }

    // Реализация индивидуализма
    public function getIndividualDetails(): string
    {
        return "{$this->name_car}: высыпает песок.<br>";
    }
}

// Танк
class Tank extends Transport
{
    // Выстрел из пушки
    private bool $cannonLoaded = false;

    public function __construct(string $model)
    {
        parent::__construct($model);
    }

    public function useAbility(): string
    {
        if (!$this->cannonLoaded) {
            $this->cannonLoaded = true;
            return "{$this->name_car} заряжает пушку.<br>";
        }
        return "{$this->name_car} уже готов к выстрелу<br>";
    }

    //У танка нету
    public function useWipers(): string
    {
        return "{$this->name_car} нет дворников.<br>";
    }

    // Реализация индивидуализма
    public function getIndividualDetails(): string
    {
        return "{$this->name_car}: открывает люк.<br>";
    }
}


// принимающаем объект транспорта
function polyphorphism(Transport $vehicle)
{
    echo $vehicle->moveForward(). PHP_EOL;
    echo $vehicle->signal();
    echo $vehicle->useAbility();
    echo $vehicle->getIndividualDetails();
    echo $vehicle->moveBackward();
    echo $vehicle->useWipers(); // Дворники не нужны некоторым
    echo "--------------------<br>";
}

// Создание объектов
$Car = new Car('Camry', 'Тряпка');
$Bulldozer = new Bulldozer('Какой-то Bulldozer');
$Tank = new Tank('Какой-то Tank');


polyphorphism($Car);
polyphorphism($Bulldozer);
polyphorphism($Tank);
