---
title: A live events platform, run alone
kicker: Work — Awkword
lede: The home of the stand-up comedy scene. 740+ events across 108 venues in 61 cities and 21 countries, 65 comedians, and around 9,000 active users a week. Built and run by one engineer.
role: Founder, builder, operator
stack: Laravel · Filament · Livewire · Skiptick API
status_key: live
status: ● Live since Feb 2025
period: 2023 –
---

## The problem

A comedy scene runs on scattered information. A poster on Instagram, a venue's WhatsApp group, a ticket link buried in a story, a lineup that changed last night. For someone who just wants to see stand-up on Friday, there is no single place that answers: who is playing, where, and how do I book.

Awkword is that place. It went live in February 2025 and has been in daily use since. Live at [awkword.xyz](https://awkword.xyz).

## What it is

A public platform for events, venues, comedians, cities and countries, with ticketing and booking. Behind it, the admin that the operations team works from: they add events, manage venues and comedians, and edit content without asking a developer.

The numbers, read from the admin and analytics on 14 December 2026:

| Events | Venues | Cities | Countries | Comedians | Weekly active users |
|---|---|---|---|---|---|
| 740+ | 108 | 61 | 21 | 65 | ~9,000 |

The audience is global, not only Lebanese: the same platform lists shows in London, Paris, Berlin, Amsterdam, Stockholm, Toronto, Montreal, Dubai, Riyadh and Beirut. That spread is what turned a side project into an operations problem worth building software for.

## How it is built

- Laravel with Filament admin panels and a Livewire front end.
- The domain is seven models: Event, Comedian, Venue, City, Country, EventComedian and User.
- Geography is modelled properly. Countries contain cities, cities contain venues, and an event points to a venue. That is what allows the same event to be listed in Paris one week and Beirut the next without duplicating it.
- Ticketing runs through the Skiptick API. Not every show uses it, so events can also carry a WhatsApp number or a reservation path.
- Every change is committed; the repository is at 315 commits and still growing.

## Decisions

**Geography is a first-class model.** The obvious shortcut is one "location" string on an event. It breaks the moment you want a page for every city, or a list of venues in Berlin. Countries, cities and venues as separate tables costs a little setup and pays back in every query and every listing.

**More than one way to book.** A scene like this one mixes formal ticketing with a WhatsApp message. The platform accepts both instead of telling venues to change how they sell.

**The admin has to work for the team, not for the developer.** The people adding events on a Friday night are not going to open a pull request. Filament gave them forms that respect the domain, and gave me a back end I could extend without building every screen by hand.

## What I have learned running it

**A live product grades you differently.** In a codebase you own alone, there is no reviewer to catch an assumption. The feedback is a booking that silently fails on the night of a show. That pressure is the best thing that happened to how I write code.

**Boring is a feature.** The stack is deliberately unremarkable. What matters is that a new city can be added in an afternoon and that the site stays up while people are buying tickets.

## What I would change next

- A public API and a proper events schema, so partner apps could read the listings.
- Better analytics for venues: how many people viewed a show, how many converted.
- The front end is due for a rebuild on something more interactive than Livewire partials.
