# Townhop: a Ride App with Laravel 13 + Livewire 4 (Best Practices)

Code for the video course **Laravel 13 + Livewire 4 Full Course with Best Practices** on the Code with SJM YouTube
channel. Townhop is a small ride app for Chicago: riders book rides on a real map and see the price first, drivers go
online and accept rides, the rider sees the driver accept and the car move live, the driver starts and completes the
trip, and the rider rates it. Built step by step over 14 episodes, with the best practices explained at every step.

What is inside:
- Livewire 4 single file components (`resources/views/pages/⚡ride.blade.php`, `⚡drive.blade.php`, `trips/⚡show.blade.php`, ...)
- A Livewire form object (`app/Livewire/Forms/BookingForm.php`) with validation rules and messages
- Computed properties and one price service (`app/Services/FareCalculator.php`, money in cents)
- Action classes with transactions and row locks (`app/Actions`): RequestRide, AcceptTrip (only one driver wins), UpdateTripStatus
- A policy (`app/Policies/TripPolicy.php`), a Gate (`drive`), enums with rules (`app/Enums/TripStatus.php`)
- Real time with Laravel Reverb + Echo: TripRequested, TripAccepted, TripStatusChanged, DriverMoved
- A Leaflet + OpenStreetMap map in Alpine (`resources/js/ride-map.js`, `trip-map.js`)
- File uploads to a private disk with previews (`pages/driver/⚡documents.blade.php`)
- A trip history with pagination, `#[Url]` filters, eager loading, `preventLazyLoading` and indexes
- Pest tests (`tests/Feature/BookingTest.php`, `AcceptTripTest.php`, `tests/Unit/FareCalculatorTest.php`)

## What you need
- PHP 8.3 or newer (Laravel Herd works), Composer, Node.js 22+ and npm
- Windows, macOS or Linux

## Setup
```bash
git clone https://github.com/shadrackjm/townhop-laravel-livewire-ride-app.git
cd townhop-laravel-livewire-ride-app
composer install
npm install
npm run build
copy .env.example .env        # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Run the app and the real-time server, each in its own terminal:
```bash
php artisan serve
php artisan reverb:start
```
Open http://127.0.0.1:8000 (or, with Laravel Herd, http://townhop-laravel-livewire-ride-app.test).

On Windows, `php artisan serve` does not pass your TEMP folder to PHP, so file uploads can fail with "failed to upload".
Use the Herd address instead, or set `upload_tmp_dir` in your php.ini.

## Demo people (every password is `password`)
| Person | Email | Role |
|---|---|---|
| Maya Johnson | maya@townhop.test | rider (24 past trips) |
| Chris Walker | chris@townhop.test | rider |
| Daniel Kim | daniel@townhop.test | driver, approved and online |
| Sofia Ramirez | sofia@townhop.test | driver, approved, offline |
| Marcus Lee | marcus@townhop.test | driver, waiting for approval |

Play the driver from a terminal while you watch the rider's page (trip 25 is the first new trip after seeding):
```bash
php artisan townhop:drive 25 --finish
```

## Map tiles
The map uses OpenStreetMap's tile server, which is fine for learning and light use, with the attribution visible
(see its [tile usage policy](https://operations.osmfoundation.org/policies/tiles/)). For a busy app, set `MAP_TILE_URL`
in `.env` to a tile provider with a plan.

## Follow the course episode by episode
Every episode has a git tag, so you can see the code exactly as it is at the end of that episode:
```bash
git checkout ep05        # the code at the end of episode 5
git checkout main        # back to the finished app
```

| Tag | Episode |
|---|---|
| (none) | 1. What we build, and the Livewire best practices we follow |
| ep02 | 2. Tools + create Townhop with the Livewire starter kit |
| ep03 | 3. Data design: enums, migrations, models, relationships, factories, seeders |
| ep04 | 4. Project structure and the map: Leaflet + OpenStreetMap the right way |
| ep05 | 5. The booking form with a Livewire form object and validation |
| ep06 | 6. Fare estimates with computed properties and a FareCalculator |
| ep07 | 7. Requesting a ride: an action class, a transaction and a policy |
| ep08 | 8. The driver app: go online, lazy-loaded requests, accept safely |
| ep09 | 9. Real time with Laravel Reverb |
| ep10 | 10. The car moves on the map: broadcasting driver locations |
| ep11 | 11. The trip lifecycle: start, complete, cancel, rate |
| ep12 | 12. Driver documents: file uploads done right |
| ep13 | 13. Trip history: pagination, URL filters, N+1 and indexes |
| ep14 | 14. Testing with Pest + the production-ready checklist |

## Versions used (November 2026)
Laravel 13, Livewire 4.4, Flux 2.22 (free), Laravel Reverb, Laravel Echo, Leaflet 1.9, Pest 5, PHP 8.4 (Laravel Herd).

## License
MIT. Use it to learn, change it, build your own.
