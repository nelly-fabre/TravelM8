<?php

namespace App\Tests\Controller;

use App\Entity\Trip;
use App\Repository\TripRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TripControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Trip> $tripRepository */
    private EntityRepository $tripRepository;
    private string $path = '/trip/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->tripRepository = $this->manager->getRepository(Trip::class);

        foreach ($this->tripRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Trip index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'trip[tripName]' => 'Testing',
            'trip[tripPeopleCount]' => 'Testing',
            'trip[tripPlannerBudget]' => 'Testing',
            'trip[User]' => 'Testing',
        ]);

        self::assertResponseRedirects('/trip');

        self::assertSame(1, $this->tripRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Trip();
        $fixture->setTripName('My Title');
        $fixture->setTripPeopleCount('My Title');
        $fixture->setTripPlannerBudget('My Title');
        $fixture->setUser('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Trip');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Trip();
        $fixture->setTripName('Value');
        $fixture->setTripPeopleCount('Value');
        $fixture->setTripPlannerBudget('Value');
        $fixture->setUser('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'trip[tripName]' => 'Something New',
            'trip[tripPeopleCount]' => 'Something New',
            'trip[tripPlannerBudget]' => 'Something New',
            'trip[User]' => 'Something New',
        ]);

        self::assertResponseRedirects('/trip');

        $fixture = $this->tripRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getTripName());
        self::assertSame('Something New', $fixture[0]->getTripPeopleCount());
        self::assertSame('Something New', $fixture[0]->getTripPlannerBudget());
        self::assertSame('Something New', $fixture[0]->getUser());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Trip();
        $fixture->setTripName('Value');
        $fixture->setTripPeopleCount('Value');
        $fixture->setTripPlannerBudget('Value');
        $fixture->setUser('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/trip');
        self::assertSame(0, $this->tripRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}
