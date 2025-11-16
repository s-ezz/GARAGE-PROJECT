<?php

namespace App\DataFixtures;

use App\Entity\Marque;
use App\Entity\Voiture;
use App\Entity\Image;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ========== CRÉATION DES MARQUES ==========

        $peugeot = new Marque();
        $peugeot->setNom('Peugeot');
        $peugeot->setLogo('https://via.placeholder.com/100/0066cc/ffffff?text=Peugeot');
        $manager->persist($peugeot);

        $renault = new Marque();
        $renault->setNom('Renault');
        $renault->setLogo('https://via.placeholder.com/100/ffcc00/000000?text=Renault');
        $manager->persist($renault);

        $bmw = new Marque();
        $bmw->setNom('BMW');
        $bmw->setLogo('https://via.placeholder.com/100/000000/ffffff?text=BMW');
        $manager->persist($bmw);

        $mercedes = new Marque();
        $mercedes->setNom('Mercedes');
        $mercedes->setLogo('https://via.placeholder.com/100/silver/000000?text=Mercedes');
        $manager->persist($mercedes);

        // ========== CRÉATION DES VOITURES ==========

        // Voiture 1 : Peugeot 308
        $voiture1 = new Voiture();
        $voiture1->setMarque($peugeot);
        $voiture1->setModele('308');
        $voiture1->setKilometrage(45000);
        $voiture1->setPrix('15900.00');
        $voiture1->setNombreProprietaires(1);
        $voiture1->setCylindree('1.5L');
        $voiture1->setPuissance(130);
        $voiture1->setCarburant('Diesel');
        $voiture1->setAnneeCirculation(2020);
        $voiture1->setTransmission('Manuelle');
        $voiture1->setDescription('Voiture en excellent état, très bien entretenue. Contrôle technique OK. Carnet d\'entretien complet. Révisions faites en concession.');
        $voiture1->setOptions('Climatisation automatique bi-zone, GPS Europe avec mise à jour, Radar de recul, Régulateur de vitesse adaptatif, Bluetooth, Jantes alliage 17"');
        $voiture1->setUrlImage('https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&h=600&fit=crop');
        $manager->persist($voiture1);

        // Images pour Peugeot 308
        $image1 = new Image();
        $image1->setNomFichier('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=600&h=400&fit=crop');
        $image1->setOrdre(1);
        $image1->setVoiture($voiture1);
        $manager->persist($image1);

        $image2 = new Image();
        $image2->setNomFichier('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=600&h=400&fit=crop');
        $image2->setOrdre(2);
        $image2->setVoiture($voiture1);
        $manager->persist($image2);

        $image3 = new Image();
        $image3->setNomFichier('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=600&h=400&fit=crop');
        $image3->setOrdre(3);
        $image3->setVoiture($voiture1);
        $manager->persist($image3);

        // Voiture 2 : Renault Clio
        $voiture2 = new Voiture();
        $voiture2->setMarque($renault);
        $voiture2->setModele('Clio V');
        $voiture2->setKilometrage(28000);
        $voiture2->setPrix('12900.00');
        $voiture2->setNombreProprietaires(1);
        $voiture2->setCylindree('1.0 TCe');
        $voiture2->setPuissance(100);
        $voiture2->setCarburant('Essence');
        $voiture2->setAnneeCirculation(2021);
        $voiture2->setTransmission('Manuelle');
        $voiture2->setDescription('Citadine moderne et économique. Idéale pour la ville. Faible kilométrage. Première main. Garantie constructeur encore valable.');
        $voiture2->setOptions('Écran tactile 7", Caméra de recul, Climatisation automatique, Régulateur/limiteur de vitesse, Bluetooth, Aide au stationnement');
        $voiture2->setUrlImage('https://images.unsplash.com/photo-1590362891991-f776e747a588?w=800&h=600&fit=crop');
        $manager->persist($voiture2);

        // Images pour Renault Clio
        $image4 = new Image();
        $image4->setNomFichier('https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?w=600&h=400&fit=crop');
        $image4->setOrdre(1);
        $image4->setVoiture($voiture2);
        $manager->persist($image4);

        $image5 = new Image();
        $image5->setNomFichier('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=600&h=400&fit=crop');
        $image5->setOrdre(2);
        $image5->setVoiture($voiture2);
        $manager->persist($image5);

        // Voiture 3 : BMW Série 3
        $voiture3 = new Voiture();
        $voiture3->setMarque($bmw);
        $voiture3->setModele('Série 3 320d');
        $voiture3->setKilometrage(35000);
        $voiture3->setPrix('34900.00');
        $voiture3->setNombreProprietaires(1);
        $voiture3->setCylindree('2.0L');
        $voiture3->setPuissance(190);
        $voiture3->setCarburant('Diesel');
        $voiture3->setAnneeCirculation(2021);
        $voiture3->setTransmission('Automatique');
        $voiture3->setDescription('Berline sportive haut de gamme. État impeccable. Full options. Carnet d\'entretien BMW. Garantie constructeur transférable.');
        $voiture3->setOptions('Pack M Sport, Cuir Dakota, Toit ouvrant panoramique, Sièges chauffants avant/arrière, Caméra 360°, Système audio Harman Kardon, Affichage tête haute, Phares LED adaptatifs');
        $voiture3->setUrlImage('https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&h=600&fit=crop');
        $manager->persist($voiture3);

        // Images pour BMW
        $image6 = new Image();
        $image6->setNomFichier('https://images.unsplash.com/photo-1617531653520-bd466ee429f1?w=600&h=400&fit=crop');
        $image6->setOrdre(1);
        $image6->setVoiture($voiture3);
        $manager->persist($image6);

        $image7 = new Image();
        $image7->setNomFichier('https://images.unsplash.com/photo-1556189250-72ba954cfc2b?w=600&h=400&fit=crop');
        $image7->setOrdre(2);
        $image7->setVoiture($voiture3);
        $manager->persist($image7);

        $image8 = new Image();
        $image8->setNomFichier('https://images.unsplash.com/photo-1542362567-b07e54358753?w=600&h=400&fit=crop');
        $image8->setOrdre(3);
        $image8->setVoiture($voiture3);
        $manager->persist($image8);

        // Voiture 4 : Peugeot 2008
        $voiture4 = new Voiture();
        $voiture4->setMarque($peugeot);
        $voiture4->setModele('2008 GT Line');
        $voiture4->setKilometrage(18000);
        $voiture4->setPrix('21900.00');
        $voiture4->setNombreProprietaires(1);
        $voiture4->setCylindree('1.2 PureTech');
        $voiture4->setPuissance(130);
        $voiture4->setCarburant('Essence');
        $voiture4->setAnneeCirculation(2022);
        $voiture4->setTransmission('Automatique EAT8');
        $voiture4->setDescription('SUV urbain élégant et moderne. Très peu de kilométrage. Comme neuf. Garantie constructeur valable jusqu\'en 2027.');
        $voiture4->setOptions('Pack GT Line, Écran tactile 10", Navigation 3D connectée, Caméra de recul HD, Toit noir panoramique, Grip Control, Jantes diamantées 18", Sièges Alcantara');
        $voiture4->setUrlImage('https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&h=600&fit=crop');
        $manager->persist($voiture4);

        // Images pour Peugeot 2008
        $image9 = new Image();
        $image9->setNomFichier('https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=600&h=400&fit=crop');
        $image9->setOrdre(1);
        $image9->setVoiture($voiture4);
        $manager->persist($image9);

        $image10 = new Image();
        $image10->setNomFichier('https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=600&h=400&fit=crop');
        $image10->setOrdre(2);
        $image10->setVoiture($voiture4);
        $manager->persist($image10);

        // Voiture 5 : Mercedes Classe A
        $voiture5 = new Voiture();
        $voiture5->setMarque($mercedes);
        $voiture5->setModele('Classe A 180d');
        $voiture5->setKilometrage(42000);
        $voiture5->setPrix('26500.00');
        $voiture5->setNombreProprietaires(1);
        $voiture5->setCylindree('1.5L');
        $voiture5->setPuissance(116);
        $voiture5->setCarburant('Diesel');
        $voiture5->setAnneeCirculation(2020);
        $voiture5->setTransmission('Automatique 7G-DCT');
        $voiture5->setDescription('Compacte premium au design moderne. Excellente finition. Entretien Mercedes suivi. État irréprochable.');
        $voiture5->setOptions('Pack AMG Line, MBUX avec double écran 10,25", Caméra 360°, Sellerie cuir/microfibre, Toit panoramique, Park Assist, LED High Performance');
        $voiture5->setUrlImage('https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&h=600&fit=crop');
        $manager->persist($voiture5);

        // Images pour Mercedes
        $image11 = new Image();
        $image11->setNomFichier('https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=600&h=400&fit=crop');
        $image11->setOrdre(1);
        $image11->setVoiture($voiture5);
        $manager->persist($image11);

        $image12 = new Image();
        $image12->setNomFichier('https://images.unsplash.com/photo-1609838080784-4e8b2daa86bf?w=600&h=400&fit=crop');
        $image12->setOrdre(2);
        $image12->setVoiture($voiture5);
        $manager->persist($image12);

        // Sauvegarder tout en base de données
        $manager->flush();
    }
}
