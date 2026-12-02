
<?php

class Monster
{
    private $name;
    private $healthPoint;
    private $type;

    public function __construct($name, $healthPoint, $type)
    {
        $this->name = $name;
        $this->healthPoint = $healthPoint;
        $this->type = $type;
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

    public function getType()
    {
        return $this->type;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function hit($hero)
    {
        $damage = rand(5, 15);

        if ($hero->getClass() == 'guerrier' && $this->type == 'sorcier') {
            $damage = $damage * 2;
        }

        elseif ($hero->getClass() == 'archer' && $this->type == 'ogre') {
            $damage = $damage * 2;
        }

        elseif ($hero->getClass() == 'mage' && $this->type == 'fantassin') {
            $damage = $damage * 2;
        }

        $hero->setHealthPoint(
            $hero->getHealthPoint() - $damage
        );

        if ($hero->getHealthPoint() < 0) {
            $hero->setHealthPoint(0);
        }

        return $damage;
    }
}
