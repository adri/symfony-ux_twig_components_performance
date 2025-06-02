<?php

declare(strict_types=1);

namespace App\Twig\Components;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\ComponentToolsTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('EventsTable', template: 'components/EventsTable.html.twig')]
final class EventsTable
{
    use DefaultActionTrait;
    use ComponentToolsTrait;

    public function getColumns() : array
    {
        return [
            'event.id' => ['label' => 'Event',],
            'user.id' => ['label' => 'User',],
            'request.id' => ['label' => 'Request',],
            'request.path' => ['label' => 'Path',],
            'request.method' => ['label' => 'Method'],
            'response.status' => ['label' => 'Status'],
            'response.time' => ['label' => 'Time'],
            'response.size' => ['label' => 'Size'],
            'response.memory' => ['label' => 'Memory'],
        ];
    }

    public function getTable() : array
    {
        // Simulating a data source with 100 rows
        $numberOfRows = 100;

        return  [
            'total' => $numberOfRows,
            'rows' => array_map(
                fn(int $i) => [
                    'event.id' => 'Event ' . $i,
                    'user.id' => 'User ' . $i,
                    'event.createdAt' => (new \DateTimeImmutable())->modify("-{$i} days")->format('Y-m-d H:i:s'),
                    'request.id' => 'Request ' . $i,
                    'request.path' => '/path/to/request/' . $i,
                    'request.method' => 'GET',
                    'response.status' => 200 + ($i % 5), // Simulating different status codes
                    'response.time' => random_int(100, 500) . 'ms',
                    'response.size' => random_int(1000, 5000) . 'B',
                    'response.memory' => random_int(50, 200) . 'MB',
                ],
                range(1, $numberOfRows)
            )
        ];
    }
}
