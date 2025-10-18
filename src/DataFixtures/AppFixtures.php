<?php

namespace App\DataFixtures;

use App\Entity\MicroPost;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $micropost1 = new MicroPost();
        $micropost1->setTitle('Welcome to the Philippines');
        $micropost1->setText('Welcome to the Philippines');
        $micropost1->setCreated(new DateTime());

        $manager->persist($micropost1);

        $micropost2 = new MicroPost();
        $micropost2->setTitle('Welcome to the America');
        $micropost2->setText('Welcome to the America');
        $micropost2->setCreated(new DateTime());

        $manager->persist($micropost2);

        $micropost3 = new MicroPost();
        $micropost3->setTitle('Welcome to the Japan');
        $micropost3->setText('Welcome to the Japan');
        $micropost3->setCreated(new DateTime());

        $manager->persist($micropost3);

        $manager->flush();
    }
}
