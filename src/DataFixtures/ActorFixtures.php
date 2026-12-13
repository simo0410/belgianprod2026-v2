<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ActorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                "firstname" => "Harrison",
                "lastname" => "Ford",
                "birthday" => "13/07/1942",
                "gender" => "h",
                "picture" => "harrison_ford.jpg",
            ],
            [
                "firstname" => "Robert",
                "lastname" => "Pattinson",
                "birthday" => "13/05/1986",
                "gender" => "h",
                "picture" => "robert_pattinson.jpg",
            ],
            [
                "firstname" => "Zendaya",
                "lastname" => "Coleman",
                "birthday" => "01/09/1996",
                "gender" => "f",
                "picture" => "zendaya.jpg",
            ],
            [
                "firstname" => "Sean",
                "lastname" => "Young",
                "birthday" => "20/11/1959",
                "gender" => "f",
                "picture" => "sean_young.jpg",
            ],
            [
                "firstname" => "Jung",
                "lastname" => "Ho-yeon",
                "birthday" => "23/06/1994",
                "gender" => "f",
                "picture" => "Jung_Ho-yeon.jpg",
            ],
            [
                "firstname" => "Jo",
                "lastname" => "In-sung",
                "birthday" => "28/07/1981",
                "gender" => "h",
                "picture" => "Jo_In-sung.jpg",
            ],
            [
                "firstname" => "Tom",
                "lastname" => "Hanks",
                "birthday" => "09/07/1956",
                "gender" => "h",
                "picture" => "tom_hanks.jpg",
            ],
            [
                "firstname" => "Robin",
                "lastname" => "Wright",
                "birthday" => "08/04/1966",
                "gender" => "f",
                "picture" => "robin_wright.jpg",
            ],
        ];

        foreach($data as $row) {
            $actor = new Actor();
            
            $actor->setFirstname($row["firstname"]);
            $actor->setLastname($row["lastname"]);

            $birthday = DateTime::createFromFormat("d/m/Y", $row["birthday"]);
            $actor->setBirthday($birthday);

            $actor->setGender($row["gender"]);
            $actor->setPicture($row["picture"]);

            $manager->persist($actor);

            //Enregistrer une référence à cet acteur
            $this->addReference($row["firstname"]."-".$row["lastname"], $actor);
        }

        $manager->flush();
    }
}
