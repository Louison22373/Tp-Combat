
<?php

class Hero
{
    private $id;
    private $name;
    private $healthPoint;
    private $class;

    public function __construct($name, $healthPoint = 100, $class = 'guerrier')
    {
        $this->name = $name;
        $this->healthPoint = $healthPoint;
        $this->class = $class;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getHealthPoint()
    {
        return $this->healthPoint;
    }

    public function setHealthPoint($healthPoint)
    {
        $this->healthPoint = $healthPoint;
    }

    public function getClass()
    {
        return $this->class;
    }

    public function setClass($class)
    {
        $this->class = $class;
    }

    public function hit($monster)
    {
        $damage = rand(5, 15);

        $monster->setHealthPoint(
            $monster->getHealthPoint() - $damage
        );

        if ($monster->getHealthPoint() < 0) {
            $monster->setHealthPoint(0);
        }

        return $damage;
    }
}
