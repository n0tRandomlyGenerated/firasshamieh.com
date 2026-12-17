---
title: A quick-commerce platform, from schema to two mobile clients
kicker: Work / 3annak
lede: Customers order, merchants confirm, drivers accept and deliver, with live tracking and chat. One engineer, three admin panels, two Flutter clients and 30,000 lines of PHP.
role: Sole engineer
stack: PHP 8.4 · Laravel 12 · PostgreSQL · Redis · Reverb · Flutter
status_key: building
status: ◐ In development
period: 2026 –
---

## The shape

3annak is grocery delivery, built from an empty directory. A customer opens the app, orders from shops, a merchant confirms, a driver is offered the trip, accepts, picks up and delivers. The customer watches the driver on a map and chats with the order.

It is one product with five surfaces:

- a public customer app in Flutter,
- a driver app in Flutter,
- a merchant admin panel,
- a stock panel,
- an operations panel.

All of it is my work: schema, domain, API, panels, both mobile clients, deployment and tests.

## The stack

| Layer | Choice |
|---|---|
| Backend | PHP 8.4, Laravel 12, Laravel Sanctum |
| Data | PostgreSQL, Redis (cache and broadcast) |
| Realtime | Laravel Reverb, WebSockets |
| Admin | Filament v5, three panels |
| Front end | Livewire 4, Alpine.js |
| Mobile | Flutter, Riverpod, go_router, maps and geolocation |
| Quality | Pest, PHPStan/Larastan, Rector, Pint, GitHub Actions |
| Infrastructure | Docker, PostgreSQL and Redis in containers |

The codebase at the time of writing: 37 models, 43 migrations, 74 test files, 40 service classes, around 30,790 lines of PHP.

## What is interesting inside

**Realtime dispatch.** When an order is ready, drivers are offered it. An offer has a lifecycle (offered, accepted, expired, retried), assignment is based on a confidence score, and eight broadcast events carry the state over Laravel Reverb, including live driver location and order updates. The customer app and the driver app both listen on the same channel.

**Stock, done properly.** A quick-commerce platform lives or dies on inventory. The stock module models multiple locations, lots, inter-location transfers, supplier purchase orders with replenishment thresholds, and automatic deduction on sale. A sale consumes lots first-in-first-out; a cancel or refund restores the exact lots it took. This part has its own Filament panel.

**Voice ordering.** The most unusual feature: spoken Arabic, English or Arabizi is transcribed, extracted into structured items, matched to products and confirmed. Written up on its own: [Turning Arabic speech into a cart](/dev/work/voice-ordering).

**Tests as a gate.** 74 test files run in CI on every push, along with static analysis and linting. Not because a startup needs ceremony, but because one person cannot hold all of this in their head, and the tests are how the system stays changeable.

## Decisions

**Three panels, not one.** Operations, merchants and stock are different audiences with different permissions and different jobs. One admin with three permission sets would have been less code and a worse product.

**A service layer, not fat controllers.** Forty service classes under `app/Services` hold the domain: dispatch, offers, cart, checkout, stock, order lifecycle, tracking. Controllers validate and hand off.

**Realtime is a first-class requirement.** Order tracking is the product. Reverb was chosen over polling because a driver that moves on the map every ten seconds is the difference between trust and a phone call.

**Boring infrastructure.** Docker, PostgreSQL, Redis, CI. No exotic choices.

## What I would change next

- **More integration tests across the mobile boundary.** The API is tested; the two Flutter apps are tested less than I would like.
- **A smaller domain vocabulary.** Some models carry names that were obvious in month one and cryptic in month six.
- **Measures before features.** The platform is pre-launch. The next thing it needs is real orders, not more surface area.
