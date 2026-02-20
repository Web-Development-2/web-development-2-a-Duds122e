<?php

namespace App\DataFixtures;

use App\Entity\Event;
use App\Entity\User;
use App\Entity\Venue;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create users
        $users = [];
        $userEmails = ['admin@example.com', 'user1@example.com', 'user2@example.com'];
        
        foreach ($userEmails as $index => $email) {
            $user = new User();
            $user->setEmail($email);
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password123')
            );
            
            if ($index === 0) {
                $user->setRoles(['ROLE_ADMIN']);
            }
            
            $manager->persist($user);
            $users[] = $user;
        }

        // Create venues
        $venues = [];
        $venueData = [
            ['Madison Square Garden', '4 Pennsylvania Plaza, New York, NY', 20000],
            ['Hollywood Bowl', '2301 N Highland Ave, Los Angeles, CA', 17500],
            ['Red Rocks Amphitheatre', '18300 W Alameda Pkwy, Morrison, CO', 9525],
            ['Sydney Opera House', 'Bennelong Point, Sydney NSW', 5738],
            ['Royal Albert Hall', 'Kensington Gore, South Kensington, London', 5272]
        ];

        foreach ($venueData as $data) {
            $venue = new Venue();
            $venue->setName($data[0]);
            $venue->setAddress($data[1]);
            $venue->setCapacity($data[2]);
            
            $manager->persist($venue);
            $venues[] = $venue;
        }

        // Create events
        $eventData = [
            ['Rock Concert', 'An amazing rock concert featuring top artists', '2024-06-15 19:00', '2024-06-15 23:00', 75.00, 5000, 'upcoming'],
            ['Jazz Festival', 'A smooth jazz festival with multiple performers', '2024-07-20 18:00', '2024-07-20 22:00', 55.00, 3000, 'upcoming'],
            ['Comedy Night', 'Stand-up comedy with famous comedians', '2024-08-10 20:00', '2024-08-10 22:30', 45.00, 1500, 'upcoming'],
            ['Classical Music', 'Symphony orchestra performing classical pieces', '2024-09-05 19:30', '2024-09-05 21:30', 85.00, 2000, 'upcoming'],
            ['Pop Music Festival', 'Two-day pop music festival', '2024-10-12 12:00', '2024-10-13 23:00', 150.00, 8000, 'upcoming'],
            ['Theater Performance', 'Broadway-style theater production', '2024-11-18 19:00', '2024-11-18 21:30', 95.00, 2500, 'upcoming'],
            ['Electronic Music Show', 'DJ performance with electronic music', '2024-12-31 22:00', '2025-01-01 02:00', 120.00, 4000, 'upcoming'],
            ['Acoustic Session', 'Intimate acoustic music session', '2024-05-25 20:00', '2024-05-25 22:00', 35.00, 500, 'upcoming']
        ];

        foreach ($eventData as $index => $data) {
            $event = new Event();
            $event->setTitle($data[0]);
            $event->setDescription($data[1]);
            $event->setStartDate(new \DateTime($data[2]));
            $event->setEndDate(new \DateTime($data[3]));
            $event->setPrice($data[4]);
            $event->setMaxAttendees($data[5]);
            $event->setStatus($data[6]);
            $event->setVenue($venues[$index % count($venues)]);
            
            $manager->persist($event);
        }

        $manager->flush();
    }
}
