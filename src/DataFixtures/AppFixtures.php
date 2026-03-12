<?php

namespace App\DataFixtures;

use App\Training\Domain\Entity\Training;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();

        for ($i = 1; $i <= 10; ++$i) {
            $training = (new Training())
                ->setTitle(\sprintf('Training past %d', $i))
                ->setStartsAt($now->modify(\sprintf('-%d day', $i)))
                ->setCapacity(10 + $i);

            $manager->persist($training);
        }

        for ($i = 1; $i <= 5; ++$i) {
            $training = (new Training())
                ->setTitle(\sprintf('Training future %d', $i))
                ->setStartsAt($now->modify(\sprintf('+%d day', $i)))
                ->setCapacity(20 + $i);

            $manager->persist($training);
        }

        $manager->flush();
    }
}
