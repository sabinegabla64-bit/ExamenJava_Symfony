<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $materiels = [];
        foreach (['Chaise', 'Bâche', 'Sono'] as $nom) {
            $materiel = (new Materiel())->setNom($nom);
            $manager->persist($materiel);
            $materiels[$nom] = $materiel;
        }

        $donnees = [
            ['SB-001', 'Awa Ndiaye', '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', 'en_attente'],
            ['SB-002', 'Modou Fall', '762223344', 'Bâche', 2, '2027-01-15', '2027-01-18', 'en_attente'],
            ['SB-003', 'Fatou Sarr', '783334455', 'Sono', 1, '2027-02-01', '2027-02-01', 'confirmee'],
            ['SB-004', 'Cheikh Ba', '704445566', 'Chaise', 80, '2027-01-10', '2027-01-14', 'confirmee'],
            ['SB-005', 'Khady Gueye', '775556677', 'Chaise', 40, '2027-03-01', '2027-03-04', 'rendue'],
        ];

        foreach ($donnees as [$ref, $nom, $tel, $mat, $qte, $du, $au, $statut]) {
            $client = (new Client())->setNom($nom)->setTelephone($tel);
            $manager->persist($client);

            $reservation = (new Reservation())
                ->setReference($ref)
                ->setClient($client)
                ->setMateriel($materiels[$mat])
                ->setQuantite($qte)
                ->setDateDebut(new \DateTimeImmutable($du))
                ->setDateFin(new \DateTimeImmutable($au))
                ->setStatut($statut);
            $manager->persist($reservation);
        }

        $manager->flush();
    }
}