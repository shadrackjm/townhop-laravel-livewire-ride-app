<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    // real places in Chicago, so the map shows real streets
    public function run(): void
    {
        $places = [
            ['Union Station', 'West Loop', 41.8786, -87.6403],
            ['Willis Tower', 'The Loop', 41.8789, -87.6359],
            ['Art Institute of Chicago', 'The Loop', 41.8796, -87.6237],
            ['Millennium Park', 'The Loop', 41.8827, -87.6233],
            ['Navy Pier', 'Streeterville', 41.8917, -87.6086],
            ['Water Tower Place', 'Magnificent Mile', 41.8976, -87.6229],
            ['Field Museum', 'Museum Campus', 41.8663, -87.6170],
            ['Lincoln Park Zoo', 'Lincoln Park', 41.9211, -87.6340],
            ['Wrigley Field', 'Lakeview', 41.9484, -87.6553],
            ['Museum of Science and Industry', 'Hyde Park', 41.7906, -87.5831],
        ];

        foreach ($places as [$name, $area, $lat, $lng]) {
            Place::create(compact('name', 'area', 'lat', 'lng'));
        }
    }
}
