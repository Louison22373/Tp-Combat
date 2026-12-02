
<?php

class HeroesManager
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function add($hero)
    {
        $request = $this->db->prepare(
            'INSERT INTO heroes (name, health_point, class) VALUES (?, ?, ?)'
        );

        $request->execute([
            $hero->getName(),
            $hero->getHealthPoint(),
            $hero->getClass()
        ]);

        $id = $this->db->lastInsertId();
        $hero->setId($id);
    }

    public function findAllAlive()
    {
        $request = $this->db->query(
            'SELECT * FROM heroes WHERE health_point > 0'
        );

        $heroesData = $request->fetchAll(PDO::FETCH_ASSOC);
        $heroes = [];

        foreach ($heroesData as $heroData) {
            $hero = new Hero(
                $heroData['name'],
                $heroData['health_point'],
                $heroData['class']
            );

            $hero->setId($heroData['id']);
            $heroes[] = $hero;
        }

        return $heroes;
    }

    public function find($id)
    {
        $request = $this->db->prepare(
            'SELECT * FROM heroes WHERE id = ?'
        );

        $request->execute([$id]);

        $heroData = $request->fetch(PDO::FETCH_ASSOC);

        if ($heroData) {
            $hero = new Hero(
                $heroData['name'],
                $heroData['health_point'],
                $heroData['class']
            );

            $hero->setId($heroData['id']);

            return $hero;
        } else {
            return false;
        }
    }

    public function update($hero)
    {
        $request = $this->db->prepare(
            'UPDATE heroes SET health_point = ? WHERE id = ?'
        );

        $request->execute([
            $hero->getHealthPoint(),
            $hero->getId()
        ]);
    }

    public function delete($hero)
    {
        $request = $this->db->prepare(
            'DELETE FROM heroes WHERE id = ?'
        );

        $request->execute([
            $hero->getId()
        ]);
    }
}
