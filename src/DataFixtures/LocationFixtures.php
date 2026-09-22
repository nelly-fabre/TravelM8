<?php

namespace App\DataFixtures;

use App\Entity\Location;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LocationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $locations = [
            ['Paris', 'France', 48.8566, 2.3522],
            ['Barcelona', 'Spain', 41.3851, 2.1734],
            ['Tokyo', 'Japan', 35.6762, 139.6503],
            ['New York', 'United States', 40.7128, -74.0060],
            ['London', 'United Kingdom', 51.5074, -0.1278],
            ['Amsterdam', 'Netherlands', 52.3676, 4.9041],
            ['Dubai', 'United Arab Emirates', 25.2048, 55.2708],
            ['Bangkok', 'Thailand', 13.7563, 100.5018],
            ['Singapore', 'Singapore', 1.3521, 103.8198],
            ['Sydney', 'Australia', -33.8688, 151.2093],
            ['Rome', 'Italy', 41.9028, 12.4964],
            ['Berlin', 'Germany', 52.5200, 13.4050],
            ['Istanbul', 'Turkey', 41.0082, 28.9784],
            ['Madrid', 'Spain', 40.4168, -3.7038],
            ['Athens', 'Greece', 37.9838, 23.7275],
        ];

        foreach ($locations as [$name, $country, $latitude, $longitude]) {
            $location = new Location();
            $location->setLocationName($name);
            $location->setLocationCountry($country);
            $location->setLocationLatitude($latitude);
            $location->setLocationLongitude($longitude);

            $manager->persist($location);
        }

        $manager->flush();
    }
}
