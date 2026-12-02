
<?php

class FightManager
{
    public function createMonster()
    {
        $number = rand(1, 3);

        if ($number == 1) {
            $monster = new Monster('Ogre', 100, 'ogre');
        }

        elseif ($number == 2) {
            $monster = new Monster('Sorcier', 100, 'sorcier');
        }

        else {
            $monster = new Monster('Fantassin', 100, 'fantassin');
        }

        return $monster;
    }

    public function fight($hero, $monster)
    {
        $results = [];

        $results[] = 'Le combat commence !';

        $results[] = $hero->getName() . ' est un ' . $hero->getClass() . '.';

        $results[] = 'Le monstre est un ' . $monster->getType() . '.';

        while (
            $hero->getHealthPoint() > 0 &&
            $monster->getHealthPoint() > 0
        ) {
            $damage = $monster->hit($hero);

            $results[] = $monster->getName() .
                ' attaque ' . $hero->getName() .
                ' et inflige ' . $damage . ' dégâts.';

            if ($hero->getHealthPoint() > 0) {

                $damage = $hero->hit($monster);

                $results[] = $hero->getName() .
                    ' attaque ' . $monster->getName() .
                    ' et inflige ' . $damage . ' dégâts.';
            }
        }

        if ($hero->getHealthPoint() > 0) {
            $results[] = $hero->getName() . ' a gagné le combat !';
        } else {
            $results[] = $monster->getName() . ' a gagné le combat !';
        }

        return $results;
    }
}
